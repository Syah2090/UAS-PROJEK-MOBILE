<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use App\Models\Master\MataKuliah;
use App\Models\Transaksi\Kelas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'q'    => 'required|string|min:2',
            'limit' => 'sometimes|integer|min:1|max:25',
        ]);

        $query = $request->input('q');
        $limit = $request->input('limit', 5);
        $results = collect();

        // Mahasiswa
        $mahasiswa = Mahasiswa::where('nama', 'LIKE', "%{$query}%")
            ->orWhere('nim', 'LIKE', "%{$query}%")
            ->with('programStudi')
            ->limit($limit)
            ->get()
            ->map(fn ($m) => [
                'type'  => 'mahasiswa',
                'id'    => $m->nim,
                'title' => $m->nama,
                'subtitle' => $m->nim . ' — ' . ($m->programStudi->nama_prodi ?? ''),
            ]);
        $results = $results->merge($mahasiswa);

        // Dosen
        $dosen = Dosen::where('nama', 'LIKE', "%{$query}%")
            ->orWhere('nidn', 'LIKE', "%{$query}%")
            ->with('programStudi')
            ->limit($limit)
            ->get()
            ->map(fn ($d) => [
                'type'  => 'dosen',
                'id'    => $d->id,
                'title' => $d->nama,
                'subtitle' => $d->nidn . ' — ' . ($d->programStudi->nama_prodi ?? ''),
            ]);
        $results = $results->merge($dosen);

        // Mata Kuliah
        $mk = MataKuliah::where('nama_mk', 'LIKE', "%{$query}%")
            ->orWhere('kode_mk', 'LIKE', "%{$query}%")
            ->with('programStudi')
            ->limit($limit)
            ->get()
            ->map(fn ($m) => [
                'type'  => 'mata_kuliah',
                'id'    => $m->id,
                'title' => $m->nama_mk,
                'subtitle' => $m->kode_mk . ' — ' . $m->sks . ' SKS',
            ]);
        $results = $results->merge($mk);

        // Kelas
        $kelas = Kelas::where('kode_kelas', 'LIKE', "%{$query}%")
            ->with(['mataKuliah', 'dosen'])
            ->limit($limit)
            ->get()
            ->map(fn ($k) => [
                'type'  => 'kelas',
                'id'    => $k->id,
                'title' => $k->kode_kelas,
                'subtitle' => ($k->mataKuliah->nama_mk ?? '') . ' — ' . ($k->dosen->nama ?? ''),
            ]);
        $results = $results->merge($kelas);

        return response()->json([
            'query'   => $query,
            'results' => $results->values(),
            'total'   => $results->count(),
        ]);
    }
}
