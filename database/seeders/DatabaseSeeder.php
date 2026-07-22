<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@kampus.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
            'status'   => 'Active',
        ]);

        User::create([
            'name'     => 'Operator',
            'email'    => 'operator@kampus.com',
            'password' => bcrypt('password'),
            'role'     => 'operator',
            'status'   => 'Active',
        ]);

        User::create([
            'name'     => 'Dosen',
            'email'    => 'dosen@kampus.com',
            'password' => bcrypt('password'),
            'role'     => 'dosen',
            'status'   => 'Active',
        ]);

        User::create([
            'name'     => 'Mahasiswa',
            'email'    => 'mhs@kampus.com',
            'password' => bcrypt('password'),
            'role'     => 'mahasiswa',
            'status'   => 'Active',
        ]);
    }
}