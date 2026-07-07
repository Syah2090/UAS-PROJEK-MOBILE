@extends('layouts.siakad')

@section('title', 'Data Pengguna')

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
        cursor: pointer;
    }
    .badge-green   { background: #dcfce7; color: #166534; }
    .badge-red     { background: #fee2e2; color: #991b1b; }
    .badge-blue    { background: #dbeafe; color: #1e40af; }
    .badge-yellow  { background: #fef9c3; color: #854d0e; }
    .badge-gray    { background: #f1f5f9; color: #64748b; }
    .badge-purple  { background: #ede9fe; color: #5b21b6; }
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
</style>
@endpush

@section('content')

{{-- Alert --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Header --}}
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon-wrap">
            <i class="bi bi-gear-fill"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Data Pengguna</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola seluruh pengguna sistem</p>
        </div>
    </div>

    {{-- Tombol Tambah: hanya admin --}}
    @if(strtolower(trim(auth()->user()->role)) === 'admin')
    <a href="{{ route('users.create') }}" class="btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Pengguna
    </a>
    @endif
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Pengguna</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['admin'] }}</div>
        <div class="stat-label">Admin</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['operator'] }}</div>
        <div class="stat-label">Operator</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['dosen'] }}</div>
        <div class="stat-label">Dosen</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['mahasiswa'] }}</div>
        <div class="stat-label">Mahasiswa</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['active'] }}</div>
        <div class="stat-label">Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $stats['inactive'] }}</div>
        <div class="stat-label">Non-Aktif</div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="filter-bar">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Cari nama / email..." class="form-control">
    <select name="role" class="form-select" style="width:160px">
        <option value="">Semua Role</option>
        <option value="Admin"     @selected(request('role') === 'Admin')>Admin</option>
        <option value="Operator"  @selected(request('role') === 'Operator')>Operator</option>
        <option value="Dosen"     @selected(request('role') === 'Dosen')>Dosen</option>
        <option value="Mahasiswa" @selected(request('role') === 'Mahasiswa')>Mahasiswa</option>
    </select>
    <select name="status" class="form-select" style="width:160px">
        <option value="">Semua Status</option>
        <option value="Active"   @selected(request('status') === 'Active')>Aktif</option>
        <option value="Inactive" @selected(request('status') === 'Inactive')>Non-Aktif</option>
    </select>
    <button type="submit" class="btn-secondary">
        <i class="bi bi-search"></i> Filter
    </button>
    <a href="{{ route('users.index') }}" class="btn-outline">Reset</a>
</form>

{{-- Tabel --}}
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $user)
            <tr>
                <td>{{ $users->firstItem() + $i }}</td>
                <td><div style="font-weight:500">{{ $user->name }}</div></td>
                <td style="color:#6c757d">{{ $user->email }}</td>
                <td>
                    @php
                        $roleClass = match($user->role) {
                            'Admin'     => 'badge-blue',
                            'Operator'  => 'badge-purple',
                            'Dosen'     => 'badge-yellow',
                            'Mahasiswa' => 'badge-gray',
                            default     => 'badge-gray',
                        };
                    @endphp
                    <span class="badge-pill {{ $roleClass }}">{{ $user->role }}</span>
                </td>
                <td>
                    {{-- Toggle status: hanya admin --}}
                    @if(strtolower(trim(auth()->user()->role)) === 'admin')
                    <form action="{{ route('users.toggle', $user) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="badge-pill {{ $user->status === 'Active' ? 'badge-green' : 'badge-red' }}">
                            <i class="bi bi-circle-fill" style="font-size:7px"></i>
                            {{ $user->status === 'Active' ? 'Aktif' : 'Non-Aktif' }}
                        </button>
                    </form>
                    @else
                    <span class="badge-pill {{ $user->status === 'Active' ? 'badge-green' : 'badge-red' }}">
                        <i class="bi bi-circle-fill" style="font-size:7px"></i>
                        {{ $user->status === 'Active' ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons">
                        {{-- Detail: hanya admin --}}
                        @if(strtolower(trim(auth()->user()->role)) === 'admin')
                        <a href="{{ route('users.show', $user) }}" class="btn-sm btn-info">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                        <a href="{{ route('users.edit', $user) }}" class="btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                              onsubmit="return confirm('Hapus pengguna ini?')">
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
                    <i class="bi bi-people" style="font-size:32px;display:block;margin-bottom:10px;opacity:.4"></i>
                    Tidak ada data pengguna.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">
        {{ $users->links() }}
    </div>
</div>

@endsection