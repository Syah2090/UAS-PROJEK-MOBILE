@extends('layouts.siakad')

@section('title', 'Data KRS')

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
    <a href="{{ route('kelas.index') }}"
       class="nav-link-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
        <i class="bi bi-easel2"></i> Kelas
    </a>
    <a href="{{ route('krs.index') }}"
       class="nav-link-item {{ request()->routeIs('krs.*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> KRS
    </a>
    {{-- Menu Pengguna: hanya admin --}}
    @if(strtolower(trim(auth()->user()->role)) === 'admin')
    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .icon-wrap {
        width: 42px; height: 42px; background: #dbeafe;
        border-radius: 12px; display: flex;
        align-items: center; justify-content: center; flex-shrink: 0;
    }
    .icon-wrap i { font-size: 20px; color: #1d4ed8; }

    .stat-card {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; padding: 18px 20px;
    }
    .stat-label { font-size: 11px; font-weight: 500; text-transform: uppercase;
        letter-spacing: .06em; color: #6c757d; margin-bottom: 6px; }
    .stat-value { font-size: 24px; font-weight: 600; color: #212529; }
    .stat-sub   { font-size: 11px; margin-top: 4px; color: #6c757d; }

    .filter-wrap {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 12px; padding: 14px 16px;
        margin-bottom: 16px;
    }
    .search-wrap { position: relative; }
    .search-wrap .bi-search {
        position: absolute; left: 12px; top: 50%;
        transform: translateY(-50%); color: #6c757d; font-size: 14px;
    }
    .search-box {
        width: 100%; border: 1px solid #dee2e6; border-radius: 8px;
        padding: 7px 12px 7px 36px; font-size: 14px; height: 38px;
    }
    .search-box:focus { border-color: #1d4ed8; outline: none;
        box-shadow: 0 0 0 3px rgba(29,78,216,.1); }
    .filter-select {
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 0 12px; font-size: 13px; height: 38px;
        background: #fff; color: #495057;
    }
    .btn-filter {
        background: #1d4ed8; color: #fff; border: none;
        border-radius: 8px; padding: 0 16px; font-size: 13px;
        height: 38px; display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s; cursor: pointer;
    }
    .btn-filter:hover { background: #1e40af; }
    .btn-reset {
        background: #fff; color: #6c757d;
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 0 14px; font-size: 13px; height: 38px;
        display: inline-flex; align-items: center; gap: 5px;
        text-decoration: none; transition: background .15s;
    }
    .btn-reset:hover { background: #f8fafc; color: #495057; }
    .btn-tambah {
        background: #1d4ed8; color: #fff; border: none;
        border-radius: 8px; padding: 0 20px; font-size: 14px;
        font-weight: 500; height: 42px;
        display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s; text-decoration: none;
    }
    .btn-tambah:hover { background: #1e40af; color: #fff; }

    .tbl-wrap {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; overflow: hidden;
    }
    .tbl-wrap table { margin: 0; }
    .tbl-wrap thead th {
        background: #f8fafc; font-size: 11px; font-weight: 600;
        text-transform: uppercase; letter-spacing: .06em;
        color: #6c757d; border-bottom: 1px solid #e9ecef;
        padding: 12px 16px; white-space: nowrap;
    }
    .tbl-wrap tbody td {
        padding: 12px 16px; font-size: 13px;
        color: #374151; border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    .tbl-wrap tbody tr:last-child td { border-bottom: none; }
    .tbl-wrap tbody tr:hover td { background: #f8fafc; }

    .badge-pill {
        font-size: 11px; font-weight: 500;
        padding: 3px 10px; border-radius: 100px;
        display: inline-flex; align-items: center; gap: 4px;
    }
    .badge-Active   { background: #dcfce7; color: #166534; }
    .badge-Inactive { background: #fee2e2; color: #991b1b; }

    .btn-action {
        display: inline-flex; align-items: center; justify-content: center;
        gap: 4px; padding: 5px 10px; border-radius: 7px;
        font-size: 12px; text-decoration: none;
        border: 1px solid #dee2e6; background: #fff; color: #495057;
        transition: all .15s; cursor: pointer;
    }
    .btn-action:hover { background: #dbeafe; border-color: #1d4ed8; color: #1d4ed8; }
    .btn-action.danger { color: #dc3545; }
    .btn-action.danger:hover { background: #fee2e2; border-color: #dc3545; color: #dc3545; }

    .pg-btn {
        width: 32px; height: 32px; display: flex;
        align-items: center; justify-content: center;
        border: 1px solid #dee2e6; border-radius: 8px;
        font-size: 12px; color: #6c757d;
        background: #fff; text-decoration: none; transition: background .15s;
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

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-journal-check"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Data KRS</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola pendaftaran mata kuliah mahasiswa</p>
        </div>
    </div>

    {{-- Tombol Tambah: admin & operator --}}
    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('krs.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah KRS
    </a>
    @endif
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Total KRS</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub">Semua pendaftaran</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Aktif</div>
            <div class="stat-value text-success">{{ $stats['active'] }}</div>
            <div class="stat-sub">Sedang aktif</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Tidak Aktif</div>
            <div class="stat-value text-danger">{{ $stats['inactive'] }}</div>
            <div class="stat-sub">Ditangguhkan</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-wrap">
    <form method="GET" action="{{ route('krs.index') }}" class="d-flex gap-2 flex-wrap">
        <div class="search-wrap flex-grow-1">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="search-box"
                   placeholder="Cari nama mahasiswa atau kode kelas..."
                   value="{{ request('search') }}">
        </div>
        <select name="status" class="filter-select">
            <option value="">Semua Status</option>
            <option value="Active"   {{ request('status') == 'Active'   ? 'selected' : '' }}>Aktif</option>
            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
        <button type="submit" class="btn-filter">
            <i class="bi bi-funnel"></i> Filter
        </button>
        <a href="{{ route('krs.index') }}" class="btn-reset">
            <i class="bi bi-x"></i> Reset
        </a>
    </form>
</div>

{{-- Table --}}
@if($krs->count() > 0)
<div class="tbl-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>NO</th>
                <th>Mahasiswa</th>
                <th>Kelas</th>
                <th>Mata Kuliah</th>
                <th>Tgl Daftar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($krs as $item)
            @php $role = strtolower(trim(auth()->user()?->role)); @endphp
            <tr>
                <td style="color:#9ca3af">{{ $loop->iteration + ($krs->currentPage() - 1) * $krs->perPage() }}</td>
                <td>
                    <div style="font-weight:500">{{ $item->mahasiswa->nama ?? '—' }}</div>
                    <div style="font-size:11px;color:#9ca3af">{{ $item->mahasiswa->nim ?? '' }}</div>
                </td>
                <td>
                    <span style="font-weight:600;color:#1d4ed8">{{ $item->kelas->kode_kelas ?? '—' }}</span>
                    <div style="font-size:11px;color:#9ca3af">{{ $item->kelas->hari ?? '' }}</div>
                </td>
                <td>{{ $item->kelas->mataKuliah->nama_mk ?? '—' }}</td>
                <td>
                    {{
                        $item->tgl_daftar
                            ? \Carbon\Carbon::parse($item->tgl_daftar)->format('d M Y')
                            : ($item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : '—')
                    }}
                </td>
                <td>
                    <span class="badge-pill badge-{{ $item->status }}">
                        ● {{ $item->status === 'Active' ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        {{-- Detail: mahasiswa lihat route berbeda --}}
                        @if($role === 'mahasiswa')
                        <a href="{{ route('krs.show.mahasiswa', $item->id) }}" class="btn-action">
                            <i class="bi bi-eye"></i>
                        </a>
                        @else
                        <a href="{{ route('krs.show', $item->id) }}" class="btn-action">
                            <i class="bi bi-eye"></i>
                        </a>
                        @endif

                        {{-- Edit: admin & operator --}}
                        @if(in_array($role, ['admin', 'operator']))
                        <a href="{{ route('krs.edit', $item->id) }}" class="btn-action">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endif

                        {{-- Hapus: hanya admin --}}
                        @if($role === 'admin')
                        <form action="{{ route('krs.destroy', $item->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-action danger"
                                onclick="return confirm('Yakin hapus KRS ini?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif

                        {{-- Validasi: dosen --}}
                        @if($role === 'dosen' && $item->status === 'Inactive')
                        <form action="{{ route('krs.validate', $item->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="Active">
                            <button type="submit" class="btn-action"
                                onclick="return confirm('Validasi KRS ini?')">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $krs->firstItem() }}–{{ $krs->lastItem() }} dari {{ $krs->total() }} data
    </small>
    <div class="d-flex gap-1">
        @if($krs->onFirstPage())
            <span class="pg-btn" style="opacity:.4;pointer-events:none">
                <i class="bi bi-chevron-left" style="font-size:11px"></i>
            </span>
        @else
            <a href="{{ $krs->previousPageUrl() }}" class="pg-btn">
                <i class="bi bi-chevron-left" style="font-size:11px"></i>
            </a>
        @endif
        @foreach($krs->getUrlRange(1, $krs->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="pg-btn {{ $page == $krs->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endforeach
        @if($krs->hasMorePages())
            <a href="{{ $krs->nextPageUrl() }}" class="pg-btn">
                <i class="bi bi-chevron-right" style="font-size:11px"></i>
            </a>
        @else
            <span class="pg-btn" style="opacity:.4;pointer-events:none">
                <i class="bi bi-chevron-right" style="font-size:11px"></i>
            </span>
        @endif
    </div>
</div>

@else
<div class="empty-state">
    <i class="bi bi-journal-x"></i>
    <p class="mb-0" style="font-size:14px">Belum ada data KRS</p>
    <p class="text-muted mt-1" style="font-size:12px">Klik "Tambah KRS" untuk mendaftarkan mahasiswa ke kelas</p>
</div>
@endif

@endsection