<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Master\ProgramStudi;
use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use App\Models\Master\MataKuliah;
use App\Models\Transaksi\Kelas;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\Kehadiran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function prodi(Request $request): JsonResponse
    {
        $prodiList = ProgramStudi::withCount(['mahasiswa', 'dosen', 'mataKuliah'])
            ->get()
            ->map(function ($prodi) {
                $mhsIds = Mahasiswa::where('program_studi_id', $prodi->id)->pluck('nim');
                $krsIds = Krs::whereIn('mahasiswa_nim', $mhsIds)->pluck('id');

                $nilaiList = Nilai::whereIn('krs_id', $krsIds)->get();
                $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];

                $totalWeighted = 0;
                $totalSks = 0;
                foreach ($nilaiList as $n) {
                    $sks = $n->krs->kelas->mataKuliah->sks ?? 0;
                    if (isset($gradeWeights[$n->grade])) {
                        $totalWeighted += $gradeWeights[$n->grade] * $sks;
                        $totalSks += $sks;
                    }
                }

                $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;

                $mhsAktif = Mahasiswa::where('program_studi_id', $prodi->id)->where('status', 'Aktif')->count();

                return [
                    'id'              => $prodi->id,
                    'kode'            => $prodi->kode_prodi,
                    'nama'            => $prodi->nama_prodi,
                    'jenjang'         => $prodi->jenjang,
                    'fakultas'        => $prodi->fakultas,
                    'mahasiswa_total' => $prodi->mahasiswa_count,
                    'mahasiswa_aktif' => $mhsAktif,
                    'dosen'           => $prodi->dosen_count,
                    'mata_kuliah'     => $prodi->mata_kuliah_count,
                    'ipk_rata_rata'   => $ipk,
                    'total_sks'       => $totalSks,
                ];
            });

        return response()->json([
            'prodi' => $prodiList,
            'total' => $prodiList->count(),
        ]);
    }

    public function prodiDetail(Request $request, int $id): JsonResponse
    {
        $prodi = ProgramStudi::findOrFail($id);

        $mhsList = Mahasiswa::where('program_studi_id', $id)->get();
        $mhsNims = $mhsList->pluck('nim');

        $status = $mhsList->groupBy('status')->map->count();
        $angkatan = $mhsList->groupBy('angkatan')->map->count()->sortKeysDesc();

        $krsIds = Krs::whereIn('mahasiswa_nim', $mhsNims)->pluck('id');
        $nilaiList = Nilai::whereIn('krs_id', $krsIds)->get();

        $distribusi = $nilaiList->pluck('grade')->countBy()->toArray();
        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0;
        $totalSks = 0;
        foreach ($nilaiList as $n) {
            $sks = $n->krs->kelas->mataKuliah->sks ?? 0;
            if (isset($gradeWeights[$n->grade])) {
                $totalWeighted += $gradeWeights[$n->grade] * $sks;
                $totalSks += $sks;
            }
        }

        return response()->json([
            'prodi' => $prodi,
            'stats' => [
                'mahasiswa_status'   => $status->toArray(),
                'mahasiswa_angkatan' => $angkatan->toArray(),
                'distribusi_nilai'   => $distribusi,
                'ipk_rata_rata'      => $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0,
                'total_sks'          => $totalSks,
            ],
        ]);
    }

    public function rekapKelas(Request $request, int $kelasId): JsonResponse
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])->findOrFail($kelasId);

        $krsList = Krs::with('mahasiswa')
            ->where('kelas_id', $kelasId)
            ->get();

        $enrolled = $krsList->count();
        $active = $krsList->where('status', 'Active')->count();

        $nilaiMap = Nilai::whereIn('krs_id', $krsList->pluck('id'))
            ->get()
            ->mapWithKeys(fn ($n) => [$n->krs_id => $n]);

        $rekapMahasiswa = $krsList->map(function ($krs) use ($nilaiMap) {
            $nilai = $nilaiMap->get($krs->id);
            return [
                'nim'        => $krs->mahasiswa_nim,
                'nama'       => $krs->mahasiswa->nama ?? '-',
                'status_krs' => $krs->status,
                'nilai_akhir'=> $nilai?->nilai_akhir,
                'grade'      => $nilai?->grade,
                'status_nilai' => $nilai?->status,
            ];
        });

        $gradeDist = $rekapMahasiswa->whereNotNull('grade')->pluck('grade')->countBy()->toArray();
        $avgNilai = $rekapMahasiswa->whereNotNull('nilai_akhir')->avg('nilai_akhir');

        $perPage = (int) $request->input('per_page', 20);
        $currentPage = (int) $request->input('page', 1);
        $paginatedMahasiswa = $rekapMahasiswa->slice(($currentPage - 1) * $perPage, $perPage)->values();

        return response()->json([
            'kelas' => [
                'kode'    => $kelas->kode_kelas,
                'mk'      => $kelas->mataKuliah->nama_mk ?? '-',
                'dosen'   => $kelas->dosen->nama ?? '-',
                'kapasitas' => $kelas->kapasitas,
            ],
            'stats' => [
                'enrolled'      => $enrolled,
                'active'        => $active,
                'avg_nilai'     => $avgNilai ? round($avgNilai, 2) : null,
                'distribusi'    => $gradeDist,
            ],
            'mahasiswa' => [
                'data' => $paginatedMahasiswa,
                'meta' => [
                    'current_page' => $currentPage,
                    'last_page'    => (int) ceil($rekapMahasiswa->count() / $perPage),
                    'per_page'     => $perPage,
                    'total'        => $rekapMahasiswa->count(),
                ],
            ],
        ]);
    }
}
