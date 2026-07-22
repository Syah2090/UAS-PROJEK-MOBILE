<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\PengumpulanTugas;
use App\Models\Transaksi\Tugas;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\Krs;
use App\Models\Master\Mahasiswa;
use App\Models\Master\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PengumpulanTugasController extends Controller
{
    public function index(Request $request)
    {
        $semester = $request->input('semester');

        $tugasQuery = Tugas::with('kelas.mataKuliah')->orderByDesc('tgl_deadline');
        if ($semester) {
            $tugasQuery->whereHas('kelas.mataKuliah', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }
        $tugasList = $tugasQuery->get();

        $query = PengumpulanTugas::with(['tugas.kelas.mataKuliah', 'mahasiswa.programStudi'])
                                  ->orderByDesc('tgl_kumpul');

        if ($semester) {
            $query->whereHas('tugas.kelas.mataKuliah', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }

        if ($request->filled('tugas_id')) {
            $query->where('tugas_id', $request->tugas_id);
        }

        if ($request->filled('mahasiswa_nim')) {
            $query->where('mahasiswa_nim', $request->mahasiswa_nim);
        }

        if (strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();
            $query->where('mahasiswa_nim', $mahasiswa->nim);
        }

        $pengumpulan = $query->get();

        $stats = [
            'total'       => $pengumpulan->count(),
            'tepat_waktu' => $pengumpulan->where('status', 'Tepat_waktu')->count(),
            'terlambat'   => $pengumpulan->where('status', 'Terlambat')->count(),
            'sudah_nilai' => $pengumpulan->whereNotNull('nilai')->count(),
        ];

        $semesters = MataKuliah::distinct()->pluck('semester')->sort()->values();
        $mahasiswaList = Mahasiswa::orderBy('nama')->get();

        return view('transaksi.pengumpulan-tugas.index', compact('pengumpulan', 'tugasList', 'stats', 'semesters', 'semester', 'mahasiswaList'));
    }

    public function create()
    {
        $tugasList = Tugas::with('kelas.mataKuliah')->orderByDesc('tgl_deadline')->get();

        if (strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa') {
            $mahasiswas = Mahasiswa::where('user_id', auth()->id())->with('programStudi')->get();
            return view('transaksi.pengumpulan-tugas.create', compact('tugasList', 'mahasiswas'))
                ->with('isMahasiswa', true);
        }

        $mahasiswas = Mahasiswa::with('programStudi')->orderBy('nama')->get();
        return view('transaksi.pengumpulan-tugas.create', compact('tugasList', 'mahasiswas'));
    }

    public function store(Request $request)
    {
        if (strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();
            $request->merge(['mahasiswa_nim' => $mahasiswa->nim]);
        }

        $validated = $request->validate([
            'tugas_id'      => 'required|exists:tugas,id',
            'mahasiswa_nim' => 'required|exists:mahasiswa,nim',
            'file_tugas'    => 'nullable|file|max:10240',
            'tgl_kumpul'    => 'required|date',
            'nilai'         => 'nullable|numeric|min:0|max:100',
        ]);

        $existing = PengumpulanTugas::where('tugas_id', $validated['tugas_id'])
                                   ->where('mahasiswa_nim', $validated['mahasiswa_nim'])
                                   ->first();

        if ($existing) {
            $fileExists = $existing->file_tugas && Storage::disk('public')->exists($existing->file_tugas);
            if ($fileExists) {
                return back()->withErrors(['mahasiswa_nim' => 'Mahasiswa ini sudah mengumpulkan tugas tersebut.'])->withInput();
            }
            $existing->delete();
        }

        if ($request->hasFile('file_tugas')) {
            $validated['file_tugas'] = $request->file('file_tugas')->store('pengumpulan-tugas', 'public');
        }

        $tugas = Tugas::findOrFail($validated['tugas_id']);
        $validated['status'] = Carbon::parse($validated['tgl_kumpul'])->lte($tugas->tgl_deadline)
                                ? 'Tepat_waktu'
                                : 'Terlambat';

        PengumpulanTugas::create($validated);

        $route = strtolower(auth()->user()->role) === 'mahasiswa'
            ? 'pengumpulan-tugas.mahasiswa'
            : 'pengumpulan-tugas.index';

        return redirect()->route($route)
                         ->with('success', 'Pengumpulan tugas berhasil disimpan.');
    }

    public function indexMahasiswa()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $tugasList = Tugas::with('kelas.mataKuliah')->orderByDesc('tgl_deadline')->get();
        $pengumpulan = PengumpulanTugas::with(['tugas.kelas.mataKuliah', 'mahasiswa.programStudi'])
                                      ->where('mahasiswa_nim', $mahasiswa->nim)
                                      ->orderByDesc('tgl_kumpul')
                                      ->get();

        $stats = [
            'total'       => $pengumpulan->count(),
            'tepat_waktu' => $pengumpulan->where('status', 'Tepat_waktu')->count(),
            'terlambat'   => $pengumpulan->where('status', 'Terlambat')->count(),
            'sudah_nilai' => $pengumpulan->whereNotNull('nilai')->count(),
        ];

        $semesters = MataKuliah::distinct()->pluck('semester')->sort()->values();
        $semester = null;

        return view('transaksi.pengumpulan-tugas.index', compact('pengumpulan', 'tugasList', 'stats', 'semesters', 'semester'))
            ->with('isMahasiswa', true);
    }

    public function show(PengumpulanTugas $pengumpulan_tugas)
    {
        $pengumpulan_tugas->load(['tugas.kelas.mataKuliah', 'tugas.kelas.dosen', 'mahasiswa.programStudi']);
        return view('transaksi.pengumpulan-tugas.show', compact('pengumpulan_tugas'));
    }

    public function showMahasiswa(PengumpulanTugas $pengumpulan_tugas)
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();
        abort_unless($pengumpulan_tugas->mahasiswa_nim === $mahasiswa->nim, 403);

        $pengumpulan_tugas->load(['tugas.kelas.mataKuliah', 'tugas.kelas.dosen', 'mahasiswa.programStudi']);
        return view('transaksi.pengumpulan-tugas.show', compact('pengumpulan_tugas'));
    }

    public function edit(PengumpulanTugas $pengumpulan_tugas)
    {
        $tugasList  = Tugas::with('kelas.mataKuliah')->orderByDesc('tgl_deadline')->get();
        $mahasiswas = Mahasiswa::with('programStudi')->orderBy('nama')->get();
        return view('transaksi.pengumpulan-tugas.edit', compact('pengumpulan_tugas', 'tugasList', 'mahasiswas'));
    }

    public function update(Request $request, PengumpulanTugas $pengumpulan_tugas)
    {
        abort_unless(in_array(strtolower(auth()->user()->role), ['admin', 'dosen']), 403);
        $validated = $request->validate([
            'nilai'      => 'nullable|numeric|min:0|max:100',
            'file_tugas' => 'nullable|file|max:10240',
            'tgl_kumpul' => 'required|date',
        ]);

        if ($request->hasFile('file_tugas')) {
            if ($pengumpulan_tugas->file_tugas) {
                Storage::disk('public')->delete($pengumpulan_tugas->file_tugas);
            }
            $validated['file_tugas'] = $request->file('file_tugas')->store('pengumpulan-tugas', 'public');
        }

        $validated['status'] = Carbon::parse($validated['tgl_kumpul'])->lte($pengumpulan_tugas->tugas->tgl_deadline)
                                ? 'Tepat_waktu'
                                : 'Terlambat';

        $pengumpulan_tugas->update($validated);

        return redirect()->route('pengumpulan-tugas.show', $pengumpulan_tugas->id)
                         ->with('success', 'Data berhasil diperbarui.');
    }

    public function download($id)
    {
        $pengumpulan_tugas = PengumpulanTugas::findOrFail($id);

        if (strtolower(auth()->user()->role) === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();
            abort_unless($pengumpulan_tugas->mahasiswa_nim === $mahasiswa->nim, 403);
        }

        if (!$pengumpulan_tugas->file_tugas) {
            return back()->withErrors(['file' => 'File tugas tidak tersedia.']);
        }

        $disk = Storage::disk('public');
        $filePath = $pengumpulan_tugas->file_tugas;

        // Handle path tanpa prefix (data lama dari seeder)
        if (!$disk->exists($filePath)) {
            $withPrefix = 'pengumpulan-tugas/' . basename($filePath);
            if ($disk->exists($withPrefix)) {
                $filePath = $withPrefix;
            }
        }

        // Jika file benar-benar tak wujud, generate placeholder
        if (!$disk->exists($filePath)) {
            $filename = basename($filePath);
            $tugasJudul = $pengumpulan_tugas->tugas->judul_tugas ?? 'Tugas';
            $namaMhs = $pengumpulan_tugas->mahasiswa->nama ?? $pengumpulan_tugas->mahasiswa_nim;
            $content = "=== FILE CONTOH ===\n"
                     . "Tugas: {$tugasJudul}\n"
                     . "Mahasiswa: {$namaMhs}\n"
                     . "NIM: {$pengumpulan_tugas->mahasiswa_nim}\n"
                     . "Tanggal Kumpul: {$pengumpulan_tugas->tgl_kumpul}\n"
                     . "Status: {$pengumpulan_tugas->status}\n\n"
                     . "File ini adalah placeholder. File asli belum diupload.";
            $filePath = 'pengumpulan-tugas/' . $filename;
            $disk->put($filePath, $content);
        }

        return $disk->download($filePath, basename($filePath));
    }

    public function destroy(PengumpulanTugas $pengumpulan_tugas)
    {
        if ($pengumpulan_tugas->file_tugas) {
            Storage::disk('public')->delete($pengumpulan_tugas->file_tugas);
        }
        $pengumpulan_tugas->delete();
        return redirect()->route('pengumpulan-tugas.index')
                         ->with('success', 'Data pengumpulan berhasil dihapus.');
    }

    public function inputNilai(Request $request, PengumpulanTugas $pengumpulan_tugas)
    {
        abort_unless(in_array(strtolower(auth()->user()->role), ['admin', 'dosen']), 403);
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        // Simpan ke pengumpulan_tugas
        $pengumpulan_tugas->update(['nilai' => $request->nilai]);

        // Cari KRS mahasiswa di kelas tugas ini
        $krs = Krs::where('mahasiswa_nim', $pengumpulan_tugas->mahasiswa_nim)
                  ->where('kelas_id', $pengumpulan_tugas->tugas->kelas_id)
                  ->first();

        if ($krs) {
            $nilai_akhir = (float) $request->nilai;
            $grade       = $this->hitungGrade($nilai_akhir);
            $status      = $nilai_akhir >= 60 ? 'Lulus' : 'Tidak Lulus';

            Nilai::updateOrCreate(
                ['krs_id' => $krs->id],
                [
                    'nilai_akhir' => $nilai_akhir,
                    'grade'       => $grade,
                    'status'      => $status,
                ]
            );
        }

        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    private function hitungGrade(float $nilai): string
    {
        return match(true) {
            $nilai >= 85 => 'A',
            $nilai >= 80 => 'B+',
            $nilai >= 75 => 'B',
            $nilai >= 70 => 'C+',
            $nilai >= 60 => 'C',
            $nilai >= 50 => 'D',
            default      => 'E',
        };
    }
}