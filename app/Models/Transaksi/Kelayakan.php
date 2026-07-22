<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;

class Kelayakan extends Model
{
    use HasFactory;

    protected $table = 'kelayakan';

    protected $fillable = [
        'mahasiswa_nim',
        'semester',
        'ipk',
        'total_sks',
        'sks_lulus',
        'sks_pct',
        'tidak_lulus',
        'keputusan',
        'dosen_id',
        'decided_at',
    ];

    protected $casts = [
        'semester'    => 'integer',
        'ipk'         => 'decimal:2',
        'total_sks'   => 'integer',
        'sks_lulus'   => 'integer',
        'sks_pct'     => 'integer',
        'tidak_lulus' => 'integer',
        'decided_at'  => 'datetime',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_nim', 'nim');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}
