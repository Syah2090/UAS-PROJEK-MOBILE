<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Master\Dosen;      // ✅ FIX: pindah ke import
use App\Models\Master\Mahasiswa;  // ✅ TAMBAH

#[Fillable(['name', 'email', 'password', 'role', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function dosen()
    {
        return $this->hasOne(Dosen::class); // ✅ FIX: bersih tanpa inline
    }

    // ✅ TAMBAH: dibutuhkan MahasiswaController show()
    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class);
    }

    // ── Scopes ─────────────────────────────────────────────────

    // ✅ TAMBAH: konsisten dengan filter di UserController
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }
}