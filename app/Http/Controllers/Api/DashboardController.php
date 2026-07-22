<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
use App\Services\FuzzyKelayakan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $role = strtolower(trim($request->user()->role ?? ''));

        return match ($role) {
            'mahasiswa' => $this->mahasiswaDashboard($request),
            'dosen'     => $this->dosenDashboard($request),
            default     => $this->adminDashboard(),
        };
    }

    private function adminDashboard(): JsonResponse
    {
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

        $transaksi_stats = [
            'kelas_aktif'       => Kelas::where('status', 'Active')->count(),
            'kelas_total'       => Kelas::count(),
            'krs_aktif'         => Krs::where('status', 'Active')->count(),
            'tugas_total'       => Tugas::count(),
            'nilai_lulus'       => Nilai::where('status', 'Lulus')->count(),
            'nilai_tidak_lulus' => Nilai::where('status', 'Tidak Lulus')->count(),
        ];

        $kehadiran_minggu_ini = [
            'Hadir' => Kehadiran::where('status', 'Hadir')
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'Izin'  => Kehadiran::where('status', 'Izin')
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'Sakit' => Kehadiran::where('status', 'Sakit')
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'Alpha' => Kehadiran::where('status', 'Alpha')
                ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];

        $mahasiswa_per_prodi = ProgramStudi::withCount('mahasiswa')
            ->orderByDesc('mahasiswa_count')
            ->take(5)
            ->get();

        $mahasiswa_status = [
            'Aktif' => Mahasiswa::where('status', 'Aktif')->count(),
            'Cuti'  => Mahasiswa::where('status', 'Cuti')->count(),
            'Lulus' => Mahasiswa::where('status', 'Lulus')->count(),
        ];

        $mahasiswa_terbaru = Mahasiswa::with('programStudi')
            ->latest()->take(5)->get();

        $kelas_terbaru = Kelas::with(['mataKuliah', 'dosen'])
            ->where('status', 'Active')
            ->latest()->take(5)->get();

        $tugas_deadline = Tugas::with('kelas.mataKuliah')
            ->where('tgl_deadline', '>=', now())
            ->orderBy('tgl_deadline')
            ->take(5)->get();

        $distribusi_nilai = Nilai::selectRaw('grade, count(*) as total')
            ->groupBy('grade')
            ->orderByRaw("FIELD(grade, 'A', 'B+', 'B', 'C+', 'C', 'D', 'E')")
            ->get();

        return response()->json([
            'stats'              => $stats,
            'transaksi_stats'    => $transaksi_stats,
            'kehadiran_minggu'   => $kehadiran_minggu_ini,
            'mahasiswa_per_prodi'=> $mahasiswa_per_prodi,
            'mahasiswa_status'   => $mahasiswa_status,
            'mahasiswa_terbaru'  => $mahasiswa_terbaru,
            'kelas_terbaru'      => $kelas_terbaru,
            'tugas_deadline'     => $tugas_deadline,
            'distribusi_nilai'   => $distribusi_nilai,
        ]);
    }

    private function mahasiswaDashboard(Request $request): JsonResponse
    {
        $mahasiswa = Mahasiswa::where('user_id', $request->user()->id)->firstOrFail();

        $kelasIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('status', 'Active')
            ->pluck('kelas_id');

        $krsIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)->pluck('id');

        $stats = [
            'krs_saya'       => Krs::where('mahasiswa_nim', $mahasiswa->nim)->count(),
            'kelas_saya'     => $kelasIds->count(),
            'kehadiran_saya' => Kehadiran::where('mahasiswa_nim', $mahasiswa->nim)
                ->where('status', 'Hadir')->count(),
            'tugas_saya'     => PengumpulanTugas::where('mahasiswa_nim', $mahasiswa->nim)->count(),
            'nilai_saya'     => Nilai::whereIn('krs_id', $krsIds)->count(),
        ];

        // IPK calculation
        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0.0;
        $totalSks = 0;
        $sksLulus = 0;

        $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
            ->whereIn('krs_id', $krsIds)->get();

        foreach ($nilaiSaya as $n) {
            $sks = $n->krs->kelas->mataKuliah->sks ?? 0;
            if (isset($gradeWeights[$n->grade])) {
                $totalWeighted += $gradeWeights[$n->grade] * $sks;
                $totalSks += $sks;
            }
            if ($n->status === 'Lulus') {
                $sksLulus += $sks;
            }
        }

        $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
        $sksPct = $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0;
        $totalTidakLulus = $nilaiSaya->where('status', 'Tidak Lulus')->count();

        $stats['ipk'] = $ipk;
        $stats['total_sks'] = $totalSks;
        $stats['sks_lulus'] = $sksLulus;
        $stats['sks_pct'] = $sksPct;

        // Kelayakan
        $kelayakan = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('semester', $mahasiswa->semester)
            ->first();

        if ($kelayakan && $kelayakan->keputusan) {
            $stats['semester_depan'] = match ($kelayakan->keputusan) {
                'Lulus' => 'Lulus — Bisa ambil semester depan',
                'Konsultasi' => 'Konsultasi — Perlu konsultasi akademik',
                default => 'Tidak Lulus — Tinggal semester sekarang',
            };
            $stats['semester_depan_source'] = 'dosen';
        } else {
            $fuzzy = new FuzzyKelayakan();
            $hasilFuzzy = $fuzzy->hitung($ipk, $sksPct, $totalTidakLulus);
            $stats['semester_depan'] = match ($hasilFuzzy['rekomendasi']) {
                'Lulus' => 'Bisa ambil semester depan',
                'Konsultasi' => 'Perlu konsultasi akademik',
                default => 'Tidak boleh ambil semester depan',
            };
            $stats['semester_depan_source'] = 'fuzzy';
        }

        // Kehadiran total
        $nim = $mahasiswa->nim;
        $stats['kehadiran_total'] = [
            'Hadir' => Kehadiran::where('mahasiswa_nim', $nim)->where('status', 'Hadir')->count(),
            'Izin'  => Kehadiran::where('mahasiswa_nim', $nim)->where('status', 'Izin')->count(),
            'Sakit' => Kehadiran::where('mahasiswa_nim', $nim)->where('status', 'Sakit')->count(),
            'Alpha' => Kehadiran::where('mahasiswa_nim', $nim)->where('status', 'Alpha')->count(),
        ];

        // Deadline tugas
        $tugas_deadline = Tugas::with('kelas.mataKuliah')
            ->whereIn('kelas_id', $kelasIds)
            ->where('tgl_deadline', '>=', now())
            ->orderBy('tgl_deadline')
            ->take(5)->get();

        // Distribusi nilai
        $distribusi_nilai = Nilai::whereIn('krs_id', $krsIds)
            ->selectRaw('grade, count(*) as total')
            ->groupBy('grade')
            ->orderByRaw("FIELD(grade, 'A', 'B+', 'B', 'C+', 'C', 'D', 'E')")
            ->get();

        return response()->json([
            'mahasiswa'          => $mahasiswa,
            'stats'              => $stats,
            'tugas_deadline'     => $tugas_deadline,
            'distribusi_nilai'   => $distribusi_nilai,
        ]);
    }

    private function dosenDashboard(Request $request): JsonResponse
    {
        $dosen = Dosen::where('user_id', $request->user()->id)->firstOrFail();

        $kelasIds = Kelas::where('dosen_id', $dosen->id)
            ->where('status', 'Active')
            ->pluck('id');

        $krsIds = Krs::whereIn('kelas_id', $kelasIds)->pluck('id');

        $stats = [
            'kelas_aktif'         => $kelasIds->count(),
            'total_mahasiswa'     => Krs::whereIn('kelas_id', $kelasIds)->where('status', 'Active')->count(),
            'mata_kuliah_diampu'  => $dosen->mataKuliahs()->count(),
            'total_tugas'         => Tugas::whereIn('kelas_id', $kelasIds)->count(),
        ];

        // Rata-rata nilai
        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $nilaiList = Nilai::whereIn('krs_id', $krsIds)->get();
        $totalWeighted = 0;
        $totalSks = 0;
        foreach ($nilaiList as $n) {
            $sks = $n->krs->kelas->mataKuliah->sks ?? 0;
            if (isset($gradeWeights[$n->grade])) {
                $totalWeighted += $gradeWeights[$n->grade] * $sks;
                $totalSks += $sks;
            }
        }
        $stats['rata_rata_ip'] = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
        $stats['nilai_input'] = $nilaiList->count();

        // Kehadiran minggu ini per kelas
        $kehadiran = Kehadiran::whereIn('kelas_id', $kelasIds)
            ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])
            ->selectRaw('kelas_id, status, count(*) as total')
            ->groupBy('kelas_id', 'status')
            ->get()
            ->groupBy('kelas_id');

        // Kelas list dengan jumlah mahasiswa
        $kelasList = Kelas::with(['mataKuliah', 'ruangan'])
            ->whereIn('id', $kelasIds)
            ->get()
            ->map(function ($k) use ($krsIds) {
                $krsCount = Krs::where('kelas_id', $k->id)->where('status', 'Active')->count();
                return [
                    'id'               => $k->id,
                    'kode_kelas'       => $k->kode_kelas,
                    'mata_kuliah'      => $k->mataKuliah->nama_mk,
                    'hari'             => $k->hari,
                    'jam_mulai'        => $k->jam_mulai,
                    'jam_selesai'      => $k->jam_selesai,
                    'ruang'            => $k->ruangan->nama_ruangan ?? '-',
                    'jumlah_mahasiswa' => $krsCount,
                    'kapasitas'        => $k->kapasitas,
                ];
            });

        // Tugas upcoming
        $tugasUpcoming = Tugas::with('kelas.mataKuliah')
            ->whereIn('kelas_id', $kelasIds)
            ->where('tgl_deadline', '>=', now())
            ->orderBy('tgl_deadline')
            ->take(5)
            ->get();

        // Distribusi nilai
        $distribusi = $nilaiList
            ->select('grade')
            ->countBy()
            ->toArray();

        return response()->json([
            'dosen'               => $dosen,
            'stats'               => $stats,
            'kelas_list'          => $kelasList,
            'kehadiran_minggu'    => $kehadiran,
            'tugas_upcoming'      => $tugasUpcoming,
            'distribusi_nilai'    => $distribusi,
        ]);
    }
}
