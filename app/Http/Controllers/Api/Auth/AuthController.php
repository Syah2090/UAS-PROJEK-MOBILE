<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        $user->load(['dosen', 'mahasiswa.programStudi']);

        return response()->json([
            'message' => 'Login berhasil',
            'user'    => new UserResource($user),
            'token'   => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load(['dosen', 'mahasiswa.programStudi']);

        return response()->json([
            'user' => new UserResource($user),
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password lama salah.'],
            ]);
        }

        $user->update(['password' => $request->password]);

        return response()->json([
            'message' => 'Password berhasil diubah.',
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $request->validate([
            'name'  => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only(['name', 'email']));

        if ($request->user()->role === 'mahasiswa' && $request->has('mahasiswa')) {
            $request->validate([
                'mahasiswa.telepon' => 'sometimes|string|max:20',
            ]);
            $user->mahasiswa?->update($request->input('mahasiswa', []));
        }

        if ($request->user()->role === 'dosen' && $request->has('dosen')) {
            $request->validate([
                'dosen.jabatan' => 'sometimes|string|max:50',
            ]);
            $user->dosen?->update($request->input('dosen', []));
        }

        $user->refresh()->load(['dosen', 'mahasiswa']);

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'user'    => new UserResource($user),
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        $user = $request->user();
        $oldToken = $request->user()->currentAccessToken();
        $oldToken->delete();

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Token berhasil di-refresh.',
            'token'   => $token,
        ]);
    }
}
