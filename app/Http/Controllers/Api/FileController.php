<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Master\Dosen;
use App\Models\Master\Mahasiswa;
use App\Models\Transaksi\PengumpulanTugas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function uploadProfilePhoto(Request $request): JsonResponse
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = $request->user();
        $path = $request->file('photo')->store('profile-photos', 'public');

        $user->update(['name' => $user->name]);

        if ($user->role === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();
            if ($mahasiswa && $mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
        } elseif ($user->role === 'dosen') {
            $dosen = Dosen::where('user_id', $user->id)->first();
            if ($dosen && $dosen->foto) {
                Storage::disk('public')->delete($dosen->foto);
            }
        }

        return response()->json([
            'message' => 'Foto profil berhasil diupload.',
            'path'    => $path,
            'url'     => Storage::disk('public')->url($path),
        ]);
    }

    public function downloadTugas(int $id): Response|JsonResponse
    {
        $pengumpulan = PengumpulanTugas::findOrFail($id);

        if (! $pengumpulan->file_tugas || ! Storage::disk('public')->exists($pengumpulan->file_tugas)) {
            return response()->json(['message' => 'File tidak ditemukan.'], 404);
        }

        return Storage::disk('public')->download(
            $pengumpulan->file_tugas,
            'tugas_' . $pengumpulan->mahasiswa_nim . '_' . basename($pengumpulan->file_tugas)
        );
    }

    public function downloadAny(string $path): Response|JsonResponse
    {
        $fullPath = 'public/' . $path;

        if (! Storage::disk('public')->exists($path)) {
            return response()->json(['message' => 'File tidak ditemukan.'], 404);
        }

        return Storage::disk('public')->download($path, basename($path));
    }

    public function getProfilePhoto(Request $request): JsonResponse
    {
        $user = $request->user();
        $fotoPath = null;

        if ($user->role === 'mahasiswa') {
            $fotoPath = $user->mahasiswa->foto ?? null;
        } elseif ($user->role === 'dosen') {
            $fotoPath = $user->dosen->foto ?? null;
        }

        if (! $fotoPath || ! Storage::disk('public')->exists($fotoPath)) {
            return response()->json([
                'photo' => null,
                'url'   => null,
            ]);
        }

        return response()->json([
            'photo' => $fotoPath,
            'url'   => Storage::disk('public')->url($fotoPath),
        ]);
    }
}
