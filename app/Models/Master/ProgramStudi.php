<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ TAMBAH
use App\Models\Master\Mahasiswa;                       // ✅ TAMBAH
use App\Models\Master\Dosen;                           // ✅ TAMBAH
use App\Models\Master\MataKuliah;                      // ✅ TAMBAH

class ProgramStudi extends Model
{
    use HasFactory; // ✅ TAMBAH

    protected $table = 'program_studi';

    protected $fillable = [
        'kode_prodi',
        'nama_prodi',
        'jenjang',
        'fakultas',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'program_studi_id');
    }

    // ✅ TAMBAH: dibutuhkan DosenController filter by prodi
    public function dosen()
    {
        return $this->hasMany(Dosen::class, 'program_studi_id');
    }

    // ✅ TAMBAH: dibutuhkan MataKuliahController filter by prodi
    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class, 'program_studi_id');
    }
}