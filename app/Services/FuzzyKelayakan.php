<?php

namespace App\Services;

class FuzzyKelayakan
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

    public function fuzzifikasi($ipk, $sksPct, $tidakLulus)
    {
        return [
            'ipkRendah'  => $this->linearDown($ipk, 1.0, 2.0),
            'ipkSedang'  => $this->triangle($ipk, 1.5, 2.5, 3.5),
            'ipkTinggi'  => $this->linearUp($ipk, 2.5, 3.5),
            'sksSedikit' => $this->linearDown($sksPct, 20, 50),
            'sksBanyak'  => $this->linearUp($sksPct, 40, 80),
            'tlSedikit'  => $this->linearDown($tidakLulus, 0, 2),
            'tlBanyak'   => $this->linearUp($tidakLulus, 2, 6),
        ];
    }

    public function inferensi($f)
    {
        $rules = [];

        $rules[] = [
            'alpha' => min($f['ipkTinggi'], $f['sksBanyak'], $f['tlSedikit']),
            'z'     => 100,
        ];

        $rules[] = [
            'alpha' => min($f['ipkSedang'], $f['sksBanyak'], $f['tlSedikit']),
            'z'     => 100,
        ];

        $rules[] = [
            'alpha' => min($f['ipkTinggi'], $f['sksBanyak'], $f['tlBanyak']),
            'z'     => 80,
        ];

        $rules[] = [
            'alpha' => min($f['ipkSedang'], $f['sksBanyak'], $f['tlBanyak']),
            'z'     => 70,
        ];

        $rules[] = [
            'alpha' => min($f['ipkTinggi'], $f['sksSedikit'], $f['tlSedikit']),
            'z'     => 65,
        ];

        $rules[] = [
            'alpha' => min($f['ipkSedang'], $f['sksSedikit'], $f['tlSedikit']),
            'z'     => 55,
        ];

        $rules[] = [
            'alpha' => min($f['ipkTinggi'], $f['tlBanyak']),
            'z'     => 60,
        ];

        $rules[] = [
            'alpha' => min($f['ipkRendah'], $f['tlBanyak']),
            'z'     => 30,
        ];

        $rules[] = [
            'alpha' => min($f['ipkRendah'], $f['sksSedikit']),
            'z'     => 20,
        ];

        $rules[] = [
            'alpha' => min($f['tlBanyak'], $f['sksSedikit']),
            'z'     => 15,
        ];

        return $rules;
    }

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

    public function hitung($ipk, $sksPct, $tidakLulus)
    {
        $f     = $this->fuzzifikasi($ipk, $sksPct, $tidakLulus);
        $rules = $this->inferensi($f);
        $score = $this->defuzzifikasi($rules);

        if ($score >= 50) {
            $rekomendasi = 'Lulus';
        } elseif ($score >= 30) {
            $rekomendasi = 'Konsultasi';
        } else {
            $rekomendasi = 'Tidak_Lulus';
        }

        return [
            'score'       => $score,
            'rekomendasi' => $rekomendasi,
        ];
    }
}
