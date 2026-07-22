<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::latest();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereRaw('LOWER(role) = ?', [strtolower($request->role)]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->paginate(15)->withQueryString();

        $stats = [
            'total'     => User::count(),
            'admin'     => User::whereRaw('LOWER(role) = ?', ['admin'])->count(),
            'operator'  => User::whereRaw('LOWER(role) = ?', ['operator'])->count(),
            'dosen'     => User::whereRaw('LOWER(role) = ?', ['dosen'])->count(),
            'mahasiswa' => User::whereRaw('LOWER(role) = ?', ['mahasiswa'])->count(),
            'active'    => User::where('status', 'Active')->count(),
            'inactive'  => User::where('status', 'Inactive')->count(),
        ];

        return view('master.users.index', compact('users', 'stats'));
    }

    public function create()
    {
        return view('master.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
            'role'     => 'required|in:admin,operator,dosen,mahasiswa', // ← lowercase
            'status'   => 'required|in:Active,Inactive',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'status'   => $validated['status'],
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        return view('master.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('master.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => "required|email|unique:users,email,{$user->id}",
            'password' => ['nullable', Password::min(8)->mixedCase()->numbers()],
            'role'     => 'required|in:admin,operator,dosen,mahasiswa', // ← lowercase
            'status'   => 'required|in:Active,Inactive',
        ]);

        $data = [
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'role'   => $validated['role'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat mengubah status akun sendiri.');
        }

        $user->update([
            'status' => $user->status === 'Active' ? 'Inactive' : 'Active'
        ]);

        return back()->with('success', 'Status pengguna berhasil diubah.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil dihapus.');
    }
}