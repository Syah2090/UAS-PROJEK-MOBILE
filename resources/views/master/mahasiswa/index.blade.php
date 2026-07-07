@extends('layouts.siakad')

@section('title', 'Data Mahasiswa')

@section('header-nav')
    <a href="{{ route('dashboard') }}"
       class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('data-mahasiswa') }}"
       class="nav-link-item {{ request()->routeIs('data-mahasiswa') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Mahasiswa
    </a>

    <a href="{{ route('dosen.index') }}"
       class="nav-link-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i> Dosen
    </a>

    <a href="{{ route('program-studi.index') }}"
       class="nav-link-item {{ request()->routeIs('program-studi.*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard"></i> Program Studi
    </a>

    <a href="{{ route('mata-kuliah.index') }}"
       class="nav-link-item {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Mata Kuliah
    </a>

    <a href="{{ route('ruang.index') }}"
       class="nav-link-item {{ request()->routeIs('ruang.*') ? 'active' : '' }}">
        <i class="bi bi-door-open"></i> Ruang
    </a>

    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
@endsection

@push('styles')
<style>
    .icon-wrap {
        width: 42px; height: 42px;
        background: #dbeafe;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .icon-wrap i { font-size: 20px; color: #1d4ed8; }

    .stat-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 18px 20px;
    }
    .stat-label {
        font-size: 11px; font-weight: 500;
        text-transform: uppercase; letter-spacing: .06em;
        color: #6c757d; margin-bottom: 6px;
    }
    .stat-value { font-size: 24px; font-weight: 600; color: #212529; }
    .stat-sub   { font-size: 11px; margin-top: 4px; color: #6c757d; }

    .search-wrap { position: relative; flex: 1; }
    .search-wrap .bi-search {
        position: absolute; left: 12px; top: 50%;
        transform: translateY(-50%);
        color: #6c757d; font-size: 14px;
    }
    .search-box {
        width: 100%;
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 7px 12px 7px 36px;
        font-size: 14px; height: 42px;
        background: #fff;
        transition: border-color .15s, box-shadow .15s;
    }
    .search-box:focus {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29,78,216,.1);
        outline: none;
    }
    .btn-toolbar {
        border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px;
        padding: 0 16px; font-size: 13px; height: 42px;
        display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s; cursor: pointer;
    }
    .btn-toolbar:hover { background: #f8fafc; }
    .btn-tambah {
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 0 20px; font-size: 14px; font-weight: 500;
        height: 42px; display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s; text-decoration: none;
    }
    .btn-tambah:hover { background: #1e40af; color: #fff; }

    .mhs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 14px;
    }
    .mhs-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
        transition: border-color .15s, box-shadow .15s;
    }
    .mhs-card:hover {
        border-color: #c7d7f8;
        box-shadow: 0 2px 12px rgba(29,78,216,.06);
    }
    .card-top {
        padding: 14px 16px 12px;
        display: flex; align-items: flex-start; gap: 12px;
        border-bottom: 1px solid #f0f0f0;
    }
    .avatar {
        width: 40px; height: 40px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 600; flex-shrink: 0;
    }
    .av-blue   { background: #dbeafe; color: #1e40af; }
    .av-teal   { background: #ccfbf1; color: #065f46; }
    .av-coral  { background: #fee2e2; color: #991b1b; }
    .av-purple { background: #ede9fe; color: #5b21b6; }
    .av-amber  { background: #fef3c7; color: #92400e; }
    .card-name { font-size: 14px; font-weight: 600; color: #212529; line-height: 1.3; }
    .card-nim  { font-size: 11px; color: #6c757d; margin-top: 2px; }
    .card-badges { display: flex; align-items: center; gap: 6px; margin-top: 7px; flex-wrap: wrap; }
    .badge-pill {
        font-size: 11px; font-weight: 500;
        padding: 2px 9px; border-radius: 100px;
        display: inline-flex; align-items: center; gap: 3px;
    }
    .badge-Aktif { background: #dcfce7; color: #166534; }
    .badge-Cuti  { background: #fef3c7; color: #92400e; }
    .badge-Lulus { background: #dbeafe; color: #1e40af; }
    .card-section-label {
        font-size: 9px; font-weight: 600;
        text-transform: uppercase; letter-spacing: .08em;
        color: #94a3b8;
        padding: 10px 16px 4px;
        border-top: 1px solid #f0f0f0;
    }
    .card-body-info {
        padding: 8px 16px 12px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 14px;
    }
    .info-label {
        font-size: 10px; text-transform: uppercase;
        letter-spacing: .05em; color: #9ca3af;
        margin-bottom: 3px;
        display: flex; align-items: center; gap: 4px;
    }
    .info-label i { font-size: 12px; }
    .info-val { font-size: 12px; font-weight: 500; color: #374151; }
    .info-val.empty { color: #c4c9d4; font-weight: 400; }
    .prodi-chip {
        font-size: 11px;
        background: #f1f5f9; color: #64748b;
        padding: 2px 8px; border-radius: 100px;
        display: inline-block;
        max-width: 100%; overflow: hidden;
        text-overflow: ellipsis; white-space: nowrap;
    }
    .fakultas-chip {
        font-size: 11px;
        background: #ede9fe; color: #5b21b6;
        padding: 2px 8px; border-radius: 100px;
        display: inline-block;
        max-width: 100%; overflow: hidden;
        text-overflow: ellipsis; white-space: nowrap;
    }
    .card-footer-act {
        padding: 10px 16px;
        border-top: 1px solid #f0f0f0;
        display: flex; gap: 6px;
    }
    .btn-edit-card {
        flex: 1;
        display: inline-flex; align-items: center;
        justify-content: center; gap: 5px;
        padding: 6px 10px;
        border: 1px solid #dee2e6; border-radius: 8px;
        background: #fff; color: #495057;
        font-size: 12px; cursor: pointer;
        text-decoration: none;
        transition: background .15s, border-color .15s, color .15s;
    }
    .btn-edit-card:hover { background: #dbeafe; border-color: #1d4ed8; color: #1d4ed8; }
    .btn-del-card {
        display: inline-flex; align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border: 1px solid #dee2e6; border-radius: 8px;
        background: #fff; color: #dc3545;
        font-size: 12px; cursor: pointer;
        transition: background .15s, border-color .15s;
    }
    .btn-del-card:hover { background: #fee2e2; border-color: #dc3545; }
    .pg-btn {
        width: 32px; height: 32px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #dee2e6; border-radius: 8px;
        font-size: 12px; color: #6c757d;
        background: #fff; text-decoration: none;
        transition: background .15s;
    }
    .pg-btn.active { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }
    .pg-btn:hover:not(.active) { background: #f8fafc; }
    .empty-state {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; padding: 60px 20px;
        text-align: center; color: #9ca3af;
    }
    .empty-state i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .4; }
</style>
@endpush

@section('content')

{{-- Page header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-people-fill"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Data Mahasiswa</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola dan pantau seluruh data mahasiswa terdaftar</p>
        </div>
    </div>

    {{-- Tombol Tambah: admin & operator --}}
    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('Create-Mahasiswa') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Mahasiswa
    </a>
    @endif
</div>

{{-- Stat cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Mahasiswa</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub text-success"><i class="bi bi-graph-up me-1"></i>+12 bulan ini</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Aktif</div>
            <div class="stat-value">{{ $stats['aktif'] }}</div>
            <div class="stat-sub">dari total mahasiswa</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Cuti</div>
            <div class="stat-value">{{ $stats['cuti'] }}</div>
            <div class="stat-sub text-warning">Semester ini</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Lulus</div>
            <div class="stat-value">{{ $stats['lulus'] }}</div>
            <div class="stat-sub">Total lulus</div>
        </div>
    </div>
</div>

{{-- Toolbar --}}
<div class="d-flex gap-2 mb-4 flex-wrap">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" class="search-box" placeholder="Cari nama atau NIM...">
    </div>
    <button class="btn-toolbar">
        <i class="bi bi-funnel"></i> Filter
    </button>
    <button class="btn-toolbar">
        <i class="bi bi-download"></i> Export
    </button>
</div>

{{-- Card grid --}}
@php $colors = ['av-blue','av-teal','av-coral','av-purple','av-amber']; @endphp

@if($mahasiswa->count() > 0)
<div class="mhs-grid">
    @foreach($mahasiswa as $item)
    @php $color = $colors[$loop->index % count($colors)]; @endphp
    <div class="mhs-card">

        {{-- Card Top --}}
        <div class="card-top">
            <div class="avatar {{ $color }}">
                {{ strtoupper(substr($item->nama, 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0">
                <div class="card-name">{{ $item->nama }}</div>
                <div class="card-nim">{{ $item->nim }}</div>
                <div class="card-badges">
                    <span class="badge-pill badge-{{ $item->status }}">
                        ● {{ $item->status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Data Akademik --}}
        <div class="card-section-label">
            <i class="bi bi-mortarboard"></i> Data Akademik
        </div>
        <div class="card-body-info">
            <div style="grid-column:1/-1">
                <div class="info-label"><i class="bi bi-bank"></i> Fakultas</div>
                <div class="info-val">
                    <span class="fakultas-chip">{{ $item->programStudi->fakultas ?? '—' }}</span>
                </div>
            </div>
            <div style="grid-column:1/-1">
                <div class="info-label"><i class="bi bi-building"></i> Program Studi</div>
                <div class="info-val">
                    <span class="prodi-chip">{{ $item->programStudi->nama_prodi ?? '—' }}</span>
                </div>
            </div>
            <div>
                <div class="info-label"><i class="bi bi-calendar3"></i> Angkatan</div>
                <div class="info-val">{{ $item->angkatan }}</div>
            </div>
            <div>
                <div class="info-label"><i class="bi bi-layers"></i> Semester</div>
                <div class="info-val">Semester {{ $item->semester }}</div>
            </div>
        </div>

        {{-- Actions: admin & operator bisa Detail & Edit, hanya admin yang bisa Hapus --}}
        @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
        <div class="card-footer-act">
            <a href="{{ route('show-mahasiswa', $item->nim) }}" class="btn-edit-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="{{ route('edit-mahasiswa', $item->nim) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @if(strtolower(trim(auth()->user()->role)) === 'admin')
            <form action="{{ route('hapus-mahasiswa', $item->nim) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-del-card"
                    onclick="return confirm('Yakin ingin menghapus data {{ $item->nama }}?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
            @endif
        </div>
        @endif

    </div>
    @endforeach
</div>

@else
<div class="empty-state">
    <i class="bi bi-inbox"></i>
    <p class="mb-0" style="font-size:14px">Belum ada data mahasiswa</p>
    <p class="text-muted mt-1" style="font-size:12px">
        Klik "Tambah Mahasiswa" untuk mendaftarkan mahasiswa baru
    </p>
</div>
@endif

{{-- Pagination --}}
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $mahasiswa->count() }} dari {{ $mahasiswa->total() }} mahasiswa
    </small>
    <div class="d-flex gap-1">
        @if($mahasiswa->onFirstPage())
            <span class="pg-btn" style="opacity:.4;pointer-events:none">
                <i class="bi bi-chevron-left" style="font-size:11px"></i>
            </span>
        @else
            <a href="{{ $mahasiswa->previousPageUrl() }}" class="pg-btn">
                <i class="bi bi-chevron-left" style="font-size:11px"></i>
            </a>
        @endif

        @foreach($mahasiswa->getUrlRange(1, $mahasiswa->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="pg-btn {{ $page == $mahasiswa->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endforeach

        @if($mahasiswa->hasMorePages())
            <a href="{{ $mahasiswa->nextPageUrl() }}" class="pg-btn">
                <i class="bi bi-chevron-right" style="font-size:11px"></i>
            </a>
        @else
            <span class="pg-btn" style="opacity:.4;pointer-events:none">
                <i class="bi bi-chevron-right" style="font-size:11px"></i>
            </span>
        @endif
    </div>
</div>

@endsection