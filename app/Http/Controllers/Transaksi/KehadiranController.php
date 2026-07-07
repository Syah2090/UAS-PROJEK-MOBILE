<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\Kehadiran;
use App\Models\Transaksi\Kelas;
use App\Models\Master\Mahasiswa;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KehadiranController extends Controller
{
    /**
     * Daftar rekapitulasi kehadiran per kelas
     */
    public function index(Request $request)
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen'])
                      ->orderBy('kode_kelas')
                      ->get();

        $stats = [
            'total'  => Kehadiran::count(),
            'hadir'  => Kehadiran::where('status', 'Hadir')->count(),
            'izin'   => Kehadiran::where('status', 'Izin')->count(),
            'sakit'  => Kehadiran::where('status', 'Sakit')->count(),
            'alpha'  => Kehadiran::where('status', 'Alpha')->count(),
        ];

        return view('transaksi.kehadiran.index', compact('kelas', 'stats'));
    }

    /**
     * Form absensi — pilih kelas & tanggal, lalu isi status tiap mahasiswa
     */
    public function create(Request $request)
    {
        $kelas    = Kelas::with(['mataKuliah', 'dosen'])->orderBy('kode_kelas')->get();
        $selected = null;
        $mahasiswas = collect();
        $existing   = collect();
        $tanggal    = $request->tanggal ?? Carbon::today()->toDateString();

        if ($request->filled('kelas_id')) {
            $selected = Kelas::with([
                'mataKuliah', 'dosen', 'ruangan',
                'krs.mahasiswa',
            ])->findOrFail($request->kelas_id);

            // Ambil mahasiswa yang terdaftar di kelas ini via KRS aktif
            $mahasiswas = $selected->krs
                            ->where('status', 'Active')
                            ->pluck('mahasiswa')
                            ->filter();

            // Cek kehadiran yang sudah ada untuk tanggal ini
            $existing = Kehadiran::where('kelas_id', $request->kelas_id)
                                  ->where('tanggal', $tanggal)
                                  ->get()
                                  ->keyBy('mahasiswa_nim');
        }

        return view('transaksi.kehadiran.create', compact(
            'kelas', 'selected', 'mahasiswas', 'existing', 'tanggal'
        ));
    }

    /**
     * Simpan absensi (bulk insert/update)
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'   => 'required|exists:kelas,id',
            'tanggal'    => 'required|date',
            'absensi'    => 'required|array',
            'absensi.*.mahasiswa_nim' => 'required|exists:mahasiswa,nim',
            'absensi.*.status'       => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        $kelasId = $request->kelas_id;
        $tanggal = $request->tanggal;
        $now     = Carbon::now();

        foreach ($request->absensi as $item) {
            Kehadiran::updateOrCreate(
                [
                    'kelas_id'      => $kelasId,
                    'mahasiswa_nim' => $item['mahasiswa_nim'],
                    'tanggal'       => $tanggal,
                ],
                [
                    'status'      => $item['status'],
                    'keterangan'  => $item['keterangan'] ?? null,
                    'tgl_absen'   => $now,
                ]
            );
        }

        return redirect()
            ->route('kehadiran.show', ['kelas_id' => $kelasId, 'tanggal' => $tanggal])
            ->with('success', 'Absensi berhasil disimpan.');
    }

    /**
     * Detail absensi per kelas per tanggal
     */
    public function show(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal'  => 'required|date',
        ]);

        $kelas = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])->findOrFail($request->kelas_id);
        $tanggal = $request->tanggal;

        $kehadiran = Kehadiran::with('mahasiswa.programStudi')
                              ->where('kelas_id', $request->kelas_id)
                              ->where('tanggal', $tanggal)
                              ->get();

        $rekap = [
            'hadir' => $kehadiran->where('status', 'Hadir')->count(),
            'izin'  => $kehadiran->where('status', 'Izin')->count(),
            'sakit' => $kehadiran->where('status', 'Sakit')->count(),
            'alpha' => $kehadiran->where('status', 'Alpha')->count(),
            'total' => $kehadiran->count(),
        ];

        return view('transaksi.kehadiran.show', compact('kelas', 'tanggal', 'kehadiran', 'rekap'));
    }

    /**
     * Rekap kehadiran per kelas (semua tanggal)
     */
    public function rekap(Request $request, $kelas_id)
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen', 'krs.mahasiswa'])->findOrFail($kelas_id);

        $tanggalList = Kehadiran::where('kelas_id', $kelas_id)
                                 ->select('tanggal')
                                 ->distinct()
                                 ->orderBy('tanggal', 'desc')
                                 ->pluck('tanggal')
                                 ->map(fn($tgl) => \Carbon\Carbon::parse($tgl)->toDateString());

        $kehadiran = Kehadiran::with('mahasiswa')
                               ->where('kelas_id', $kelas_id)
                               ->orderBy('tanggal')
                               ->get()
                               ->groupBy('mahasiswa_nim')
                               ->map(function ($records) {
                                   return $records->keyBy(fn($record) => optional($record->tanggal)->toDateString());
                               });

        return view('transaksi.kehadiran.rekap', compact('kelas', 'tanggalList', 'kehadiran'));
    }

    /**
     * Rekap kehadiran untuk mahasiswa yang sedang login
     */
    public function indexMahasiswa(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->firstOrFail();

        $kehadiran = Kehadiran::with(['kelas.mataKuliah', 'kelas.dosen'])
                              ->where('mahasiswa_nim', $mahasiswa->nim)
                              ->orderBy('tanggal', 'desc')
                              ->get();

        $rekap = [
            'hadir' => $kehadiran->where('status', 'Hadir')->count(),
            'izin'  => $kehadiran->where('status', 'Izin')->count(),
            'sakit' => $kehadiran->where('status', 'Sakit')->count(),
            'alpha' => $kehadiran->where('status', 'Alpha')->count(),
            'total' => $kehadiran->count(),
        ];

        return view('transaksi.kehadiran.mahasiswa', compact('kehadiran', 'rekap', 'mahasiswa'));
    }

    /**
     * Hapus absensi satu tanggal satu kelas
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal'  => 'required|date',
        ]);

        Kehadiran::where('kelas_id', $request->kelas_id)
                  ->where('tanggal', $request->tanggal)
                  ->delete();

        return redirect()->route('kehadiran.index')
                         ->with('success', 'Data absensi berhasil dihapus.');
    }
}