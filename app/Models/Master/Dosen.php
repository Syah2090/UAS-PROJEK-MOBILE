<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi\Kelas;
use App\Models\User;
use App\Models\Master\ProgramStudi;
use App\Models\Transaksi\Krs;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosen';

    protected $fillable = [
        'user_id',
        'nidn',
        'nama',
        'program_studi_id',
        'jabatan',
        'status',
    ];

    public function mataKuliahs()
{
    return $this->hasMany(MataKuliah::class, 'dosen_id');
}

    // ── Relationships ──────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'dosen_id');
    }

    public function krs()
    {
        return $this->hasManyThrough(
            Krs::class,
            Kelas::class,
            'dosen_id', // Foreign key on Kelas table...
            'kelas_id', // Foreign key on Krs table...
            'id',       // Local key on Dosen table...
            'id'        // Local key on Kelas table...
        );
    }

    public function nilai()
    {
        return \App\Models\Transaksi\Nilai::whereHas('krs.kelas', function ($query) {
            $query->where('dosen_id', $this->id);
        });
    }

    // ── Accessors ─────────────────────────────────────────────────

    public function getEmailAttribute(): string
    {
        return $this->user?->email ?? '';
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeByProdi($query, int $prodiId)
    {
        return $query->where('program_studi_id', $prodiId);
    }
}
