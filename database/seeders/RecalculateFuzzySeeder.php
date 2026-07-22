<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Transaksi\Kelayakan;
use App\Models\Transaksi\Nilai;
use App\Services\FuzzyKelayakan;

class RecalculateFuzzySeeder extends Seeder
{
    public function run(): void
    {
        $fuzzy = new FuzzyKelayakan();
        $kelayakans = Kelayakan::all();
        $updated = 0;

        $gradeWeights = [
            'A' => 4.0, 'B+' => 3.5, 'B' => 3.0,
            'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0,
        ];

        foreach ($kelayakans as $k) {
            // Ambil semua KRS milik mahasiswa ini
            $krsIds = DB::table('krs')
                ->where('mahasiswa_nim', $k->mahasiswa_nim)
                ->pluck('id');

            // Ambil semua nilai
            $nilaiList = DB::table('nilai')
                ->whereIn('krs_id', $krsIds)
                ->get();

            $totalWeighted = 0.0;
            $totalSks = 0;
            $sksLulus = 0;
            $tidakLulus = 0;

            foreach ($nilaiList as $n) {
                // Ambil SKS dari mata_kuliah melalui kelas
                $kelas = DB::table('kelas')->where('id',
                    DB::table('krs')->where('id', $n->krs_id)->value('kelas_id')
                )->first();

                $matakuliah = $kelas ? DB::table('mata_kuliahs')->where('id', $kelas->mata_kuliah_id)->first() : null;
                $sks = $matakuliah->sks ?? 0;

                if (isset($gradeWeights[$n->grade])) {
                    $totalWeighted += $gradeWeights[$n->grade] * $sks;
                    $totalSks += $sks;
                }

                if ($n->status === 'Lulus') {
                    $sksLulus += $sks;
                } else {
                    $tidakLulus++;
                }
            }

            $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
            $sksPct = $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0;

            // Hitung fuzzy
            $hasil = $fuzzy->hitung($ipk, $sksPct, $tidakLulus);

            // Update kelayakan
            $k->update([
                'ipk'         => $ipk,
                'total_sks'   => $totalSks,
                'sks_lulus'   => $sksLulus,
                'sks_pct'     => $sksPct,
                'tidak_lulus' => $tidakLulus,
                'keputusan'   => $hasil['rekomendasi'],
            ]);

            $updated++;

            echo "  {$k->mahasiswa_nim} | Sem {$k->semester} | IPK: {$ipk} | SKS: {$sksPct}% | TL: {$tidakLulus} | Fuzzy: {$hasil['score']} → {$hasil['rekomendasi']}\n";
        }

        echo "\n✅ {$updated} data kelayakan berhasil diupdate dengan fuzzy logic!\n";
    }
}
