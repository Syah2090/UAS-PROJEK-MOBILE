<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $table      = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_pelanggan',
        'id_produk',
        'nama_produk',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($transaksi) {
            $transaksi->total_harga = $transaksi->jumlah * $transaksi->harga_satuan;
        });
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}