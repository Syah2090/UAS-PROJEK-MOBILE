<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\Krs;
use App\Models\Master\Mahasiswa;
use App\Models\Master\MataKuliah;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $semester = $request->input('semester');

        $query = Nilai::with([
                'krs.mahasiswa', 
                'krs.kelas.mataKuliah',
                'krs.kelas.dosen'
            ]);

        if ($semester) {
            $query->whereHas('krs.kelas.mataKuliah', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('krs_id')) {
            $query->where('krs_id', $request->krs_id);
        }

        if ($request->filled('mahasiswa')) {
            $query->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $request->mahasiswa));
        }

        $nilai = $query->latest()->paginate(15)->withQueryString();

        $krsQuery = Krs::query();
        $nilaiQuery = Nilai::query();
        if ($semester) {
            $krsQuery->whereHas('kelas.mataKuliah', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
            $nilaiQuery->whereHas('krs.kelas.mataKuliah', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }

        $totalKrs = $krsQuery->count();
        $totalDinilai = $nilaiQuery->count();

        $stats = [
            'total'          => $totalDinilai,
            'lulus'          => (clone $nilaiQuery)->where('status', 'Lulus')->count(),
            'tidak_lulus'    => (clone $nilaiQuery)->where('status', 'Tidak Lulus')->count(),
            'belum_dinilai'  => $totalKrs - $totalDinilai,
        ];

        $krsList = Krs::with(['mahasiswa', 'kelas.mataKuliah'])
            ->when($semester, fn($q) => $q->whereHas('kelas.mataKuliah', fn($q2) => $q2->where('semester', $semester)))
            ->when($request->filled('mahasiswa'), fn($q) => $q->where('mahasiswa_nim', $request->mahasiswa))
            ->get();

        $mahasiswaList = Mahasiswa::orderBy('nama')->get();
        $semesters = MataKuliah::distinct()->pluck('semester')->sort()->values();

        return view('transaksi.nilai.index', compact('nilai', 'stats', 'krsList', 'mahasiswaList', 'semesters', 'semester'));
    }

    public function create()
    {
        $krsList = Krs::with(['mahasiswa', 'kelas.mataKuliah'])->get();
        return view('transaksi.nilai.create', compact('krsList'));
    }

    public function show(Nilai $nilai)
    {
        $nilai->load(['krs.mahasiswa', 'krs.kelas.mataKuliah', 'krs.kelas.dosen']);

        return view('transaksi.nilai.show', compact('nilai'));
    }

    public function store(Request $request)
    {
        abort_unless(in_array(strtolower(auth()->user()->role), ['admin', 'dosen']), 403);
        $request->validate([
            'krs_id'       => 'required|exists:krs,id',
            'nilai_akhir'  => 'required|numeric|min:0|max:100',
        ]);

        $nilai_akhir = $request->nilai_akhir;
        $grade  = $this->hitungGrade($nilai_akhir);
        $status = $nilai_akhir >= 60 ? 'Lulus' : 'Tidak Lulus';

        Nilai::create([
            'krs_id'      => $request->krs_id,
            'nilai_akhir' => $nilai_akhir,
            'grade'       => $grade,
            'status'      => $status,
        ]);

        return redirect()->route('nilai.index')
            ->with('success', 'Data nilai berhasil ditambahkan');
    }

    public function edit($id)
    {
        $nilai   = Nilai::with('krs.mahasiswa')->findOrFail($id);
        $krsList = Krs::with(['mahasiswa', 'kelas.mataKuliah'])->get();
        return view('transaksi.nilai.edit', compact('nilai', 'krsList'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(in_array(strtolower(auth()->user()->role), ['admin', 'dosen']), 403);
        $request->validate([
            'krs_id'      => 'required|exists:krs,id',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
        ]);

        $nilai       = Nilai::findOrFail($id);
        $nilai_akhir = $request->nilai_akhir;
        $grade       = $this->hitungGrade($nilai_akhir);
        $status      = $nilai_akhir >= 60 ? 'Lulus' : 'Tidak Lulus';

        $nilai->update([
            'krs_id'      => $request->krs_id,
            'nilai_akhir' => $nilai_akhir,
            'grade'       => $grade,
            'status'      => $status,
        ]);

        return redirect()->route('nilai.index')
            ->with('success', 'Data nilai berhasil diupdate');
    }

    public function destroy($id)
    {
        abort_unless(in_array(strtolower(auth()->user()->role), ['admin']), 403);
        Nilai::findOrFail($id)->delete();
        return redirect()->route('nilai.index')
            ->with('success', 'Data nilai berhasil dihapus');
    }

    /**
     * Nilai untuk mahasiswa yang sedang login
     */
    public function indexMahasiswa() // ✅ TAMBAH
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $nilai = Nilai::with(['krs.kelas.mataKuliah', 'krs.kelas.dosen'])
                      ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $mahasiswa->nim))
                      ->latest()
                      ->get();

        // Statistik dasar
        $totalMk    = $nilai->count();
        $totalLulus = $nilai->where('status', 'Lulus')->count();
        $totalTidak = $nilai->where('status', 'Tidak Lulus')->count();
        $rata2      = $nilai->count() ? round($nilai->avg('nilai_akhir'), 2) : 0;

        // Hitung IPK (GPA) berbobot SKS dan persentase SKS lulus
        $totalSks = 0;
        $totalWeighted = 0.0;
        $sksLulus = 0;

        foreach ($nilai as $item) {
            $sks = $item->krs->kelas->mataKuliah->sks ?? 0;
            $weight = $this->gradeWeight($item->grade);

            $totalSks += $sks;
            $totalWeighted += $weight * $sks;

            if ($item->status === 'Lulus') {
                $sksLulus += $sks;
            }
        }

        $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
        $sksPct = $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0;

        $stats = [
            'total'       => $totalMk,
            'lulus'       => $totalLulus,
            'tidak_lulus' => $totalTidak,
            'rata_rata'   => $rata2,
            'ipk'         => $ipk,
            'total_sks'   => $totalSks,
            'sks_lulus'   => $sksLulus,
            'sks_pct'     => $sksPct,
        ];

        return view('transaksi.nilai.mahasiswa', compact('nilai', 'stats', 'mahasiswa'));
    }

    /**
     * Map grade to numeric weight for GPA calculation
     */
    private function gradeWeight(?string $grade): float
    {
        return match($grade) {
            'A'  => 4.0,
            'B+' => 3.5,
            'B'  => 3.0,
            'C+' => 2.5,
            'C'  => 2.0,
            'D'  => 1.0,
            default => 0.0,
        };
    }

    /**
     * Helper hitung grade
     */
    private function hitungGrade(float $nilai): string // ✅ TAMBAH (refactor duplikasi)
    {
        return match(true) {
            $nilai >= 85 => 'A',
            $nilai >= 80 => 'B+',
            $nilai >= 75 => 'B',
            $nilai >= 70 => 'C+',
            $nilai >= 60 => 'C',
            $nilai >= 50 => 'D',
            default      => 'E',
        };
    }
}