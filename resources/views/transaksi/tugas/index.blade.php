@extends('layouts.siakad')

@section('title', 'Data Tugas')

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap"><i class="bi bi-journal-text"></i></div>
        <div>
            <h5>Data Tugas</h5>
            <p>Kelola tugas per kelas</p>
        </div>
    </div>
    @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
    <a href="{{ route('tugas.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Tugas
    </a>
    @endif
</div>

<div class="stat-row">
    <div class="stat-card">
        <div class="stat-label">Total Tugas</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-sub text-primary">Semua kelas</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Aktif</div>
        <div class="stat-value text-success">{{ $stats['aktif'] }}</div>
        <div class="stat-sub text-success">Deadline belum lewat</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Selesai</div>
        <div class="stat-value" style="color:#64748b">{{ $stats['selesai'] }}</div>
        <div class="stat-sub">Deadline sudah lewat</div>
    </div>
</div>

<form method="GET" action="{{ route('tugas.index') }}" style="display:flex;align-items:center;gap:10px;margin-bottom:20px;flex-wrap:wrap">
    <select name="mahasiswa_nim" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;background:#fff;cursor:pointer;max-width:280px">
        <option value="">Semua Mahasiswa</option>
        @foreach($mahasiswaList as $mhs)
        <option value="{{ $mhs->nim }}" {{ request('mahasiswa_nim') == $mhs->nim ? 'selected' : '' }}>
            {{ $mhs->nama }} ({{ $mhs->nim }})
        </option>
        @endforeach
    </select>
    <label style="font-size:13px;font-weight:500;color:#374151">Semester:</label>
    <select name="semester" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;background:#fff;cursor:pointer">
        <option value="">Semua Semester</option>
        @foreach($semesters as $s)
        <option value="{{ $s }}" {{ ($semester ?? '') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
        @endforeach
    </select>
    @if(request('mahasiswa_nim') || $semester)
    <a href="{{ route('tugas.index') }}" style="font-size:12px;color:#6c757d;text-decoration:none">
        <i class="bi bi-x-circle"></i> Reset
    </a>
    @endif
</form>

@if($tugas->isEmpty())
<div class="empty-state">
    <i class="bi bi-journal-x"></i>
    <p>Belum ada tugas yang ditambahkan</p>
</div>
@else
@foreach($tugas as $t)
@php
    $isAktif   = now()->lt($t->tgl_deadline);
    $sisaHari  = (int) now()->diffInDays($t->tgl_deadline, false);
    $totalHari = max((int) $t->tgl_diberikan->diffInDays($t->tgl_deadline), 1);
    $progress  = max(0, min(100, round((now()->diffInDays($t->tgl_diberikan)) / $totalHari * 100)));
    $progressClass = $isAktif ? ($sisaHari <= 2 ? 'red' : '') : 'green';
@endphp
<div class="sia-card" style="margin-bottom:14px">
    <div class="sia-card-top">
        <div class="sia-avatar av-blue"><i class="bi bi-journal-text" style="font-size:16px"></i></div>
        <div style="flex:1;min-width:0">
            <div class="sia-card-name">{{ $t->judul_tugas }}</div>
            <div class="sia-card-sub">{{ $t->kelas->dosen->nama ?? '—' }}</div>
            <div class="sia-card-badges">
                <span class="badge-pill badge-info">
                    <i class="bi bi-easel2"></i> Kelas {{ $t->kelas->kode_kelas ?? '—' }}
                </span>
                <span class="badge-pill {{ $isAktif ? 'badge-success' : 'badge-secondary' }}">
                    ● {{ $isAktif ? 'Aktif' : 'Selesai' }}
                </span>
                <span class="badge-pill badge-warning">Bobot {{ $t->bobot_nilai }}%</span>
            </div>
        </div>
    </div>

    @if($t->deskripsi)
    <div class="sia-card-section">Deskripsi</div>
    <div style="padding:6px 16px 12px;font-size:12px;color:#6c757d">
        {{ Str::limit($t->deskripsi, 120) }}
    </div>
    @endif

    <div class="sia-card-section">Jadwal</div>
    <div class="sia-card-info">
        <div>
            <div class="sia-info-label">Diberikan</div>
            <div class="sia-info-val">{{ $t->tgl_diberikan->format('d M Y') }}</div>
        </div>
        <div>
            <div class="sia-info-label">Deadline</div>
            <div class="sia-info-val" style="{{ $isAktif && $sisaHari <= 2 ? 'color:#dc3545;font-weight:600' : '' }}">
                {{ $t->tgl_deadline->format('d M Y, H:i') }}
                @if($isAktif)
                    <span class="text-xs text-muted">({{ $sisaHari }} hari lagi)</span>
                @else
                    <span class="text-xs text-muted">(sudah lewat)</span>
                @endif
            </div>
        </div>
    </div>

    <div style="padding:0 16px 12px">
        <div class="progress-track">
            <div class="progress-fill {{ $progressClass }}" style="width:{{ $progress }}%"></div>
        </div>
    </div>

    <div class="sia-card-footer">
        <a href="{{ route('tugas.show', $t->id) }}" class="btn-detail-card">
            <i class="bi bi-eye"></i> Detail
        </a>
        @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
        <a href="{{ route('tugas.edit', $t->id) }}" class="btn-edit-card">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('tugas.destroy', $t->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn-del-card" onclick="return confirm('Yakin hapus tugas ini?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
        @endif
    </div>
</div>
@endforeach
@endif

@endsection
