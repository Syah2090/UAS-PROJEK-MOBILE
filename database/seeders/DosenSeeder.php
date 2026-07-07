<?php

// ============================================================
// TAMBAHKAN kode berikut ke dalam DatabaseSeeder::run()
// atau buat file DosenSeeder.php terpisah
// ============================================================

// Pastikan sudah ada: User role 'Dosen' dan ProgramStudi

use App\Models\Dosen;
use App\Models\User;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Hash;

// Contoh data dosen
$prodiTI = ProgramStudi::where('kode', 'TI')->first();
$prodiSI = ProgramStudi::where('kode', 'SI')->first();

$dosenData = [
    [
        'nama'     => 'Dr. Ahmad Fauzi, M.Kom',
        'email'    => 'ahmad.fauzi@siakad.ac.id',
        'nidn'     => '0101018001',
        'jabatan'  => 'Lektor Kepala',
        'prodi'    => $prodiTI,
    ],
    [
        'nama'     => 'Siti Rahayu, S.Kom, M.T',
        'email'    => 'siti.rahayu@siakad.ac.id',
        'nidn'     => '0215029201',
        'jabatan'  => 'Lektor',
        'prodi'    => $prodiSI,
    ],
    [
        'nama'     => 'Budi Santoso, M.Sc',
        'email'    => 'budi.santoso@siakad.ac.id',
        'nidn'     => '0310038801',
        'jabatan'  => 'Asisten Ahli',
        'prodi'    => $prodiTI,
    ],
];

foreach ($dosenData as $data) {
    $user = User::firstOrCreate(
        ['email' => $data['email']],
        [
            'nama'     => $data['nama'],
            'password' => Hash::make('Dosen123!'),
            'role'     => 'Dosen',
            'status'   => 'Active',
        ]
    );

    Dosen::firstOrCreate(
        ['nidn' => $data['nidn']],
        [
            'user_id'          => $user->id,
            'nama'             => $data['nama'],
            'program_studi_id' => $data['prodi']?->id,
            'jabatan'          => $data['jabatan'],
            'status'           => 'Active',
        ]
    );
}

// Untuk menjalankan seeder:
// php artisan db:seed --class=DosenSeeder