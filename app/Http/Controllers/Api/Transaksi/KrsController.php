<?php

namespace App\Http\Controllers\Api\Transaksi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Transaksi\StoreKrsRequest;
use App\Http\Requests\Api\Transaksi\UpdateKrsRequest;
use App\Http\Resources\Transaksi\KrsResource;
use App\Models\Transaksi\Krs;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KrsController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Krs::with(['mahasiswa', 'kelas']);

        $this->applySearch($query, $request, ['status']);
        $this->applyFilters($query, $request, [
            'mahasiswa_nim' => 'exact',
            'kelas_id'      => 'exact',
            'status'        => 'exact',
        ]);
        $this->applySort($query, $request, ['tgl_daftar', 'status', 'created_at'], 'created_at', 'desc');

        return KrsResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreKrsRequest $request): KrsResource
    {
        $krs = Krs::create($request->validated());
        return new KrsResource($krs);
    }

    public function show(Krs $krs): KrsResource
    {
        $krs->load(['mahasiswa', 'kelas', 'nilai', 'kehadiran']);
        return new KrsResource($krs);
    }

    public function update(UpdateKrsRequest $request, Krs $krs): KrsResource
    {
        $krs->update($request->validated());
        return new KrsResource($krs->fresh());
    }

    public function destroy(Krs $krs): JsonResponse
    {
        $krs->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $krs = Krs::findOrFail($id);
        $krs->update(['status' => 'Active']);
        $krs->load(['mahasiswa', 'kelas.mataKuliah']);

        return response()->json([
            'message' => "KRS {$krs->mahasiswa->nama} untuk {$krs->kelas->mataKuliah->nama_mk} berhasil disetujui.",
            'krs'     => $krs,
        ]);
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $krs = Krs::findOrFail($id);
        $krs->update(['status' => 'Rejected']);
        $krs->load(['mahasiswa', 'kelas.mataKuliah']);

        return response()->json([
            'message' => "KRS {$krs->mahasiswa->nama} untuk {$krs->kelas->mataKuliah->nama_mk} ditolak.",
            'krs'     => $krs,
        ]);
    }
}
