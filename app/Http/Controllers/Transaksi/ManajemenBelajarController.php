<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use App\Models\Transaksi\Kelas;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\Kelayakan;
use App\Models\Transaksi\FuzzyManajemenBelajar;
use App\Models\Transaksi\FuzzyHasil;
use App\Services\FuzzyManajemenBelajar as FuzzyService;
use App\Models\Master\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ManajemenBelajarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $semester = $request->semester;

        $data = FuzzyManajemenBelajar::with(['mahasiswa.programStudi', 'dosen'])
            ->when($semester, fn($q) => $q->where('semester', $semester))
            ->when($search, function ($q) use ($search) {
                $q->whereHas('mahasiswa', function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%")
                       ->orWhere('nim', 'like', "%{$search}%");
                });
            })
            ->orderBy('mahasiswa_nim')
            ->paginate(15)
            ->appends($request->query());

        $semesters = MataKuliah::select('semester')->distinct()->pluck('semester')->sort()->values();

        return view('transaksi.manajemen-belajar.index', compact('data', 'search', 'semester', 'semesters'));
    }

    public function create()
    {
        $mahasiswaList = Mahasiswa::where('status', 'Aktif')
            ->orderBy('nim')
            ->get();

        $semesters = MataKuliah::select('semester')->distinct()->pluck('semester')->sort()->values();

        return view('transaksi.manajemen-belajar.create', compact('mahasiswaList', 'semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_nim'       => 'required|string|exists:mahasiswa,nim',
            'semester'            => 'required|integer',
            'keaktifan_diskusi'   => 'required|integer|min:0|max:100',
        ]);

        $nim = $request->mahasiswa_nim;
        $semester = $request->semester;
        $kehadiran   = $this->hitungKehadiran($nim, $semester);
        $nilaiTugas  = $this->hitungNilaiTugas($nim, $semester);

        $fuzzy = new FuzzyService();
        $hasil = $fuzzy->hitung($kehadiran, $nilaiTugas, $request->keaktifan_diskusi);

        $dosen = auth()->user()->dosen;

        FuzzyManajemenBelajar::updateOrCreate(
            ['mahasiswa_nim' => $nim, 'semester' => $semester],
            [
                'kehadiran'           => $kehadiran,
                'nilai_tugas'         => $nilaiTugas,
                'keaktifan_diskusi'   => $request->keaktifan_diskusi,
                'skor_evaluasi'       => $hasil['score'],
                'rekomendasi'         => $hasil['rekomendasi'],
                'dosen_id'            => $dosen?->id,
            ]
        );

        $fuzzyRecord = FuzzyManajemenBelajar::where('mahasiswa_nim', $nim)->where('semester', $semester)->first();
        FuzzyHasil::create([
            'fuzzy_manajemen_belajar_id' => $fuzzyRecord->id,
            'mahasiswa_nim'              => $nim,
            'variabel_input'             => [
                'kehadiran'         => $kehadiran,
                'nilai_tugas'       => $nilaiTugas,
                'keaktifan_diskusi' => $request->keaktifan_diskusi,
            ],
            'nilai_fuzzy'               => $hasil['fuzzifikasi'],
            'hasil_defuzzifikasi'       => $hasil['score'],
        ]);

        $label = str_replace('_', ' ', $hasil['rekomendasi']);
        return redirect()->route('manajemen-belajar.index')
            ->with('success', "Evaluasi berhasil disimpan. Rekomendasi: {$label} (Skor: {$hasil['score']})");
    }

    public function show(FuzzyManajemenBelajar $fuzzyManajemenBelajar)
    {
        $fuzzyManajemenBelajar->load(['mahasiswa.programStudi', 'dosen']);

        return view('transaksi.manajemen-belajar.show', compact('fuzzyManajemenBelajar'));
    }

    public function edit(FuzzyManajemenBelajar $fuzzyManajemenBelajar)
    {
        $fuzzyManajemenBelajar->load('mahasiswa');
        $mahasiswaList = Mahasiswa::where('status', 'Aktif')->orderBy('nim')->get();
        $semesters = MataKuliah::select('semester')->distinct()->pluck('semester')->sort()->values();

        return view('transaksi.manajemen-belajar.edit', compact('fuzzyManajemenBelajar', 'mahasiswaList', 'semesters'));
    }

    public function update(Request $request, FuzzyManajemenBelajar $fuzzyManajemenBelajar)
    {
        $request->validate([
            'keaktifan_diskusi' => 'required|integer|min:0|max:100',
        ]);

        $nim = $fuzzyManajemenBelajar->mahasiswa_nim;
        $semester = $fuzzyManajemenBelajar->semester;
        $kehadiran   = $this->hitungKehadiran($nim, $semester);
        $nilaiTugas  = $this->hitungNilaiTugas($nim, $semester);

        $fuzzy = new FuzzyService();
        $hasil = $fuzzy->hitung($kehadiran, $nilaiTugas, $request->keaktifan_diskusi);

        $fuzzyManajemenBelajar->update([
            'kehadiran'         => $kehadiran,
            'nilai_tugas'       => $nilaiTugas,
            'keaktifan_diskusi' => $request->keaktifan_diskusi,
            'skor_evaluasi'     => $hasil['score'],
            'rekomendasi'       => $hasil['rekomendasi'],
        ]);

        FuzzyHasil::create([
            'fuzzy_manajemen_belajar_id' => $fuzzyManajemenBelajar->id,
            'mahasiswa_nim'              => $nim,
            'variabel_input'             => [
                'kehadiran'         => $kehadiran,
                'nilai_tugas'       => $nilaiTugas,
                'keaktifan_diskusi' => $request->keaktifan_diskusi,
            ],
            'nilai_fuzzy'               => $hasil['fuzzifikasi'],
            'hasil_defuzzifikasi'       => $hasil['score'],
        ]);

        $label = str_replace('_', ' ', $hasil['rekomendasi']);
        return redirect()->route('manajemen-belajar.index')
            ->with('success', "Evaluasi diperbarui. Rekomendasi: {$label} (Skor: {$hasil['score']})");
    }

    public function destroy(FuzzyManajemenBelajar $fuzzyManajemenBelajar)
    {
        $nim = $fuzzyManajemenBelajar->mahasiswa_nim;
        $fuzzyManajemenBelajar->delete();

        return redirect()->route('manajemen-belajar.index')
            ->with('success', "Evaluasi untuk mahasiswa NIM {$nim} berhasil dihapus.");
    }

    public function hitungUlang()
    {
        $fuzzy = new FuzzyService();
        $semua = FuzzyManajemenBelajar::all();

        foreach ($semua as $data) {
            $nim      = $data->mahasiswa_nim;
            $semester = $data->semester;
            $kehadiran  = $this->hitungKehadiran($nim, $semester);
            $nilaiTugas = $this->hitungNilaiTugas($nim, $semester);

            $hasil = $fuzzy->hitung($kehadiran, $nilaiTugas, $data->keaktifan_diskusi);
            $data->update([
                'kehadiran'     => $kehadiran,
                'nilai_tugas'   => $nilaiTugas,
                'skor_evaluasi' => $hasil['score'],
                'rekomendasi'   => $hasil['rekomendasi'],
            ]);

            FuzzyHasil::create([
                'fuzzy_manajemen_belajar_id' => $data->id,
                'mahasiswa_nim'              => $nim,
                'variabel_input'             => [
                    'kehadiran'         => $kehadiran,
                    'nilai_tugas'       => $nilaiTugas,
                    'keaktifan_diskusi' => $data->keaktifan_diskusi,
                ],
                'nilai_fuzzy'               => $hasil['fuzzifikasi'],
                'hasil_defuzzifikasi'       => $hasil['score'],
            ]);
        }

        return redirect()->route('manajemen-belajar.index')
            ->with('success', "Semua evaluasi berhasil dihitung ulang ({$semua->count()} data).");
    }

    public function fetchData(Request $request): JsonResponse
    {
        $request->validate([
            'nim'      => 'required|string|exists:mahasiswa,nim',
            'semester' => 'required|integer',
        ]);

        $nim = $request->nim;
        $semester = $request->semester;

        return response()->json([
            'kehadiran'   => $this->hitungKehadiran($nim, $semester),
            'nilai_tugas' => $this->hitungNilaiTugas($nim, $semester),
        ]);
    }

    private function hitungKehadiran(string $nim, int $semester): int
    {
        $total = Kehadiran::where('mahasiswa_nim', $nim)
            ->whereHas('tugas.kelas.mataKuliah', fn($q) => $q->where('semester', $semester))
            ->count();

        if ($total === 0) return 0;

        $hadir = Kehadiran::where('mahasiswa_nim', $nim)
            ->where('status', 'Hadir')
            ->whereHas('tugas.kelas.mataKuliah', fn($q) => $q->where('semester', $semester))
            ->count();

        return (int) round($hadir / $total * 100);
    }

    private function hitungNilaiTugas(string $nim, int $semester): int
    {
        $records = PengumpulanTugas::where('mahasiswa_nim', $nim)
            ->whereNotNull('nilai')
            ->whereHas('tugas.kelas.mataKuliah', fn($q) => $q->where('semester', $semester))
            ->get();

        if ($records->isEmpty()) return 0;

        return (int) round($records->avg('nilai'));
    }
}
