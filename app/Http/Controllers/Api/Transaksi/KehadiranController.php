<?php

namespace App\Http\Controllers\Api\Transaksi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Transaksi\StoreKehadiranRequest;
use App\Http\Requests\Api\Transaksi\UpdateKehadiranRequest;
use App\Http\Resources\Transaksi\KehadiranResource;
use App\Models\Transaksi\Kehadiran;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KehadiranController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Kehadiran::with(['mahasiswa', 'krs', 'kelas']);

        $this->applyFilters($query, $request, [
            'mahasiswa_nim' => 'exact',
            'kelas_id'      => 'exact',
            'status'        => 'exact',
            'tanggal'       => 'exact',
        ]);
        $this->applySort($query, $request, ['tanggal', 'status', 'created_at'], 'created_at', 'desc');

        return KehadiranResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreKehadiranRequest $request): KehadiranResource
    {
        $kehadiran = Kehadiran::create($request->validated());
        return new KehadiranResource($kehadiran);
    }

    public function show(Kehadiran $kehadiran): KehadiranResource
    {
        $kehadiran->load(['mahasiswa', 'krs', 'kelas']);
        return new KehadiranResource($kehadiran);
    }

    public function update(UpdateKehadiranRequest $request, Kehadiran $kehadiran): KehadiranResource
    {
        $kehadiran->update($request->validated());
        return new KehadiranResource($kehadiran->fresh());
    }

    public function destroy(Kehadiran $kehadiran): JsonResponse
    {
        $kehadiran->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function bulkStore(Request $request): JsonResponse
    {
        $request->validate([
            'kelas_id'               => 'required|exists:kelas,id',
            'tanggal'                => 'required|date',
            'kehadiran'              => 'required|array|min:1',
            'kehadiran.*.mahasiswa_nim' => 'required|string|exists:mahasiswa,nim',
            'kehadiran.*.status'     => 'required|in:Hadir,Izin,Sakit,Alpha',
            'kehadiran.*.keterangan' => 'nullable|string|max:255',
        ]);

        $kelasId = $request->input('kelas_id');
        $tanggal = $request->input('tanggal');
        $results = ['created' => 0, 'updated' => 0, 'errors' => 0];

        foreach ($request->input('kehadiran') as $item) {
            try {
                $existing = Kehadiran::where('kelas_id', $kelasId)
                    ->where('mahasiswa_nim', $item['mahasiswa_nim'])
                    ->where('tanggal', $tanggal)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'status'     => $item['status'],
                        'keterangan' => $item['keterangan'] ?? null,
                    ]);
                    $results['updated']++;
                } else {
                    Kehadiran::create([
                        'mahasiswa_nim'  => $item['mahasiswa_nim'],
                        'kelas_id'       => $kelasId,
                        'tanggal'        => $tanggal,
                        'status'         => $item['status'],
                        'keterangan'     => $item['keterangan'] ?? null,
                    ]);
                    $results['created']++;
                }
            } catch (\Exception $e) {
                $results['errors']++;
            }
        }

        return response()->json([
            'message' => "Kehadiran selesai: {$results['created']} baru, {$results['updated']} diperbarui, {$results['errors']} gagal.",
            'results' => $results,
        ]);
    }

    public function rekap(Request $request, int $kelasId): JsonResponse
    {
        $rekap = Kehadiran::where('kelas_id', $kelasId)
            ->selectRaw('mahasiswa_nim, status, count(*) as total')
            ->groupBy('mahasiswa_nim', 'status')
            ->get()
            ->groupBy('mahasiswa_nim')
            ->map(function ($items, $nim) {
                $counts = $items->pluck('total', 'status')->toArray();
                return [
                    'nim'    => $nim,
                    'hadir'  => $counts['Hadir'] ?? 0,
                    'izin'   => $counts['Izin'] ?? 0,
                    'sakit'  => $counts['Sakit'] ?? 0,
                    'alpha'  => $counts['Alpha'] ?? 0,
                    'total'  => array_sum($counts),
                ];
            })
            ->values();

        return response()->json([
            'kelas_id' => $kelasId,
            'rekap'    => $rekap,
            'total_mahasiswa' => $rekap->count(),
        ]);
    }
}
