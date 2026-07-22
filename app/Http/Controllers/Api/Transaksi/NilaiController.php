<?php

namespace App\Http\Controllers\Api\Transaksi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Transaksi\StoreNilaiRequest;
use App\Http\Requests\Api\Transaksi\UpdateNilaiRequest;
use App\Http\Resources\Transaksi\NilaiResource;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\Krs;
use App\Services\NotificationService;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NilaiController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Nilai::query();

        $this->applyFilters($query, $request, [
            'krs_id' => 'exact',
            'grade'  => 'exact',
            'status' => 'exact',
        ]);
        $this->applySort($query, $request, ['nilai_akhir', 'grade', 'created_at'], 'created_at', 'desc');

        return NilaiResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreNilaiRequest $request): NilaiResource
    {
        $nilai = Nilai::create($request->validated());
        return new NilaiResource($nilai);
    }

    public function show(Nilai $nilai): NilaiResource
    {
        $nilai->load(['krs']);
        return new NilaiResource($nilai);
    }

    public function update(UpdateNilaiRequest $request, Nilai $nilai): NilaiResource
    {
        $nilai->update($request->validated());
        return new NilaiResource($nilai->fresh());
    }

    public function destroy(Nilai $nilai): JsonResponse
    {
        $nilai->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function bulkStore(Request $request): JsonResponse
    {
        $request->validate([
            'nilai'              => 'required|array|min:1',
            'nilai.*.krs_id'     => 'required|exists:krs,id',
            'nilai.*.nilai_akhir' => 'required|numeric|min:0|max:100',
            'nilai.*.grade'      => 'required|string|in:A,B+,B,C+,C,D,E',
            'nilai.*.status'     => 'required|in:Lulus,Tidak Lulus',
            'nilai.*.keterangan' => 'nullable|string|max:255',
        ]);

        $results = ['success' => 0, 'failed' => 0, 'errors' => []];

        foreach ($request->input('nilai') as $i => $item) {
            try {
                $existing = Nilai::where('krs_id', $item['krs_id'])->first();
                if ($existing) {
                    $existing->update($item);
                } else {
                    $existing = Nilai::create($item);
                }

                // Notify mahasiswa
                $krs = Krs::with(['mahasiswa.user', 'kelas.mataKuliah'])->find($item['krs_id']);
                if ($krs && $krs->mahasiswa && $krs->mahasiswa->user) {
                    NotificationService::nilaiPosted(
                        $krs->mahasiswa->user->id,
                        $krs->kelas->mataKuliah->nama_mk ?? '-',
                        $item['grade']
                    );
                }

                $results['success']++;
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = "KRS #{$item['krs_id']}: {$e->getMessage()}";
            }
        }

        return response()->json([
            'message' => "Bulk input selesai. {$results['success']} berhasil, {$results['failed']} gagal.",
            'results' => $results,
        ]);
    }
}
