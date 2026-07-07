<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';

    protected $fillable = [
        'krs_id',
        'nilai_akhir',
        'grade',
        'status',
    ];

    public function krs()
    {
        return $this->belongsTo(Krs::class, 'krs_id');
    }

    public function getDosenAttribute()
    {
        return $this->krs?->kelas?->dosen;
    }
}