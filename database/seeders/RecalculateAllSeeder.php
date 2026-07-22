<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Services\FuzzyKelayakan;

class RecalculateAllSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // ============================================
            // 0. Bersihkan data transaksi lama
            // ============================================
            DB::table('pengumpulan_tugas')->delete();
            DB::table('kehadiran')->delete();
            DB::table('nilai')->delete();
            DB::table('tugas')->delete();
            DB::table('kelayakan')->delete();

            echo "🗑️  Data transaksi lama dibersihkan\n";

            // ============================================
            // 1. Ambil data kelas + jadwal
            // ============================================
            $kelasList = DB::table('kelas')
                ->join('mata_kuliahs', 'kelas.mata_kuliah_id', '=', 'mata_kuliahs.id')
                ->select('kelas.*', 'mata_kuliahs.nama_mk', 'mata_kuliahs.sks')
                ->where('kelas.kode_kelas', 'LIKE', 'REG%')
                ->get();

            // ============================================
            // 2. Isi KEHADIRAN 16 pertemuan per kelas
            // ============================================
            $hariMap = [
                'Senin' => 1, 'Selasa' => 2, 'Rabu' => 3,
                'Kamis' => 4, 'Jumat' => 5,
            ];
            $statusList = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir',
                           'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alpha', 'Hadir'];

            $kehadiranCount = 0;
            foreach ($kelasList as $kelas) {
                $nimList = DB::table('krs')
                    ->where('kelas_id', $kelas->id)
                    ->where('status', 'Active')
                    ->pluck('mahasiswa_nim');

                $hariAngka = $hariMap[$kelas->hari] ?? 1;
                $tanggalBase = $this->getTanggalPertama($hariAngka);

                for ($pertemuan = 0; $pertemuan < 16; $pertemuan++) {
                    $tanggal = date('Y-m-d', strtotime("+$pertemuan week", strtotime($tanggalBase)));
                    $status = $statusList[$pertemuan % 16];

                    foreach ($nimList as $nim) {
                        // Randomize status per mahasiswa
                        $finalStatus = $this->randomStatus($pertemuan, $nim);
                        DB::table('kehadiran')->insert([
                            'kelas_id'      => $kelas->id,
                            'mahasiswa_nim' => $nim,
                            'tanggal'       => $tanggal,
                            'status'        => $finalStatus,
                            'keterangan'    => null,
                            'tgl_absen'     => now(),
                            'created_at'    => now(),
                            'updated_at'    => now(),
                        ]);
                        $kehadiranCount++;
                    }
                }
            }
            echo "✅ Kehehadiran: {$kehadiranCount} records (16 pertemuan × per kelas × per mahasiswa)\n";

            // ============================================
            // 3. Isi TUGAS per kelas (3 tugas per kelas)
            // ============================================
            $tugasCount = 0;
            $tugasKelasMap = []; // kelas_id => [tugas_ids]

            foreach ($kelasList as $kelas) {
                $tugasJudul = [
                    "Tugas 1 {$kelas->nama_mk}",
                    "Tugas 2 {$kelas->nama_mk}",
                    "Tugas 3 {$kelas->nama_mk}",
                ];
                $bobotList = [20, 30, 50];

                for ($i = 0; $i < 3; $i++) {
                    $tugasId = DB::table('tugas')->insertGetId([
                        'kelas_id'       => $kelas->id,
                        'judul_tugas'    => $tugasJudul[$i],
                        'deskripsi'      => "Deskripsi {$tugasJudul[$i]}",
                        'tgl_diberikan'  => date('Y-m-d', strtotime("+$i week")),
                        'tgl_deadline'   => date('Y-m-d H:i:s', strtotime("+" . ($i + 1) . " week")),
                        'bobot_nilai'    => $bobotList[$i],
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);

                    $tugasKelasMap[$kelas->id][] = $tugasId;
                    $tugasCount++;
                }
            }
            echo "✅ Tugas: {$tugasCount} records (3 per kelas)\n";

            // ============================================
            // 4. Isi PENGUMPULAN TUGAS per KRS
            // ============================================
            $krsList = DB::table('krs')
                ->join('kelas', 'krs.kelas_id', '=', 'kelas.id')
                ->select('krs.*', 'kelas.kode_kelas')
                ->where('krs.status', 'Active')
                ->get();

            $pengumpulanCount = 0;
            foreach ($krsList as $krs) {
                $tugasIds = $tugasKelasMap[$krs->kelas_id] ?? [];

                foreach ($tugasIds as $idx => $tugasId) {
                    $isLate = ($idx == 1 && in_array(substr($krs->mahasiswa_nim, -2), ['02', '05', '10']));
                    $nilai = rand(70, 100);

                    DB::table('pengumpulan_tugas')->insert([
                        'tugas_id'       => $tugasId,
                        'mahasiswa_nim'  => $krs->mahasiswa_nim,
                        'file_tugas'     => "tugas_" . ($idx + 1) . "_" . $krs->mahasiswa_nim . ".zip",
                        'tgl_kumpul'     => $isLate
                            ? date('Y-m-d 01:30:00', strtotime("+" . ($idx + 2) . " week"))
                            : date('Y-m-d 22:00:00', strtotime("+" . ($idx + 1) . " week")),
                        'nilai'          => $nilai,
                        'status'         => $isLate ? 'Terlambat' : 'Tepat_waktu',
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                    $pengumpulanCount++;
                }
            }
            echo "✅ Pengumpulan Tugas: {$pengumpulanCount} records\n";

            // ============================================
            // 5. Isi NILAI per KRS
            // ============================================
            $nilaiCount = 0;
            $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0];

            foreach ($krsList as $krs) {
                $nilaiAngka = rand(55, 100);
                $grade = $this->hitungGrade($nilaiAngka);
                $status = in_array($grade, ['A', 'B+', 'B', 'C+', 'C']) ? 'Lulus' : 'Tidak Lulus';

                DB::table('nilai')->insert([
                    'krs_id'      => $krs->id,
                    'nilai_akhir' => $nilaiAngka,
                    'grade'       => $grade,
                    'status'      => $status,
                    'keterangan'  => null,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
                $nilaiCount++;
            }
            echo "✅ Nilai: {$nilaiCount} records\n";

            // ============================================
            // 6. Hitung KELAYAKAN dengan FUZZY LOGIC
            //    Hanya semester 4 & 5
            // ============================================
            $fuzzy = new FuzzyKelayakan();
            $gradeWeight = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
            $kelayakanCount = 0;

            // Ambil semua mahasiswa yang punya nilai
            $mahasiswaNims = DB::table('mahasiswa')
                ->whereIn('semester', [4, 5])
                ->pluck('nim');

            foreach ($mahasiswaNims as $nim) {
                // Hitung stats dari semua nilai mahasiswa
                $krsIds = DB::table('krs')->where('mahasiswa_nim', $nim)->pluck('id');
                $nilaiList = DB::table('nilai')->whereIn('krs_id', $krsIds)->get();

                $totalWeighted = 0.0;
                $totalSks = 0;
                $sksLulus = 0;
                $tidakLulus = 0;

                foreach ($nilaiList as $n) {
                    $krs = DB::table('krs')->where('id', $n->krs_id)->first();
                    $kelas = DB::table('kelas')->where('id', $krs->kelas_id ?? 0)->first();
                    $mk = $kelas ? DB::table('mata_kuliahs')->where('id', $kelas->mata_kuliah_id)->first() : null;
                    $sks = $mk->sks ?? 0;

                    if (isset($gradeWeight[$n->grade])) {
                        $totalWeighted += $gradeWeight[$n->grade] * $sks;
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

                // Fuzzy logic
                $hasil = $fuzzy->hitung($ipk, $sksPct, $tidakLulus);

                // Tentukan semester tujuan
                $mahasiswa = DB::table('mahasiswa')->where('nim', $nim)->first();
                $semesterSekarang = $mahasiswa->semester;
                $semesterTujuan = $semesterSekarang + 1;

                // Simpan kelayakan untuk semester sekarang
                DB::table('kelayakan')->insert([
                    'mahasiswa_nim' => $nim,
                    'semester'      => $semesterTujuan,
                    'ipk'           => $ipk,
                    'total_sks'     => $totalSks,
                    'sks_lulus'     => $sksLulus,
                    'sks_pct'       => $sksPct,
                    'tidak_lulus'   => $tidakLulus,
                    'keputusan'     => $hasil['rekomendasi'],
                    'dosen_id'      => null,
                    'decided_at'    => now(),
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);

                $kelayakanCount++;
                echo "  {$nim} | Sem {$semesterSekarang}→{$semesterTujuan} | IPK: {$ipk} | SKS: {$sksPct}% | TL: {$tidakLulus} | Fuzzy: {$hasil['score']} → {$hasil['rekomendasi']}\n";
            }

            echo "\n✅ Kelayakan: {$kelayakanCount} records (dihitung dengan fuzzy logic)\n";

            DB::commit();
            echo "\n🎉 SEMUA DATA BERHASIL DIRESET & DIHITUNG ULANG!\n";

        } catch (\Exception $e) {
            DB::rollBack();
            echo "\n❌ Error: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    private function getTanggalPertama(int $hariAngka): string
    {
        // Mulai dari 7 Juli 2026 (Senin)
        $baseDate = '2026-07-07';
        $baseDay = (int) date('w', strtotime($baseDate)); // 0=Sun, 1=Mon
        $diff = $hariAngka - $baseDay;
        if ($diff < 0) $diff += 7;
        return date('Y-m-d', strtotime("+$diff days", strtotime($baseDate)));
    }

    private function randomStatus(int $pertemuan, string $nim): string
    {
        // Buat variasi realistis
        $lastTwo = (int) substr($nim, -2);
        $seed = ($pertemuan * 100 + $lastTwo) % 100;

        if ($seed < 75) return 'Hadir';
        if ($seed < 85) return 'Izin';
        if ($seed < 92) return 'Sakit';
        return 'Alpha';
    }

    private function hitungGrade(float $nilai): string
    {
        if ($nilai >= 85) return 'A';
        if ($nilai >= 80) return 'B+';
        if ($nilai >= 75) return 'B';
        if ($nilai >= 70) return 'C+';
        if ($nilai >= 60) return 'C';
        if ($nilai >= 50) return 'D';
        return 'E';
    }
}
