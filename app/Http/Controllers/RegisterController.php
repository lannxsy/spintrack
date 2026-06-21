<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // 1. Validasi (Sudah tanpa 'confirmed')
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8', 
        ]);

        // 2. Simpan User Baru ke database
        $user = User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. JANGAN AUTO LOGIN (Dibuang sesuai request)
        // Auth::login($user); 

        // 4. Redirect ke LOGIN (Bukan dashboard)
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}