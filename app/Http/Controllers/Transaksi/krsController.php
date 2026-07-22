<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\Krs;
use App\Models\Transaksi\Kelas;
use App\Models\Transaksi\Nilai;
use App\Models\Transaksi\Kelayakan;
use App\Services\FuzzyKelayakan;
use App\Services\BatasSksService;
use App\Services\PrasyaratService;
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
        if ($request->filled('semester')) {
            $query->whereHas('kelas.mataKuliah', function ($q) use ($request) {
                $q->where('semester', $request->semester);
            });
        }

        $krs = $query->latest()->paginate(15)->withQueryString();

        $semester = $request->input('semester');
        $semesters = \App\Models\Master\MataKuliah::select('semester')->distinct()->pluck('semester')->sort()->values();
        $mahasiswaList = Mahasiswa::orderBy('nama')->get();
        $statsQuery = Krs::when($semester, function ($q) use ($semester) {
            $q->whereHas('kelas.mataKuliah', fn($sq) => $sq->where('semester', $semester));
        })->when($request->filled('mahasiswa_nim'), fn($q) => $q->where('mahasiswa_nim', $request->mahasiswa_nim));

        $stats = [
            'total'    => (clone $statsQuery)->count(),
            'active'   => (clone $statsQuery)->where('status', 'Active')->count(),
            'inactive' => (clone $statsQuery)->where('status', 'Inactive')->count(),
        ];

        return view('transaksi.krs.index', compact('krs', 'stats', 'semester', 'semesters', 'mahasiswaList'));
    }

    // ── Mahasiswa: lihat KRS sendiri ──────────────────────────────────────────
    public function indexMahasiswa(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $semesterDipilih = (int) $request->input('semester', $mahasiswa->semester);

        $krs = Krs::with([
                'kelas.mataKuliah',
                'kelas.dosen',
                'kelas.ruangan',
            ])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->whereHas('kelas.mataKuliah', function ($q) use ($semesterDipilih) {
                $q->where('semester', $semesterDipilih);
            })
            ->latest()
            ->get();

        $stats = [
            'total'    => $krs->count(),
            'active'   => $krs->where('status', 'Active')->count(),
            'inactive' => $krs->where('status', 'Inactive')->count(),
        ];
        $fuzzy = new FuzzyKelayakan();

        $totalTidakLulus = Nilai::whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $mahasiswa->nim))
            ->where('status', 'Tidak Lulus')
            ->count();

        $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
            ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $mahasiswa->nim))
            ->get()
            ->filter(function ($n) use ($semesterDipilih) {
                return ($n->krs->kelas->mataKuliah->semester ?? 0) <= $semesterDipilih;
            });

        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0.0;
        $totalSks = 0;
        $sksLulus = 0;

        foreach ($nilaiSaya as $n) {
            $sks = $n->krs->kelas->mataKuliah->sks ?? 0;
            if (isset($gradeWeights[$n->grade])) {
                $totalWeighted += $gradeWeights[$n->grade] * $sks;
                $totalSks += $sks;
            }
            if ($n->status === 'Lulus') {
                $sksLulus += $sks;
            }
        }

        $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
        $sksPct = $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0;
        $hasilFuzzy = $fuzzy->hitung($ipk, $sksPct, $totalTidakLulus);

        $kelayakan = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('semester', $semesterDipilih)
            ->first();

        $semesterOptions = [4, 5];

        if (!in_array((int) $semesterDipilih, $semesterOptions)) {
            $semesterDipilih = $mahasiswa->semester >= 5 ? 5 : 4;
        }

        $pageTitle = 'KRS Saya';
        $pageDescription = 'Ini adalah daftar mata kuliah yang telah kamu daftarkan. Hubungi admin jika ada kesalahan data.';

        return view('transaksi.krs.mahasiswa', compact(
            'krs', 'mahasiswa', 'stats', 'pageTitle', 'pageDescription',
            'semesterOptions', 'semesterDipilih', 'hasilFuzzy', 'kelayakan', 'ipk', 'sksPct', 'totalSks', 'sksLulus'
        ));
    }

    public function indexMahasiswaKelas(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $semesterDipilih = (int) $request->input('semester', $mahasiswa->semester);

        $krs = Krs::with([
                'kelas.mataKuliah',
                'kelas.dosen',
                'kelas.ruangan',
            ])
            ->where('mahasiswa_nim', $mahasiswa->nim)
            ->where('status', 'Active')
            ->whereHas('kelas.mataKuliah', function ($q) use ($semesterDipilih) {
                $q->where('semester', $semesterDipilih);
            })
            ->latest()
            ->get();

        $stats = [
            'total'    => $krs->count(),
            'active'   => $krs->count(),
            'inactive' => 0,
        ];

        $semesterOptions = $this->getEligibleSemesterOptions($mahasiswa);
        $semesterDipilih = (int) request('semester', $mahasiswa->semester);

        if (!in_array($semesterDipilih, $semesterOptions)) {
            $semesterDipilih = $mahasiswa->semester;
        }

        $fuzzy = new FuzzyKelayakan();
        $totalTidakLulus = Nilai::whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $mahasiswa->nim))
            ->where('status', 'Tidak Lulus')
            ->count();

        $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
            ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $mahasiswa->nim))
            ->get()
            ->filter(function ($n) use ($semesterDipilih) {
                return ($n->krs->kelas->mataKuliah->semester ?? 0) <= $semesterDipilih;
            });

        $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
        $totalWeighted = 0.0;
        $totalSks = 0;
        $sksLulus = 0;

        foreach ($nilaiSaya as $n) {
            $sks = $n->krs->kelas->mataKuliah->sks ?? 0;
            if (isset($gradeWeights[$n->grade])) {
                $totalWeighted += $gradeWeights[$n->grade] * $sks;
                $totalSks += $sks;
            }
            if ($n->status === 'Lulus') {
                $sksLulus += $sks;
            }
        }

        $ipk = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
        $sksPct = $totalSks > 0 ? round($sksLulus / $totalSks * 100) : 0;
        $hasilFuzzy = $fuzzy->hitung($ipk, $sksPct, $totalTidakLulus);

        $kelayakan = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('semester', $semesterDipilih)
            ->first();

        $pageTitle = 'Kelas Saya';
        $pageDescription = 'Halaman ini hanya menampilkan kelas yang sedang kamu ikuti dengan KRS berstatus aktif. Untuk melihat semua KRS yang pernah kamu daftarkan, buka menu KRS Saya.';

        return view('transaksi.krs.mahasiswa', compact(
            'krs', 'mahasiswa', 'stats', 'pageTitle', 'pageDescription',
            'semesterOptions', 'semesterDipilih', 'hasilFuzzy', 'kelayakan', 'ipk', 'sksPct', 'totalSks', 'sksLulus'
        ));
    }

    public function createMahasiswa()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();
        $nim = $mahasiswa->nim;

        $eligibleSemesters = $this->getEligibleSemesterOptions($mahasiswa);
        $nextSemester = $mahasiswa->semester + 1;
        $isEligibleForNext = in_array($nextSemester, $eligibleSemesters);

        $prasyaratService = new PrasyaratService();

        $mkGagal = Nilai::with('krs.kelas.mataKuliah')
            ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $nim))
            ->where('status', 'Tidak Lulus')
            ->get()
            ->filter(fn($n) => ($n->krs->kelas->mataKuliah->semester ?? 0) < $nextSemester)
            ->map(fn($n) => $n->krs->kelas->mataKuliah)
            ->unique('id')
            ->values();

        $gagalIds = $mkGagal->pluck('id');

        $kelasBaru = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])
            ->whereHas('mataKuliah', fn($q) => $q->where('semester', $nextSemester))
            ->orderBy('kode_kelas')
            ->get();

        $lockedMkIds = [];
        if ($isEligibleForNext) {
            foreach ($kelasBaru as $k) {
                $belumLulus = $prasyaratService->getPrasyaratBelumLulus($k->mataKuliah, $nim);
                if (!empty($belumLulus)) {
                    $lockedMkIds[$k->mata_kuliah_id] = collect($belumLulus)->pluck('nama_mk')->implode(', ');
                }
            }
        }

        $ipk = $this->calculateMahasiswaKelayakan($mahasiswa)['ipk'];
        $maksSks = $isEligibleForNext ? (new BatasSksService())->getMaksSks($ipk) : 0;
        $sksUlang = $mkGagal->sum('sks');

        return view('transaksi.krs.create', compact(
            'mahasiswa', 'kelasBaru', 'mkGagal', 'gagalIds', 'lockedMkIds',
            'maksSks', 'sksUlang', 'isEligibleForNext', 'nextSemester'
        ))->with('isMahasiswa', true);
    }

    public function create()
    {
        if (strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa') {
            return $this->createMahasiswa();
        }

        $mahasiswa = Mahasiswa::with('programStudi')->orderBy('nama')->get();
        $kelas     = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])->orderBy('kode_kelas')->get();

        return view('transaksi.krs.create', compact('mahasiswa', 'kelas'));
    }

    public function store(Request $request)
    {
        if (strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();
            $nim = $mahasiswa->nim;

            $request->merge([
                'mahasiswa_nim' => $nim,
                'status'        => 'Inactive',
            ]);

            $eligibleSemesters = $this->getEligibleSemesterOptions($mahasiswa);
            $nextSemester = $mahasiswa->semester + 1;

            if (!in_array($nextSemester, $eligibleSemesters)) {
                return redirect()->back()->with('error', 'Anda belum memenuhi syarat untuk mengambil semester ' . $nextSemester . '. Selesaikan mata kuliah wajib ulang terlebih dahulu.');
            }

            $prasyaratService = new PrasyaratService();
            $mkGagalIds = Nilai::with('krs.kelas.mataKuliah')
                ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $nim))
                ->where('status', 'Tidak Lulus')
                ->get()
                ->filter(fn($n) => ($n->krs->kelas->mataKuliah->semester ?? 0) < $nextSemester)
                ->map(fn($n) => $n->krs->kelas->mata_kuliah_id)
                ->unique()
                ->values()
                ->toArray();

            $selectedKelasIds = $request->input('kelas_ids', []);
            if ($request->has('kelas_id') && !in_array($request->kelas_id, $selectedKelasIds)) {
                $selectedKelasIds[] = $request->kelas_id;
            }

            $allKelasIds = array_unique(array_merge($mkGagalIds, $selectedKelasIds));

            if (empty($selectedKelasIds)) {
                return redirect()->back()->with('error', 'Pilih minimal satu mata kuliah semester baru.');
            }

            foreach ($selectedKelasIds as $kid) {
                $k = Kelas::with('mataKuliah')->find($kid);
                if (!$k) continue;
                if (!in_array($k->mataKuliah->semester ?? 0, $eligibleSemesters)) {
                    return redirect()->back()->with('error', "Mata kuliah {$k->mataKuliah->nama_mk} bukan dari semester yang diizinkan.");
                }
                $belumLulus = $prasyaratService->getPrasyaratBelumLulus($k->mataKuliah, $nim);
                if (!empty($belumLulus)) {
                    $namaPrasyarat = collect($belumLulus)->pluck('nama_mk')->implode(', ');
                    return redirect()->back()->with('error', "{$k->mataKuliah->nama_mk} membutuhkan prasyarat yang belum lulus: {$namaPrasyarat}.");
                }
            }

            $batasSks = new BatasSksService();
            $gradeWeights = ['A' => 4.0, 'B+' => 3.5, 'B' => 3.0, 'C+' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
            $totalWeighted = 0.0;
            $totalSks = 0;
            $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
                ->whereHas('krs', fn($q) => $q->where('mahasiswa_nim', $nim))
                ->get();
            foreach ($nilaiSaya as $n) {
                $sks = $n->krs->kelas->mataKuliah->sks ?? 0;
                if (isset($gradeWeights[$n->grade])) {
                    $totalWeighted += $gradeWeights[$n->grade] * $sks;
                    $totalSks += $sks;
                }
            }
            $ipkTerbaru = $totalSks > 0 ? round($totalWeighted / $totalSks, 2) : 0;
            $maksSks = $batasSks->getMaksSks($ipkTerbaru);

            $sksTerdaftar = $batasSks->getSksTerdaftarDiSemester($nim, $nextSemester);
            $sksUlang = 0;
            foreach ($mkGagalIds as $mkId) {
                $mk = \App\Models\Master\MataKuliah::find($mkId);
                $sksUlang += $mk->sks ?? 0;
            }
            $sksBaru = 0;
            foreach ($selectedKelasIds as $kid) {
                $k = Kelas::with('mataKuliah')->find($kid);
                $sksBaru += $k->mataKuliah->sks ?? 0;
            }

            $totalPermintaan = $sksTerdaftar + $sksUlang + $sksBaru;
            if ($totalPermintaan > $maksSks) {
                return redirect()->back()->with('error', "Batas SKS semester ini adalah {$maksSks} SKS (IPK: {$ipkTerbaru}). SKS terdaftar: {$sksTerdaftar}, SKS ulang: {$sksUlang}, SKS baru: {$sksBaru}. Total: {$totalPermintaan} SKS melebihi batas.");
            }

            $created = [];
            foreach ($allKelasIds as $kid) {
                $existing = Krs::where('mahasiswa_nim', $nim)->where('kelas_id', $kid)->first();
                if ($existing) {
                    $created[] = $existing;
                    continue;
                }
                $isUlang = in_array($kid, $mkGagalIds);
                $created[] = Krs::create([
                    'mahasiswa_nim' => $nim,
                    'kelas_id'      => $kid,
                    'tgl_daftar'    => now()->toDateString(),
                    'status'        => 'Inactive',
                ]);
            }

            $first = $created[0] ?? null;
            return redirect()->route('krs.show.mahasiswa', $first?->id ?? 0)
                ->with('success', 'KRS berhasil ditambahkan. Menunggu validasi dosen.');
        }

        $validated = $request->validate([
            'mahasiswa_nim' => [
                'required', 'string', 'exists:mahasiswa,nim',
            ],
            'kelas_id' => [
                'required', 'integer', 'exists:kelas,id',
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

        $kelas = Kelas::with('mataKuliah')->find($validated['kelas_id']);
        $mahasiswaTarget = Mahasiswa::where('nim', $validated['mahasiswa_nim'])->firstOrFail();

        $eligibleSemesters = $this->getEligibleSemesterOptions($mahasiswaTarget);
        if ($kelas && !in_array($kelas->mataKuliah->semester ?? 0, $eligibleSemesters)) {
            return redirect()->back()->with('error', "Mahasiswa {$mahasiswaTarget->nama} tidak memenuhi syarat untuk mengambil mata kuliah semester {$kelas->mataKuliah->semester}. Hanya dapat mengambil semester: " . implode(', ', $eligibleSemesters) . ".");
        }

        $krs = Krs::create($validated);

        return redirect()->route(
            strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa' ? 'krs.show.mahasiswa' : 'krs.show',
            $krs->id
        )->with('success', 'KRS berhasil ditambahkan.');
    }

    public function show(Krs $krs, Request $request)
    {
        $krs->load([
            'mahasiswa.programStudi',
            'kelas.mataKuliah',
            'kelas.dosen',
            'kelas.ruangan',
        ]);

        $semesterDipilih = $request->input('semester', $krs->mahasiswa->semester);

        $semesterStats = $this->calculateMahasiswaKelayakan($krs->mahasiswa, $semesterDipilih);

        $kelayakan = Kelayakan::where('mahasiswa_nim', $krs->mahasiswa_nim)
            ->where('semester', $semesterDipilih)
            ->first();

        $semesterOptions = $this->getEligibleSemesterOptions($krs->mahasiswa);

        if (!in_array((int) $semesterDipilih, $semesterOptions)) {
            $semesterDipilih = $krs->mahasiswa->semester;
        }

        return view('transaksi.krs.show', compact('krs', 'semesterStats', 'kelayakan', 'semesterOptions', 'semesterDipilih'));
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
'status'     => ['required', Rule::in(['Pending', 'Active', 'Inactive', 'Rejected'])],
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

    private function calculateMahasiswaKelayakan(Mahasiswa $mahasiswa, ?int $semester = null): array
    {
        $semesterTarget = $semester ?? $mahasiswa->semester;

        $krsIds = $mahasiswa->krs()->pluck('id');

        $nilaiSaya = Nilai::with('krs.kelas.mataKuliah')
            ->whereIn('krs_id', $krsIds)
            ->get()
            ->filter(function ($n) use ($semesterTarget) {
                return ($n->krs->kelas->mataKuliah->semester ?? 0) <= $semesterTarget;
            });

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

        $kelayakan = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('semester', $semesterTarget)
            ->first();

        $fuzzy = new FuzzyKelayakan();
        $hasilFuzzy = $fuzzy->hitung($ipk, $sksPct, $totalTidakLulus);

        if ($kelayakan && $kelayakan->keputusan) {
            $eligible = $kelayakan->keputusan === 'Lulus';
        } else {
            $eligible = $hasilFuzzy['rekomendasi'] === 'Lulus';
        }

        return [
            'ipk'              => $ipk,
            'total_sks'        => $totalSks,
            'sks_lulus'        => $sksLulus,
            'sks_pct'          => $sksPct,
            'tidak_lulus'      => $totalTidakLulus,
            'eligible'         => $eligible,
            'keputusan_dosen'  => $kelayakan?->keputusan,
            'decided_at'       => $kelayakan?->decided_at,
            'fuzzy_score'      => $hasilFuzzy['score'],
            'fuzzy_rekomendasi'=> $hasilFuzzy['rekomendasi'],
        ];
    }

    /**
     * Get eligible semester options for a mahasiswa based on kelayakan.
     * Mahasiswa can always see their current semester.
     * To see next semester (e.g. semester 5), they must have kelayakan keputusan = 'Lulus'.
     */
    private function getEligibleSemesterOptions(Mahasiswa $mahasiswa): array
    {
        $currentSemester = $mahasiswa->semester;
        $nextSemester = $currentSemester + 1;

        $kelayakanNext = Kelayakan::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('semester', $nextSemester)
            ->first();

        $isEligibleForNext = false;

        if ($kelayakanNext && $kelayakanNext->keputusan) {
            $isEligibleForNext = $kelayakanNext->keputusan === 'Lulus';
        } else {
            $fuzzy = new FuzzyKelayakan();
            $stats = $this->calculateMahasiswaKelayakan($mahasiswa, $currentSemester);
            $isEligibleForNext = $stats['eligible'];
        }

        if ($isEligibleForNext) {
            return [$nextSemester];
        }

        return [$currentSemester];
    }

    public function destroy(Krs $krs)
    {
        $krs->delete();

        return redirect()->route('krs.index')
                         ->with('success', 'KRS berhasil dihapus.');
    }
}