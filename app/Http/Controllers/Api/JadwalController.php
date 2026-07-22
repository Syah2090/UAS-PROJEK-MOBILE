<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Master\Dosen;
use App\Models\Master\Mahasiswa;
use App\Models\Transaksi\Kelas;
use App\Models\Transaksi\Krs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = strtolower(trim($user->role ?? ''));

        return match ($role) {
            'mahasiswa' => $this->jadwalMahasiswa($user),
            'dosen'     => $this->jadwalDosen($user),
            default     => $this->jadwalAll(),
        };
    }

    private function jadwalMahasiswa($user): JsonResponse
    {
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->firstOrFail();

        $kelasIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)
            ->where('status', 'Active')
            ->pluck('kelas_id');

        $jadwal = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])
            ->whereIn('id', $kelasIds)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get()
            ->map(fn ($k) => [
                'id'           => $k->id,
                'kode_kelas'   => $k->kode_kelas,
                'mata_kuliah'  => $k->mataKuliah->nama_mk,
                'kode_mk'      => $k->mataKuliah->kode_mk,
                'dosen'        => $k->dosen->nama,
                'ruang'        => $k->ruangan->nama_ruangan ?? '-',
                'gedung'       => $k->ruangan->gedung ?? '-',
                'hari'         => $k->hari,
                'jam_mulai'    => $k->jam_mulai,
                'jam_selesai'  => $k->jam_selesai,
            ]);

        return response()->json([
            'mahasiswa' => ['nim' => $mahasiswa->nim, 'nama' => $mahasiswa->nama],
            'jadwal'    => $jadwal,
            'total'     => $jadwal->count(),
        ]);
    }

    private function jadwalDosen($user): JsonResponse
    {
        $dosen = Dosen::where('user_id', $user->id)->firstOrFail();

        $jadwal = Kelas::with(['mataKuliah', 'ruangan', 'krs'])
            ->where('dosen_id', $dosen->id)
            ->where('status', 'Active')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get()
            ->map(fn ($k) => [
                'id'             => $k->id,
                'kode_kelas'     => $k->kode_kelas,
                'mata_kuliah'    => $k->mataKuliah->nama_mk,
                'kode_mk'        => $k->mataKuliah->kode_mk,
                'ruang'          => $k->ruangan->nama_ruangan ?? '-',
                'gedung'         => $k->ruangan->gedung ?? '-',
                'hari'           => $k->hari,
                'jam_mulai'      => $k->jam_mulai,
                'jam_selesai'    => $k->jam_selesai,
                'jumlah_mahasiswa' => $k->krs->where('status', 'Active')->count(),
                'kapasitas'      => $k->kapasitas,
            ]);

        return response()->json([
            'dosen'  => ['id' => $dosen->id, 'nama' => $dosen->nama],
            'jadwal' => $jadwal,
            'total'  => $jadwal->count(),
        ]);
    }

    private function jadwalAll(): JsonResponse
    {
        $jadwal = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])
            ->where('status', 'Active')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get()
            ->map(fn ($k) => [
                'id'           => $k->id,
                'kode_kelas'   => $k->kode_kelas,
                'mata_kuliah'  => $k->mataKuliah->nama_mk,
                'dosen'        => $k->dosen->nama,
                'ruang'        => $k->ruangan->nama_ruangan ?? '-',
                'hari'         => $k->hari,
                'jam_mulai'    => $k->jam_mulai,
                'jam_selesai'  => $k->jam_selesai,
            ]);

        return response()->json([
            'jadwal' => $jadwal,
            'total'  => $jadwal->count(),
        ]);
    }

    public function byDay(Request $request, string $hari): JsonResponse
    {
        $user = $request->user();
        $role = strtolower(trim($user->role ?? ''));

        $query = Kelas::with(['mataKuliah', 'dosen', 'ruangan'])
            ->where('hari', $hari)
            ->where('status', 'Active')
            ->orderBy('jam_mulai');

        if ($role === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', $user->id)->firstOrFail();
            $kelasIds = Krs::where('mahasiswa_nim', $mahasiswa->nim)
                ->where('status', 'Active')
                ->pluck('kelas_id');
            $query->whereIn('id', $kelasIds);
        } elseif ($role === 'dosen') {
            $dosen = Dosen::where('user_id', $user->id)->firstOrFail();
            $query->where('dosen_id', $dosen->id);
        }

        $jadwal = $query->get()->map(fn ($k) => [
            'id'           => $k->id,
            'kode_kelas'   => $k->kode_kelas,
            'mata_kuliah'  => $k->mataKuliah->nama_mk,
            'dosen'        => $k->dosen->nama,
            'ruang'        => $k->ruangan->nama_ruangan ?? '-',
            'jam_mulai'    => $k->jam_mulai,
            'jam_selesai'  => $k->jam_selesai,
        ]);

        return response()->json([
            'hari'   => $hari,
            'jadwal' => $jadwal,
            'total'  => $jadwal->count(),
        ]);
    }
}
