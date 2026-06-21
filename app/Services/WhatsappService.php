<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    /**
     * Kirim pesan WhatsApp via Fonnte API.
     *
     * @param  string  $phone    Nomor tujuan (boleh format 08xxx / 62xxx / +62xxx)
     * @param  string  $message  Isi pesan
     * @return bool    true kalau request berhasil dikirim ke Fonnte
     */
    public function send(string $phone, string $message): bool
    {
        $token = config('services.fonnte.token');

        if (!$token) {
            Log::warning('WhatsappService: FONNTE_TOKEN belum diset di .env, notifikasi WA dilewati.');
            return false;
        }

        $phone = $this->formatPhone($phone);

        if (!$phone) {
            Log::warning('WhatsappService: nomor telepon tidak valid, notifikasi WA dilewati.');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->post('https://api.fonnte.com/send', [
                'target'  => $phone,
                'message' => $message,
                'countryCode' => '62',
            ]);

            if (!$response->successful()) {
                Log::error('WhatsappService: gagal kirim pesan. Response: ' . $response->body());
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            // Jangan sampai kegagalan kirim WA bikin proses utama (assign mesin, dll) ikut gagal.
            Log::error('WhatsappService: exception saat kirim pesan - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Rapikan nomor telepon ke format yang diterima Fonnte (62xxxxxxxxxx, tanpa + / spasi / strip).
     */
    private function formatPhone(?string $phone): ?string
    {
        if (!$phone) return null;

        $phone = preg_replace('/[^0-9]/', '', $phone); // buang semua selain angka

        if (!$phone) return null;

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        return $phone;
    }
}
