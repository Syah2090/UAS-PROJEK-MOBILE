<?php
// database/seeders/PelangganSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama'     => 'Budi Santoso',
                'email'    => 'budi@email.com',
                'telepon'  => '081234567890',
                'alamat'   => 'Jl. Merdeka No. 10, Surabaya',
            ],
            [
                'nama'     => 'Siti Rahayu',
                'email'    => 'siti@email.com',
                'telepon'  => '082345678901',
                'alamat'   => 'Jl. Pahlawan No. 25, Malang',
            ],
            [
                'nama'     => 'Andi Wijaya',
                'email'    => 'andi@email.com',
                'telepon'  => '083456789012',
                'alamat'   => 'Jl. Sudirman No. 5, Jakarta',
            ],
        ];

        foreach ($data as $item) {
            Pelanggan::create($item);
        }
    }
}