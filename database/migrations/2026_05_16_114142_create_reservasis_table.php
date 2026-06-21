<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ─── RESERVASI (ANTRIAN) ──────────────────────────────────────────
        // Satu baris = satu transaksi laundry pelanggan
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();

            // Relasi ke pelanggan (users)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Relasi ke mesin (nullable, diisi saat di-assign)
            $table->foreignId('mesin_id')
                  ->nullable()
                  ->constrained('mesins')
                  ->onDelete('set null');

            // Jenis layanan
            $table->enum('layanan', ['cuci', 'pengering', 'keduanya'])
                  ->default('cuci');

            // Fase khusus layanan 'keduanya':
            // null     = belum mulai / tidak relevan
            // 'drying' = cuci selesai, menunggu / sedang pengering
            $table->string('fase')->nullable();

            // Tipe harga: per kg atau per item/satuan
            $table->enum('tipe_layanan', ['kg', 'item'])->default('kg');

            // Untuk tipe 'kg'
            $table->decimal('berat_kg', 5, 2)->nullable();
            $table->integer('harga_per_kg')->nullable();

            // Untuk tipe 'item' — disimpan sebagai JSON
            // Format: [{"nama":"Kaos","qty":3,"harga":5000}, ...]
            $table->json('items')->nullable();

            // Status antrian
            // waiting  = menunggu mesin kosong
            // washing  = sedang dicuci
            // drying   = sedang dikeringkan
            // done     = selesai
            $table->enum('status', ['waiting', 'washing', 'drying', 'done'])
                  ->default('waiting');

            // Pembayaran
            $table->enum('payment', ['cash', 'qris', 'transfer'])->default('cash');
            $table->integer('total_harga')->default(0);

            $table->text('catatan')->nullable();
            $table->timestamp('jadwal')->nullable();       // jam masuk antrian
            $table->timestamp('selesai_at')->nullable();   // jam selesai

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};