<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Master\ProgramStudi;
use App\Models\User;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Kehadiran;
use App\Models\Transaksi\PengumpulanTugas;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    // Use `nim` as primary key (string)
    protected $primaryKey = 'nim';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nim',
        'nama',
        'user_id',
        'program_studi_id',
        'angkatan',
        'semester',
        'status',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class, 'mahasiswa_nim', 'nim');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'mahasiswa_nim', 'nim');
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class, 'mahasiswa_nim', 'nim');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('status', 'Aktif');
    }

    public function scopeByProdi($query, int $prodiId)
    {
        return $query->where('program_studi_id', $prodiId);
    }

    public function scopeByAngkatan($query, int $angkatan)
    {
        return $query->where('angkatan', $angkatan);
    }
}