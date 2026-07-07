@extends('layouts.siakad')

@section('title', 'Data Program Studi')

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
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }
    .page-header-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .page-icon-wrap {
        width: 48px; height: 48px;
        background: #dbeafe;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
    }
    .page-icon-wrap i { font-size: 24px; color: #1d4ed8; }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .stat-number { font-size: 28px; font-weight: 700; color: #1d4ed8; }
    .stat-label  { font-size: 12px; color: #6c757d; margin-top: 4px; }
    .filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }
    .filter-bar .form-control,
    .filter-bar .form-select {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 14px;
        height: 40px;
        padding: 0 12px;
    }
    .filter-bar .form-control { flex: 1; min-width: 200px; }
    .table-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
    }
    .table-card table {
        width: 100%;
        border-collapse: collapse;
    }
    .table-card thead tr {
        background: #f8fafc;
        border-bottom: 1px solid #e9ecef;
    }
    .table-card th {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #6c757d;
        padding: 12px 16px;
        text-align: left;
    }
    .table-card td {
        padding: 12px 16px;
        font-size: 13px;
        color: #374151;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    .table-card tbody tr:last-child td { border-bottom: none; }
    .table-card tbody tr:hover { background: #f8fafc; }
    .badge-pill {
        font-size: 12px;
        font-weight: 500;
        padding: 4px 12px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: none;
    }
    .badge-blue   { background: #dbeafe; color: #1e40af; }
    .badge-green  { background: #dcfce7; color: #166534; }
    .badge-yellow { background: #fef9c3; color: #854d0e; }
    .badge-purple { background: #ede9fe; color: #5b21b6; }
    .badge-pink   { background: #fce7f3; color: #9d174d; }
    .badge-gray   { background: #f1f5f9; color: #64748b; }
    .btn-sm {
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 7px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: none;
        cursor: pointer;
    }
    .btn-info    { background: #dbeafe; color: #1e40af; }
    .btn-warning { background: #fef9c3; color: #854d0e; }
    .btn-danger  { background: #fee2e2; color: #991b1b; }
    .btn-primary {
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 9px 18px; font-size: 14px;
        font-weight: 500; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-primary:hover { background: #1e40af; color: #fff; }
    .btn-secondary {
        background: #f1f5f9; color: #374151;
        border: none; border-radius: 8px;
        padding: 9px 16px; font-size: 14px; cursor: pointer;
    }
    .btn-outline {
        border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px;
        padding: 9px 16px; font-size: 14px;
        text-decoration: none;
    }
    .pagination-wrap { padding: 16px; }
    .action-buttons { display: flex; gap: 6px; align-items: center; }
    .kode-badge {
        font-family: monospace;
        font-size: 12px;
        font-weight: 600;
        background: #f1f5f9;
        color: #374151;
        padding: 3px 8px;
        border-radius: 6px;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon-wrap">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Data Program Studi</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola seluruh program studi</p>
        </div>
    </div>

    {{-- Tombol Tambah: hanya admin & operator --}}
    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('program-studi.create') }}" class="btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Program Studi
    </a>
    @endif
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Prodi</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['d3'] }}</div>
        <div class="stat-label">D3</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['d4'] }}</div>
        <div class="stat-label">D4</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['s1'] }}</div>
        <div class="stat-label">S1</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['s2'] }}</div>
        <div class="stat-label">S2</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['s3'] }}</div>
        <div class="stat-label">S3</div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="filter-bar">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Cari kode / nama prodi / fakultas..." class="form-control">
    <select name="jenjang" class="form-select" style="width:160px">
        <option value="">Semua Jenjang</option>
        <option value="D3" @selected(request('jenjang') === 'D3')>D3</option>
        <option value="D4" @selected(request('jenjang') === 'D4')>D4</option>
        <option value="S1" @selected(request('jenjang') === 'S1')>S1</option>
        <option value="S2" @selected(request('jenjang') === 'S2')>S2</option>
        <option value="S3" @selected(request('jenjang') === 'S3')>S3</option>
    </select>
    <button type="submit" class="btn-secondary">
        <i class="bi bi-search"></i> Filter
    </button>
    <a href="{{ route('program-studi.index') }}" class="btn-outline">Reset</a>
</form>

{{-- Tabel --}}
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>Kode Prodi</th>
                <th>Nama Program Studi</th>
                <th>Jenjang</th>
                <th>Fakultas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($programStudis as $i => $prodi)
            <tr>
                <td>{{ $programStudis->firstItem() + $i }}</td>
                <td><span class="kode-badge">{{ $prodi->kode_prodi }}</span></td>
                <td style="font-weight:500">{{ $prodi->nama_prodi }}</td>
                <td>
                    @php
                        $jenjangClass = match($prodi->jenjang) {
                            'D3' => 'badge-gray',
                            'D4' => 'badge-blue',
                            'S1' => 'badge-green',
                            'S2' => 'badge-yellow',
                            'S3' => 'badge-purple',
                            default => 'badge-gray',
                        };
                    @endphp
                    <span class="badge-pill {{ $jenjangClass }}">{{ $prodi->jenjang }}</span>
                </td>
                <td style="color:#6c757d">{{ $prodi->fakultas }}</td>
                <td>
                    <div class="action-buttons">
                        {{-- Detail: semua role yang login bisa lihat --}}
                        <a href="{{ route('program-studi.show', $prodi) }}" class="btn-sm btn-info">
                            <i class="bi bi-eye"></i> Detail
                        </a>

                        {{-- Edit & Hapus: hanya admin & operator --}}
                        @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
                        <a href="{{ route('program-studi.edit', $prodi) }}" class="btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        @endif

                        {{-- Hapus: hanya admin --}}
                        @if(strtolower(trim(auth()->user()->role)) === 'admin')
                        <form action="{{ route('program-studi.destroy', $prodi) }}" method="POST"
                              onsubmit="return confirm('Hapus program studi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:40px;color:#9ca3af">
                    <i class="bi bi-mortarboard" style="font-size:32px;display:block;margin-bottom:10px;opacity:.4"></i>
                    Tidak ada data program studi.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">
        {{ $programStudis->links() }}
    </div>
</div>

@endsection