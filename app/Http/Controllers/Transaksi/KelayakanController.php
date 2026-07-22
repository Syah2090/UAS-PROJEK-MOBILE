<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use App\Models\Transaksi\Kelas;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\Kelayakan;
use App\Services\FuzzyKelayakan;
use Illuminate\Http\Request;

class KelayakanController extends Controller
{
    public function index(Request $request)
    {
        $dosen = auth()->user()->dosen;

        // Ambil semua kelas milik dosen ini (atau semua jika admin)
        $kelasQuery = Kelas::with(['mataKuliah', 'dosen', 'ruangan']);

        if (strtolower(auth()->user()->role) === 'dosen') {
            $kelasQuery->where('dosen_id', $dosen?->id);
        }

        $kelasList = $kelasQuery->orderBy('kode_kelas')->get();
        $selectedKelasId = $request->kelas_id;

        // Filter kelas jika dipilih, atau ambil semua kelas
        $kelasIds = $selectedKelasId
            ? [$selectedKelasId]
            : $kelasList->pluck('id')->toArray();

        // Ambil semua mahasiswa aktif dari kelas yang relevan
        $mahasiswaKrs = Krs::with([
                'mahasiswa.programStudi',
                'kelas.mataKuliah',
            ])
            ->whereIn('kelas_id', $kelasIds)
            ->where('status', 'Active')
            ->get()
            ->groupBy('mahasiswa_nim')
            ->map(function ($krsGroup) {
                $firstKrs = $krsGroup->first();
                $mahasiswa = $firstKrs->mahasiswa;
                $nextSemester = $mahasiswa->semester + 1;
                $stats = $this->hitungStatsMahasiswa($mahasiswa);
                $kelayakan = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
                    ->where('semester', $nextSemester)
                    ->first();

                $stats['krs_id'] = $firstKrs->id;
                $stats['nim'] = $mahasiswa->nim;
                $stats['nama'] = $mahasiswa->nama;
                $stats['prodi'] = $mahasiswa->programStudi->nama_prodi ?? '—';
                $stats['semester'] = $nextSemester;
                $stats['currentSemester'] = $mahasiswa->semester;
                $stats['kelayakan_id'] = $kelayakan?->id;
                $stats['keputusan'] = $kelayakan?->keputusan;
                $stats['decided_at'] = $kelayakan?->decided_at;
                $stats['dosen_id'] = $kelayakan?->dosen_id;

                return $stats;
            })
            ->sortBy('nim')
            ->values();

        return view('transaksi.kelayakan.index', compact(
            'kelasList',
            'selectedKelasId',
            'mahasiswaKrs'
        ));
    }

    public function keputusan(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'keputusan' => ['required', 'in:Lulus,Tidak_Lulus,Konsultasi'],
        ]);

        $dosen = auth()->user()->dosen;
        $nextSemester = $mahasiswa->semester + 1;

        $kelayakan = Kelayakan::updateOrCreate(
            [
                'mahasiswa_nim' => $mahasiswa->nim,
                'semester'      => $nextSemester,
            ],
            [
                'ipk'         => 0,
                'total_sks'   => 0,
                'sks_lulus'   => 0,
                'sks_pct'     => 0,
                'tidak_lulus' => 0,
            ]
        );

        // Hitung ulang stat dari database
        $stats = $this->hitungStatsMahasiswa($mahasiswa);
        $kelayakan->update([
            'ipk'         => $stats['ipk'],
            'total_sks'   => $stats['total_sks'],
            'sks_lulus'   => $stats['sks_lulus'],
            'sks_pct'     => $stats['sks_pct'],
            'tidak_lulus' => $stats['tidak_lulus'],
            'keputusan'   => $request->keputusan,
            'dosen_id'    => $dosen?->id,
            'decided_at'  => now(),
        ]);

        $label = match($request->keputusan) {
            'Lulus' => 'Lulus',
            'Konsultasi' => 'Konsultasi',
            default => 'Tidak Lulus',
        };

        return redirect()->back()
            ->with('success', "Keputusan untuk {$mahasiswa->nama} ({$mahasiswa->nim}): {$label}");
    }

    private function hitungStatsMahasiswa(Mahasiswa $mahasiswa): array
    {
        $krsIds = $mahasiswa->krs()->pluck('id');
        $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
            ->whereIn('krs_id', $krsIds)
            ->get();

        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0.0;
        $totalSks = 0;
        $sksLulus = 0;

        foreach ($nilaiSaya as $nilai) {
            $sks = $nilai->krs->kelas->mataKuliah->sks ?? 0;

            if (isset($gradeWeights[$nilai->grade])) {
                $totalWeighted += $gradeWeights[$nilai->grade] * $sks;
                $totalSks += $sks;
            }

            if ($nilai->status === 'Lulus') {
                $sksLulus += $sks;
            }
        }

        $totalTidakLulus = $nilaiSaya->where('status', 'Tidak Lulus')->count();
        $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
        $sksPct = $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0;

        $fuzzy = new FuzzyKelayakan();
        $hasilFuzzy = $fuzzy->hitung($ipk, $sksPct, $totalTidakLulus);

        return [
            'ipk'              => $ipk,
            'total_sks'        => $totalSks,
            'sks_lulus'        => $sksLulus,
            'sks_pct'          => $sksPct,
            'tidak_lulus'      => $totalTidakLulus,
            'fuzzy_score'      => $hasilFuzzy['score'],
            'fuzzy_rekomendasi'=> $hasilFuzzy['rekomendasi'],
        ];
    }
}
