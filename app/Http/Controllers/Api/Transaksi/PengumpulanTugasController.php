<?php

namespace App\Http\Controllers\Api\Transaksi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Transaksi\StorePengumpulanTugasRequest;
use App\Http\Requests\Api\Transaksi\UpdatePengumpulanTugasRequest;
use App\Http\Resources\Transaksi\PengumpulanTugasResource;
use App\Models\Transaksi\PengumpulanTugas;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PengumpulanTugasController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = PengumpulanTugas::with(['tugas', 'mahasiswa']);

        $this->applyFilters($query, $request, [
            'tugas_id'      => 'exact',
            'mahasiswa_nim' => 'exact',
            'status'        => 'exact',
        ]);
        $this->applySort($query, $request, ['tgl_kumpul', 'nilai', 'status', 'created_at'], 'created_at', 'desc');

        return PengumpulanTugasResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'tugas_id'      => 'required|exists:tugas,id',
            'mahasiswa_nim' => 'required|string|max:20',
            'file_tugas'    => 'nullable|file|max:10240',
            'keterangan'    => 'nullable|string|max:255',
        ]);

        $data = $request->only(['tugas_id', 'mahasiswa_nim', 'keterangan']);
        $data['status'] = 'Submitted';
        $data['tgl_kumpul'] = now();

        if ($request->hasFile('file_tugas')) {
            $data['file_tugas'] = $request->file('file_tugas')->store('tugas', 'public');
        }

        $pengumpulan = PengumpulanTugas::create($data);

        return response()->json([
            'message' => 'Tugas berhasil dikumpulkan.',
            'data'    => $pengumpulan,
        ]);
    }

    public function show(PengumpulanTugas $pengumpulanTugas): PengumpulanTugasResource
    {
        $pengumpulanTugas->load(['tugas', 'mahasiswa']);
        return new PengumpulanTugasResource($pengumpulanTugas);
    }

    public function update(UpdatePengumpulanTugasRequest $request, PengumpulanTugas $pengumpulanTugas): PengumpulanTugasResource
    {
        $pengumpulanTugas->update($request->validated());
        return new PengumpulanTugasResource($pengumpulanTugas->fresh());
    }

    public function destroy(PengumpulanTugas $pengumpulanTugas): JsonResponse
    {
        $pengumpulanTugas->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
