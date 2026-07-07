<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Master\Mahasiswa;
use App\Models\Transaksi\Kelas;

class Krs extends Model
{
    use HasFactory;

    protected $table = 'krs';

    protected $fillable = [
        'mahasiswa_nim',
        'kelas_id',
        'tgl_daftar',
        'status',
    ];

    protected $casts = [
        'tgl_daftar' => 'date',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_nim', 'nim');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function nilai()
    {
        return $this->hasOne(Nilai::class, 'krs_id');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'krs_id');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }
}