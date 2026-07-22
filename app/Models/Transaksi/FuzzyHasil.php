<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Model;
use App\Models\Master\Mahasiswa;

class FuzzyHasil extends Model
{
    protected $table = 'fuzzy_hasil';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'fuzzy_manajemen_belajar_id',
        'mahasiswa_nim',
        'variabel_input',
        'nilai_fuzzy',
        'hasil_defuzzifikasi',
    ];

    protected $casts = [
        'variabel_input'      => 'array',
        'nilai_fuzzy'         => 'array',
        'hasil_defuzzifikasi' => 'decimal:2',
    ];

    public function fuzzyManajemenBelajar()
    {
        return $this->belongsTo(FuzzyManajemenBelajar::class);
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_nim', 'nim');
    }
}
