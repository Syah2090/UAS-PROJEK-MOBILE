<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Transaksi\KrsResource;
use App\Http\Resources\Transaksi\KelasResource;
use App\Http\Resources\Transaksi\TugasResource;
use App\Http\Resources\Transaksi\KehadiranResource;
use App\Http\Resources\Transaksi\NilaiResource;
use App\Http\Resources\Transaksi\PengumpulanTugasResource;
use App\Models\Master\Mahasiswa;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Tugas;
use App\Models\Transaksi\Kehadiran;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\PengumpulanTugas;
use App\Models\Transaksi\Kelayakan;
use App\Services\FuzzyKelayakan;
use App\Services\NotificationService;
use App\Models\Transaksi\Kelas;
use App\Models\Master\MataKuliah;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MahasiswaSayaController extends Controller
{
    private function getMahasiswa(Request $request): Mahasiswa
    {
        return Mahasiswa::where('user_id', $request->user()->id)->firstOrFail();
    }

    // ── KRS Saya ──────────────────────────────────────────────────────────

    public function krs(Request $request): JsonResponse
    {
        $mahasiswa = $this->getMahasiswa($request);
        $semesterDipilih = (int) $request->input('semester', $mahasiswa->semester);

        $krs = Krs::with(['kelas.mataKuliah', 'kelas.dosen', 'kelas.ruangan'])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->whereHas('kelas.mataKuliah', fn($q) => $q->where('semester', $semesterDipilih))
            ->latest()
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        $allKrs = Krs::where('mahasiswa_nim', $mahasiswa->nim)
            ->whereHas('kelas.mataKuliah', fn($q) => $q->where('semester', $semesterDipilih))
            ->get();

        $stats = [
            'total'    => $allKrs->count(),
            'active'   => $allKrs->where('status', 'Active')->count(),
            'inactive' => $allKrs->where('status', 'Inactive')->count(),
        ];

        // IPK
        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0.0;
        $totalSks = 0;
        $sksLulus = 0;

        $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
            ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $mahasiswa->nim))
            ->get()
            ->filter(fn($n) => ($n->krs->kelas->mataKuliah->semester ?? 0) <= $semesterDipilih);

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

        $fuzzy = new FuzzyKelayakan();
        $hasilFuzzy = $fuzzy->hitung($ipk, $sksPct, $totalTidakLulus);

        $kelayakan = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('semester', $semesterDipilih)
            ->first();

        return response()->json([
            'krs' => [
                'data' => KrsResource::collection($krs->items()),
                'meta' => [
                    'current_page' => $krs->currentPage(),
                    'last_page'    => $krs->lastPage(),
                    'per_page'     => $krs->perPage(),
                    'total'        => $krs->total(),
                ],
                'links' => [
                    'first' => $krs->url(1),
                    'last'  => $krs->url($krs->lastPage()),
                    'prev'  => $krs->previousPageUrl(),
                    'next'  => $krs->nextPageUrl(),
                ],
            ],
            'stats'            => $stats,
            'ipk'              => $ipk,
            'sks_pct'          => $sksPct,
            'total_sks'        => $totalSks,
            'sks_lulus'        => $sksLulus,
            'fuzzy_rekomendasi'=> $hasilFuzzy['rekomendasi'],
            'fuzzy_score'      => $hasilFuzzy['score'],
            'kelayakan'        => $kelayakan,
            'semester_dipilih'  => $semesterDipilih,
            'semester_aktif'   => $mahasiswa->semester,
        ]);
    }

    // ── Kelas Saya (Active Only) ──────────────────────────────────────────

    public function kelas(Request $request): JsonResponse
    {
        $mahasiswa = $this->getMahasiswa($request);
        $semesterDipilih = (int) $request->input('semester', $mahasiswa->semester);

        $krs = Krs::with(['kelas.mataKuliah', 'kelas.dosen', 'kelas.ruangan'])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->where('status', 'Active')
            ->whereHas('kelas.mataKuliah', fn($q) => $q->where('semester', $semesterDipilih))
            ->latest()
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        return response()->json([
            'kelas' => [
                'data' => KrsResource::collection($krs->items()),
                'meta' => [
                    'current_page' => $krs->currentPage(),
                    'last_page'    => $krs->lastPage(),
                    'per_page'     => $krs->perPage(),
                    'total'        => $krs->total(),
                ],
                'links' => [
                    'first' => $krs->url(1),
                    'last'  => $krs->url($krs->lastPage()),
                    'prev'  => $krs->previousPageUrl(),
                    'next'  => $krs->nextPageUrl(),
                ],
            ],
            'stats'            => ['total' => $krs->total()],
            'semester_dipilih'  => $semesterDipilih,
            'semester_aktif'   => $mahasiswa->semester,
        ]);
    }

    // ── Tugas Saya ────────────────────────────────────────────────────────

    public function tugas(Request $request): JsonResponse
    {
        $mahasiswa = $this->getMahasiswa($request);

        $kelasIds = $mahasiswa->krs()
            ->where('status', 'Active')
            ->pluck('kelas_id');

        $tugas = Tugas::with(['kelas.mataKuliah', 'kelas.dosen'])
            ->whereIn('kelas_id', $kelasIds)
            ->orderByDesc('tgl_deadline')
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        $allTugas = Tugas::whereIn('kelas_id', $kelasIds)->get();

        $stats = [
            'total'   => $allTugas->count(),
            'aktif'   => $allTugas->filter(fn($t) => now()->lt($t->tgl_deadline))->count(),
            'selesai' => $allTugas->filter(fn($t) => now()->gte($t->tgl_deadline))->count(),
        ];

        return response()->json([
            'tugas' => [
                'data' => TugasResource::collection($tugas->items()),
                'meta' => [
                    'current_page' => $tugas->currentPage(),
                    'last_page'    => $tugas->lastPage(),
                    'per_page'     => $tugas->perPage(),
                    'total'        => $tugas->total(),
                ],
                'links' => [
                    'first' => $tugas->url(1),
                    'last'  => $tugas->url($tugas->lastPage()),
                    'prev'  => $tugas->previousPageUrl(),
                    'next'  => $tugas->nextPageUrl(),
                ],
            ],
            'stats' => $stats,
        ]);
    }

    // ── Kehadiran Saya ────────────────────────────────────────────────────

    public function kehadiran(Request $request): JsonResponse
    {
        $mahasiswa = $this->getMahasiswa($request);

        $kehadiran = Kehadiran::with(['kelas.mataKuliah', 'kelas.dosen'])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->orderBy('tanggal', 'desc')
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        $allKehadiran = Kehadiran::where('mahasiswa_nim', $mahasiswa->nim)->get();

        $rekap = [
            'hadir' => $allKehadiran->where('status', 'Hadir')->count(),
            'izin'  => $allKehadiran->where('status', 'Izin')->count(),
            'sakit' => $allKehadiran->where('status', 'Sakit')->count(),
            'alpha' => $allKehadiran->where('status', 'Alpha')->count(),
            'total' => $allKehadiran->count(),
        ];

        return response()->json([
            'kehadiran' => [
                'data' => KehadiranResource::collection($kehadiran->items()),
                'meta' => [
                    'current_page' => $kehadiran->currentPage(),
                    'last_page'    => $kehadiran->lastPage(),
                    'per_page'     => $kehadiran->perPage(),
                    'total'        => $kehadiran->total(),
                ],
                'links' => [
                    'first' => $kehadiran->url(1),
                    'last'  => $kehadiran->url($kehadiran->lastPage()),
                    'prev'  => $kehadiran->previousPageUrl(),
                    'next'  => $kehadiran->nextPageUrl(),
                ],
            ],
            'rekap' => $rekap,
        ]);
    }

    // ── Nilai Saya ────────────────────────────────────────────────────────

    public function nilai(Request $request): JsonResponse
    {
        $mahasiswa = $this->getMahasiswa($request);

        $nilai = Nilai::with(['krs.kelas.mataKuliah', 'krs.kelas.dosen'])
            ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $mahasiswa->nim))
            ->latest()
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        $allNilai = Nilai::with('krs.kelas.mataKuliah')
            ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $mahasiswa->nim))
            ->get();

        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0.0;
        $totalSks = 0;
        $sksLulus = 0;

        foreach ($allNilai as $item) {
            $sks = $item->krs->kelas->mataKuliah->sks ?? 0;
            $weight = $gradeWeights[$item->grade] ?? 0.0;

            $totalSks += $sks;
            $totalWeighted += $weight * $sks;

            if ($item->status === 'Lulus') {
                $sksLulus += $sks;
            }
        }

        $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
        $sksPct = $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0;

        $stats = [
            'total'       => $allNilai->count(),
            'lulus'       => $allNilai->where('status', 'Lulus')->count(),
            'tidak_lulus' => $allNilai->where('status', 'Tidak Lulus')->count(),
            'rata_rata'   => $allNilai->count() ? round($allNilai->avg('nilai_akhir'), 2) : 0,
            'ipk'         => $ipk,
            'total_sks'   => $totalSks,
            'sks_lulus'   => $sksLulus,
            'sks_pct'     => $sksPct,
        ];

        return response()->json([
            'nilai' => [
                'data' => NilaiResource::collection($nilai->items()),
                'meta' => [
                    'current_page' => $nilai->currentPage(),
                    'last_page'    => $nilai->lastPage(),
                    'per_page'     => $nilai->perPage(),
                    'total'        => $nilai->total(),
                ],
                'links' => [
                    'first' => $nilai->url(1),
                    'last'  => $nilai->url($nilai->lastPage()),
                    'prev'  => $nilai->previousPageUrl(),
                    'next'  => $nilai->nextPageUrl(),
                ],
            ],
            'stats' => $stats,
        ]);
    }

    // ── Pengumpulan Tugas Saya ────────────────────────────────────────────

    public function pengumpulanTugas(Request $request): JsonResponse
    {
        $mahasiswa = $this->getMahasiswa($request);

        $pengumpulan = PengumpulanTugas::with(['tugas.kelas.mataKuliah', 'mahasiswa.programStudi'])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->orderByDesc('tgl_kumpul')
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        $allPengumpulan = PengumpulanTugas::where('mahasiswa_nim', $mahasiswa->nim)->get();

        $stats = [
            'total'       => $allPengumpulan->count(),
            'tepat_waktu' => $allPengumpulan->where('status', 'Tepat_waktu')->count(),
            'terlambat'   => $allPengumpulan->where('status', 'Terlambat')->count(),
            'sudah_nilai' => $allPengumpulan->whereNotNull('nilai')->count(),
        ];

        return response()->json([
            'pengumpulan' => [
                'data' => PengumpulanTugasResource::collection($pengumpulan->items()),
                'meta' => [
                    'current_page' => $pengumpulan->currentPage(),
                    'last_page'    => $pengumpulan->lastPage(),
                    'per_page'     => $pengumpulan->perPage(),
                    'total'        => $pengumpulan->total(),
                ],
                'links' => [
                    'first' => $pengumpulan->url(1),
                    'last'  => $pengumpulan->url($pengumpulan->lastPage()),
                    'prev'  => $pengumpulan->previousPageUrl(),
                    'next'  => $pengumpulan->nextPageUrl(),
                ],
            ],
            'stats' => $stats,
        ]);
    }

    // ── Ambil KRS ────────────────────────────────────────────────────────

    public function ambilKrs(Request $request): JsonResponse
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $mahasiswa = $this->getMahasiswa($request);
        $kelas = Kelas::with(['mataKuliah', 'dosen'])->findOrFail($request->kelas_id);

        // Cek duplikat
        $exists = Krs::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('kelas_id', $kelas->id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Sudah mengambil kelas ini.'], 409);
        }

        // Cek kapasitas
        $currentCount = Krs::where('kelas_id', $kelas->id)->where('status', 'Active')->count();
        if ($currentCount >= $kelas->kapasitas) {
            return response()->json(['message' => 'Kelas sudah penuh.'], 409);
        }

        // Cek prasyarat
        $prasyaratIds = DB::table('mata_kuliah_prasyarat')
            ->where('mata_kuliah_id', $kelas->mata_kuliah_id)
            ->pluck('prasyarat_id');

        if ($prasyaratIds->isNotEmpty()) {
            $krsIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)->pluck('id');
            $lulusMkIds = Nilai::whereIn('krs_id', $krsIds)
                ->where('status', 'Lulus')
                ->with('krs')
                ->get()
                ->pluck('krs.kelas.mata_kuliah_id')
                ->filter()
                ->values();

            $missing = $prasyaratIds->diff($lulusMkIds);
            if ($missing->isNotEmpty()) {
                $mkNames = MataKuliah::whereIn('id', $missing)->pluck('nama_mk')->implode(', ');
                return response()->json([
                    'message' => "Belum memenuhi prasyarat: {$mkNames}",
                ], 409);
            }
        }

        $krs = Krs::create([
            'mahasiswa_nim' => $mahasiswa->nim,
            'kelas_id'      => $kelas->id,
            'tgl_daftar'    => now(),
            'status'        => 'Pending',
        ]);

        $krs->load(['kelas.mataKuliah', 'kelas.dosen']);

        return response()->json([
            'message' => "Berhasil mengambil {$kelas->mataKuliah->nama_mk}. Menunggu persetujuan dosen.",
            'krs'     => $krs,
        ]);
    }

    // ── Drop KRS ─────────────────────────────────────────────────────────

    public function dropKrs(Request $request, int $id): JsonResponse
    {
        $mahasiswa = $this->getMahasiswa($request);

        $krs = Krs::where('id', $id)
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->firstOrFail();

        $krs->load('kelas.mataKuliah');

        if ($krs->nilai) {
            return response()->json(['message' => 'Tidak bisa drop. Sudah ada nilai.'], 409);
        }

        $krs->delete();

        return response()->json([
            'message' => "Berhasil membatalkan {$krs->kelas->mataKuliah->nama_mk}.",
        ]);
    }

    // ── Available Kelas (buat ambil KRS) ──────────────────────────────────

    public function availableKelas(Request $request): JsonResponse
    {
        $mahasiswa = $this->getMahasiswa($request);

        $ambilIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)->pluck('kelas_id');

        $kelas = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])
            ->where('status', 'Active')
            ->whereNotIn('id', $ambilIds)
            ->orderBy('kode_kelas')
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        $filteredItems = collect($kelas->items())->filter(function ($k) {
            $currentCount = Krs::where('kelas_id', $k->id)->where('status', 'Active')->count();
            return $currentCount < $k->kapasitas;
        })->values()->map(fn ($k) => [
            'id'           => $k->id,
            'kode_kelas'   => $k->kode_kelas,
            'mata_kuliah'  => $k->mataKuliah->nama_mk,
            'kode_mk'      => $k->mataKuliah->kode_mk,
            'sks'          => $k->mataKuliah->sks,
            'semester'     => $k->mataKuliah->semester,
            'dosen'        => $k->dosen->nama,
            'ruang'        => $k->ruangan->nama_ruangan ?? '-',
            'hari'         => $k->hari,
            'jam'          => $k->jam_mulai . ' - ' . $k->jam_selesai,
            'kapasitas'    => $k->kapasitas,
            'terisi'       => Krs::where('kelas_id', $k->id)->where('status', 'Active')->count(),
        ]);

        return response()->json([
            'kelas' => [
                'data' => $filteredItems,
                'meta' => [
                    'current_page' => $kelas->currentPage(),
                    'last_page'    => $kelas->lastPage(),
                    'per_page'     => $kelas->perPage(),
                    'total'        => $kelas->total(),
                ],
                'links' => [
                    'first' => $kelas->url(1),
                    'last'  => $kelas->url($kelas->lastPage()),
                    'prev'  => $kelas->previousPageUrl(),
                    'next'  => $kelas->nextPageUrl(),
                ],
            ],
        ]);
    }
}
