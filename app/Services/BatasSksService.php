<?php

namespace App\Services;

class BatasSksService
{
    public function getMaksSks(float $ipk): int
    {
        if ($ipk >= 3.50) return 24;
        if ($ipk >= 3.00) return 22;
        if ($ipk >= 2.50) return 20;
        if ($ipk >= 2.00) return 18;
        return 16;
    }

    public function getSksTerdaftarDiSemester(string $nim, int $semester): int
    {
        $totalSks = 0;

        $krsList = \App\Models\Transaksi\Krs::where('mahasiswa_nim', $nim)
            ->whereHas('kelas.mataKuliah', function ($q) use ($semester) {
                $q->where('semester', $semester);
            })
            ->where('status', 'Active')
            ->with('kelas.mataKuliah')
            ->get();

        foreach ($krsList as $krs) {
            $totalSks += $krs->kelas->mataKuliah->sks ?? 0;
        }

        return $totalSks;
    }
}
