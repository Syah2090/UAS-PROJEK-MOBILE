@extends('layouts.siakad')

@section('title', 'Data Mahasiswa')

@push('styles')
<style>
    .sia-info-label { display: flex; align-items: center; gap: 4px; margin-bottom: 3px; }
    .sia-info-label i { font-size: 12px; }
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
</style>
@endpush

@section('content')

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

    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('Create-Mahasiswa') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Mahasiswa
    </a>
    @endif
</div>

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

@php $colors = ['av-blue','av-teal','av-coral','av-purple','av-amber']; @endphp

@if($mahasiswa->count() > 0)
<div class="sia-grid">
    @foreach($mahasiswa as $item)
    @php $color = $colors[$loop->index % count($colors)]; @endphp
    <div class="sia-card">

        <div class="sia-card-top">
            <div class="sia-avatar {{ $color }}">
                {{ strtoupper(substr($item->nama, 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $item->nama }}</div>
                <div class="sia-card-sub">{{ $item->nim }}</div>
                <div class="sia-card-badges">
                    <span class="badge-pill badge-{{ $item->status }}">
                        ● {{ $item->status }}
                    </span>
                </div>
            </div>
        </div>

        <div class="sia-card-section">
            <i class="bi bi-mortarboard"></i> Data Akademik
        </div>
        <div class="sia-card-info">
            <div style="grid-column:1/-1">
                <div class="sia-info-label"><i class="bi bi-bank"></i> Fakultas</div>
                <div class="sia-info-val">
                    <span class="fakultas-chip">{{ $item->programStudi->fakultas ?? '—' }}</span>
                </div>
            </div>
            <div style="grid-column:1/-1">
                <div class="sia-info-label"><i class="bi bi-building"></i> Program Studi</div>
                <div class="sia-info-val">
                    <span class="prodi-chip">{{ $item->programStudi->nama_prodi ?? '—' }}</span>
                </div>
            </div>
            <div>
                <div class="sia-info-label"><i class="bi bi-calendar3"></i> Angkatan</div>
                <div class="sia-info-val">{{ $item->angkatan }}</div>
            </div>
            <div>
                <div class="sia-info-label"><i class="bi bi-layers"></i> Semester</div>
                <div class="sia-info-val">Semester {{ $item->semester }}</div>
            </div>
        </div>

        @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
        <div class="sia-card-footer">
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

<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $mahasiswa->count() }} dari {{ $mahasiswa->total() }} mahasiswa
    </small>
    <div class="d-flex gap-1">
        @if($mahasiswa->onFirstPage())
            <span class="pg-btn disabled">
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
            <span class="pg-btn disabled">
                <i class="bi bi-chevron-right" style="font-size:11px"></i>
            </span>
        @endif
    </div>
</div>

@endsection
