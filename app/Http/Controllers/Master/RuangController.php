<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Ruang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RuangController extends Controller
{
    public function index(Request $request)
    {
        $query = Ruang::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_ruangan', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_ruangan', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('gedung')) {
            $query->where('gedung', $request->gedung);
        }

        $ruang = $query->orderBy('gedung')->orderBy('kode_ruangan')->paginate(12)->withQueryString();

        // ✅ TAMBAH: ambil list gedung untuk dropdown filter di view
        $gedungList = Ruang::distinct()->orderBy('gedung')->pluck('gedung');

        $stats = [
            'total'           => Ruang::count(),
            'total_kapasitas' => Ruang::sum('kapasitas'),
            'max_kapasitas'   => Ruang::max('kapasitas') ?? 0,
            'avg_kapasitas'   => (int) Ruang::avg('kapasitas'),
        ];

        // ✅ TAMBAH: gedungList di compact
        return view('master.ruang.index', compact('ruang', 'stats', 'gedungList'));
    }

    public function create()
    {
        return view('master.ruang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_ruangan' => 'required|string|max:20|unique:ruang,kode_ruangan',
            'nama_ruangan' => 'required|string|max:100',
            'kapasitas'    => 'required|integer|min:1',
            'gedung'       => 'required|string|max:100',
            'fasilitas'    => 'nullable|string',
        ]);

        Ruang::create($request->only([
            'kode_ruangan', 'nama_ruangan', 'kapasitas', 'gedung', 'fasilitas'
        ]));

        return redirect()->route('ruang.index')
                         ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $ruang = Ruang::findOrFail($id);

        return view('master.ruang.show', compact('ruang'));
    }

    public function edit(int $id)
    {
        $ruang = Ruang::findOrFail($id);

        return view('master.ruang.edit', compact('ruang'));
    }

    public function update(Request $request, int $id)
    {
        $ruang = Ruang::findOrFail($id);

        $request->validate([
            'kode_ruangan' => ['required', 'string', 'max:20', Rule::unique('ruang', 'kode_ruangan')->ignore($id)],
            'nama_ruangan' => 'required|string|max:100',
            'kapasitas'    => 'required|integer|min:1',
            'gedung'       => 'required|string|max:100',
            'fasilitas'    => 'nullable|string',
        ]);

        $ruang->update($request->only([
            'kode_ruangan', 'nama_ruangan', 'kapasitas', 'gedung', 'fasilitas'
        ]));

        return redirect()->route('ruang.index')
                         ->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Ruang::findOrFail($id)->delete();

        return redirect()->route('ruang.index')
                         ->with('success', 'Ruangan berhasil dihapus.');
    }
}