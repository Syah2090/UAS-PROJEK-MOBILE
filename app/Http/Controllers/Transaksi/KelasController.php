<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\Kelas;
use App\Models\Master\Dosen;
use App\Models\Master\MataKuliah;
use App\Models\Master\Ruang;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::with(['dosen', 'mataKuliah', 'ruangan']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        if ($request->filled('dosen_id')) {
            $query->where('dosen_id', $request->dosen_id);
        }

        if ($request->filled('mata_kuliah_id')) {
            $query->where('mata_kuliah_id', $request->mata_kuliah_id);
        }

        $kelas = $query->orderBy('hari')
                       ->orderBy('jam_mulai')
                       ->paginate($request->get('per_page', 15))
                       ->withQueryString();

        $stats = [
            'total'           => Kelas::count(),
            'active'          => Kelas::where('status', 'Active')->count(),
            'inactive'        => Kelas::where('status', 'Inactive')->count(),
            'total_kapasitas' => Kelas::sum('kapasitas'),
        ];

        return view('transaksi.kelas.index', compact('kelas', 'stats'));
    }

    public function create()
    {
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();
        $dosen      = Dosen::orderBy('nama')->get();
        $ruangan    = Ruang::orderBy('nama_ruangan')->get();

        return view('transaksi.kelas.create', compact('mataKuliah', 'dosen', 'ruangan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|integer|exists:mata_kuliahs,id',
            'dosen_id'       => 'required|integer|exists:dosen,id',
            'ruangan_id'     => 'required|integer|exists:ruang,id',
            'kode_kelas'     => [
                'required', 'string', 'max:10',
                Rule::unique('kelas')->where(fn($q) =>
                    $q->where('mata_kuliah_id', $request->mata_kuliah_id)
                ),
            ],
            'hari'        => ['required', Rule::in(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])],
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
            'kapasitas'   => 'required|integer|min:1',
            'status'      => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        // Validasi durasi berbasis menit (support lintas tengah malam)
        [$jamM, $menitM] = explode(':', $validated['jam_mulai']);
        [$jamS, $menitS] = explode(':', $validated['jam_selesai']);

        $totalMulai   = ((int)$jamM * 60) + (int)$menitM;
        $totalSelesai = ((int)$jamS * 60) + (int)$menitS;

        if ($totalSelesai <= $totalMulai) {
            $totalSelesai += 24 * 60;
        }

        if (($totalSelesai - $totalMulai) < 15) {
            return back()->withErrors(['jam_selesai' => 'Durasi kelas minimal 15 menit.'])->withInput();
        }

        Kelas::create($validated);

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas berhasil dibuat.');
    }

    public function show(Kelas $kelas)
    {
        return view('transaksi.kelas.show', [
            'kelas' => $kelas->load(['dosen', 'mataKuliah', 'ruangan']),
        ]);
    }

    public function edit(Kelas $kelas)
    {
        $mataKuliah = MataKuliah::orderBy('nama_mk')->get();
        $dosen      = Dosen::orderBy('nama')->get();
        $ruang      = Ruang::orderBy('nama_ruangan')->get();

        return view('transaksi.kelas.edit', compact('kelas', 'mataKuliah', 'dosen', 'ruang'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'sometimes|required|integer|exists:mata_kuliahs,id',
            'dosen_id'       => 'sometimes|required|integer|exists:dosen,id',
            'ruangan_id'     => 'sometimes|required|integer|exists:ruang,id',
            'kode_kelas'     => [
                'sometimes', 'required', 'string', 'max:10',
                Rule::unique('kelas')->where(fn($q) =>
                    $q->where('mata_kuliah_id',
                        $request->mata_kuliah_id ?? $kelas->mata_kuliah_id)
                )->ignore($kelas->id),
            ],
            'hari'        => ['sometimes', Rule::in(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])],
            'jam_mulai'   => 'sometimes|required|date_format:H:i',
            'jam_selesai' => 'sometimes|required|date_format:H:i',
            'kapasitas'   => 'sometimes|required|integer|min:1',
            'status'      => ['sometimes', Rule::in(['Active', 'Inactive'])],
        ]);

        // Validasi durasi berbasis menit (support lintas tengah malam)
        if (isset($validated['jam_mulai']) && isset($validated['jam_selesai'])) {
            [$jamM, $menitM] = explode(':', $validated['jam_mulai']);
            [$jamS, $menitS] = explode(':', $validated['jam_selesai']);

            $totalMulai   = ((int)$jamM * 60) + (int)$menitM;
            $totalSelesai = ((int)$jamS * 60) + (int)$menitS;

            if ($totalSelesai <= $totalMulai) {
                $totalSelesai += 24 * 60;
            }

            if (($totalSelesai - $totalMulai) < 15) {
                return back()->withErrors(['jam_selesai' => 'Durasi kelas minimal 15 menit.'])->withInput();
            }
        }

        $kelas->update($validated);

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas berhasil dihapus.');
    }
}