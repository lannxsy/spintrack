<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mesin;
use App\Models\Reservasi;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        // TAMBAHKAN KEMBALI ->where('is_member', true)
        // Agar pelanggan yang berstatus guest tidak ikut terekam di halaman ini
        $users = User::where('is_admin', false)
            ->where('is_member', true)
            ->withCount('reservasis')
            ->orderBy('name')
            ->get();

        return view('auth.users', compact('users'));
    }

    public function store(Request $request)
    {
        try {
            $nama = trim($request->input('name', ''));
            if (!$nama) {
                return response()->json(['success' => false, 'message' => 'Nama wajib diisi!']);
            }

            if (User::where('name', $nama)->exists()) {
                return response()->json(['success' => false, 'message' => 'Nama pelanggan sudah terdaftar!']);
            }

            $u = time() . rand(10, 99);
            $email = $request->input('email') ?: ('member_' . $u . '@laundry.com');

            User::create([
                'name'      => $nama,
                'username'  => 'member_' . $u,
                'phone'     => $request->input('phone') ?: '-',
                'email'     => $email,
                'password'  => bcrypt('password123'),
                'is_admin'  => false,
                'is_member' => true, // Dipaksa selalu true karena ini menu khusus member
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function update(Request $request, User $user)
    {
        try {
            $nama = trim($request->input('name', ''));
            if (!$nama) {
                return response()->json(['success' => false, 'message' => 'Nama wajib diisi!']);
            }

            if (User::where('name', $nama)->where('id', '!=', $user->id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Nama pelanggan sudah digunakan!']);
            }

            $user->update([
                'name'      => $nama,
                'phone'     => $request->input('phone') ?: '-',
                'is_member' => true, // Dipaksa tetap true saat di-update
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function destroy(User $user)
    {
        DB::beginTransaction();
        try {
            if ($user->is_admin) {
                return response()->json(['success' => false, 'message' => 'Tidak bisa menghapus admin!']);
            }

            $aktif = Reservasi::where('user_id', $user->id)
                ->whereIn('status', ['washing', 'drying'])
                ->whereNotNull('mesin_id')
                ->get();

            foreach ($aktif as $r) {
                $mesin = Mesin::find($r->mesin_id);
                if ($mesin) {
                    $mesin->update(['status' => 'idle', 'mulai_at' => null]);
                }
            }

            Reservasi::where('user_id', $user->id)->delete();
            $user->delete();

            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}