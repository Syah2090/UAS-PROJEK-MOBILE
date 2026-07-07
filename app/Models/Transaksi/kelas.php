<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Master\Dosen;
use App\Models\Master\MataKuliah;
use App\Models\Master\Ruang;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'mata_kuliah_id',
        'dosen_id',
        'ruangan_id',
        'kode_kelas',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kapasitas',
        'status',
    ];

    protected $casts = [
        'mata_kuliah_id' => 'integer',
        'dosen_id'       => 'integer',
        'ruangan_id'     => 'integer',
        'kapasitas'      => 'integer',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruang::class, 'ruangan_id');
    }

    public function krs()
    {
        return $this->hasMany(Krs::class, 'kelas_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'kelas_id');
    }

    public function kehadiran()
    {
        return $this->hasMany(\App\Models\Transaksi\Kehadiran::class, 'kelas_id');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeHari($query, string $hari)
    {
        return $query->where('hari', $hari);
    }

    public function scopeDosen($query, int $dosenId)
    {
        return $query->where('dosen_id', $dosenId);
    }
}