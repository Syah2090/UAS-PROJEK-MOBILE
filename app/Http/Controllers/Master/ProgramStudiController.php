<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramStudi::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_prodi', 'like', "%{$request->search}%")
                  ->orWhere('nama_prodi', 'like', "%{$request->search}%")
                  ->orWhere('fakultas',   'like', "%{$request->search}%");
            });
        }

        if ($request->jenjang) {
            $query->where('jenjang', $request->jenjang);
        }

        $programStudis = $query->orderBy('nama_prodi')->paginate(10)->withQueryString();

        $stats = [
            'total' => ProgramStudi::count(),
            'd3'    => ProgramStudi::where('jenjang', 'D3')->count(),
            'd4'    => ProgramStudi::where('jenjang', 'D4')->count(),
            's1'    => ProgramStudi::where('jenjang', 'S1')->count(),
            's2'    => ProgramStudi::where('jenjang', 'S2')->count(),
            's3'    => ProgramStudi::where('jenjang', 'S3')->count(),
        ];

        return view('master.program-studi.index', compact('programStudis', 'stats'));
    }

    public function create()
    {
        return view('master.program-studi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:20|unique:program_studi,kode_prodi',
            'nama_prodi' => 'required|string|max:255',
            'jenjang'    => 'required|in:D3,D4,S1,S2,S3',
            'fakultas'   => 'required|string|max:255',
        ]);

        ProgramStudi::create($validated);

        return redirect()->route('program-studi.index')
                         ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function show(ProgramStudi $programStudi)
    {
        return view('master.program-studi.show', compact('programStudi'));
    }

    public function edit(ProgramStudi $programStudi)
    {
        return view('master.program-studi.edit', compact('programStudi'));
    }

    public function update(Request $request, ProgramStudi $programStudi)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:20|unique:program_studi,kode_prodi,' . $programStudi->id,
            'nama_prodi' => 'required|string|max:255',
            'jenjang'    => 'required|in:D3,D4,S1,S2,S3',
            'fakultas'   => 'required|string|max:255',
        ]);

        $programStudi->update($validated);

        return redirect()->route('program-studi.show', $programStudi)
                         ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $programStudi)
{
    if ($programStudi->dosen()->count() > 0 || $programStudi->mahasiswa()->count() > 0) {
        return redirect()->route('program-studi.index')
                         ->with('error', 'Program studi tidak bisa dihapus karena masih memiliki data terkait.');
    }

    $programStudi->delete();

    return redirect()->route('program-studi.index')
                     ->with('success', 'Program studi berhasil dihapus.');
}
}