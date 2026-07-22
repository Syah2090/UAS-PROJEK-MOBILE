<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Model;
use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use App\Models\Transaksi\FuzzyHasil;

class FuzzyManajemenBelajar extends Model
{
    protected $table = 'fuzzy_manajemen_belajar';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'mahasiswa_nim',
        'semester',
        'kehadiran',
        'nilai_tugas',
        'keaktifan_diskusi',
        'skor_evaluasi',
        'rekomendasi',
        'dosen_id',
    ];

    protected $casts = [
        'semester' => 'integer',
        'kehadiran' => 'integer',
        'nilai_tugas' => 'integer',
        'keaktifan_diskusi' => 'integer',
        'skor_evaluasi' => 'decimal:2',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_nim', 'nim');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function fuzzyHasil()
    {
        return $this->hasMany(FuzzyHasil::class);
    }
}
