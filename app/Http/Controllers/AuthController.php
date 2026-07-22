<?php

namespace App\Http\Controllers;

use App\Models\Master\Mahasiswa;
use App\Models\Master\Dosen;
use App\Models\Master\MataKuliah;
use App\Models\Master\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        $stats = [
            'mahasiswa'   => Mahasiswa::count(),
            'mata_kuliah' => MataKuliah::count(),
            'dosen'       => Dosen::count(),
            'prodi'       => ProgramStudi::count(),
        ];

        return view('auth.login', compact('stats'));
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}