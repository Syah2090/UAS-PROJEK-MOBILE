<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Master\Mahasiswa;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Nilai;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    private function getMahasiswa(Request $request): Mahasiswa
    {
        if ($request->user()->role === 'mahasiswa') {
            return Mahasiswa::where('user_id', $request->user()->id)->firstOrFail();
        }

        $nim = $request->input('nim');
        abort_unless($nim, 400, 'Parameter nim diperlukan.');

        return Mahasiswa::where('nim', $nim)->firstOrFail();
    }

    public function transkrip(Request $request): Response
    {
        $mahasiswa = $this->getMahasiswa($request);

        $krsIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)->pluck('id');

        $nilai = Nilai::with('krs.kelas.mataKuliah')
            ->whereIn('krs_id', $krsIds)
            ->get();

        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0;
        $totalSks = 0;
        $sksLulus = 0;

        $columns = ['No', 'Kode MK', 'Mata Kuliah', 'SKS', 'Nilai', 'Grade', 'Status'];
        $rows = [];

        foreach ($nilai as $i => $n) {
            $mk = $n->krs->kelas->mataKuliah;
            $sks = $mk->sks ?? 0;
            $rows[] = [
                $i + 1,
                $mk->kode_mk ?? '-',
                $mk->nama_mk ?? '-',
                $sks,
                $n->nilai_akhir ?? '-',
                $n->grade ?? '-',
                $n->status ?? '-',
            ];

            if (isset($gradeWeights[$n->grade])) {
                $totalWeighted += $gradeWeights[$n->grade] * $sks;
                $totalSks += $sks;
            }
            if ($n->status === 'Lulus') {
                $sksLulus += $sks;
            }
        }

        $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;

        $pdf = Pdf::loadView('exports.transkrip', [
            'title'     => 'Transkrip Nilai',
            'mahasiswa' => $mahasiswa,
            'columns'   => $columns,
            'rows'      => $rows,
            'ipk'       => $ipk,
            'totalSks'  => $totalSks,
            'sksLulus'  => $sksLulus,
        ]);

        $filename = "transkrip_{$mahasiswa->nim}.pdf";

        return $pdf->download($filename);
    }

    public function krs(Request $request): Response
    {
        $mahasiswa = $this->getMahasiswa($request);
        $semester = $request->input('semester', $mahasiswa->semester);

        $krs = Krs::with(['kelas.mataKuliah', 'kelas.dosen'])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->get();

        $columns = ['No', 'Kode MK', 'Mata Kuliah', 'SKS', 'Dosen', 'Status KRS'];
        $rows = [];
        $no = 1;

        foreach ($krs as $k) {
            $mk = $k->kelas->mataKuliah;
            if ($semester && ($mk->semester ?? 0) != $semester) continue;

            $rows[] = [
                $no++,
                $mk->kode_mk ?? '-',
                $mk->nama_mk ?? '-',
                $mk->sks ?? '-',
                $k->kelas->dosen->nama ?? '-',
                $k->status,
            ];
        }

        $pdf = Pdf::loadView('exports.transkrip', [
            'title'     => "KRS Semester {$semester}",
            'mahasiswa' => $mahasiswa,
            'columns'   => $columns,
            'rows'      => $rows,
        ]);

        $filename = "krs_{$mahasiswa->nim}_sem{$semester}.pdf";

        return $pdf->download($filename);
    }

    public function nilai(Request $request): Response
    {
        $mahasiswa = $this->getMahasiswa($request);

        $krsIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)->pluck('id');

        $nilai = Nilai::with('krs.kelas.mataKuliah')
            ->whereIn('krs_id', $krsIds)
            ->latest()
            ->get();

        $columns = ['No', 'Kode MK', 'Mata Kuliah', 'SKS', 'Nilai Akhir', 'Grade'];
        $rows = [];

        foreach ($nilai as $i => $n) {
            $mk = $n->krs->kelas->mataKuliah;
            $rows[] = [
                $i + 1,
                $mk->kode_mk ?? '-',
                $mk->nama_mk ?? '-',
                $mk->sks ?? '-',
                $n->nilai_akhir ?? '-',
                $n->grade ?? '-',
            ];
        }

        $pdf = Pdf::loadView('exports.transkrip', [
            'title'     => 'Daftar Nilai',
            'mahasiswa' => $mahasiswa,
            'columns'   => $columns,
            'rows'      => $rows,
        ]);

        $filename = "nilai_{$mahasiswa->nim}.pdf";

        return $pdf->download($filename);
    }
}
