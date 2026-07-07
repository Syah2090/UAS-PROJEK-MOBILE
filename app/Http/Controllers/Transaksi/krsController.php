<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Kelas;
use App\Models\Transaksi\Nilai;
use App\Models\Master\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KrsController extends Controller
{
    public function index(Request $request)
    {
        $query = Krs::with(['mahasiswa', 'kelas.mataKuliah', 'kelas.dosen']);

        if (strtolower(trim(auth()->user()->role ?? '')) === 'dosen') {
            $dosen = auth()->user()->dosen;
            if ($dosen) {
                $query->whereHas('kelas', function ($query) use ($dosen) {
                    $query->where('dosen_id', $dosen->id);
                });
            } else {
                $query->whereRaw('0 = 1');
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('mahasiswa_nim')) {
            $query->where('mahasiswa_nim', $request->mahasiswa_nim);
        }
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $krs = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'    => Krs::count(),
            'active'   => Krs::where('status', 'Active')->count(),
            'inactive' => Krs::where('status', 'Inactive')->count(),
        ];

        return view('transaksi.krs.index', compact('krs', 'stats'));
    }

    // ── Mahasiswa: lihat KRS sendiri ──────────────────────────────────────────
    public function indexMahasiswa()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $krs = Krs::with([
                'kelas.mataKuliah',
                'kelas.dosen',
                'kelas.ruangan',
            ])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->latest()
            ->get();

        $stats = [
            'total'    => $krs->count(),
            'active'   => $krs->where('status', 'Active')->count(),
            'inactive' => $krs->where('status', 'Inactive')->count(),
        ];

        $pageTitle = 'KRS Saya';
        $pageDescription = 'Ini adalah daftar mata kuliah yang telah kamu daftarkan. Hubungi admin jika ada kesalahan data.';

        return view('transaksi.krs.mahasiswa', compact('krs', 'mahasiswa', 'stats', 'pageTitle', 'pageDescription'));
    }

    public function indexMahasiswaKelas()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $krs = Krs::with([
                'kelas.mataKuliah',
                'kelas.dosen',
                'kelas.ruangan',
            ])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->where('status', 'Active')
            ->latest()
            ->get();

        $stats = [
            'total'    => $krs->count(),
            'active'   => $krs->count(),
            'inactive' => 0,
        ];

        $pageTitle = 'Kelas Saya';
        $pageDescription = 'Halaman ini hanya menampilkan kelas yang sedang kamu ikuti dengan KRS berstatus aktif. Untuk melihat semua KRS yang pernah kamu daftarkan, buka menu KRS Saya.';

        return view('transaksi.krs.mahasiswa', compact('krs', 'mahasiswa', 'stats', 'pageTitle', 'pageDescription'));
    }

    public function createMahasiswa()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $kelas = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])
            ->whereHas('mataKuliah', function ($query) use ($mahasiswa) {
                $query->where('semester', $mahasiswa->semester);
            })
            ->orderBy('kode_kelas')
            ->get();

        return view('transaksi.krs.create', compact('mahasiswa', 'kelas'))
            ->with('isMahasiswa', true);
    }

    public function create()
    {
        if (strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();
            $kelas     = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])->orderBy('kode_kelas')->get();

            return view('transaksi.krs.create', compact('mahasiswa', 'kelas'))
                ->with('isMahasiswa', true);
        }

        $mahasiswa = Mahasiswa::with('programStudi')->orderBy('nama')->get();
        $kelas     = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])->orderBy('kode_kelas')->get();

        return view('transaksi.krs.create', compact('mahasiswa', 'kelas'));
    }

    public function store(Request $request)
    {
        if (strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();
            $request->merge([
                'mahasiswa_nim' => $mahasiswa->nim,
                'status'        => 'Inactive',
            ]);
        }

        $validated = $request->validate([
            'mahasiswa_nim' => [
                'required', 'string', 'exists:mahasiswa,nim',
            ],
            'kelas_id' => [
                'required', 'integer', 'exists:kelas,id',
                // ✅ FIX: cek kombinasi mahasiswa_nim + kelas_id belum ada
                Rule::unique('krs', 'kelas_id')->where(
                    fn($q) => $q->where('mahasiswa_nim', $request->mahasiswa_nim)
                ),
            ],
            'tgl_daftar' => 'required|date',
            'status'     => ['required', Rule::in(['Active', 'Inactive'])],
        ], [
            'mahasiswa_nim.required' => 'Mahasiswa wajib dipilih.',
            'mahasiswa_nim.exists'   => 'Mahasiswa tidak ditemukan.',
            'kelas_id.required'      => 'Kelas wajib dipilih.',
            'kelas_id.exists'        => 'Kelas tidak ditemukan.',
            'kelas_id.unique'        => 'Mahasiswa sudah terdaftar di kelas ini.',
            'tgl_daftar.required'    => 'Tanggal daftar wajib diisi.',
            'tgl_daftar.date'        => 'Format tanggal tidak valid.',
            'status.required'        => 'Status wajib dipilih.',
            'status.in'              => 'Status tidak valid.',
        ]);

        $krs = Krs::create($validated);

        return redirect()->route(
            strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa' ? 'krs.show.mahasiswa' : 'krs.show',
            $krs->id
        )->with('success', 'KRS berhasil ditambahkan.');
    }

    public function show(Krs $krs)
    {
        $krs->load([
            'mahasiswa.programStudi',
            'kelas.mataKuliah',
            'kelas.dosen',
            'kelas.ruangan',
        ]);

        $semesterStats = $this->calculateMahasiswaKelayakan($krs->mahasiswa);

        return view('transaksi.krs.show', compact('krs', 'semesterStats'));
    }

    public function edit(Krs $krs)
    {
        $mahasiswas = Mahasiswa::with('programStudi')->orderBy('nama')->get();
        $kelass     = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])->orderBy('kode_kelas')->get();

        return view('transaksi.krs.edit', compact('krs', 'mahasiswas', 'kelass'));
    }

    public function update(Request $request, Krs $krs)
    {
        $validated = $request->validate([
            'mahasiswa_nim' => [
                'required', 'string', 'exists:mahasiswa,nim',
            ],
            'kelas_id' => [
                'required', 'integer', 'exists:kelas,id',
                // ✅ ignore record saat ini supaya update tidak false-positive
                Rule::unique('krs', 'kelas_id')->where(
                    fn($q) => $q->where('mahasiswa_nim', $request->mahasiswa_nim)
                )->ignore($krs->id),
            ],
            'tgl_daftar' => 'required|date',
            'status'     => ['required', Rule::in(['Active', 'Inactive'])],
        ], [
            'mahasiswa_nim.required' => 'Mahasiswa wajib dipilih.',
            'mahasiswa_nim.exists'   => 'Mahasiswa tidak ditemukan.',
            'kelas_id.required'      => 'Kelas wajib dipilih.',
            'kelas_id.exists'        => 'Kelas tidak ditemukan.',
            'kelas_id.unique'        => 'Mahasiswa sudah terdaftar di kelas ini.',
            'tgl_daftar.required'    => 'Tanggal daftar wajib diisi.',
            'tgl_daftar.date'        => 'Format tanggal tidak valid.',
            'status.required'        => 'Status wajib dipilih.',
            'status.in'              => 'Status tidak valid.',
        ]);

        $krs->update($validated);

        return redirect()->route('krs.show', $krs->id)
                         ->with('success', 'KRS berhasil diperbarui.');
    }

    public function validateKrs(Request $request, Krs $krs)
    {
        if (strtolower(trim(auth()->user()->role ?? '')) === 'dosen') {
            $dosen = auth()->user()->dosen;
            $krs->load('kelas.dosen');

            if (!$dosen || $krs->kelas->dosen->id !== $dosen->id) {
                abort(403);
            }
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        if ($validated['status'] === 'Active') {
            $semesterStats = $this->calculateMahasiswaKelayakan($krs->mahasiswa);

            if (!$semesterStats['eligible']) {
                return redirect()->back()->with('error', 'Mahasiswa belum memenuhi syarat IPK/SKS cumulative untuk mengambil mata kuliah semester depan.');
            }
        }

        $krs->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'KRS berhasil divalidasi.');
    }

    private function calculateMahasiswaKelayakan(Mahasiswa $mahasiswa): array
    {
        $krsIds = $mahasiswa->krs()->pluck('id');

        $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
            ->whereIn('krs_id', $krsIds)
            ->get();

        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0.0;
        $totalSks = 0;
        $sksLulus = 0;

        foreach ($nilaiSaya as $nilai) {
            $sks = $nilai->krs->kelas->mataKuliah->sks ?? 0;

            if (isset($gradeWeights[$nilai->grade])) {
                $totalWeighted += $gradeWeights[$nilai->grade] * $sks;
                $totalSks += $sks;
            }

            if ($nilai->status === 'Lulus') {
                $sksLulus += $sks;
            }
        }

        $totalTidakLulus = $nilaiSaya->where('status', 'Tidak Lulus')->count();
        $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
        $sksPct = $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0;

        return [
            'ipk'          => $ipk,
            'total_sks'    => $totalSks,
            'sks_lulus'    => $sksLulus,
            'sks_pct'      => $sksPct,
            'tidak_lulus'  => $totalTidakLulus,
            'eligible'     => $ipk >= 2.75 && $sksPct >= 80 && $totalTidakLulus === 0,
        ];
    }

    public function destroy(Krs $krs)
    {
        $krs->delete();

        return redirect()->route('krs.index')
                         ->with('success', 'KRS berhasil dihapus.');
    }
}