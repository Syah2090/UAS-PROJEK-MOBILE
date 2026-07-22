<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Master\ProgramStudi;
use App\Models\Master\Dosen;
use App\Models\Transaksi\Kelas;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliahs';

    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'semester',
        'program_studi_id',
        'dosen_id', // ✅ TAMBAH
        'tipe',
        'status',
        'deskripsi',
    ];

    protected $casts = [
        'sks'              => 'integer',
        'semester'         => 'integer',
        'program_studi_id' => 'integer',
        'dosen_id'         => 'integer', // ✅ TAMBAH
    ];

    // ── Relationships ──────────────────────────────────────────

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'mata_kuliah_id');
    }

    public function prasyarat()
    {
        return $this->belongsToMany(MataKuliah::class, 'mata_kuliah_prasyarat', 'mata_kuliah_id', 'prasyarat_id');
    }

    public function diprasyarati()
    {
        return $this->belongsToMany(MataKuliah::class, 'mata_kuliah_prasyarat', 'prasyarat_id', 'mata_kuliah_id');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeTipe($query, string $tipe)
    {
        return $query->where('tipe', $tipe);
    }

    public function scopeSemester($query, int $semester)
    {
        return $query->where('semester', $semester);
    }

    public function scopeProdi($query, int $prodiId)
    {
        return $query->where('program_studi_id', $prodiId);
    }
}