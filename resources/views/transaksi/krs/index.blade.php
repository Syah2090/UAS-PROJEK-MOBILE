@extends('layouts.siakad')

@section('title', 'Data KRS')

@section('content')

@php $colors = ['av-blue','av-teal','av-coral','av-purple','av-amber']; @endphp

<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap">
            <i class="bi bi-journal-check"></i>
        </div>
        <div>
            <h5>Data KRS</h5>
            <p>Kelola pendaftaran mata kuliah mahasiswa</p>
        </div>
    </div>
    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('krs.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah KRS
    </a>
    @endif
</div>

<div class="stat-row">
    <div class="stat-card">
        <div class="stat-label">Total KRS</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-sub">Semua pendaftaran</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Aktif</div>
        <div class="stat-value text-success">{{ $stats['active'] }}</div>
        <div class="stat-sub text-success">Sedang aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tidak Aktif</div>
        <div class="stat-value text-danger">{{ $stats['inactive'] }}</div>
        <div class="stat-sub text-danger">Ditangguhkan</div>
    </div>
</div>

<form method="GET" action="{{ route('krs.index') }}">
    <div class="toolbar">
        <select name="mahasiswa_nim" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Mahasiswa</option>
            @foreach($mahasiswaList as $mhs)
            <option value="{{ $mhs->nim }}" {{ request('mahasiswa_nim') == $mhs->nim ? 'selected' : '' }}>
                {{ $mhs->nama }} ({{ $mhs->nim }})
            </option>
            @endforeach
        </select>
        <select name="semester" class="filter-select">
            <option value="">Semua Semester</option>
            @foreach($semesters as $s)
            <option value="{{ $s }}" {{ ($semester ?? '') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
            @endforeach
        </select>
        <select name="status" class="filter-select">
            <option value="">Semua Status</option>
            <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Aktif</option>
            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
        <button type="submit" class="btn-tambah">
            <i class="bi bi-funnel"></i> Filter
        </button>
        @if(request('mahasiswa_nim') || $semester || request('status'))
        <a href="{{ route('krs.index') }}" class="btn-reset">
            <i class="bi bi-x"></i> Reset
        </a>
        @endif
    </div>
</form>

@if($krs->count() > 0)
<div class="sia-grid">
    @foreach($krs as $item)
    @php
        $role = strtolower(trim(auth()->user()?->role));
        $color = $colors[$loop->index % 5];
    @endphp
    <div class="sia-card">

        <div class="sia-card-top">
            <div class="sia-avatar {{ $color }}">
                {{ strtoupper(substr($item->mahasiswa->nama ?? '??', 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $item->mahasiswa->nama ?? '—' }}</div>
                <div class="sia-card-sub">{{ $item->mahasiswa->nim ?? '' }}</div>
                <div class="sia-card-badges">
                    <span class="badge-pill badge-{{ $item->status }}">
                        ● {{ $item->status === 'Active' ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="sia-card-section">
            <i class="bi bi-easel2"></i> Detail Kelas
        </div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label"><i class="bi bi-hash"></i> Kode Kelas</div>
                <div class="sia-info-val text-primary">{{ $item->kelas->kode_kelas ?? '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label"><i class="bi bi-calendar3"></i> Hari</div>
                <div class="sia-info-val">{{ $item->kelas->hari ?? '—' }}</div>
            </div>
            <div style="grid-column:1/-1">
                <div class="sia-info-label"><i class="bi bi-book"></i> Mata Kuliah</div>
                <div class="sia-info-val">{{ $item->kelas->mataKuliah->nama_mk ?? '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label"><i class="bi bi-calendar-date"></i> Tgl Daftar</div>
                <div class="sia-info-val">
                    {{ $item->tgl_daftar
                        ? \Carbon\Carbon::parse($item->tgl_daftar)->format('d M Y')
                        : ($item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : '—') }}
                </div>
            </div>
        </div>

        <div class="sia-card-footer">
            @if($role === 'mahasiswa')
            <a href="{{ route('krs.show.mahasiswa', $item->id) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            @else
            <a href="{{ route('krs.show', $item->id) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            @endif

            @if(in_array($role, ['admin', 'operator']))
            <a href="{{ route('krs.edit', $item->id) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endif

            @if($role === 'admin')
            <form action="{{ route('krs.destroy', $item->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del-card"
                    onclick="return confirm('Yakin hapus KRS ini?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
            @endif

            @if($role === 'dosen' && $item->status === 'Inactive')
            <form action="{{ route('krs.validate', $item->id) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="Active">
                <button type="submit" class="btn-edit-card"
                    onclick="return confirm('Validasi KRS ini?')"
                    style="border-color:#16a34a;color:#16a34a">
                    <i class="bi bi-check-lg"></i> Validasi
                </button>
            </form>
            @endif
        </div>

    </div>
    @endforeach
</div>

<div class="pagination-wrap">
    <span class="pagination-info">
        Menampilkan {{ $krs->firstItem() }}–{{ $krs->lastItem() }} dari {{ $krs->total() }} data
    </span>
    <div class="pagination-btns">
        @if($krs->onFirstPage())
            <span class="pg-btn disabled">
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
            <span class="pg-btn disabled">
                <i class="bi bi-chevron-right" style="font-size:11px"></i>
            </span>
        @endif
    </div>
</div>

@else
<div class="empty-state">
    <i class="bi bi-journal-x"></i>
    <p>Belum ada data KRS</p>
    <p class="text-muted" style="font-size:12px">Klik "Tambah KRS" untuk mendaftarkan mahasiswa ke kelas</p>
</div>
@endif

@endsection
