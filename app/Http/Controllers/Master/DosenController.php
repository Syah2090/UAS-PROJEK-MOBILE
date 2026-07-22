<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Dosen;
use App\Models\Master\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DosenController extends Controller
{

    public function index(Request $request)
    {
        $query = Dosen::with(['user', 'programStudi'])->latest();

        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('nidn', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($u) use ($keyword) {
                        $u->where('email', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('prodi')) {
            $query->where('program_studi_id', $request->prodi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $dosen = $query->paginate(15)->withQueryString();

        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        $stats = [
            'total' => Dosen::count(),
            'active' => Dosen::where('status', 'Active')->count(),
            'inactive' => Dosen::where('status', 'Inactive')->count(),
        ];

        return view('master.dosen.index', compact('dosen', 'programStudi', 'stats'));
    }

    public function create()
    {
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        $availableUsers = User::whereRaw('LOWER(role) = ?', ['dosen'])
            ->whereDoesntHave('dosen')
            ->orderBy('name')
            ->get();

        return view('master.dosen.create', compact('programStudi', 'availableUsers'));
    }

    public function store(Request $request)
    {
        $rules = [
            'nidn' => 'required|string|max:20|unique:dosen,nidn',
            'nama' => 'required|string|max:255',
            'program_studi_id' => 'required|exists:program_studi,id',
            'jabatan' => 'nullable|string|max:100',
            'status' => 'required|in:Active,Inactive',
            'mode' => 'required|in:existing,new',
        ];

        if ($request->mode === 'existing') {
            $rules['user_id'] = 'required|exists:users,id';
        }

        if ($request->mode === 'new') {
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = ['required', Password::min(8)->mixedCase()->numbers()];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated) {

            if ($validated['mode'] === 'new') {

                $user = User::create([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'dosen',
                    'status' => $validated['status'],
                ]);

                $userId = $user->id;

            } else {

                $userId = $validated['user_id'];

                User::find($userId)->update([
                    'status' => $validated['status']
                ]);
            }

            Dosen::create([
                'user_id' => $userId,
                'nidn' => $validated['nidn'],
                'nama' => $validated['nama'],
                'program_studi_id' => $validated['program_studi_id'],
                'jabatan' => $validated['jabatan'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function show(Dosen $dosen)
    {
        // ← Tambah 'kelas' di sini
        $dosen->load(['user', 'programStudi', 'kelas']);

        return view('master.dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen)
    {
        $dosen->load(['user', 'programStudi']);

        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        return view('master.dosen.edit', compact('dosen', 'programStudi'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nidn' => "required|string|max:20|unique:dosen,nidn,{$dosen->id}",
            'nama' => 'required|string|max:255',
            'program_studi_id' => 'required|exists:program_studi,id',
            'jabatan' => 'nullable|string|max:100',
            'status' => 'required|in:Active,Inactive',
            'email' => "nullable|email|unique:users,email,{$dosen->user_id}",
            'password' => ['nullable', Password::min(8)->mixedCase()->numbers()],
        ]);

        DB::transaction(function () use ($validated, $dosen) {

            $dosen->update([
                'nidn' => $validated['nidn'],
                'nama' => $validated['nama'],
                'program_studi_id' => $validated['program_studi_id'],
                'jabatan' => $validated['jabatan'] ?? null,
                'status' => $validated['status'],
            ]);

            $userUpdate = [
                'nama' => $validated['nama'],
                'status' => $validated['status'],
            ];

            if (!empty($validated['email'])) {
                $userUpdate['email'] = $validated['email'];
            }

            if (!empty($validated['password'])) {
                $userUpdate['password'] = Hash::make($validated['password']);
            }

            $dosen->user->update($userUpdate);
        });

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function toggleStatus(Dosen $dosen)
    {
        $newStatus = $dosen->status === 'Active'
            ? 'Inactive'
            : 'Active';

        DB::transaction(function () use ($dosen, $newStatus) {

            $dosen->update([
                'status' => $newStatus
            ]);

            $dosen->user->update([
                'status' => $newStatus
            ]);
        });

        return back()->with('success', 'Status dosen berhasil diubah.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}