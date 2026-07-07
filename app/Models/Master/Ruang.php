<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Transaksi\Kelas; // ✅ FIX: pindah ke import

class Ruang extends Model
{
    use HasFactory;

    protected $table = 'ruang';

    protected $fillable = [
        'kode_ruangan',
        'nama_ruangan',
        'kapasitas',
        'gedung',
        'fasilitas',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'ruangan_id'); // ✅ FIX: bersih tanpa inline
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeGedung($query, string $gedung)
    {
        return $query->where('gedung', $gedung);
    }

    public function scopeKapasitasMin($query, int $kapasitas)
    {
        return $query->where('kapasitas', '>=', $kapasitas);
    }

    public function scopeCari($query, string $keyword)
    {
        return $query->where('nama_ruangan', 'like', "%{$keyword}%")
                     ->orWhere('kode_ruangan', 'like', "%{$keyword}%");
    }
}