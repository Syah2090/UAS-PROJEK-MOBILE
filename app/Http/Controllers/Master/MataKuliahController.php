<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\MataKuliah;
use App\Models\Master\ProgramStudi;
use App\Models\Master\Dosen; // ✅ TAMBAH
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $query = MataKuliah::with(['programStudi', 'dosen']); // ✅ UBAH: tambah 'dosen'

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_mk', 'like', "%{$request->search}%")
                  ->orWhere('nama_mk', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('semester')) {
            $query->semester((int) $request->semester);
        }

        if ($request->filled('prodi')) {
            $query->where('program_studi_id', $request->prodi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mataKuliah = $query->orderBy('semester')->orderBy('kode_mk')->paginate(10)->withQueryString();

        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        $stats = [
            'total'     => MataKuliah::count(),
            'total_sks' => MataKuliah::sum('sks'),
            'semester'  => MataKuliah::distinct('semester')->count('semester'),
        ];

        return view('master.mata-kuliah.index', compact('mataKuliah', 'stats', 'programStudi'));
    }

   public function create()
    {
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();
        $dosen        = Dosen::active()->orderBy('nama')->get(); // ✅ ganti baris ini

        return view('master.mata-kuliah.create', compact('programStudi', 'dosen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk'          => 'required|string|max:20|unique:mata_kuliahs,kode_mk',
            'nama_mk'          => 'required|string|max:100',
            'sks'              => 'required|integer|min:1|max:6',
            'semester'         => 'required|integer|min:1|max:8',
            'program_studi_id' => 'required|integer|exists:program_studi,id',
            'dosen_id'         => 'nullable|integer|exists:dosen,id', // ✅ TAMBAH
            'tipe'             => ['required', Rule::in(['Wajib', 'Pilihan'])],
            'status'           => ['required', Rule::in(['Active', 'Inactive'])],
            'deskripsi'        => 'nullable|string',
        ]);

        MataKuliah::create($validated);

        return redirect()->route('mata-kuliah.index')
                         ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function show( $id)
    {
        $mataKuliah = MataKuliah::with(['programStudi', 'dosen'])->findOrFail($id); // ✅ UBAH: tambah 'dosen'

        return view('master.mata-kuliah.show', compact('mataKuliah'));
    }

   public function edit( $id)
    {
        $mataKuliah   = MataKuliah::findOrFail($id);
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();
        $dosen        = Dosen::active()->orderBy('nama')->get(); // ✅ ganti baris ini

     return view('master.mata-kuliah.edit', compact('mataKuliah', 'programStudi', 'dosen'));
    }

    public function update(Request $request, int $id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);

        $validated = $request->validate([
            'kode_mk'          => ['required', 'string', 'max:20', Rule::unique('mata_kuliahs', 'kode_mk')->ignore($id)],
            'nama_mk'          => 'required|string|max:100',
            'sks'              => 'required|integer|min:1|max:6',
            'semester'         => 'required|integer|min:1|max:8',
            'program_studi_id' => 'required|integer|exists:program_studi,id',
            'dosen_id'         => 'nullable|integer|exists:dosen,id', // ✅ TAMBAH
            'tipe'             => ['required', Rule::in(['Wajib', 'Pilihan'])],
            'status'           => ['required', Rule::in(['Active', 'Inactive'])],
            'deskripsi'        => 'nullable|string',
        ]);

        $mataKuliah->update($validated);

        return redirect()->route('mata-kuliah.index')
                         ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        MataKuliah::findOrFail($id)->delete();

        return redirect()->route('mata-kuliah.index')
                         ->with('success', 'Mata kuliah berhasil dihapus.');
    }

    public function editPrasyarat($id)
    {
        $mataKuliah = MataKuliah::with('prasyarat')->findOrFail($id);
        $semesterMK = $mataKuliah->semester;

        $calonPrasyarat = MataKuliah::where('program_studi_id', $mataKuliah->program_studi_id)
            ->where('id', '!=', $mataKuliah->id)
            ->where('semester', '<', $semesterMK)
            ->where('status', 'Active')
            ->orderBy('semester')
            ->orderBy('nama_mk')
            ->get();

        return view('master.mata-kuliah.prasyarat', compact('mataKuliah', 'calonPrasyarat'));
    }

    public function updatePrasyarat(Request $request, $id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);

        $request->validate([
            'prasyarat_ids' => 'nullable|array',
            'prasyarat_ids.*' => 'integer|exists:mata_kuliahs,id',
        ]);

        $mataKuliah->prasyarat()->sync($request->prasyarat_ids ?? []);

        return redirect()->route('mata-kuliah.show', $id)
            ->with('success', 'Prasyarat mata kuliah berhasil diperbarui.');
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $query = MataKuliah::with(['programStudi', 'dosen']); // ✅ UBAH: tambah 'dosen'

        if ($request->filled('tipe')) {
            $query->tipe($request->tipe);
        }

        if ($request->filled('semester')) {
            $query->semester((int) $request->semester);
        }

        if ($request->filled('program_studi_id')) {
            $query->prodi((int) $request->program_studi_id);
        }

        $mataKuliah = $query->orderBy('semester')->orderBy('kode_mk')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data mata kuliah berhasil diambil.',
            'data'    => $mataKuliah,
        ]);
    }
}