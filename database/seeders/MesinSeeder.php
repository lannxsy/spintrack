<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mesin;

class MesinSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama tanpa trigger foreign key constraint
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Mesin::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $mesins = [
            ['nama' => 'Mesin Cuci #01',      'tipe' => 'cuci',      'nomor' => 1],
            ['nama' => 'Mesin Cuci #02',      'tipe' => 'cuci',      'nomor' => 2],
            ['nama' => 'Mesin Cuci #03',      'tipe' => 'cuci',      'nomor' => 3],
            ['nama' => 'Mesin Pengering #01', 'tipe' => 'pengering', 'nomor' => 1],
            ['nama' => 'Mesin Pengering #02', 'tipe' => 'pengering', 'nomor' => 2],
            ['nama' => 'Mesin Pengering #03', 'tipe' => 'pengering', 'nomor' => 3],
        ];

        foreach ($mesins as $m) {
            Mesin::create([
                'nama'         => $m['nama'],
                'tipe'         => $m['tipe'],
                'nomor'        => $m['nomor'],
                'status'       => 'idle',
                'durasi_detik' => 10, // 10 detik untuk demo (ubah ke 1800 untuk production)
                'mulai_at'     => null,
            ]);
        }
    }
}