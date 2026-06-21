<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function showForgot() { return view('auth.forgot'); }
    public function showReset() { return view('auth.reset'); }

    // LOGIN LOGIC
    public function login(Request $req)
    {
        $credentials = $req->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $req->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['username' => 'Akun tidak ditemukan.']);
    }

    // REGISTER LOGIC
    public function register(Request $req)
    {
        $req->validate([
            'username' => 'required|unique:users',
            'phone_number' => 'required|unique:users',
            'password' => 'required|min:8',
        ]);

        User::create([
            'username' => $req->username,
            'phone_number' => $req->phone_number,
            'password' => Hash::make($req->password),
        ]);

        return redirect()->route('login')->with('success', 'Daftar berhasil!');
    }

    // FORGOT PASSWORD LOGIC (Simpel)
    public function processForgot(Request $req)
    {
        $req->validate(['phone_number' => 'required|exists:users,phone_number']);
        // Simpan no hp ke session untuk verifikasi di halaman berikutnya
        session(['reset_phone' => $req->phone_number]);
        return redirect()->route('password.reset');
    }

    public function updatePassword(Request $req)
    {
        $req->validate(['password' => 'required|min:8|confirmed']);
        $phone = session('reset_phone');
        
        User::where('phone_number', $phone)->update([
            'password' => Hash::make($req->password)
        ]);

        session()->forget('reset_phone');
        return redirect()->route('login')->with('success', 'Password diperbarui!');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghapus session biar bener-bener bersih
        $request->session()->invalidate();

        // Bikin token baru buat session baru (standar keamanan Laravel)
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil keluar!');
    }
} //

