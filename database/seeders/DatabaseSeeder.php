<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mesin;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat data Admin dummy buat jaga-jaga kalau mau login bypass
        User::firstOrCreate(
            ['email' => 'admin@spintrack.com'],
            [
                'name' => 'Harlan Aria Pratama',
                'username' => 'harlanaria',
                'password' => bcrypt('password'), // Password buat login: password
                'phone' => '08123456789',
                'is_admin' => true,
                'is_member' => false,
            ]
        );

        // 2. Isi data awal 3 Mesin Cuci
        for ($i = 1; $i <= 3; $i++) {
            Mesin::create([
                'nama' => "Mesin Cuci #0$i",
                'tipe' => 'cuci',
                'status' => 'idle',
                'durasi_detik' => 1800, // 30 menit
                'nomor' => $i,
            ]);
        }

        // 3. Isi data awal 3 Mesin Pengering
        for ($i = 1; $i <= 3; $i++) {
            Mesin::create([
                'nama' => "Mesin Pengering #0$i",
                'tipe' => 'pengering',
                'status' => 'idle',
                'durasi_detik' => 900, // 15 menit
                'nomor' => $i,
            ]);
        }
    }
}