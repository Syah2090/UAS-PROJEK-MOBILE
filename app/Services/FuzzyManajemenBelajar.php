<?php

namespace App\Services;

class FuzzyManajemenBelajar
{
    private function linearUp($x, $a, $b)
    {
        if ($x <= $a) return 0;
        if ($x >= $b) return 1;
        return ($x - $a) / ($b - $a);
    }

    private function linearDown($x, $a, $b)
    {
        if ($x <= $a) return 1;
        if ($x >= $b) return 0;
        return ($b - $x) / ($b - $a);
    }

    private function triangle($x, $a, $b, $c)
    {
        if ($x <= $a || $x >= $c) return 0;
        if ($x == $b) return 1;
        if ($x < $b) return ($x - $a) / ($b - $a);
        return ($c - $x) / ($c - $b);
    }

    /**
     * Fuzzifikasi: mengubah input crisp menjadi nilai keanggotaan fuzzy.
     *
     * Input:
     *  - kehadiran (0-100%)
     *  - nilaiTugas (0-100)
     *  - keaktifanDiskusi (0-100)
     */
    public function fuzzifikasi($kehadiran, $nilaiTugas, $keaktifanDiskusi)
    {
        return [
            // Kehadiran: Rendah, Sedang, Tinggi
            'kehadiranRendah'  => $this->linearDown($kehadiran, 30, 70),
            'kehadiranSedang'  => $this->triangle($kehadiran, 40, 65, 90),
            'kehadiranTinggi'  => $this->linearUp($kehadiran, 70, 95),

            // Nilai Tugas: Rendah, Sedang, Tinggi
            'tugasRendah'  => $this->linearDown($nilaiTugas, 30, 60),
            'tugasSedang'  => $this->triangle($nilaiTugas, 40, 65, 85),
            'tugasTinggi'  => $this->linearUp($nilaiTugas, 70, 90),

            // Keaktifan Diskusi: Rendah, Sedang, Tinggi
            'diskusiRendah'  => $this->linearDown($keaktifanDiskusi, 25, 55),
            'diskusiSedang'  => $this->triangle($keaktifanDiskusi, 35, 60, 85),
            'diskusiTinggi'  => $this->linearUp($keaktifanDiskusi, 65, 90),
        ];
    }

    /**
     * Inferensi: menerapkan rules fuzzy Mamdani (AND = min).
     *
     * Output skor 0-100:
     *  100 = Sangat Baik
     *   75 = Baik
     *   50 = Cukup
     *   25 = Kurang
     */
    public function inferensi($f)
    {
        $rules = [];

        // R1: IF Kehadiran Tinggi AND Tugas Tinggi AND Diskusi Tinggi → Sangat Baik
        $rules[] = [
            'alpha' => min($f['kehadiranTinggi'], $f['tugasTinggi'], $f['diskusiTinggi']),
            'z'     => 100,
        ];

        // R2: IF Kehadiran Tinggi AND Tugas Tinggi AND Diskusi Sedang → Sangat Baik
        $rules[] = [
            'alpha' => min($f['kehadiranTinggi'], $f['tugasTinggi'], $f['diskusiSedang']),
            'z'     => 90,
        ];

        // R3: IF Kehadiran Tinggi AND Tugas Tinggi AND Diskusi Rendah → Baik
        $rules[] = [
            'alpha' => min($f['kehadiranTinggi'], $f['tugasTinggi'], $f['diskusiRendah']),
            'z'     => 75,
        ];

        // R4: IF Kehadiran Tinggi AND Tugas Sedang AND Diskusi Tinggi → Baik
        $rules[] = [
            'alpha' => min($f['kehadiranTinggi'], $f['tugasSedang'], $f['diskusiTinggi']),
            'z'     => 75,
        ];

        // R5: IF Kehadiran Sedang AND Tugas Tinggi AND Diskusi Tinggi → Baik
        $rules[] = [
            'alpha' => min($f['kehadiranSedang'], $f['tugasTinggi'], $f['diskusiTinggi']),
            'z'     => 75,
        ];

        // R6: IF Kehadiran Tinggi AND Tugas Rendah → Cukup
        $rules[] = [
            'alpha' => min($f['kehadiranTinggi'], $f['tugasRendah']),
            'z'     => 50,
        ];

        // R7: IF Kehadiran Sedang AND Tugas Sedang AND Diskusi Sedang → Cukup
        $rules[] = [
            'alpha' => min($f['kehadiranSedang'], $f['tugasSedang'], $f['diskusiSedang']),
            'z'     => 50,
        ];

        // R8: IF Kehadiran Rendah AND Tugas Tinggi → Cukup
        $rules[] = [
            'alpha' => min($f['kehadiranRendah'], $f['tugasTinggi']),
            'z'     => 50,
        ];

        // R9: IF (Kehadiran Sedang OR Rendah) AND Tugas Rendah → Kurang
        $rules[] = [
            'alpha' => min(max($f['kehadiranSedang'], $f['kehadiranRendah']), $f['tugasRendah']),
            'z'     => 25,
        ];

        // R10: IF Kehadiran Rendah AND Tugas Sedang → Kurang
        $rules[] = [
            'alpha' => min($f['kehadiranRendah'], $f['tugasSedang']),
            'z'     => 25,
        ];

        return $rules;
    }

    /**
     * Defuzzifikasi: metode Center of Gravity (COG).
     */
    public function defuzzifikasi($rules)
    {
        $pembilang = 0;
        $penyebut  = 0;

        foreach ($rules as $rule) {
            if ($rule['alpha'] > 0) {
                $pembilang += $rule['alpha'] * $rule['z'];
                $penyebut  += $rule['alpha'];
            }
        }

        return $penyebut > 0 ? round($pembilang / $penyebut, 2) : 0;
    }

    /**
     * Fungsi utama: fuzzifikasi → inferensi → defuzzifikasi.
     *
     * @return array{score: float, rekomendasi: string, fuzzifikasi: array, rules: array}
     */
    public function hitung($kehadiran, $nilaiTugas, $keaktifanDiskusi)
    {
        $f     = $this->fuzzifikasi($kehadiran, $nilaiTugas, $keaktifanDiskusi);
        $rules = $this->inferensi($f);
        $score = $this->defuzzifikasi($rules);

        if ($score >= 75) {
            $rekomendasi = 'Sangat_Baik';
        } elseif ($score >= 55) {
            $rekomendasi = 'Baik';
        } elseif ($score >= 35) {
            $rekomendasi = 'Cukup';
        } else {
            $rekomendasi = 'Kurang';
        }

        // Filter rules yang aktif (alpha > 0) untuk logging
        $rulesAktif = array_values(array_filter($rules, fn($r) => $r['alpha'] > 0));

        return [
            'score'       => $score,
            'rekomendasi' => $rekomendasi,
            'fuzzifikasi' => $f,
            'rules_aktif' => $rulesAktif,
        ];
    }
}
