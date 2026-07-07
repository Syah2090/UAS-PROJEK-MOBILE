<?php
// database/seeders/TransaksiSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'id_pelanggan' => 1,
                'nama_produk'  => 'Laptop Asus VivoBook',
                'jumlah'       => 1,
                'harga_satuan' => 8500000,
                'status'       => 'selesai',
            ],
            [
                'id_pelanggan' => 2,
                'nama_produk'  => 'Mouse Wireless Logitech',
                'jumlah'       => 2,
                'harga_satuan' => 250000,
                'status'       => 'selesai',
            ],
            [
                'id_pelanggan' => 3,
                'nama_produk'  => 'Keyboard Mechanical',
                'jumlah'       => 1,
                'harga_satuan' => 1200000,
                'status'       => 'pending',
            ],
        ];

        foreach ($data as $item) {
            Transaksi::create($item); // total_harga otomatis dihitung di Model
        }
    }
}