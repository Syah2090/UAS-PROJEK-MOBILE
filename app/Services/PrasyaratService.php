<?php

namespace App\Services;

use App\Models\Master\MataKuliah;
use App\Models\Transaksi\Nilai;

class PrasyaratService
{
    public function getPrasyaratBelumLulus(MataKuliah $mataKuliah, string $nim): array
    {
        $prasyarat = $mataKuliah->prasyarat;
        $belumLulus = [];

        foreach ($prasyarat as $p) {
            $nilai = Nilai::whereHas('krs', function ($q) use ($nim, $p) {
                $q->where('mahasiswa_nim', $nim)
                  ->whereHas('kelas', function ($q2) use ($p) {
                      $q2->where('mata_kuliah_id', $p->id);
                  });
            })->first();

            if (!$nilai || $nilai->status !== 'Lulus') {
                $belumLulus[] = $p;
            }
        }

        return $belumLulus;
    }

    public function cekLulusSemuaPrasyarat(MataKuliah $mataKuliah, string $nim): bool
    {
        return empty($this->getPrasyaratBelumLulus($mataKuliah, $nim));
    }
}
