<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Master\StoreMahasiswaRequest;
use App\Http\Requests\Api\Master\UpdateMahasiswaRequest;
use App\Http\Resources\Master\MahasiswaResource;
use App\Models\Master\Mahasiswa;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MahasiswaController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Mahasiswa::with(['programStudi', 'user']);

        $this->applySearch($query, $request, ['nim', 'nama']);
        $this->applyFilters($query, $request, [
            'program_studi_id' => 'exact',
            'angkatan'         => 'exact',
            'status'           => 'exact',
        ]);
        $this->applySort($query, $request, ['nim', 'nama', 'angkatan', 'created_at'], 'created_at', 'desc');

        return MahasiswaResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreMahasiswaRequest $request): MahasiswaResource
    {
        $mahasiswa = Mahasiswa::create($request->validated());
        return new MahasiswaResource($mahasiswa);
    }

    public function show(string $nim): MahasiswaResource
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();
        $mahasiswa->load(['programStudi', 'user', 'krs', 'kehadiran', 'pengumpulanTugas']);
        return new MahasiswaResource($mahasiswa);
    }

    public function update(UpdateMahasiswaRequest $request, string $nim): MahasiswaResource
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();
        $mahasiswa->update($request->validated());
        return new MahasiswaResource($mahasiswa->fresh());
    }

    public function destroy(string $nim): JsonResponse
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();
        $mahasiswa->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
