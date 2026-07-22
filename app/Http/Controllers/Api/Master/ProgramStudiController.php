<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Master\StoreProgramStudiRequest;
use App\Http\Requests\Api\Master\UpdateProgramStudiRequest;
use App\Http\Resources\Master\ProgramStudiResource;
use App\Models\Master\ProgramStudi;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProgramStudiController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = ProgramStudi::query();

        $this->applySearch($query, $request, ['kode_prodi', 'nama_prodi']);
        $this->applyFilters($query, $request, [
            'fakultas' => 'like',
        ]);
        $this->applySort($query, $request, ['kode_prodi', 'nama_prodi', 'fakultas', 'created_at'], 'created_at', 'desc');

        return ProgramStudiResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreProgramStudiRequest $request): ProgramStudiResource
    {
        $programStudi = ProgramStudi::create($request->validated());
        return new ProgramStudiResource($programStudi);
    }

    public function show(ProgramStudi $programStudi): ProgramStudiResource
    {
        $programStudi->load(['mahasiswa', 'dosen', 'mataKuliah']);
        return new ProgramStudiResource($programStudi);
    }

    public function update(UpdateProgramStudiRequest $request, ProgramStudi $programStudi): ProgramStudiResource
    {
        $programStudi->update($request->validated());
        return new ProgramStudiResource($programStudi->fresh());
    }

    public function destroy(ProgramStudi $programStudi): JsonResponse
    {
        $programStudi->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
