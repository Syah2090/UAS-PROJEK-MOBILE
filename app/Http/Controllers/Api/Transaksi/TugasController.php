<?php

namespace App\Http\Controllers\Api\Transaksi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Transaksi\StoreTugasRequest;
use App\Http\Requests\Api\Transaksi\UpdateTugasRequest;
use App\Http\Resources\Transaksi\TugasResource;
use App\Models\Transaksi\Tugas;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TugasController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Tugas::with(['kelas']);

        $this->applySearch($query, $request, ['judul_tugas', 'deskripsi']);
        $this->applyFilters($query, $request, [
            'kelas_id'    => 'exact',
            'tgl_deadline' => 'gte',
        ]);
        $this->applySort($query, $request, ['judul_tugas', 'tgl_deadline', 'created_at'], 'created_at', 'desc');

        return TugasResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'kelas_id'       => 'required|exists:kelas,id',
            'judul_tugas'    => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'tgl_diberikan'  => 'required|date',
            'tgl_deadline'   => 'required|date|after:tgl_diberikan',
            'bobot_nilai'    => 'required|numeric|min:0|max:100',
            'lampiran'       => 'nullable|file|max:10240',
        ]);

        $data = $request->except('lampiran');
        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('tugas-lampiran', 'public');
        }

        $tugas = Tugas::create($data);

        // Notify all enrolled mahasiswa
        $krsList = \App\Models\Transaksi\Krs::with('mahasiswa.user')
            ->where('kelas_id', $request->kelas_id)
            ->where('status', 'Active')
            ->get();

        $kelas = \App\Models\Transaksi\Kelas::with('mataKuliah')->find($request->kelas_id);
        foreach ($krsList as $krs) {
            if ($krs->mahasiswa && $krs->mahasiswa->user) {
                \App\Services\NotificationService::tugasBaru(
                    $krs->mahasiswa->user->id,
                    $request->judul_tugas,
                    $kelas->mataKuliah->nama_mk ?? '-'
                );
            }
        }

        return response()->json([
            'message' => 'Tugas berhasil dibuat.',
            'data'    => $tugas,
        ]);
    }

    public function show(Tugas $tugas): TugasResource
    {
        $tugas->load(['kelas', 'pengumpulanTugas']);
        return new TugasResource($tugas);
    }

    public function update(UpdateTugasRequest $request, Tugas $tugas): TugasResource
    {
        $tugas->update($request->validated());
        return new TugasResource($tugas->fresh());
    }

    public function destroy(Tugas $tugas): JsonResponse
    {
        $tugas->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
