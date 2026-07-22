<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddData25Seeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // 1. PROGRAM STUDI (25 data)
            $prodiData = [];
            $prodiList = [
                ['AK-001', 'Akuntansi', 'S1', 'Fakultas Ekonomi'],
                ['AK-002', 'Akuntansi', 'D3', 'Fakultas Ekonomi'],
                ['MB-001', 'Manajemen Bisnis', 'S1', 'Fakultas Ekonomi'],
                ['MB-002', 'Manajemen', 'S1', 'Fakultas Ekonomi'],
                ['HK-001', 'Hukum', 'S1', 'Fakultas Hukum'],
                ['HK-002', 'Hukum', 'S2', 'Fakultas Hukum'],
                ['KI-001', 'Kedokteran Umum', 'S1', 'Fakultas Kedokteran'],
                ['KI-002', 'Kedokteran Gigi', 'S1', 'Fakultas Kedokteran'],
                ['KE-001', 'Keperawatan', 'S1', 'Fakultas Kedokteran'],
                ['FK-001', 'Farmasi', 'S1', 'Fakultas Kedokteran'],
                ['TI-002', 'Teknik Informatika', 'S1', 'Fakultas Teknik'],
                ['TI-003', 'Teknik Komputer', 'D3', 'Fakultas Teknik'],
                ['TI-004', 'Sistem Informasi', 'S1', 'Fakultas Teknik'],
                ['TS-002', 'Teknik Sipil', 'S1', 'Fakultas Teknik'],
                ['TS-003', 'Teknik Elektro', 'S1', 'Fakultas Teknik'],
                ['TS-004', 'Teknik Mesin', 'S1', 'Fakultas Teknik'],
                ['AR-001', 'Arsitektur', 'S1', 'Fakultas Teknik'],
                ['PL-001', 'Pendidikan Bahasa Indonesia', 'S1', 'Fakultas Keguruan'],
                ['PL-002', 'Pendidikan Bahasa Inggris', 'S1', 'Fakultas Keguruan'],
                ['PL-003', 'Pendidikan Matematika', 'S1', 'Fakultas Keguruan'],
                ['PL-004', 'Pendidikan Guru SD', 'S1', 'Fakultas Keguruan'],
                ['SI-001', 'Sistem Informasi', 'S1', 'Fakultas Ilmu Komputer'],
                ['SI-002', 'Ilmu Komputer', 'S1', 'Fakultas Ilmu Komputer'],
                ['SI-003', 'Teknologi Informasi', 'D4', 'Fakultas Ilmu Komputer'],
                ['SI-004', 'Data Sains', 'S1', 'Fakultas Ilmu Komputer'],
            ];
            foreach ($prodiList as $p) {
                $prodiData[] = DB::table('program_studi')->insertGetId([
                    'kode_prodi' => $p[0], 'nama_prodi' => $p[1],
                    'jenjang' => $p[2], 'fakultas' => $p[3],
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 2. USERS untuk Dosen baru (25 data)
            $dosenUserIds = [];
            $dosenNames = [
                'Dr. Ahmad Fauzi', 'Dr. Budi Santoso', 'Prof. Citra Dewi',
                'Dr. Dian Kurniawan', 'Eko Prasetyo', 'Fitri Handayani',
                'Guntur Wibowo', 'Hendra Kusuma', 'Indah Permata',
                'Joko Widodo', 'Kartini Sari', 'Lukman Hakim',
                'Maya Sari', 'Nugroho Adi', 'Oktaviani Putri',
                'Prabowo Subianto', 'Rina Wati', 'Surya Darma',
                'Tuti Handayani', 'Ujang Supriatna', 'Vina Oktaviani',
                'Wahyu Hidayat', 'Xaverius Rendy', 'Yulia Rahmawati',
                'Zainal Abidin',
            ];
            foreach ($dosenNames as $i => $name) {
                $dosenUserIds[] = DB::table('users')->insertGetId([
                    'name' => $name,
                    'email' => 'dosen' . ($i + 1) . '@univ.ac.id',
                    'password' => '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                    'role' => 'dosen', 'status' => 'Active',
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 3. DOSEN (25 data)
            $dosenIds = [];
            $dosenDetails = [
                ['0001016701', 'Dr. Ahmad Fauzi, M.Kom', 4, 'Dekan'],
                ['0001026702', 'Dr. Budi Santoso, M.T.', 5, 'Kaprodi'],
                ['0001036703', 'Prof. Citra Dewi, Ph.D', 4, 'Guru Besar'],
                ['0001046704', 'Dr. Dian Kurniawan, M.Si', 5, 'Wakil Dekan'],
                ['0001056705', 'Eko Prasetyo, M.Kom', 4, 'Dosen'],
                ['0001066706', 'Fitri Handayani, M.T.', 5, 'Dosen'],
                ['0001076707', 'Guntur Wibowo, M.Kom', 4, 'Dosen'],
                ['0001086708', 'Hendra Kusuma, M.T.', 5, 'Dosen'],
                ['0001096709', 'Indah Permata, M.Si', 4, 'Dosen'],
                ['0001106710', 'Joko Widodo, M.Kom', 5, 'Dosen'],
                ['0001116711', 'Kartini Sari, M.T.', 4, 'Dosen'],
                ['0001126712', 'Lukman Hakim, M.Kom', 5, 'Dosen'],
                ['0001136713', 'Maya Sari, M.Si', 4, 'Dosen'],
                ['0001146714', 'Nugroho Adi, M.T.', 5, 'Dosen'],
                ['0001156715', 'Oktaviani Putri, M.Kom', 4, 'Dosen'],
                ['0001166716', 'Prabowo Subianto, M.T.', 5, 'Dosen'],
                ['0001176717', 'Rina Wati, M.Kom', 4, 'Dosen'],
                ['0001186718', 'Surya Darma, M.T.', 5, 'Dosen'],
                ['0001196719', 'Tuti Handayani, M.Si', 4, 'Dosen'],
                ['0001206720', 'Ujang Supriatna, M.Kom', 5, 'Dosen'],
                ['0001216721', 'Vina Oktaviani, M.T.', 4, 'Dosen'],
                ['0001226722', 'Wahyu Hidayat, M.Kom', 5, 'Dosen'],
                ['0001236723', 'Xaverius Rendy, M.T.', 4, 'Dosen'],
                ['0001246724', 'Yulia Rahmawati, M.Si', 5, 'Dosen'],
                ['0001256725', 'Zainal Abidin, M.Kom', 4, 'Dosen'],
            ];
            foreach ($dosenDetails as $i => $d) {
                $dosenIds[] = DB::table('dosen')->insertGetId([
                    'user_id' => $dosenUserIds[$i], 'nidn' => $d[0],
                    'nama' => $d[1], 'program_studi_id' => $d[2],
                    'jabatan' => $d[3], 'status' => 'Active',
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 4. MATA KULIAH (25 data)
            $mkIds = [];
            $mkData = [
                ['21INF4210', 'Pemrograman Web', 3, 4, 0, 'Wajib', 'Pemrograman web PHP Laravel'],
                ['21INF4211', 'Basis Data', 3, 3, 1, 'Wajib', 'Konsep basis data SQL'],
                ['21INF4212', 'Jaringan Komputer', 3, 4, 2, 'Wajib', 'Dasar jaringan komputer'],
                ['21INF4213', 'Sistem Operasi', 3, 3, 3, 'Wajib', 'Konsep sistem operasi'],
                ['21INF4214', 'Algoritma Struktur Data', 4, 2, 4, 'Wajib', 'Analisis algoritma'],
                ['21INF4215', 'Kecerdasan Buatan', 3, 6, 5, 'Pilihan', 'Dasar AI ML'],
                ['21INF4216', 'Rekayasa Perangkat Lunak', 3, 5, 6, 'Wajib', 'Metodologi software'],
                ['21INF4217', 'Grafika Komputer', 3, 5, 7, 'Pilihan', 'Grafik 2D 3D'],
                ['21INF4218', 'Keamanan Informasi', 3, 6, 8, 'Pilihan', 'Keamanan jaringan'],
                ['21INF4219', 'Cloud Computing', 3, 6, 9, 'Pilihan', 'Komputasi awan'],
                ['21INF4220', 'Mobile Programming', 3, 5, 10, 'Pilihan', 'Pengembangan mobile'],
                ['21INF4221', 'Data Mining', 3, 7, 11, 'Pilihan', 'Penambangan data'],
                ['21INF4222', 'Internet of Things', 3, 7, 12, 'Pilihan', 'Sistem IoT'],
                ['21INF4223', 'Big Data Analytics', 3, 7, 13, 'Pilihan', 'Analisis data besar'],
                ['21INF4224', 'Blockchain Technology', 3, 8, 14, 'Pilihan', 'Teknologi blockchain'],
                ['21INF4225', 'Deep Learning', 3, 8, 15, 'Pilihan', 'JST mendalam'],
                ['21INF4226', 'DevOps Engineering', 3, 7, 16, 'Pilihan', 'Praktik DevOps'],
                ['21INF4227', 'Microservices Architecture', 3, 8, 17, 'Pilihan', 'Arsitektur microservices'],
                ['21INF4228', 'Quantum Computing', 2, 8, 18, 'Pilihan', 'Komputasi kuantum'],
                ['21INF4229', 'Natural Language Processing', 3, 8, 19, 'Pilihan', 'Pemrosesan bahasa'],
                ['21INF4230', 'Computer Vision', 3, 8, 20, 'Pilihan', 'Penglihatan komputer'],
                ['21INF4231', 'Cyber Forensics', 3, 7, 21, 'Pilihan', 'Forensik digital'],
                ['21INF4232', 'Augmented Reality', 3, 7, 22, 'Pilihan', 'Realitas tertambah'],
                ['21INF4233', 'Game Development', 3, 6, 23, 'Pilihan', 'Pengembangan game'],
                ['21INF4234', 'Robotics', 3, 8, 24, 'Pilihan', 'Pemrograman robot'],
            ];
            foreach ($mkData as $m) {
                $mkIds[] = DB::table('mata_kuliahs')->insertGetId([
                    'kode_mk' => $m[0], 'nama_mk' => $m[1], 'sks' => $m[2],
                    'semester' => $m[3], 'dosen_id' => $dosenIds[$m[4]],
                    'program_studi_id' => ($i % 2 == 0) ? 4 : 5, 'tipe' => $m[5],
                    'status' => 'Active', 'deskripsi' => $m[6],
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 5. RUANG (25 data)
            $ruangIds = [];
            $ruangData = [
                ['Lab-01', 'Lab Komputer 1', 40, 'Gedung Teknologi', 'Komputer, Proyektor, AC'],
                ['Lab-02', 'Lab Komputer 2', 40, 'Gedung Teknologi', 'Komputer, Proyektor, AC'],
                ['Lab-03', 'Lab Jaringan', 30, 'Gedung Teknologi', 'Komputer, Router, Switch'],
                ['Lab-04', 'Lab Basis Data', 35, 'Gedung Teknologi', 'Komputer, Server'],
                ['Lab-05', 'Lab Multimedia', 30, 'Gedung Teknologi', 'Komputer, Kamera, Sound'],
                ['R101', 'Ruang Kuliah 101', 60, 'Gedung Utama', 'Proyektor, Whiteboard, AC'],
                ['R102', 'Ruang Kuliah 102', 60, 'Gedung Utama', 'Proyektor, Whiteboard, AC'],
                ['R103', 'Ruang Kuliah 103', 50, 'Gedung Utama', 'Proyektor, Whiteboard, AC'],
                ['R201', 'Ruang Kuliah 201', 60, 'Gedung Utama', 'Proyektor, Whiteboard, AC'],
                ['R202', 'Ruang Kuliah 202', 50, 'Gedung Utama', 'Proyektor, Whiteboard, AC'],
                ['R203', 'Ruang Kuliah 203', 45, 'Gedung Utama', 'Proyektor, Whiteboard, AC'],
                ['R301', 'Ruang Seminar 1', 80, 'Gedung Utama', 'Proyektor, Panggung, Mic'],
                ['R302', 'Ruang Seminar 2', 80, 'Gedung Utama', 'Proyektor, Panggung, Mic'],
                ['A101', 'Ruang Dosen 101', 10, 'Gedung A', 'Komputer, Printer, AC'],
                ['A102', 'Ruang Dosen 102', 10, 'Gedung A', 'Komputer, Printer, AC'],
                ['A201', 'Ruang Kaprodi', 5, 'Gedung A', 'Komputer, Brankas, AC'],
                ['A202', 'Ruang TU', 8, 'Gedung A', 'Komputer, Printer, Filing'],
                ['B101', 'Perpustakaan', 100, 'Gedung B', 'Rak Buku, Wifi'],
                ['B102', 'Ruang Baca', 50, 'Gedung B', 'Meja Baca, Wifi, AC'],
                ['C101', 'Aula Utama', 200, 'Gedung C', 'Panggung, Sound, Proyektor'],
                ['C102', 'Ruang Kesenian', 50, 'Gedung C', 'Alat Musik, Sound'],
                ['D101', 'Ruang Olahraga', 30, 'Gedung D', 'Lantai Kayu, Tiang Basket'],
                ['D102', 'Ruang Fitness', 20, 'Gedung D', 'Alat Fitness, AC'],
                ['E101', 'Kantin', 100, 'Gedung E', 'Meja Makan, Counter'],
                ['E102', 'Area Parkir', 50, 'Gedung E', 'Parkir Motor Mobil'],
            ];
            foreach ($ruangData as $r) {
                $ruangIds[] = DB::table('ruang')->insertGetId([
                    'kode_ruangan' => $r[0], 'nama_ruangan' => $r[1],
                    'kapasitas' => $r[2], 'gedung' => $r[3], 'fasilitas' => $r[4],
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 6. KELAS (25 data)
            $kelasIds = [];
            $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            $jamList = ['08:00:00', '10:30:00', '13:00:00', '15:30:00'];
            for ($i = 0; $i < 25; $i++) {
                $kelasIds[] = DB::table('kelas')->insertGetId([
                    'mata_kuliah_id' => $mkIds[$i],
                    'dosen_id' => $dosenIds[$i % 25],
                    'ruangan_id' => $ruangIds[$i % 25],
                    'kode_kelas' => 'REG-' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                    'hari' => $hariList[$i % 5],
                    'jam_mulai' => $jamList[intdiv($i, 5) % 4],
                    'jam_selesai' => $jamList[(intdiv($i, 5) % 4) + 1] ?? '18:00:00',
                    'kapasitas' => 35,
                    'status' => 'Active',
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 7. KRS (25 data)
            $krsIds = [];
            $nimList = [
                '2455201110002', '2455201110003', '2455201110004',
                '2455201110005', '2455201110006', '2455201110007',
                '2455201110009', '2455201110010', '2455201110012', '2455201110013',
            ];
            for ($i = 0; $i < 25; $i++) {
                $krsIds[] = DB::table('krs')->insertGetId([
                    'mahasiswa_nim' => $nimList[$i % 10],
                    'kelas_id' => $kelasIds[$i],
                    'tgl_daftar' => '2026-07-' . str_pad(rand(1, 9), 2, '0', STR_PAD_LEFT),
                    'status' => 'Active',
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 8. KEHADIRAN (25 data)
            $statusList = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alpha'];
            for ($i = 0; $i < 25; $i++) {
                DB::table('kehadiran')->insert([
                    'kelas_id' => $kelasIds[$i],
                    'mahasiswa_nim' => $nimList[$i % 10],
                    'tanggal' => '2026-07-' . str_pad(rand(1, 9), 2, '0', STR_PAD_LEFT),
                    'status' => $statusList[array_rand($statusList)],
                    'keterangan' => null,
                    'tgl_absen' => now(),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 9. TUGAS (25 data)
            $tugasIds = [];
            $tugasJudul = [
                'Tugas 1 Pemrograman Web', 'Tugas 1 Basis Data', 'Tugas 1 Jaringan',
                'Tugas 1 Sistem Operasi', 'Tugas 1 Algoritma', 'Tugas 1 Kecerdasan Buatan',
                'Tugas 1 Rekayasa PL', 'Tugas 1 Grafika Komputer', 'Tugas 1 Keamanan Info',
                'Tugas 1 Cloud Computing', 'Tugas 2 Pemrograman Web', 'Tugas 2 Basis Data',
                'Tugas 2 Jaringan', 'Tugas 2 Sistem Operasi', 'Tugas 2 Algoritma',
                'Tugas 2 Kecerdasan Buatan', 'Tugas 2 Rekayasa PL', 'Tugas 2 Grafika Komputer',
                'Tugas 2 Keamanan Info', 'Tugas 2 Cloud Computing', 'Tugas 3 Pemrograman Web',
                'Tugas 3 Basis Data', 'Tugas 3 Jaringan', 'Tugas 3 Sistem Operasi',
                'Tugas 3 Algoritma',
            ];
            for ($i = 0; $i < 25; $i++) {
                $tugasIds[] = DB::table('tugas')->insertGetId([
                    'kelas_id' => $kelasIds[$i],
                    'judul_tugas' => $tugasJudul[$i],
                    'deskripsi' => 'Deskripsi ' . $tugasJudul[$i],
                    'tgl_diberikan' => '2026-07-' . str_pad(rand(1, 5), 2, '0', STR_PAD_LEFT),
                    'tgl_deadline' => date('Y-m-d 23:59:00', strtotime('+7 days')),
                    'bobot_nilai' => 20 + (intdiv($i, 10) * 5),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 10. PENGUMPULAN TUGAS (25 data)
            for ($i = 0; $i < 25; $i++) {
                $isLate = ($i % 5 == 2);
                DB::table('pengumpulan_tugas')->insert([
                    'tugas_id' => $tugasIds[$i],
                    'mahasiswa_nim' => $nimList[$i % 10],
                    'file_tugas' => 'tugas_' . ($i + 1) . '.zip',
                    'tgl_kumpul' => $isLate ? date('Y-m-d 01:00:00', strtotime('+8 days')) : date('Y-m-d 22:00:00', strtotime('+6 days')),
                    'nilai' => rand(70, 100),
                    'status' => $isLate ? 'Terlambat' : 'Tepat_waktu',
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 11. NILAI (25 data)
            $grades = ['A', 'A', 'A', 'B+', 'B+', 'B', 'B', 'C+', 'C+', 'D'];
            for ($i = 0; $i < 25; $i++) {
                $na = rand(55, 100);
                DB::table('nilai')->insert([
                    'krs_id' => $krsIds[$i],
                    'nilai_akhir' => $na,
                    'grade' => $na >= 85 ? 'A' : ($na >= 75 ? 'B+' : ($na >= 70 ? 'B' : ($na >= 60 ? 'C+' : ($na >= 50 ? 'C' : 'D')))),
                    'status' => $na >= 50 ? 'Lulus' : 'Tidak Lulus',
                    'keterangan' => null,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // 12. KELAYAKAN (25 data)
            $semesterCounter = [];
            for ($i = 0; $i < 25; $i++) {
                $nim = $nimList[$i % 10];
                if (!isset($semesterCounter[$nim])) {
                    $semesterCounter[$nim] = 3;
                }
                $semester = $semesterCounter[$nim]++;
                $ipk = rand(250, 400) / 100;
                $totalSks = $semester * 8;
                $sksLulus = (int)($totalSks * rand(75, 100) / 100);
                DB::table('kelayakan')->insert([
                    'mahasiswa_nim' => $nim,
                    'semester' => $semester,
                    'ipk' => $ipk,
                    'total_sks' => $totalSks,
                    'sks_lulus' => $sksLulus,
                    'sks_pct' => (int)($sksLulus / $totalSks * 100),
                    'tidak_lulus' => $totalSks - $sksLulus > 12 ? rand(1, 4) : 0,
                    'keputusan' => $ipk >= 2.5 && ($sksLulus / $totalSks) >= 0.67 ? 'Lulus' : 'Tidak_Lulus',
                    'dosen_id' => $dosenIds[$i % 25],
                    'decided_at' => now(),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            DB::commit();
            echo "✅ Berhasil insert 25 data ke semua tabel!\n";

        } catch (\Exception $e) {
            DB::rollBack();
            echo "❌ Error: " . $e->getMessage() . "\n";
            throw $e;
        }
    }
}
