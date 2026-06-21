<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mesin extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'tipe', 'status', 'durasi_detik', 'mulai_at', 'nomor',
    ];

    protected $casts = [
        'mulai_at' => 'datetime',
    ];

    // ── Relasi ──────────────────────────────────────────────────────────

    /** Reservasi yang sedang aktif di mesin ini */
    public function reservasiAktif()
    {
        return $this->hasOne(Reservasi::class, 'mesin_id')
                    ->whereIn('status', ['washing', 'drying'])
                    ->with('user') 
                    ->latest();
    }

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class, 'mesin_id');
    }

    // ── Accessor ────────────────────────────────────────────────────────

    /**
     * Sisa waktu dalam detik real-time.
     */
    public function getSisaDetikAttribute(): int
    {
        if ($this->status !== 'washing' || !$this->mulai_at) {
            return 0;
        }

        $selesai = $this->mulai_at->copy()->addSeconds($this->durasi_detik);
        $sisa    = now()->diffInSeconds($selesai, false); 

        return max(0, (int) $sisa);
    }

    /**
     * Format sisa waktu "MM:SS" untuk timer.
     */
    public function getSisaWaktuFormatAttribute(): string
    {
        $s = $this->sisa_detik;
        return sprintf('%02d:%02d', intdiv($s, 60), $s % 60);
    }

    /**
     * Persentase progress (0.0 – 1.0) untuk ring SVG.
     */
    public function getProgressPctAttribute(): float
    {
        if ($this->status === 'washing' && $this->durasi_detik > 0) {
            return ($this->durasi_detik - $this->sisa_detik) / $this->durasi_detik;
        }
        if (in_array($this->status, ['ready', 'finished'])) {
            return 1.0;
        }
        return 0.0;
    }
}