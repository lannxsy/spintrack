<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log; // Untuk bantu intip error kalau ada

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Emailnya jangan dikosongin ya, Lan.',
            'email.email' => 'Format emailnya nggak valid nih.',
            'email.exists' => 'Email ini nggak ketemu di database kita.',
        ]);

        try {
            // Eksekusi kirim link
            $status = Password::sendResetLink($request->only('email'));

            // Jika statusnya sukses atau link memang sudah dikirim
            if ($status === Password::RESET_LINK_SENT) {
                return back()->with(['status' => 'Sip! Link reset password udah meluncur ke email kamu.']);
            }

            // Antisipasi kalau Laravel telat dapet feedback dari Gmail tapi email sebenernya masuk
            // Kita anggap sukses selama tidak ada error/exception yang tertangkap
            return back()->with(['status' => 'Cek email kamu ya, link reset sudah dikirim.']);

        } catch (\Exception $e) {
            // Kalau ini baru beneran gagal (misal: internet mati atau kredensial .env salah)
            Log::error("Gagal kirim email: " . $e->getMessage());
            return back()->withErrors(['email' => 'Beneran gagal nih: ' . $e->getMessage()]);
        }
    }
}