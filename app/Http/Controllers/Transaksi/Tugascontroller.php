<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\Tugas;
use App\Models\Transaksi\Kelas;
use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $tugasQuery = Tugas::with(['kelas.mataKuliah', 'kelas.dosen']);

        if (strtolower($user->role) === 'dosen') {
            $dosen = Dosen::where('user_id', $user->id)->firstOrFail();
            $tugasQuery->whereHas('kelas', fn($q) => $q->where('dosen_id', $dosen->id));
        }

        if ($request->filled('semester')) {
            $tugasQuery->whereHas('kelas.mataKuliah', function ($q) use ($request) {
                $q->where('semester', $request->semester);
            });
        }

        if ($request->filled('mahasiswa_nim')) {
            $tugasQuery->whereHas('kelas.krs', function ($q) use ($request) {
                $q->where('mahasiswa_nim', $request->mahasiswa_nim);
            });
        }

        $tugas = $tugasQuery->orderByDesc('tgl_diberikan')->get();

        $semester = $request->input('semester');
        $semesters = \App\Models\Master\MataKuliah::select('semester')->distinct()->pluck('semester')->sort()->values();
        $mahasiswaList = Mahasiswa::orderBy('nama')->get();

        $stats = [
            'total'   => $tugas->count(),
            'aktif'   => $tugas->filter(fn($t) => now()->lt($t->tgl_deadline))->count(),
            'selesai' => $tugas->filter(fn($t) => now()->gte($t->tgl_deadline))->count(),
        ];

        return view('transaksi.tugas.index', compact('tugas', 'stats', 'semester', 'semesters', 'mahasiswaList'));
    }

    public function create()
    {
        $user  = auth()->user();

        if (strtolower($user->role) === 'dosen') {
            $dosen  = Dosen::where('user_id', $user->id)->firstOrFail();
            $kelass = Kelas::with(['mataKuliah', 'dosen'])
                           ->where('dosen_id', $dosen->id)
                           ->orderBy('kode_kelas')
                           ->get();
        } else {
            $kelass = Kelas::with(['mataKuliah', 'dosen'])->orderBy('kode_kelas')->get();
        }

        return view('transaksi.tugas.create', compact('kelass'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id'      => 'required|exists:kelas,id',
            'judul_tugas'   => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'tgl_diberikan' => 'required|date',
            'tgl_deadline'  => 'required|date|after:tgl_diberikan',
            'bobot_nilai'   => 'required|integer|min:0|max:100',
        ]);

        Tugas::create($validated);

        return redirect()->route('tugas.index')
                         ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show(Tugas $tugas)
    {
        $tugas->load(['kelas.mataKuliah', 'kelas.dosen', 'kelas.ruangan']);
        return view('transaksi.tugas.show', compact('tugas'));
    }

    public function edit(Tugas $tugas)
    {
        $user = auth()->user();

        if (strtolower($user->role) === 'dosen') {
            $dosen  = Dosen::where('user_id', $user->id)->firstOrFail();
            $kelass = Kelas::with(['mataKuliah', 'dosen'])
                           ->where('dosen_id', $dosen->id)
                           ->orderBy('kode_kelas')
                           ->get();
        } else {
            $kelass = Kelas::with(['mataKuliah', 'dosen'])->orderBy('kode_kelas')->get();
        }

        return view('transaksi.tugas.edit', compact('tugas', 'kelass'));
    }

    public function update(Request $request, Tugas $tugas)
    {
        $validated = $request->validate([
            'kelas_id'      => 'required|exists:kelas,id',
            'judul_tugas'   => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'tgl_diberikan' => 'required|date',
            'tgl_deadline'  => 'required|date|after:tgl_diberikan',
            'bobot_nilai'   => 'required|integer|min:0|max:100',
        ]);

        $tugas->update($validated);

        return redirect()->route('tugas.index')
                         ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Tugas $tugas)
    {
        $tugas->delete();
        return redirect()->route('tugas.index')
                         ->with('success', 'Tugas berhasil dihapus.');
    }

    public function indexMahasiswa()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $kelasIds = $mahasiswa->krs()
                              ->where('status', 'Active')
                              ->pluck('kelas_id');

        $tugas = Tugas::with(['kelas.mataKuliah', 'kelas.dosen'])
                      ->whereIn('kelas_id', $kelasIds)
                      ->orderByDesc('tgl_deadline')
                      ->get();

        $stats = [
            'total'   => $tugas->count(),
            'aktif'   => $tugas->filter(fn($t) => now()->lt($t->tgl_deadline))->count(),
            'selesai' => $tugas->filter(fn($t) => now()->gte($t->tgl_deadline))->count(),
        ];

        return view('transaksi.tugas.mahasiswa', compact('tugas', 'stats', 'mahasiswa'));
    }
}