<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ─── MESIN ────────────────────────────────────────────────────────
        // Menyimpan data 6 mesin (3 cuci + 3 pengering)
        // status: idle | washing | ready | finished
        Schema::create('mesins', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                         // "Mesin Cuci #01"
            $table->enum('tipe', ['cuci', 'pengering']);    // jenis mesin
            $table->enum('status', ['idle', 'washing', 'ready', 'finished'])
                  ->default('idle');
            $table->integer('durasi_detik')->default(1800); // durasi total program (detik)
            $table->timestamp('mulai_at')->nullable();      // kapan mesin mulai
            $table->integer('nomor')->default(1);           // urutan: 01, 02, 03
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesins');
    }
};