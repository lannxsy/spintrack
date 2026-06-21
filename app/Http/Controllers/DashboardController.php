<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesin;
use App\Models\Reservasi;
use App\Models\User;
use App\Services\WhatsappService;

class DashboardController extends Controller
{
    protected WhatsappService $wa;

    public function __construct(WhatsappService $wa)
    {
        $this->wa = $wa;
    }

    /**
     * Kirim notifikasi WA untuk satu reservasi, sambil load relasi user kalau belum ke-load.
     */
    private function notifReservasi(Reservasi $reservasi, string $message): void
    {
        $user = $reservasi->relationLoaded('user') ? $reservasi->user : $reservasi->user()->first();

        if (!$user || !$user->phone || $user->phone === '-') {
            return; // guest tanpa nomor valid, skip diam-diam
        }

        $this->wa->send($user->phone, "Halo {$user->name},\n\n{$message}\n\n- SpinTrack Laundry");
    }

    public function index()
    {
        $mesinCuci = Mesin::where('tipe', 'cuci')
            ->with(['reservasiAktif.user'])
            ->orderBy('nomor', 'asc')
            ->get()
            ->map(fn($m) => [
                'id'         => $m->id,
                'nama'       => $m->nama,
                'tipe'       => $m->tipe,
                'user'       => $m->reservasiAktif?->user?->name ?? null,
                'status'     => $m->status,
                'sisa_waktu' => $m->sisa_waktu_format,
                'durasi'     => $m->durasi_detik ?? 1800,
                'sisa_detik' => $m->sisa_detik,
            ]);

        $mesinPengering = Mesin::where('tipe', 'pengering')
            ->with(['reservasiAktif.user'])
            ->orderBy('nomor', 'asc')
            ->get()
            ->map(fn($m) => [
                'id'         => $m->id,
                'nama'       => $m->nama,
                'tipe'       => $m->tipe,
                'user'       => $m->reservasiAktif?->user?->name ?? null,
                'status'     => $m->status,
                'sisa_waktu' => $m->sisa_waktu_format,
                'durasi'     => $m->durasi_detik ?? 1800,
                'sisa_detik' => $m->sisa_detik,
            ]);

        $antrian = Reservasi::with(['user', 'mesin'])
            ->whereIn('status', ['waiting', 'washing', 'drying', 'done'])
            ->orderByRaw("FIELD(status, 'washing', 'drying', 'waiting', 'done')")
            ->orderBy('jadwal', 'asc')
            ->get();

        return view('auth.dashboard', compact('mesinCuci', 'mesinPengering', 'antrian'));
    }

    public function storeQueue(Request $request)
    {
        try {
            $nama    = trim($request->input('nama', ''));
            $telepon = trim($request->input('telepon', ''));
            $layanan = $request->input('layanan', 'cuci');
            $tipe    = $request->input('tipe_layanan', 'kg');

            if (!$nama) {
                return response()->json(['success' => false, 'message' => 'Nama pelanggan wajib diisi!']);
            }

            if (!in_array($layanan, ['cuci', 'pengering', 'keduanya'])) {
                return response()->json(['success' => false, 'message' => 'Jenis layanan tidak valid!']);
            }

            $user = null;

            if ($request->filled('user_id')) {
                $user = User::find($request->input('user_id'));
            }

            if (!$user && $telepon && $telepon !== '-') {
                $user = User::where('phone', $telepon)->whereNotNull('phone')->first();
            }

            if (!$user && $nama) {
                $user = User::where('name', $nama)->first();
            }

            if (!$user) {
                $u = time() . rand(10, 99);
                $user = User::create([
                    'name'      => $nama,
                    'username'  => 'guest_' . $u,
                    'phone'     => $telepon ?: '-',
                    'email'     => 'guest_' . $u . '@laundry.com',
                    'password'  => bcrypt('password123'),
                    'is_admin'  => false,
                    'is_member' => false,
                ]);
            }

            $totalHarga = 0; $itemsData = null; $beratKg = null; $hargaPerKg = null;
            if ($tipe === 'kg') {
                $beratKg    = (float) $request->input('berat_kg', 0);
                $hargaPerKg = (int)   $request->input('harga_kg', 0);
                $totalHarga = $beratKg * $hargaPerKg;
            } else {
                foreach ($request->input('items', []) as $item) {
                    $totalHarga += (int)($item['qty'] ?? 0) * (int)($item['harga'] ?? 0);
                }
                $itemsData = $request->input('items', []);
            }

            $reservasi = Reservasi::create([
                'user_id'      => $user->id,
                'layanan'      => $layanan,
                'tipe_layanan' => $tipe,
                'berat_kg'     => $tipe === 'kg' ? $beratKg    : null,
                'harga_per_kg' => $tipe === 'kg' ? $hargaPerKg : null,
                'items'        => $itemsData,
                'status'       => 'waiting',
                'payment'      => $request->input('payment', 'cash'),
                'total_harga'  => $totalHarga,
                'catatan'      => $request->input('catatan'),
                'jadwal'       => now(),
            ]);

            if ($request->input('auto_assign', false)) {
                $this->doAutoAssign($reservasi);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal simpan: ' . $e->getMessage()]);
        }
    }

    public function autoAssign(Request $request)
    {
        try {
            return response()->json($this->doAutoAssign());
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    private function doAutoAssign(?Reservasi $reservasi = null): array
    {
        $assigned = 0;

        $query = Reservasi::with('user')->where('status', 'waiting')->whereNull('mesin_id');
        if ($reservasi) $query->where('id', $reservasi->id);

        $antrian = $query->get()->sort(function ($a, $b) {
            $memberA = $a->user->is_member ?? 0;
            $memberB = $b->user->is_member ?? 0;
            if ($memberB !== $memberA) return $memberB <=> $memberA;
            return $a->jadwal <=> $b->jadwal;
        })->values();

        if ($antrian->isEmpty()) {
            return ['success' => false, 'message' => 'Tidak ada antrian yang menunggu.'];
        }

        foreach ($antrian as $a) {
            $tipeMesin = ($a->layanan === 'pengering') ? 'pengering' : 'cuci';
            $mesin = Mesin::where('tipe', $tipeMesin)
                ->whereIn('status', ['idle', 'ready'])
                ->orderBy('nomor', 'asc')
                ->first();

            if (!$mesin) continue;

            $mesin->update(['status' => 'washing', 'mulai_at' => now(), 'durasi_detik' => $mesin->durasi_detik ?? 1800]);
            $a->update(['mesin_id' => $mesin->id, 'status' => ($tipeMesin === 'pengering') ? 'drying' : 'washing']);

            $aksi = $tipeMesin === 'pengering' ? 'dikeringkan' : 'dicuci';
            $this->notifReservasi($a, "Cucian Anda sedang {$aksi} di mesin {$mesin->nama}. Kami akan kabari lagi kalau sudah selesai ya 😊");

            $assigned++;
        }

        if ($assigned === 0) return ['success' => false, 'message' => 'Tidak ada mesin yang tersedia saat ini.'];
        return ['success' => true, 'assigned' => $assigned, 'message' => $assigned . ' antrian berhasil di-assign ke mesin.'];
    }

    public function assignQueue(Request $request)
    {
        try {
            $mesinId     = $request->input('mesin_id');
            $reservasiId = $request->input('reservasi_id');

            if (!$mesinId || !$reservasiId) {
                return response()->json(['success' => false, 'message' => 'Data tidak lengkap!']);
            }

            $mesin     = Mesin::findOrFail($mesinId);
            $reservasi = Reservasi::findOrFail($reservasiId);

            if (!in_array($mesin->status, ['idle', 'ready'])) {
                return response()->json(['success' => false, 'message' => 'Mesin sedang tidak tersedia!']);
            }

            $mesin->update(['status' => 'washing', 'mulai_at' => now(), 'durasi_detik' => $mesin->durasi_detik ?? 1800]);
            $reservasi->update([
                'mesin_id' => $mesin->id,
                'status'   => ($mesin->tipe === 'pengering') ? 'drying' : 'washing',
            ]);

            $aksi = $mesin->tipe === 'pengering' ? 'dikeringkan' : 'dicuci';
            $this->notifReservasi($reservasi, "Cucian Anda sedang {$aksi} di mesin {$mesin->nama}. Kami akan kabari lagi kalau sudah selesai ya 😊");

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function destroyQueue(Request $request, $id)
    {
        try {
            $reservasi = Reservasi::findOrFail($id);

            if (in_array($reservasi->status, ['washing', 'drying']) && $reservasi->mesin_id) {
                $mesin = Mesin::find($reservasi->mesin_id);
                if ($mesin) {
                    $mesin->update(['status' => 'idle', 'mulai_at' => null]);
                }
            }

            $reservasi->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Alur status mesin:
     *
     *  [Timer JS habis]  washing  → finished   (reload → card tampil tombol "Ambil Baju")
     *  [Tombol Ambil]    finished → idle/done   (reservasi selesai, mesin bebas)
     *
     * Khusus layanan "keduanya" saat cuci selesai:
     *   washing (cuci) → langsung cari pengering idle → masuk drying
     *   jika pengering penuh → kembali ke waiting
     */
    public function selesaikanMesin(Request $request, Mesin $mesin)
    {
        // ── STEP 1: Timer habis (washing) → set mesin ke finished, tampil tombol ambil baju ──
        // Berlaku untuk semua layanan termasuk "keduanya" saat cuci selesai
        if ($mesin->status === 'washing') {
            $mesin->update(['status' => 'finished']);

            $reservasi = Reservasi::with('user')
                ->where('mesin_id', $mesin->id)
                ->whereIn('status', ['washing', 'drying'])
                ->latest()->first();

            if ($reservasi) {
                if ($reservasi->status === 'drying') {
                    // Mesin pengering selesai → cucian siap diambil
                    $this->notifReservasi($reservasi, "Pengeringan selesai! Cucian Anda sudah siap diambil di mesin {$mesin->nama}. Ditunggu ya 🙏");
                } elseif ($reservasi->layanan === 'keduanya') {
                    // Cuci selesai tapi masih akan lanjut dikeringkan
                    $this->notifReservasi($reservasi, "Cucian Anda sudah selesai dicuci dan akan segera lanjut proses pengeringan.");
                } else {
                    // Cuci biasa (tanpa pengering) selesai → siap diambil
                    $this->notifReservasi($reservasi, "Cucian Anda sudah selesai dicuci dan siap diambil di mesin {$mesin->nama}. Ditunggu ya 🙏");
                }
            }

            if ($request->wantsJson()) return response()->json(['success' => true, 'next' => 'finished']);
            return redirect()->route('dashboard');
        }

        // ── STEP 2: Tombol "Ambil Baju" ditekan ──
        if (in_array($mesin->status, ['finished', 'ready'])) {

            $reservasi = Reservasi::where('mesin_id', $mesin->id)
                ->whereIn('status', ['washing', 'drying'])
                ->latest()->first();

            if ($reservasi) {
                // Layanan "keduanya" + baru selesai cuci → pindah ke pengering setelah ambil baju
                if ($reservasi->layanan === 'keduanya' && $reservasi->status === 'washing') {
                    $mesin->update(['status' => 'idle', 'mulai_at' => null]);

                    $isAuto = filter_var($request->input('auto', true), FILTER_VALIDATE_BOOLEAN);

                    if ($isAuto) {
                        $mesinPengering = Mesin::where('tipe', 'pengering')
                            ->whereIn('status', ['idle', 'ready'])
                            ->orderBy('nomor', 'asc')
                            ->first();

                        if ($mesinPengering) {
                            $mesinPengering->update([
                                'status'       => 'washing',
                                'mulai_at'     => now(),
                                'durasi_detik' => $mesinPengering->durasi_detik ?? 1800,
                            ]);
                            // fase null = auto sudah masuk pengering langsung
                            $reservasi->update(['mesin_id' => $mesinPengering->id, 'status' => 'drying', 'fase' => null]);

                            $this->notifReservasi($reservasi, "Cucian Anda sekarang sedang dikeringkan di mesin {$mesinPengering->nama}. Kami kabari lagi kalau sudah selesai ya 😊");
                        } else {
                            // Pengering penuh → tunggu, tandai fase='drying' supaya manual assign tahu
                            $reservasi->update(['mesin_id' => null, 'status' => 'waiting', 'fase' => 'drying']);

                            $this->notifReservasi($reservasi, "Cucian Anda sudah selesai dicuci. Mesin pengering sedang penuh, mohon ditunggu ya, akan segera kami proses keringkan.");
                        }
                    } else {
                        // Manual: operator pilih sendiri → tandai fase='drying'
                        $reservasi->update(['mesin_id' => null, 'status' => 'waiting', 'fase' => 'drying']);

                        $this->notifReservasi($reservasi, "Cucian Anda sudah selesai dicuci dan akan segera diproses ke tahap pengeringan.");
                    }

                    if ($request->wantsJson()) return response()->json(['success' => true, 'next' => 'drying']);
                    return redirect()->route('dashboard');
                }

                // Cuci biasa atau pengering selesai → done
                $reservasi->update(['status' => 'done', 'selesai_at' => now(), 'fase' => null]);

                $this->notifReservasi($reservasi, "Terima kasih sudah mengambil cucian Anda! Sampai jumpa lagi 😊");
            }

            $mesin->update(['status' => 'idle', 'mulai_at' => null]);
            if ($request->wantsJson()) return response()->json(['success' => true]);
            return redirect()->route('dashboard');
        }

        // Fallback
        $mesin->update(['status' => 'ready']);
        if ($request->wantsJson()) return response()->json(['success' => true]);
        return redirect()->route('dashboard');
    }
}