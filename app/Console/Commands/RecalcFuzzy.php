<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaksi\FuzzyManajemenBelajar;
use App\Services\FuzzyManajemenBelajar as FuzzyService;

class RecalcFuzzy extends Command
{
    protected $signature = 'fuzzy:recalc';
    protected $description = 'Recalculate all fuzzy evaluations';

    public function handle()
    {
        $f = new FuzzyService();
        $all = FuzzyManajemenBelajar::all();
        $count = 0;

        foreach ($all as $d) {
            $h = $f->hitung($d->kehadiran, $d->nilai_tugas, $d->keaktifan_diskusi);
            $d->update([
                'skor_evaluasi' => $h['score'],
                'rekomendasi'   => $h['rekomendasi'],
            ]);
            $this->line("{$d->mahasiswa_nim}  skor={$h['score']}  {$h['rekomendasi']}");
            $count++;
        }

        $this->info("Done: {$count} records recalculated.");
    }
}
