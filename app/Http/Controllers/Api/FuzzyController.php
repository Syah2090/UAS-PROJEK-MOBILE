<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Master\Mahasiswa;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Nilai;
use App\Services\FuzzyKelayakan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FuzzyController extends Controller
{
    public function hitung(Request $request): JsonResponse
    {
        $request->validate([
            'ipk'         => 'required|numeric|min:0|max:4',
            'sks_pct'     => 'required|numeric|min:0|max:100',
            'tidak_lulus' => 'required|integer|min:0',
        ]);

        $fuzzy = new FuzzyKelayakan();
        $result = $fuzzy->hitung(
            $request->input('ipk'),
            $request->input('sks_pct'),
            $request->input('tidak_lulus')
        );

        $f = $fuzzy->fuzzifikasi(
            $request->input('ipk'),
            $request->input('sks_pct'),
            $request->input('tidak_lulus')
        );

        return response()->json([
            'input' => [
                'ipk'         => $request->input('ipk'),
                'sks_pct'     => $request->input('sks_pct'),
                'tidak_lulus' => $request->input('tidak_lulus'),
            ],
            'fuzzifikasi' => $f,
            'score'       => $result['score'],
            'rekomendasi' => $result['rekomendasi'],
        ]);
    }

    public function hitungMahasiswa(Request $request, string $nim): JsonResponse
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();

        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $krsIds = Krs::where('mahasiswa_nim', $nim)->pluck('id');
        $nilaiList = Nilai::with('krs.kelas.mataKuliah')->whereIn('krs_id', $krsIds)->get();

        $totalWeighted = 0;
        $totalSks = 0;
        $sksLulus = 0;

        foreach ($nilaiList as $n) {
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
        $totalTidakLulus = $nilaiList->where('status', 'Tidak Lulus')->count();

        $fuzzy = new FuzzyKelayakan();
        $result = $fuzzy->hitung($ipk, $sksPct, $totalTidakLulus);

        return response()->json([
            'mahasiswa' => ['nim' => $nim, 'nama' => $mahasiswa->nama],
            'ipk'       => $ipk,
            'sks_pct'   => $sksPct,
            'tidak_lulus' => $totalTidakLulus,
            'score'       => $result['score'],
            'rekomendasi' => $result['rekomendasi'],
        ]);
    }
}
