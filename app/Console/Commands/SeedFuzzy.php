<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Transaksi\FuzzyManajemenBelajar;
use App\Services\FuzzyManajemenBelajar as FuzzyService;

class SeedFuzzy extends Command
{
    protected $signature = 'fuzzy:seed';
    protected $description = 'Create fuzzy evaluations for all active mahasiswa';

    public function handle()
    {
        $f = new FuzzyService();
        $count = 0;

        $students = DB::table('mahasiswa')
            ->where('status', 'Aktif')
            ->get();

        foreach ($students as $mhs) {
            $nim = $mhs->nim;

            $totalKehadiran = DB::table('kehadiran')
                ->where('mahasiswa_nim', $nim)
                ->count();

            $hadirCount = 0;
            if ($totalKehadiran > 0) {
                $hadirCount = DB::table('kehadiran')
                    ->where('mahasiswa_nim', $nim)
                    ->where('status', 'Hadir')
                    ->count();
            }
            $kehadiran = $totalKehadiran > 0
                ? (int) round($hadirCount / $totalKehadiran * 100)
                : 0;

            $tugasRecords = DB::table('pengumpulan_tugas')
                ->where('mahasiswa_nim', $nim)
                ->whereNotNull('nilai')
                ->get();
            $nilaiTugas = $tugasRecords->isNotEmpty()
                ? (int) round($tugasRecords->avg('nilai'))
                : 0;

            $keaktifan = rand(30, 100);

            $hasil = $f->hitung($kehadiran, $nilaiTugas, $keaktifan);

            $dosen = DB::table('dosen')
                ->where('program_studi_id', $mhs->program_studi_id)
                ->where('status', 'Active')
                ->first();

            FuzzyManajemenBelajar::updateOrCreate(
                ['mahasiswa_nim' => $nim],
                [
                    'kehadiran'         => $kehadiran,
                    'nilai_tugas'       => $nilaiTugas,
                    'keaktifan_diskusi' => $keaktifan,
                    'skor_evaluasi'     => $hasil['score'],
                    'rekomendasi'       => $hasil['rekomendasi'],
                    'dosen_id'          => $dosen?->id,
                ]
            );

            $this->line("{$nim}  hadir={$kehadiran}%  tugas={$nilaiTugas}  diskusi={$keaktifan}  skor={$hasil['score']}  {$hasil['rekomendasi']}");
            $count++;
        }

        $this->info("Done: {$count} fuzzy evaluations created.");
    }
}
