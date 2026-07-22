<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\Master\ProgramStudiController;
use App\Http\Controllers\Api\Master\MahasiswaController;
use App\Http\Controllers\Api\Master\DosenController;
use App\Http\Controllers\Api\Master\MataKuliahController;
use App\Http\Controllers\Api\Master\RuangController;
use App\Http\Controllers\Api\Transaksi\KelasController;
use App\Http\Controllers\Api\Transaksi\KrsController;
use App\Http\Controllers\Api\Transaksi\KehadiranController;
use App\Http\Controllers\Api\Transaksi\NilaiController;
use App\Http\Controllers\Api\Transaksi\TugasController;
use App\Http\Controllers\Api\Transaksi\PengumpulanTugasController;
use App\Http\Controllers\Api\Transaksi\KelayakanController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MahasiswaSayaController;
use App\Http\Controllers\Api\GlobalSearchController;
use App\Http\Controllers\Api\JadwalController;
use App\Http\Controllers\Api\FileController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\FuzzyController;
use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\ForgotPasswordController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ── Public: Auth (rate limited) ──────────────────────────────────────────
Route::middleware('throttle:auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLink']);
    Route::post('reset-password', [ForgotPasswordController::class, 'resetPassword']);
});

// ── Swagger UI (public) ─────────────────────────────────────────────────
Route::get('docs', function () {
    return response()->file(storage_path('api-docs/api-docs.yaml'), [
        'Content-Type' => 'text/yaml',
    ]);
});

// ── Protected ────────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // ── Auth (semua role) ─────────────────────────────────────────────────
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);
    Route::post('change-password', [AuthController::class, 'changePassword']);
    Route::put('profile', [AuthController::class, 'updateProfile']);
    Route::post('refresh-token', [AuthController::class, 'refresh']);

    // ── File Upload/Download (semua role) ─────────────────────────────────
    Route::post('profile/photo', [FileController::class, 'uploadProfilePhoto']);
    Route::get('profile/photo', [FileController::class, 'getProfilePhoto']);
    Route::get('files/{path}', [FileController::class, 'downloadAny'])->where('path', '.*');
    Route::get('tugas/{id}/download', [FileController::class, 'downloadTugas']);

    // ── Notifications (semua role) ────────────────────────────────────────
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy']);
    Route::delete('notifications', [NotificationController::class, 'destroyAll']);

    // ── Dashboard (semua role) ────────────────────────────────────────────
    Route::get('dashboard', [DashboardController::class, 'index']);

    // ── Global Search (semua role) ────────────────────────────────────────
    Route::get('search', GlobalSearchController::class);

    // ── Jadwal (semua role — auto-scoped) ─────────────────────────────────
    Route::get('jadwal', [JadwalController::class, 'index']);
    Route::get('jadwal/{hari}', [JadwalController::class, 'byDay']);

    // ── Export PDF (semua role) ───────────────────────────────────────────
    Route::get('export/transkrip', [ExportController::class, 'transkrip']);
    Route::get('export/krs', [ExportController::class, 'krs']);
    Route::get('export/nilai', [ExportController::class, 'nilai']);

    // ── Fuzzy (semua role) ────────────────────────────────────────────────
    Route::post('fuzzy/hitung', [FuzzyController::class, 'hitung']);
    Route::get('fuzzy/mahasiswa/{nim}', [FuzzyController::class, 'hitungMahasiswa']);

    // ── Data Saya (mahasiswa only — auto-scoped) ─────────────────────────
    Route::middleware('role:mahasiswa')->prefix('mahasiswa-saya')->group(function () {
        Route::get('krs', [MahasiswaSayaController::class, 'krs']);
        Route::get('kelas', [MahasiswaSayaController::class, 'kelas']);
        Route::get('tugas', [MahasiswaSayaController::class, 'tugas']);
        Route::get('kehadiran', [MahasiswaSayaController::class, 'kehadiran']);
        Route::get('nilai', [MahasiswaSayaController::class, 'nilai']);
        Route::get('pengumpulan-tugas', [MahasiswaSayaController::class, 'pengumpulanTugas']);

        // KRS Create/Drop
        Route::post('krs/ambil', [MahasiswaSayaController::class, 'ambilKrs']);
        Route::post('krs/{id}/drop', [MahasiswaSayaController::class, 'dropKrs']);
        Route::get('available-kelas', [MahasiswaSayaController::class, 'availableKelas']);
    });

    // ── Admin Only — Users, Roles, Permissions, Activity Log, Stats ──────
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('users', UserController::class)->except(['show']);
        Route::get('users/{user}', [UserController::class, 'show'])->whereNumber('user');
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class);
        Route::get('activity-logs', [ActivityLogController::class, 'index']);
        Route::get('stats/prodi', [StatsController::class, 'prodi']);
        Route::get('stats/prodi/{id}', [StatsController::class, 'prodiDetail']);
    });

    // ── Admin + Operator — Data Master Akademik (cacheable) ───────────────
    Route::middleware('role:admin,operator')->group(function () {
        Route::get('mahasiswa', [MahasiswaController::class, 'index'])
            ->middleware('cache.headers:public,max_age=60');
        Route::post('mahasiswa', [MahasiswaController::class, 'store']);
        Route::put('mahasiswa/{nim}', [MahasiswaController::class, 'update']);
        Route::delete('mahasiswa/{nim}', [MahasiswaController::class, 'destroy']);

        Route::get('dosen', [DosenController::class, 'index'])
            ->middleware('cache.headers:public,max_age=60');
        Route::post('dosen', [DosenController::class, 'store']);
        Route::get('dosen/{dosen}', [DosenController::class, 'show']);
        Route::put('dosen/{dosen}', [DosenController::class, 'update']);
        Route::delete('dosen/{dosen}', [DosenController::class, 'destroy']);

        Route::get('mata-kuliah', [MataKuliahController::class, 'index'])
            ->middleware('cache.headers:public,max_age=60');
        Route::post('mata-kuliah', [MataKuliahController::class, 'store']);
        Route::get('mata-kuliah/{mata_kuliah}', [MataKuliahController::class, 'show']);
        Route::put('mata-kuliah/{mata_kuliah}', [MataKuliahController::class, 'update']);
        Route::delete('mata-kuliah/{mata_kuliah}', [MataKuliahController::class, 'destroy']);

        Route::get('ruang', [RuangController::class, 'index'])
            ->middleware('cache.headers:public,max_age=60');
        Route::post('ruang', [RuangController::class, 'store']);
        Route::get('ruang/{ruang}', [RuangController::class, 'show']);
        Route::put('ruang/{ruang}', [RuangController::class, 'update']);
        Route::delete('ruang/{ruang}', [RuangController::class, 'destroy']);

        Route::get('program-studi', [ProgramStudiController::class, 'index'])
            ->middleware('cache.headers:public,max_age=120');
        Route::post('program-studi', [ProgramStudiController::class, 'store']);
        Route::get('program-studi/{program_studi}', [ProgramStudiController::class, 'show']);
        Route::put('program-studi/{program_studi}', [ProgramStudiController::class, 'update']);
        Route::delete('program-studi/{program_studi}', [ProgramStudiController::class, 'destroy']);

        Route::apiResource('kelas', KelasController::class);
        Route::get('kelas/{kelas}/detail', [KelasController::class, 'detail']);
    });

    // ── Admin + Operator + Dosen — Lihat Data Akademik + Stats + KRS ─────
    Route::middleware('role:admin,operator,dosen')->group(function () {
        Route::apiResource('krs', KrsController::class)->only(['index', 'show']);
        Route::get('stats/rekap-kelas/{kelasId}', [StatsController::class, 'rekapKelas']);
    });

    // ── Admin + Dosen — Input Akademik + KRS Workflow + Bulk ─────────────
    Route::middleware('role:admin,dosen')->group(function () {
        Route::apiResource('kehadiran', KehadiranController::class);
        Route::post('kehadiran/bulk', [KehadiranController::class, 'bulkStore']);
        Route::get('kehadiran/rekap/{kelasId}', [KehadiranController::class, 'rekap']);
        Route::apiResource('tugas', TugasController::class);
        Route::apiResource('nilai', NilaiController::class);
        Route::post('nilai/bulk', [NilaiController::class, 'bulkStore']);
        Route::apiResource('pengumpulan-tugas', PengumpulanTugasController::class)->parameters([
            'pengumpulan-tugas' => 'pengumpulan_tugas',
        ]);

        // Kelayakan
        Route::get('kelayakan', [KelayakanController::class, 'index']);
        Route::post('kelayakan/{mahasiswa}/keputusan', [KelayakanController::class, 'keputusan']);

        // KRS Workflow
        Route::post('krs/{id}/approve', [KrsController::class, 'approve']);
        Route::post('krs/{id}/reject', [KrsController::class, 'reject']);
    });

    // ── Read-Only untuk semua role (lihat data) ───────────────────────────
    Route::middleware('role:admin,operator,dosen,mahasiswa')->group(function () {
        Route::get('mahasiswa/{nim}', [MahasiswaController::class, 'show']);
    });
});
