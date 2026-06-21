<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('auth.settings', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::user();

            $nama = trim($request->input('name', ''));
            if (!$nama) {
                return response()->json(['success' => false, 'message' => 'Nama tidak boleh kosong!']);
            }

            $data = [
                'name'  => $nama,
                'email' => trim($request->input('email', $user->email)),
            ];

            // Upload foto profil jika ada
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');

                // Hapus foto lama jika ada
                if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                    Storage::disk('public')->delete($user->photo);
                }

                $path = $file->store('avatars', 'public');
                $data['photo'] = $path;
            }

            $user->update($data);

            return response()->json([
                'success'   => true,
                'photo_url' => $user->photo ? asset('storage/' . $user->photo) : null,
                'name'      => $user->name,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $user = Auth::user();

            if (!Hash::check($request->input('current_password'), $user->password)) {
                return response()->json(['success' => false, 'message' => 'Password lama salah!']);
            }

            $new = $request->input('new_password', '');
            if (strlen($new) < 6) {
                return response()->json(['success' => false, 'message' => 'Password baru minimal 6 karakter!']);
            }
            if ($new !== $request->input('confirm_password')) {
                return response()->json(['success' => false, 'message' => 'Konfirmasi password tidak cocok!']);
            }

            $user->update(['password' => bcrypt($new)]);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}