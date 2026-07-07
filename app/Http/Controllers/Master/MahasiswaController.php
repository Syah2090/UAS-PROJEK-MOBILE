<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Mahasiswa;
use App\Models\Master\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::with('programStudi');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nim',  'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        if ($request->filled('prodi')) {
            $query->where('program_studi_id', $request->prodi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mahasiswa    = $query->orderBy('nim')->paginate(10)->withQueryString();
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        $stats = [
            'total' => Mahasiswa::count(),
            'aktif' => Mahasiswa::where('status', 'Aktif')->count(),
            'cuti'  => Mahasiswa::where('status', 'Cuti')->count(),
            'lulus' => Mahasiswa::where('status', 'Lulus')->count(),
        ];

        return view('master.mahasiswa.index', compact('mahasiswa', 'programStudi', 'stats'));
    }

    public function create()
    {
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        return view('master.mahasiswa.create', compact('programStudi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'              => 'required|string|unique:mahasiswa,nim',
            'nama'             => 'required|string|max:255',
            'program_studi_id' => 'required|exists:program_studi,id',
            'angkatan'         => 'required|digits:4',
            'semester'         => 'required|integer|min:1|max:8',
            'status'           => 'required|in:Aktif,Cuti,Lulus',
        ]);

        DB::transaction(function () use ($request) {

            // 1. Simpan mahasiswa
            $mahasiswa = Mahasiswa::create($request->only([
                'nim', 'nama', 'program_studi_id', 'angkatan', 'semester', 'status'
            ]));

            // 2. Buat akun user otomatis — FIX: role & status kapital
            $user = User::create([
                'name'     => $mahasiswa->nama,
                'email'    => $mahasiswa->nim . '@kampus.com',
                'password' => Hash::make($mahasiswa->nim), // password default = NIM
                'role'     => 'mahasiswa', // ← FIX: kapital
                'status'   => 'Active',    // ← FIX: tambah status
            ]);

            // 3. Link user_id ke mahasiswa
            $mahasiswa->update(['user_id' => $user->id]);
        });

        return redirect()->route('data-mahasiswa')
                         ->with('success', 'Mahasiswa dan akun berhasil ditambahkan.');
    }

    public function show($nim)
    {
        $mahasiswa = Mahasiswa::with('programStudi', 'user')->findOrFail($nim);

        return view('master.mahasiswa.show', compact('mahasiswa'));
    }

    public function edit($nim)
    {
        $mahasiswa    = Mahasiswa::findOrFail($nim);
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        return view('master.mahasiswa.edit', compact('mahasiswa', 'programStudi'));
    }

    public function update(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);

        $request->validate([
            'nim'              => 'required|string|unique:mahasiswa,nim,' . $nim . ',nim',
            'nama'             => 'required|string|max:255',
            'program_studi_id' => 'required|exists:program_studi,id',
            'angkatan'         => 'required|digits:4',
            'semester'         => 'required|integer|min:1|max:8',
            'status'           => 'required|in:Aktif,Cuti,Lulus',
        ]);

        DB::transaction(function () use ($request, $mahasiswa, $nim) {

            if ($request->nim !== $nim) {
                // NIM berubah — buat record baru, hapus lama
                $newMahasiswa = Mahasiswa::create([
                    'nim'              => $request->nim,
                    'nama'             => $request->nama,
                    'program_studi_id' => $request->program_studi_id,
                    'angkatan'         => $request->angkatan,
                    'semester'         => $request->semester,
                    'status'           => $request->status,
                    'user_id'          => $mahasiswa->user_id,
                ]);

                $mahasiswa->delete(); // hapus lama tanpa hapus user

                // Sinkron user dengan NIM baru
                if ($newMahasiswa->user_id) {
                    User::find($newMahasiswa->user_id)?->update([
                        'name'  => $newMahasiswa->nama,
                        'email' => $newMahasiswa->nim . '@kampus.com',
                    ]);
                }
            } else {
                $mahasiswa->update($request->only([
                    'nim', 'nama', 'program_studi_id', 'angkatan', 'semester', 'status'
                ]));

                // Sinkron user
                if ($mahasiswa->user_id) {
                    User::find($mahasiswa->user_id)?->update([
                        'name'  => $request->nama,
                        'email' => $request->nim . '@kampus.com',
                    ]);
                }
            }
        });

        return redirect()->route('data-mahasiswa')
                         ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);

        DB::transaction(function () use ($mahasiswa) {
            // Hapus user terkait dulu
            if ($mahasiswa->user_id) {
                User::find($mahasiswa->user_id)?->delete();
            }

            $mahasiswa->delete();
        });

        return redirect()->route('data-mahasiswa')
                         ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}