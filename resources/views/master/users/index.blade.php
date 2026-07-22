@extends('layouts.siakad')

@section('title', 'Data Pengguna')

@section('content')

@if(session('success'))
<div class="flash-msg success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="flash-msg error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
@endif

<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap" style="background:#ede9fe;color:#5b21b6"><i class="bi bi-gear-fill"></i></div>
        <div>
            <h5>Data Pengguna</h5>
            <p>Kelola seluruh pengguna sistem</p>
        </div>
    </div>
    @if(strtolower(trim(auth()->user()->role)) === 'admin')
    <a href="{{ route('users.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Pengguna
    </a>
    @endif
</div>

<div class="stat-row">
    <div class="stat-card">
        <div class="stat-label">Total</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Admin</div>
        <div class="stat-value">{{ $stats['admin'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Operator</div>
        <div class="stat-value">{{ $stats['operator'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Dosen</div>
        <div class="stat-value">{{ $stats['dosen'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Mahasiswa</div>
        <div class="stat-value">{{ $stats['mahasiswa'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Aktif</div>
        <div class="stat-value text-success">{{ $stats['active'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Non-Aktif</div>
        <div class="stat-value text-danger">{{ $stats['inactive'] }}</div>
    </div>
</div>

<form method="GET" class="toolbar">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama / email..." class="search-box">
    </div>
    <select name="role" class="filter-select" onchange="this.form.submit()">
        <option value="">Semua Role</option>
        @foreach(['admin','operator','dosen','mahasiswa'] as $r)
        <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
        @endforeach
    </select>
    <select name="status" class="filter-select" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="Active" @selected(request('status') === 'Active')>Aktif</option>
        <option value="Inactive" @selected(request('status') === 'Inactive')>Non-Aktif</option>
    </select>
    @if(request('search') || request('role') || request('status'))
    <a href="{{ route('users.index') }}" class="btn-reset"><i class="bi bi-x-lg"></i> Reset</a>
    @endif
</form>

@forelse($users as $i => $user)
@if($i === 0 || $i % 4 === 0)
<div class="sia-grid" style="grid-template-columns:repeat(4,1fr)">
@endif
    <div class="sia-card">
        <div class="sia-card-top">
            @php
                $avatarClass = match(strtolower($user->role)) {
                    'admin' => 'av-blue', 'operator' => 'av-purple',
                    'dosen' => 'av-teal', 'mahasiswa' => 'av-amber',
                    default => 'av-blue',
                };
            @endphp
            <div class="sia-avatar {{ $avatarClass }}">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $user->name }}</div>
                <div class="sia-card-sub">{{ $user->email }}</div>
                <div class="sia-card-badges">
                    @php
                        $roleClass = match(strtolower($user->role)) {
                            'admin' => 'badge-info', 'operator' => 'badge-purple',
                            'dosen' => 'badge-teal', 'mahasiswa' => 'badge-secondary',
                            default => 'badge-secondary',
                        };
                    @endphp
                    <span class="badge-pill {{ $roleClass }}">{{ ucfirst($user->role) }}</span>
                    @if(strtolower(trim(auth()->user()->role)) === 'admin')
                    <form action="{{ route('users.toggle', $user) }}" method="POST" style="display:inline">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="badge-pill {{ $user->status === 'Active' ? 'badge-success' : 'badge-danger' }}">
                            <i class="bi bi-circle-fill" style="font-size:6px"></i>
                            {{ $user->status === 'Active' ? 'Aktif' : 'Non-Aktif' }}
                        </button>
                    </form>
                    @else
                    <span class="badge-pill {{ $user->status === 'Active' ? 'badge-success' : 'badge-danger' }}">
                        <i class="bi bi-circle-fill" style="font-size:6px"></i>
                        {{ $user->status === 'Active' ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                    @endif
                </div>
            </div>
        </div>
        @if(strtolower(trim(auth()->user()->role)) === 'admin')
        <div class="sia-card-footer">
            <a href="{{ route('users.show', $user) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="{{ route('users.edit', $user) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form action="{{ route('users.destroy', $user) }}" method="POST"
                  onsubmit="return confirm('Hapus pengguna ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del-card"><i class="bi bi-trash"></i></button>
            </form>
        </div>
        @endif
    </div>
@if(($i + 1) % 4 === 0 || $loop->last)
</div>
@endif
@empty
<div class="empty-state">
    <i class="bi bi-people"></i>
    <p>Tidak ada data pengguna.</p>
</div>
@endforelse

@if($users->hasPages())
<div class="pagination-wrap">
    <span class="pagination-info">Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} pengguna</span>
    <div class="pagination-btns">
        @if($users->onFirstPage())
        <span class="pg-btn disabled"><i class="bi bi-chevron-left"></i></span>
        @else
        <a href="{{ $users->previousPageUrl() }}" class="pg-btn"><i class="bi bi-chevron-left"></i></a>
        @endif
        @foreach($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
        <a href="{{ $url }}" class="pg-btn {{ $page == $users->currentPage() ? 'active' : '' }}">{{ $page }}</a>
        @endforeach
        @if($users->currentPage() < $users->lastPage())
        <a href="{{ $users->nextPageUrl() }}" class="pg-btn"><i class="bi bi-chevron-right"></i></a>
        @else
        <span class="pg-btn disabled"><i class="bi bi-chevron-right"></i></span>
        @endif
    </div>
</div>
@endif

@endsection
