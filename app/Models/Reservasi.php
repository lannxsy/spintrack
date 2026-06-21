<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'mesin_id', 'layanan', 'tipe_layanan',
        'berat_kg', 'harga_per_kg', 'items',
        'status', 'payment', 'total_harga',
        'catatan', 'jadwal', 'selesai_at','fase',
    ];

    protected $casts = [
        'items'      => 'array',   // otomatis encode/decode JSON
        'jadwal'     => 'datetime',
        'selesai_at' => 'datetime',
        'berat_kg'   => 'float',
    ];

    // ── Relasi ──────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // alias lebih deskriptif
    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mesin()
    {
        return $this->belongsTo(Mesin::class);
    }

    // ── Accessor ────────────────────────────────────────────────────────

    /**
     * Hitung total item (untuk tipe 'item').
     */
    public function getTotalItemAttribute(): int
    {
        if ($this->tipe_layanan !== 'item' || !$this->items) return 0;
        return collect($this->items)->sum('qty');
    }

    /**
     * Hitung total harga otomatis.
     * Dipanggil sebelum save jika total_harga belum diset.
     */
    public function hitungTotal(): int
    {
        if ($this->tipe_layanan === 'kg') {
            return (int) (($this->berat_kg ?? 0) * ($this->harga_per_kg ?? 0));
        }

        // Per item
        return collect($this->items ?? [])->sum(fn($i) => ($i['qty'] ?? 0) * ($i['harga'] ?? 0));
    }
}