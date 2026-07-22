<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Master\MahasiswaController;
use App\Http\Controllers\Master\DosenController;
use App\Http\Controllers\Master\MataKuliahController;
use App\Http\Controllers\Master\ProgramStudiController;
use App\Http\Controllers\Master\RuangController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Transaksi\KelasController;
use App\Http\Controllers\Transaksi\KrsController;
use App\Http\Controllers\Transaksi\KehadiranController;
use App\Http\Controllers\Transaksi\TugasController;
use App\Http\Controllers\Transaksi\PengumpulanTugasController;
use App\Http\Controllers\Transaksi\NilaiController;
use App\Http\Controllers\Transaksi\KelayakanController;
use App\Http\Controllers\Transaksi\ManajemenBelajarController;
use App\Http\Controllers\DashboardSettingController;
use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use App\Models\Master\MataKuliah;
use App\Models\Master\ProgramStudi;
use App\Models\Transaksi\Kelas;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $stats = [
        'mahasiswa'   => Mahasiswa::count(),
        'dosen'       => Dosen::count(),
        'mata_kuliah' => MataKuliah::count(),
        'prodi'       => ProgramStudi::count(),
        'kelas'       => Kelas::count(),
    ];
    return view('landing', compact('stats'));
})->name('landing');
Route::get('/halaman-satu', fn() => view('halaman-satu'))->name('halaman-satu');
Route::get('/halaman-2',    fn() => view('halaman-2'))->name('halaman-2');
Route::get('/pasar',        fn() => view('pasar.utama'))->name('pasar');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| MAHASISWA ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('kelas/saya',                                 [KrsController::class, 'indexMahasiswaKelas'])->name('kelas.saya');
    Route::get('krs/saya',                                   [KrsController::class, 'indexMahasiswa'])->name('krs.mahasiswa');
    Route::get('krs/saya/create',                            [KrsController::class, 'createMahasiswa'])->name('krs.mahasiswa.create');
    Route::get('krs/saya/{krs}',                             [KrsController::class, 'show'])->name('krs.show.mahasiswa');
    Route::get('tugas/saya',                                 [TugasController::class, 'indexMahasiswa'])->name('tugas.mahasiswa');
    Route::get('pengumpulan-tugas/saya',                     [PengumpulanTugasController::class, 'indexMahasiswa'])->name('pengumpulan-tugas.mahasiswa');
    Route::get('pengumpulan-tugas/saya/create',              [PengumpulanTugasController::class, 'create'])->name('pengumpulan-tugas.create.mahasiswa');
    Route::post('pengumpulan-tugas/saya',                    [PengumpulanTugasController::class, 'store'])->name('pengumpulan-tugas.store.mahasiswa');
    Route::get('pengumpulan-tugas/saya/{pengumpulan_tugas}/download', [PengumpulanTugasController::class, 'download'])->whereNumber('pengumpulan_tugas')->name('pengumpulan-tugas.download.mahasiswa');
    Route::get('pengumpulan-tugas/saya/{pengumpulan_tugas}', [PengumpulanTugasController::class, 'showMahasiswa'])->name('pengumpulan-tugas.show.mahasiswa');
    Route::get('kehadiran/saya',                             [KehadiranController::class, 'indexMahasiswa'])->name('kehadiran.mahasiswa');
    Route::get('nilai/saya',                                 [NilaiController::class, 'indexMahasiswa'])->name('nilai.mahasiswa');
});

Route::middleware(['auth'])->group(function () {
    Route::get('krs/create',  [KrsController::class, 'create'])->name('krs.create');
    Route::post('krs',        [KrsController::class, 'store'])->name('krs.store');
});

/*
|--------------------------------------------------------------------------
| SEMUA ROLE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,operator,dosen,mahasiswa'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('tugas/{tugas}', [TugasController::class, 'show'])->whereNumber('tugas')->name('tugas.show');
    Route::get('pengumpulan-tugas', [PengumpulanTugasController::class, 'index'])->name('pengumpulan-tugas.index');
    Route::get('pengumpulan-tugas/{pengumpulan_tugas}/download', [PengumpulanTugasController::class, 'download'])->name('pengumpulan-tugas.download');
    Route::get('pengumpulan-tugas/{pengumpulan_tugas}', [PengumpulanTugasController::class, 'show'])->whereNumber('pengumpulan_tugas')->name('pengumpulan-tugas.show');

    // Mata Kuliah — semua role termasuk mahasiswa boleh lihat daftar & detail.
    // Sengaja dipisah dari resource mata-kuliah di bawah, yang hanya
    // menyediakan create/edit/delete untuk admin & operator.
    //
    // PENTING: whereNumber('mata_kuliah') WAJIB ada di sini. Tanpa constraint
    // ini, route mata-kuliah/{mata_kuliah} akan menangkap duluan request ke
    // mata-kuliah/create (milik resource di grup ADMIN & OPERATOR di bawah),
    // karena Laravel mencocokkan route berdasarkan urutan pendaftaran di
    // seluruh file, bukan per grup. Akibatnya "create" dianggap sebagai id,
    // masuk ke method show(), data tidak ketemu, dan admin melihat 404.
    Route::get('mata-kuliah',               [MataKuliahController::class, 'index'])->name('mata-kuliah.index');
    Route::get('mata-kuliah/{mata_kuliah}', [MataKuliahController::class, 'show'])->whereNumber('mata_kuliah')->name('mata-kuliah.show');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY — kelola pengguna
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users',                 [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',          [UserController::class, 'create'])->name('users.create');
    Route::post('/users',                [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}',          [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit',     [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',          [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::delete('/users/{user}',       [UserController::class, 'destroy'])->name('users.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN & OPERATOR — kelola data master akademik
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    // ── Dashboard Settings ─────────────────────────────────────────────────
    Route::get('/dashboard/settings', [DashboardSettingController::class, 'index'])->name('dashboard.settings');
    Route::put('/dashboard/settings', [DashboardSettingController::class, 'update'])->name('dashboard.settings.update');

    // ── Mahasiswa CRUD ────────────────────────────────────────────────────
    Route::get('/Create-Mahasiswa',        [MahasiswaController::class, 'create'])->name('Create-Mahasiswa');
    Route::post('/Simpan-Mahasiswa',       [MahasiswaController::class, 'store'])->name('store-Mahasiswa');
    Route::get('/edit-mahasiswa/{id}',     [MahasiswaController::class, 'edit'])->name('edit-mahasiswa');
    Route::put('/update-mahasiswa/{id}',   [MahasiswaController::class, 'update'])->name('update-mahasiswa');
    Route::delete('/hapus-mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('hapus-mahasiswa');

    // ── Dosen CRUD ────────────────────────────────────────────────────────
    Route::get('dosen/create',                  [DosenController::class, 'create'])->name('dosen.create');
    Route::post('dosen',                        [DosenController::class, 'store'])->name('dosen.store');
    Route::get('dosen/{dosen}/edit',            [DosenController::class, 'edit'])->name('dosen.edit');
    Route::put('dosen/{dosen}',                 [DosenController::class, 'update'])->name('dosen.update');
    Route::delete('dosen/{dosen}',              [DosenController::class, 'destroy'])->name('dosen.destroy');
    Route::patch('dosen/{dosen}/toggle-status', [DosenController::class, 'toggleStatus'])->name('dosen.toggle-status');

    // ── Mata Kuliah, Kelas, Ruang, Program Studi ──────────────────────────
    // NOTE: index & show untuk mata-kuliah sudah dipindah ke grup
    // "SEMUA ROLE" di atas supaya mahasiswa juga bisa lihat, jadi di sini
    // di-except juga 'index' dan 'show' (sebelumnya sudah begitu).
    Route::resource('mata-kuliah',   MataKuliahController::class)
        ->except(['index', 'show'])->parameters(['mata-kuliah'   => 'mata_kuliah']);
    Route::get('mata-kuliah/{mata_kuliah}/prasyarat/edit',   [MataKuliahController::class, 'editPrasyarat'])->name('mata-kuliah.prasyarat.edit');
    Route::put('mata-kuliah/{mata_kuliah}/prasyarat',        [MataKuliahController::class, 'updatePrasyarat'])->name('mata-kuliah.prasyarat.update');
    Route::resource('kelas',         KelasController::class)
        ->except(['index', 'show'])->parameters(['kelas'         => 'kelas']);
    Route::resource('ruang',         RuangController::class)
        ->except(['index', 'show'])->parameters(['ruang'         => 'ruang']);
    Route::resource('program-studi', ProgramStudiController::class)
        ->except(['index', 'show'])->parameters(['program-studi' => 'program_studi']);

    // ── KRS — edit & hapus ────────────────────────────────────────────────
    Route::get('krs/{krs}/edit', [KrsController::class, 'edit'])->name('krs.edit');
    Route::put('krs/{krs}',      [KrsController::class, 'update'])->name('krs.update');
    Route::delete('krs/{krs}',   [KrsController::class, 'destroy'])->name('krs.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN, OPERATOR & DOSEN — lihat data perkuliahan + validasi KRS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,operator,dosen'])->group(function () {
    // ── KRS lihat & validasi ──────────────────────────────────────────────
    Route::get('krs',       [KrsController::class, 'index'])->name('krs.index');
    Route::get('krs/{krs}', [KrsController::class, 'show'])->name('krs.show');
    Route::patch('krs/{krs}/validate', [KrsController::class, 'validateKrs'])->name('krs.validate');

    // ── Kehadiran lihat & rekap ───────────────────────────────────────────
    Route::get('kehadiran',               [KehadiranController::class, 'index'])->name('kehadiran.index');
    Route::get('kehadiran/detail',        [KehadiranController::class, 'show'])->name('kehadiran.show');
    Route::get('kehadiran/{kelas}/rekap', [KehadiranController::class, 'rekap'])->name('kehadiran.rekap');

    // ── Tugas lihat ───────────────────────────────────────────────────────
    Route::get('tugas', [TugasController::class, 'index'])->name('tugas.index');

    // ── Pengumpulan Tugas lihat ───────────────────────────────────────────
    Route::get('pengumpulan-tugas/{pengumpulan_tugas}/edit', [PengumpulanTugasController::class, 'edit'])->name('pengumpulan-tugas.edit');

    // ── Nilai lihat ───────────────────────────────────────────────────────
    Route::get('nilai',         [NilaiController::class, 'index'])->name('nilai.index');
    Route::get('nilai/{nilai}', [NilaiController::class, 'show'])->name('nilai.show');
});

/*
|--------------------------------------------------------------------------
| ADMIN & DOSEN — input akademik (kehadiran, tugas, nilai)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,dosen'])->group(function () {
    // ── Kehadiran input ───────────────────────────────────────────────────
    Route::get('kehadiran/absen',  [KehadiranController::class, 'create'])->name('kehadiran.create');
    Route::post('kehadiran/absen', [KehadiranController::class, 'store'])->name('kehadiran.store');
    Route::delete('kehadiran',     [KehadiranController::class, 'destroy'])->name('kehadiran.destroy');

    // ── Tugas CRUD ────────────────────────────────────────────────────────
    Route::get('tugas/create',       [TugasController::class, 'create'])->name('tugas.create');
    Route::post('tugas',             [TugasController::class, 'store'])->name('tugas.store');
    Route::get('tugas/{tugas}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
    Route::put('tugas/{tugas}',      [TugasController::class, 'update'])->name('tugas.update');
    Route::delete('tugas/{tugas}',   [TugasController::class, 'destroy'])->name('tugas.destroy');

    // ── Pengumpulan Tugas — input nilai ───────────────────────────────────
    Route::get('pengumpulan-tugas/create',                     [PengumpulanTugasController::class, 'create'])->name('pengumpulan-tugas.create');
    Route::post('pengumpulan-tugas',                           [PengumpulanTugasController::class, 'store'])->name('pengumpulan-tugas.store');
    Route::post('pengumpulan-tugas/{pengumpulan_tugas}/nilai', [PengumpulanTugasController::class, 'inputNilai'])->name('pengumpulan-tugas.input-nilai');
    Route::put('pengumpulan-tugas/{pengumpulan_tugas}',        [PengumpulanTugasController::class, 'update'])->name('pengumpulan-tugas.update');
    Route::delete('pengumpulan-tugas/{pengumpulan_tugas}',     [PengumpulanTugasController::class, 'destroy'])->name('pengumpulan-tugas.destroy');

    // ── Nilai CRUD ────────────────────────────────────────────────────────
    Route::get('nilai/create',       [NilaiController::class, 'create'])->name('nilai.create');
    Route::post('nilai',             [NilaiController::class, 'store'])->name('nilai.store');
    Route::get('nilai/{nilai}/edit', [NilaiController::class, 'edit'])->name('nilai.edit');
    Route::put('nilai/{nilai}',      [NilaiController::class, 'update'])->name('nilai.update');
    Route::delete('nilai/{nilai}',   [NilaiController::class, 'destroy'])->name('nilai.destroy');

    // ── Kelayakan Semester Depan ──────────────────────────────────────────
    Route::get('kelayakan',                          [KelayakanController::class, 'index'])->name('kelayakan.index');
    Route::post('kelayakan/{mahasiswa}/keputusan',   [KelayakanController::class, 'keputusan'])->name('kelayakan.keputusan');

    // ── Manajemen Belajar (Fuzzy) ────────────────────────────────────────
    Route::get('manajemen-belajar',                       [ManajemenBelajarController::class, 'index'])->name('manajemen-belajar.index');
    Route::get('manajemen-belajar/create',                [ManajemenBelajarController::class, 'create'])->name('manajemen-belajar.create');
    Route::post('manajemen-belajar',                      [ManajemenBelajarController::class, 'store'])->name('manajemen-belajar.store');
    Route::post('manajemen-belajar/hitung-ulang',         [ManajemenBelajarController::class, 'hitungUlang'])->name('manajemen-belajar.hitung-ulang');
    Route::get('manajemen-belajar/fetch-data',            [ManajemenBelajarController::class, 'fetchData'])->name('manajemen-belajar.fetch-data');
    Route::get('manajemen-belajar/{fuzzyManajemenBelajar}', [ManajemenBelajarController::class, 'show'])->name('manajemen-belajar.show');
    Route::get('manajemen-belajar/{fuzzyManajemenBelajar}/edit', [ManajemenBelajarController::class, 'edit'])->name('manajemen-belajar.edit');
    Route::put('manajemen-belajar/{fuzzyManajemenBelajar}', [ManajemenBelajarController::class, 'update'])->name('manajemen-belajar.update');
    Route::delete('manajemen-belajar/{fuzzyManajemenBelajar}', [ManajemenBelajarController::class, 'destroy'])->name('manajemen-belajar.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN, OPERATOR & DOSEN — lihat data master
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,operator,dosen'])->group(function () {
    Route::get('/data-mahasiswa',      [MahasiswaController::class, 'index'])->name('data-mahasiswa');
    Route::get('/data-mahasiswa/{id}', [MahasiswaController::class, 'show'])->name('show-mahasiswa');

    Route::get('dosen',         [DosenController::class, 'index'])->name('dosen.index');
    Route::get('dosen/{dosen}', [DosenController::class, 'show'])->name('dosen.show');

    // NOTE: mata-kuliah index/show dipindah ke grup "SEMUA ROLE" di atas.

    Route::get('kelas',         [KelasController::class, 'index'])->name('kelas.index');
    Route::get('kelas/{kelas}', [KelasController::class, 'show'])->name('kelas.show');

    Route::get('ruang',         [RuangController::class, 'index'])->name('ruang.index');
    Route::get('ruang/{ruang}', [RuangController::class, 'show'])->name('ruang.show');

    Route::get('program-studi',                 [ProgramStudiController::class, 'index'])->name('program-studi.index');
    Route::get('program-studi/{program_studi}', [ProgramStudiController::class, 'show'])->name('program-studi.show');
});