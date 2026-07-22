<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Master\StoreMataKuliahRequest;
use App\Http\Requests\Api\Master\UpdateMataKuliahRequest;
use App\Http\Resources\Master\MataKuliahResource;
use App\Models\Master\MataKuliah;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MataKuliahController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = MataKuliah::with(['programStudi', 'dosen']);

        $this->applySearch($query, $request, ['kode_mk', 'nama_mk']);
        $this->applyFilters($query, $request, [
            'program_studi_id' => 'exact',
            'dosen_id'         => 'exact',
            'semester'         => 'exact',
            'sks'              => 'exact',
        ]);
        $this->applySort($query, $request, ['kode_mk', 'nama_mk', 'sks', 'semester', 'created_at'], 'created_at', 'desc');

        return MataKuliahResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreMataKuliahRequest $request): MataKuliahResource
    {
        $mataKuliah = MataKuliah::create($request->validated());
        return new MataKuliahResource($mataKuliah);
    }

    public function show(MataKuliah $mataKuliah): MataKuliahResource
    {
        $mataKuliah->load(['programStudi', 'dosen', 'kelas']);
        return new MataKuliahResource($mataKuliah);
    }

    public function update(UpdateMataKuliahRequest $request, MataKuliah $mataKuliah): MataKuliahResource
    {
        $mataKuliah->update($request->validated());
        return new MataKuliahResource($mataKuliah->fresh());
    }

    public function destroy(MataKuliah $mataKuliah): JsonResponse
    {
        $mataKuliah->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
