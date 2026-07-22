<?php

namespace App\Http\Controllers\Api\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Master\Mahasiswa;
use App\Models\Transaksi\Kelas;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\Kelayakan;
use App\Services\FuzzyKelayakan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Resources\Transaksi\KelayakanResource;

class KelayakanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $dosen = $user->dosen;

        $kelasQuery = Kelas::with(['mataKuliah', 'dosen', 'ruangan']);

        if (strtolower($user->role) === 'dosen') {
            $kelasQuery->where('dosen_id', $dosen?->id);
        }

        $kelasList = $kelasQuery->orderBy('kode_kelas')->get();
        $selectedKelasId = $request->kelas_id;

        $kelasIds = $selectedKelasId
            ? [$selectedKelasId]
            : $kelasList->pluck('id')->toArray();

        $mahasiswaKrs = Krs::with([
                'mahasiswa.programStudi',
                'kelas.mataKuliah',
            ])
            ->whereIn('kelas_id', $kelasIds)
            ->where('status', 'Active')
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        $mappedItems = $mahasiswaKrs->getCollection()
            ->groupBy('mahasiswa_nim')
            ->map(function ($krsGroup) {
                $firstKrs = $krsGroup->first();
                $mahasiswa = $firstKrs->mahasiswa;
                $stats = $this->hitungStatsMahasiswa($mahasiswa);
                $kelayakan = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
                    ->where('semester', $mahasiswa->semester)
                    ->first();

                $stats['krs_id'] = $firstKrs->id;
                $stats['nim'] = $mahasiswa->nim;
                $stats['nama'] = $mahasiswa->nama;
                $stats['prodi'] = $mahasiswa->programStudi->nama_prodi ?? '—';
                $stats['semester'] = $mahasiswa->semester;
                $stats['kelayakan_id'] = $kelayakan?->id;
                $stats['keputusan'] = $kelayakan?->keputusan;
                $stats['decided_at'] = $kelayakan?->decided_at;
                $stats['dosen_id'] = $kelayakan?->dosen_id;

                return $stats;
            })
            ->sortBy('nim')
            ->values();

        return response()->json([
            'kelas_list'        => $kelasList,
            'selected_kelas_id' => $selectedKelasId,
            'mahasiswa_krs'     => [
                'data' => $mappedItems,
                'meta' => [
                    'current_page' => $mahasiswaKrs->currentPage(),
                    'last_page'    => $mahasiswaKrs->lastPage(),
                    'per_page'     => $mahasiswaKrs->perPage(),
                    'total'        => $mahasiswaKrs->total(),
                ],
                'links' => [
                    'first' => $mahasiswaKrs->url(1),
                    'last'  => $mahasiswaKrs->url($mahasiswaKrs->lastPage()),
                    'prev'  => $mahasiswaKrs->previousPageUrl(),
                    'next'  => $mahasiswaKrs->nextPageUrl(),
                ],
            ],
        ]);
    }

    public function keputusan(Request $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $request->validate([
            'keputusan' => ['required', 'in:Lulus,Tidak_Lulus,Konsultasi'],
        ]);

        $dosen = $request->user()->dosen;

        $kelayakan = Kelayakan::updateOrCreate(
            [
                'mahasiswa_nim' => $mahasiswa->nim,
                'semester'      => $mahasiswa->semester,
            ],
            [
                'ipk'         => 0,
                'total_sks'   => 0,
                'sks_lulus'   => 0,
                'sks_pct'     => 0,
                'tidak_lulus' => 0,
            ]
        );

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

        return response()->json([
            'message'  => "Keputusan untuk {$mahasiswa->nama} ({$mahasiswa->nim}) berhasil disimpan",
            'keputusan' => $kelayakan->keputusan,
            'data'     => new KelayakanResource($kelayakan->fresh()),
        ]);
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
