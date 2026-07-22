<?php

namespace App\Http\Controllers;

use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use App\Models\Master\MataKuliah;
use App\Models\Master\ProgramStudi;
use App\Models\Master\Ruang;
use App\Models\User;
use App\Models\Transaksi\Kelas;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Kehadiran;
use App\Models\Transaksi\Tugas;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\PengumpulanTugas;
use App\Models\Transaksi\Kelayakan;
use App\Models\DashboardSetting;
use App\Services\FuzzyKelayakan;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Load dashboard settings ─────────────────────────────────────
        $settings = DashboardSetting::getAll();
        $defaultKeys = DashboardSetting::getDefaultKeys();
        foreach ($defaultKeys as $key => $label) {
            if (!isset($settings[$key])) {
                $settings[$key] = true;
            }
        }

        // ── Master Stats ──────────────────────────────────────────
        $stats = [
            'mahasiswa'       => Mahasiswa::count(),
            'mahasiswa_aktif' => Mahasiswa::where('status', 'Aktif')->count(),
            'dosen'           => Dosen::count(),
            'dosen_aktif'     => Dosen::where('status', 'Active')->count(),
            'mata_kuliah'     => MataKuliah::count(),
            'program_studi'   => ProgramStudi::count(),
            'ruang'           => Ruang::count(),
            'users'           => User::count(),
        ];

        // ── Transaksi Stats ───────────────────────────────────────
        $transaksi_stats = [
            'kelas_aktif'       => Kelas::where('status', 'Active')->count(),
            'kelas_total'       => Kelas::count(),
            'krs_aktif'         => Krs::where('status', 'Active')->count(),
            'tugas_total'       => Tugas::count(),
            'nilai_lulus'       => Nilai::where('status', 'Lulus')->count(),
            'nilai_tidak_lulus' => Nilai::where('status', 'Tidak Lulus')->count(),
        ];

        // ── Kehadiran Minggu Ini ──────────────────────────────────
        $kehadiran_stats = [
            'Hadir' => Kehadiran::where('status', 'Hadir')
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'Izin'  => Kehadiran::where('status', 'Izin')
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'Sakit' => Kehadiran::where('status', 'Sakit')
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'Alpha' => Kehadiran::where('status', 'Alpha')
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];

        // ── Mahasiswa per Prodi ───────────────────────────────────
        $mahasiswa_per_prodi = ProgramStudi::withCount('mahasiswa')
            ->orderByDesc('mahasiswa_count')
            ->take(5)
            ->get();

        // ── Status Mahasiswa ──────────────────────────────────────
        $mahasiswa_status = [
            'Aktif' => Mahasiswa::where('status', 'Aktif')->count(),
            'Cuti'  => Mahasiswa::where('status', 'Cuti')->count(),
            'Lulus' => Mahasiswa::where('status', 'Lulus')->count(),
        ];

        // ── Mahasiswa Terbaru ─────────────────────────────────────
        $mahasiswa_terbaru = Mahasiswa::with('programStudi')
            ->latest()->take(5)->get();

        // ── Kelas Aktif Terbaru ───────────────────────────────────
        $kelas_terbaru = Kelas::with(['mataKuliah', 'dosen'])
            ->where('status', 'Active')
            ->latest()->take(5)->get();

        // ── Tugas Deadline Terdekat ───────────────────────────────
        $tugas_deadline = Tugas::with('kelas.mataKuliah')
            ->where('tgl_deadline', '>=', now())
            ->orderBy('tgl_deadline')
            ->take(5)->get();

        // ── Distribusi Nilai ──────────────────────────────────────
        $distribusi_nilai = Nilai::selectRaw('grade, count(*) as total')
            ->groupBy('grade')
            ->orderByRaw("FIELD(grade, 'A', 'B+', 'B', 'C+', 'C', 'D', 'E')")
            ->get();

        // ── Stats khusus Mahasiswa (untuk card KRS/Kehadiran/Tugas/Nilai
        //    Saya di dashboard mahasiswa) ─────────────────────────────
        $kehadiran_stats_saya  = ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpha' => 0];
        $tugas_deadline_saya   = collect();
        $distribusi_nilai_saya = collect();
        $nilai_stats_saya      = ['rata_rata' => 0, 'lulus' => 0, 'tidak_lulus' => 0];

        if (strtolower(auth()->user()->role) === 'mahasiswa') {

            $mahasiswa = Mahasiswa::where('user_id', auth()->id())->first();

            if ($mahasiswa) {
                // KRS Saya: jumlah total KRS yang pernah didaftarkan oleh mahasiswa.
                // Ini berbeda dari kelas aktif; Kelas Saya hanya menghitung KRS yang sudah aktif.
                $stats['krs_saya'] = Krs::where('mahasiswa_nim', $mahasiswa->nim)
                    ->count();

                // Kehadiran Saya: jumlah kehadiran "Hadir" tercatat
                $stats['kehadiran_saya'] = Kehadiran::where('mahasiswa_nim', $mahasiswa->nim)
                    ->where('status', 'Hadir')
                    ->count();

                // Tugas Saya: tugas dari kelas yang diambil, yang belum dikumpulkan
                $kelasIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)
                    ->where('status', 'Active')
                    ->pluck('kelas_id');

                $stats['kelas_saya'] = $kelasIds->count();

                $tugasIds = Tugas::whereIn('kelas_id', $kelasIds)->pluck('id');

                $sudahKumpul = PengumpulanTugas::where('mahasiswa_nim', $mahasiswa->nim)
                    ->whereIn('tugas_id', $tugasIds)
                    ->pluck('tugas_id');

                // Tugas Saya: jumlah tugas yang sudah dikumpulkan oleh mahasiswa.
                $stats['tugas_saya'] = $sudahKumpul->count();

                // Nilai Saya: jumlah mata kuliah yang sudah keluar nilainya
                $krsIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)->pluck('id');

                $stats['nilai_saya'] = Nilai::whereIn('krs_id', $krsIds)->count();

                // ── Statistik Nilai Saya (IPK berbobot SKS, lulus, tidak lulus) ──
                $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
                    ->whereIn('krs_id', $krsIds)->get();

                $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
                $totalWeighted = 0.0;
                $totalSks = 0;
                $sksLulus = 0;
                $totalMk = 0;

                foreach ($nilaiSaya as $n) {
                    $sks = $n->krs->kelas->mataKuliah->sks ?? 0;

                    if (isset($gradeWeights[$n->grade])) {
                        $totalWeighted += $gradeWeights[$n->grade] * $sks;
                        $totalSks += $sks;
                        $totalMk++;
                    }

                    if ($n->status === 'Lulus') {
                        $sksLulus += $sks;
                    }
                }

                $nilai_stats_saya = [
                    'ipk'         => $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0,
                    'rata_rata'   => $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0,
                    'lulus'       => $nilaiSaya->where('status', 'Lulus')->count(),
                    'tidak_lulus' => $nilaiSaya->where('status', 'Tidak Lulus')->count(),
                    'total_sks'   => $totalSks,
                    'sks_lulus'   => $sksLulus,
                    'sks_pct'     => $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0,
                ];

                // ── Status kelayakan ambil semester depan ──
                // Cek keputusan dosen dulu — jika sudah ada, pakai itu
                $kelayakan = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
                    ->where('semester', $mahasiswa->semester)
                    ->first();

                if ($kelayakan && $kelayakan->keputusan) {
                    if ($kelayakan->keputusan === 'Lulus') {
                        $stats['semester_depan'] = 'Lulus — Bisa ambil semester depan';
                    } elseif ($kelayakan->keputusan === 'Konsultasi') {
                        $stats['semester_depan'] = 'Konsultasi — Perlu konsultasi akademik';
                    } else {
                        $stats['semester_depan'] = 'Tidak Lulus — Tinggal semester sekarang';
                    }
                    $stats['semester_depan_dosen'] = true;
                } else {
                    // Fallback: fuzzy logic
                    $totalTidakLulus = $nilaiSaya->where('status', 'Tidak Lulus')->count();
                    $fuzzy = new FuzzyKelayakan();
                    $hasilFuzzy = $fuzzy->hitung(
                        $nilai_stats_saya['ipk'],
                        $nilai_stats_saya['sks_pct'],
                        $totalTidakLulus
                    );

                    if ($hasilFuzzy['rekomendasi'] === 'Lulus') {
                        $stats['semester_depan'] = 'Bisa ambil semester depan';
                    } elseif ($hasilFuzzy['rekomendasi'] === 'Konsultasi') {
                        $stats['semester_depan'] = 'Perlu konsultasi akademik';
                    } else {
                        $stats['semester_depan'] = 'Tidak boleh ambil semester depan';
                    }
                    $stats['semester_depan_dosen'] = false;
                }

                // ── Distribusi Nilai Saya ─────────────────────────────
                $distribusi_nilai_saya = Nilai::whereIn('krs_id', $krsIds)
                    ->selectRaw('grade, count(*) as total')
                    ->groupBy('grade')
                    ->orderByRaw("FIELD(grade, 'A', 'B+', 'B', 'C+', 'C', 'D', 'E')")
                    ->get();

                // Kehadiran Saya Minggu Ini: hanya kehadiran milik mahasiswa ini
                $kehadiran_stats_saya = [
                    'Hadir' => Kehadiran::where('mahasiswa_nim', $mahasiswa->nim)
                        ->where('status', 'Hadir')
                        ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                    'Izin'  => Kehadiran::where('mahasiswa_nim', $mahasiswa->nim)
                        ->where('status', 'Izin')
                        ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                    'Sakit' => Kehadiran::where('mahasiswa_nim', $mahasiswa->nim)
                        ->where('status', 'Sakit')
                        ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                    'Alpha' => Kehadiran::where('mahasiswa_nim', $mahasiswa->nim)
                        ->where('status', 'Alpha')
                        ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                ];

                // Deadline Tugas Saya: hanya tugas dari kelas yang diambil mahasiswa ini
                $tugas_deadline_saya = Tugas::with('kelas.mataKuliah')
                    ->whereIn('kelas_id', $kelasIds)
                    ->where('tgl_deadline', '>=', now())
                    ->orderBy('tgl_deadline')
                    ->take(5)->get();
            } else {
                $stats['krs_saya']       = 0;
                $stats['kehadiran_saya'] = 0;
                $stats['tugas_saya']     = 0;
                $stats['nilai_saya']     = 0;
            }
        }

        return view('dashboard', compact(
            'stats',
            'transaksi_stats',
            'kehadiran_stats',
            'mahasiswa_per_prodi',
            'mahasiswa_status',
            'mahasiswa_terbaru',
            'kelas_terbaru',
            'tugas_deadline',
            'distribusi_nilai',
            'kehadiran_stats_saya',
            'tugas_deadline_saya',
            'distribusi_nilai_saya',
            'nilai_stats_saya',
            'settings'
        ));
    }
}