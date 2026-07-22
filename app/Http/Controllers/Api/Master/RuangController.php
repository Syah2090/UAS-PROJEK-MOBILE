<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Master\StoreRuangRequest;
use App\Http\Requests\Api\Master\UpdateRuangRequest;
use App\Http\Resources\Master\RuangResource;
use App\Models\Master\Ruang;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RuangController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Ruang::query();

        $this->applySearch($query, $request, ['kode_ruangan', 'nama_ruangan', 'gedung']);
        $this->applyFilters($query, $request, [
            'gedung'     => 'like',
            'kapasitas'  => 'gte',
        ]);
        $this->applySort($query, $request, ['kode_ruangan', 'nama_ruangan', 'gedung', 'kapasitas', 'created_at'], 'created_at', 'desc');

        return RuangResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreRuangRequest $request): RuangResource
    {
        $ruang = Ruang::create($request->validated());
        return new RuangResource($ruang);
    }

    public function show(Ruang $ruang): RuangResource
    {
        $ruang->load(['kelas']);
        return new RuangResource($ruang);
    }

    public function update(UpdateRuangRequest $request, Ruang $ruang): RuangResource
    {
        $ruang->update($request->validated());
        return new RuangResource($ruang->fresh());
    }

    public function destroy(Ruang $ruang): JsonResponse
    {
        $ruang->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
