@extends('layouts.siakad')

@section('title', 'Data Tugas')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('data-mahasiswa') }}" class="nav-link-item {{ request()->routeIs('data-mahasiswa') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Mahasiswa
    </a>
    <a href="{{ route('dosen.index') }}" class="nav-link-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i> Dosen
    </a>
    <a href="{{ route('program-studi.index') }}" class="nav-link-item {{ request()->routeIs('program-studi.*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard"></i> Program Studi
    </a>
    <a href="{{ route('mata-kuliah.index') }}" class="nav-link-item {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Mata Kuliah
    </a>
    <a href="{{ route('ruang.index') }}" class="nav-link-item {{ request()->routeIs('ruang.*') ? 'active' : '' }}">
        <i class="bi bi-door-open"></i> Ruang
    </a>
    <a href="{{ route('kelas.index') }}" class="nav-link-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
        <i class="bi bi-easel2"></i> Kelas
    </a>
    <a href="{{ route('tugas.index') }}" class="nav-link-item {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i> Tugas
    </a>
    @if(strtolower(auth()->user()->role) === 'admin')
    <a href="{{ route('users.index') }}" class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .stat-card {
        background: #fff; border: 1px solid #e9ecef; border-radius: 14px; padding: 20px 24px;
    }
    .stat-val { font-size: 28px; font-weight: 800; color: #1e40af; }
    .stat-lbl { font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: .06em; margin-top: 2px; }
    .stat-sub  { font-size: 12px; color: #6c757d; margin-top: 4px; }

    .tugas-card {
        background: #fff; border: 1px solid #e9ecef; border-radius: 16px;
        padding: 18px 20px; margin-bottom: 12px; transition: box-shadow .15s;
    }
    .tugas-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.07); }

    .badge-pill {
        font-size: 11px; font-weight: 500; padding: 3px 10px;
        border-radius: 100px; display: inline-flex; align-items: center; gap: 4px;
    }
    .badge-aktif   { background: #dcfce7; color: #166534; }
    .badge-selesai { background: #f1f5f9; color: #64748b; }
    .badge-kelas   { background: #dbeafe; color: #1e40af; }

    .btn-action {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 14px; border-radius: 8px; font-size: 12px;
        text-decoration: none; border: 1px solid #dee2e6;
        background: #fff; color: #495057; transition: all .15s; cursor: pointer;
    }
    .btn-action:hover { background: #dbeafe; border-color: #1d4ed8; color: #1d4ed8; }
    .btn-action.primary { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }
    .btn-action.primary:hover { background: #1e40af; color: #fff; }
    .btn-action.danger { color: #dc3545; }
    .btn-action.danger:hover { background: #fee2e2; border-color: #dc3545; color: #dc3545; }

    .deadline-bar-bg { height: 5px; background: #f1f5f9; border-radius: 99px; overflow: hidden; margin-top: 8px; }
    .deadline-bar-fill { height: 100%; border-radius: 99px; }

    .empty-state { text-align: center; padding: 60px 20px; color: #9ca3af; }
    .empty-state i { font-size: 40px; opacity: .3; display: block; margin-bottom: 12px; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-journal-text" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Data Tugas</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola tugas per kelas</p>
        </div>
    </div>
    @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
    <a href="{{ route('tugas.create') }}" class="btn-action primary">
        <i class="bi bi-plus-lg"></i> Tambah Tugas
    </a>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius:12px;font-size:13px">
    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-val">{{ $stats['total'] }}</div>
            <div class="stat-lbl">Total Tugas</div>
            <div class="stat-sub">Semua kelas</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-val" style="color:#16a34a">{{ $stats['aktif'] }}</div>
            <div class="stat-lbl">Aktif</div>
            <div class="stat-sub">Deadline belum lewat</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-val" style="color:#64748b">{{ $stats['selesai'] }}</div>
            <div class="stat-lbl">Selesai</div>
            <div class="stat-sub">Deadline sudah lewat</div>
        </div>
    </div>
</div>

{{-- List Tugas --}}
@if($tugas->isEmpty())
<div class="empty-state">
    <i class="bi bi-journal-x"></i>
    Belum ada tugas yang ditambahkan
</div>
@else
@foreach($tugas as $t)
@php
    $isAktif   = now()->lt($t->tgl_deadline);
    $sisaHari  = now()->diffInDays($t->tgl_deadline, false);
    $totalHari = max($t->tgl_diberikan->diffInDays($t->tgl_deadline), 1);
    $progress  = max(0, min(100, round((now()->diffInDays($t->tgl_diberikan)) / $totalHari * 100)));
    $barColor  = $isAktif ? ($sisaHari <= 2 ? '#ef4444' : '#1d4ed8') : '#94a3b8';
@endphp
<div class="tugas-card">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div style="flex:1;min-width:0">
            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <span class="badge-pill badge-kelas">
                    <i class="bi bi-easel2"></i>
                    Kelas {{ $t->kelas->kode_kelas ?? '—' }}
                    · {{ $t->kelas->mataKuliah->nama_mk ?? $t->kelas->mataKuliah->nama_mata_kuliah ?? '—' }}
                </span>
                <span class="badge-pill {{ $isAktif ? 'badge-aktif' : 'badge-selesai' }}">
                    ● {{ $isAktif ? 'Aktif' : 'Selesai' }}
                </span>
                <span style="font-size:11px;background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:100px">
                    Bobot {{ $t->bobot_nilai }}%
                </span>
            </div>
            <div style="font-size:15px;font-weight:600;color:#212529;margin-bottom:4px">
                {{ $t->judul_tugas }}
            </div>
            @if($t->deskripsi)
            <div style="font-size:12px;color:#6c757d;margin-bottom:8px">
                {{ Str::limit($t->deskripsi, 120) }}
            </div>
            @endif
            <div class="d-flex gap-3 flex-wrap" style="font-size:12px;color:#64748b">
                <span><i class="bi bi-calendar-plus me-1"></i> Diberikan: {{ $t->tgl_diberikan->format('d M Y') }}</span>
                <span><i class="bi bi-alarm me-1" style="color:{{ $isAktif && $sisaHari <= 2 ? '#ef4444' : 'inherit' }}"></i>
                    Deadline: <strong style="color:{{ $isAktif && $sisaHari <= 2 ? '#ef4444' : '#212529' }}">
                        {{ $t->tgl_deadline->format('d M Y, H:i') }}
                    </strong>
                    @if($isAktif)
                        <span style="color:#9ca3af">({{ $sisaHari }} hari lagi)</span>
                    @else
                        <span style="color:#9ca3af">(sudah lewat)</span>
                    @endif
                </span>
                <span><i class="bi bi-person-badge me-1"></i> {{ $t->kelas->dosen->nama ?? '—' }}</span>
            </div>
            <div class="deadline-bar-bg">
                <div class="deadline-bar-fill" style="width:{{ $progress }}%;background:{{ $barColor }}"></div>
            </div>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            <a href="{{ route('tugas.show', $t->id) }}" class="btn-action">
                <i class="bi bi-eye"></i>
            </a>
            @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
            <a href="{{ route('tugas.edit', $t->id) }}" class="btn-action">
                <i class="bi bi-pencil"></i>
            </a>
            <form action="{{ route('tugas.destroy', $t->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn-action danger"
                        onclick="return confirm('Yakin hapus tugas ini?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endforeach
@endif

@endsection