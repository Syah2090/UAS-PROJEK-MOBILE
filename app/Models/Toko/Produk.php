<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    use HasFactory; // ✅ tambah ini

    protected $table      = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'nama_produk',
        'harga',
        'stok',
        'deskripsi',
    ];

    // ✅ Tambah relasi ke transaksi
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_produk', 'id_produk');
    }
}