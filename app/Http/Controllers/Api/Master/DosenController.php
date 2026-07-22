<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Master\StoreDosenRequest;
use App\Http\Requests\Api\Master\UpdateDosenRequest;
use App\Http\Resources\Master\DosenResource;
use App\Models\Master\Dosen;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DosenController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Dosen::with(['user', 'programStudi']);

        $this->applySearch($query, $request, ['nidn', 'nama']);
        $this->applyFilters($query, $request, [
            'program_studi_id' => 'exact',
        ]);
        $this->applySort($query, $request, ['nidn', 'nama', 'created_at'], 'created_at', 'desc');

        return DosenResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreDosenRequest $request): DosenResource
    {
        $dosen = Dosen::create($request->validated());
        return new DosenResource($dosen);
    }

    public function show(Dosen $dosen): DosenResource
    {
        $dosen->load(['user', 'programStudi', 'kelas', 'mataKuliahs']);
        return new DosenResource($dosen);
    }

    public function update(UpdateDosenRequest $request, Dosen $dosen): DosenResource
    {
        $dosen->update($request->validated());
        return new DosenResource($dosen->fresh());
    }

    public function destroy(Dosen $dosen): JsonResponse
    {
        $dosen->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
