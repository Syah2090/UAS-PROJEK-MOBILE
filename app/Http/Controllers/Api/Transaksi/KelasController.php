<?php

namespace App\Http\Controllers\Api\Transaksi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Transaksi\StoreKelasRequest;
use App\Http\Requests\Api\Transaksi\UpdateKelasRequest;
use App\Http\Resources\Transaksi\KelasResource;
use App\Models\Transaksi\Kelas;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KelasController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Kelas::with(['dosen', 'mataKuliah', 'ruangan']);

        $this->applySearch($query, $request, ['kode_kelas']);
        $this->applyFilters($query, $request, [
            'dosen_id'       => 'exact',
            'mata_kuliah_id' => 'exact',
            'ruangan_id'     => 'exact',
        ]);
        $this->applySort($query, $request, ['kode_kelas', 'created_at'], 'created_at', 'desc');

        return KelasResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreKelasRequest $request): KelasResource
    {
        $kelas = Kelas::create($request->validated());
        return new KelasResource($kelas);
    }

    public function show(Kelas $kelas): KelasResource
    {
        $kelas->load(['dosen', 'mataKuliah', 'ruangan', 'krs', 'tugas']);
        return new KelasResource($kelas);
    }

    public function update(UpdateKelasRequest $request, Kelas $kelas): KelasResource
    {
        $kelas->update($request->validated());
        return new KelasResource($kelas->fresh());
    }

    public function destroy(Kelas $kelas): JsonResponse
    {
        $kelas->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function detail(Request $request, Kelas $kelas): JsonResponse
    {
        $kelas->load(['dosen', 'mataKuliah', 'ruangan']);

        $enrolledQuery = \App\Models\Transaksi\Krs::with('mahasiswa.programStudi')
            ->where('kelas_id', $kelas->id)
            ->where('status', 'Active');

        $enrolledCount = $enrolledQuery->count();

        $enrolled = $enrolledQuery->paginate((int) $request->input('per_page', 20))
            ->withQueryString()
            ->getCollection()
            ->map(fn ($k) => [
                'nim'           => $k->mahasiswa_nim,
                'nama'          => $k->mahasiswa->nama ?? '-',
                'angkatan'      => $k->mahasiswa->angkatan ?? '-',
                'prodi'         => $k->mahasiswa->programStudi->nama_prodi ?? '-',
                'tgl_daftar'    => $k->tgl_daftar?->format('d/m/Y'),
            ]);

        $tugasCount = \App\Models\Transaksi\Tugas::where('kelas_id', $kelas->id)->count();

        $kehadiran = \App\Models\Transaksi\Kehadiran::where('kelas_id', $kelas->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return response()->json([
            'kelas' => [
                'id'           => $kelas->id,
                'kode_kelas'   => $kelas->kode_kelas,
                'mata_kuliah'  => $kelas->mataKuliah->nama_mk ?? '-',
                'dosen'        => $kelas->dosen->nama ?? '-',
                'ruang'        => $kelas->ruangan->nama_ruangan ?? '-',
                'hari'         => $kelas->hari,
                'jam'          => $kelas->jam_mulai . ' - ' . $kelas->jam_selesai,
                'kapasitas'    => $kelas->kapasitas,
                'status'       => $kelas->status,
            ],
            'enrolled'      => $enrolled,
            'enrolled_count' => $enrolledCount,
            'tugas_count'   => $tugasCount,
            'kehadiran'     => $kehadiran,
        ]);
    }
}
