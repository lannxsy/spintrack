<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Mesin;

class QueueController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['nama_pelanggan' => 'required|string|max:255']);
        
        $reservasi = Reservasi::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'status' => 'waiting',
        ]);

        return response()->json(['success' => true, 'message' => 'Antrian ditambahkan!']);
    }

    public function assign(Request $request)
    {
        $request->validate([
            'mesin_id' => 'required|exists:mesins,id',
            'reservasi_id' => 'required|exists:reservasis,id',
        ]);

        // 1. Ambil data mesin dan antrean
        $mesin = Mesin::find($request->mesin_id);
        $reservasi = Reservasi::find($request->reservasi_id);

        // 2. Update status antrean jadi berjalan sesuai tipe mesin
        $statusBaru = ($mesin->tipe == 'cuci') ? 'washing' : 'drying';
        $reservasi->update([
            'mesin_id' => $mesin->id,
            'status' => $statusBaru
        ]);

        // 3. Update status mesinnya juga biar berubah warna di dashboard
        $mesin->update([
            'status' => $statusBaru,
            'sisa_detik' => $mesin->durasi_detik ?? 1800 // set timer berjalan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil memasukkan pelanggan ke mesin!'
        ]);
    }

    // ── AKSI UTAMA: FUNGSI HAPUS ANTRIAN BIAR GA NUMPUK ──
    public function destroy($id)
    {
        try {
            // Menggunakan Model Reservasi sesuai arsitektur databasemu
            $reservasi = Reservasi::findOrFail($id);
            $reservasi->delete();

            return response()->json([
                'success' => true,
                'message' => 'Antrian berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}