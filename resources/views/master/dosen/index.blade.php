@extends('layouts.siakad')

@section('title', 'Data Dosen')

@push('styles')
<style>
    .sia-info-label { display: flex; align-items: center; gap: 4px; margin-bottom: 3px; }
    .sia-info-label i { font-size: 12px; }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-person-badge-fill"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Data Dosen</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola seluruh data dosen pengajar</p>
        </div>
    </div>

    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('dosen.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Dosen
    </a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">TOTAL DOSEN</div>
            <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">AKTIF</div>
            <div class="stat-value">{{ $stats['active'] ?? 0 }}</div>
            <div class="stat-sub">Mengajar semester ini</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">NON-AKTIF</div>
            <div class="stat-value">{{ $stats['inactive'] ?? 0 }}</div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mb-4 flex-wrap">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" class="search-box"
               value="{{ request('search') }}"
               placeholder="Cari nama, NIDN, atau email..."
               onchange="document.getElementById('filterForm').submit()">
    </div>
    <button class="btn-toolbar">
        <i class="bi bi-funnel"></i> Filter
    </button>
    <button class="btn-toolbar">
        <i class="bi bi-download"></i> Export
    </button>
    <button class="btn-toolbar" onclick="window.location='{{ url('/dosen') }}'">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
    </button>
</div>

<div class="sia-grid">
    @forelse($dosen as $d)
    @php
        $inisial = strtoupper(substr($d->nama ?? '', 0, 2));
        $colors = ['av-blue','av-teal','av-coral','av-purple','av-amber'];
        $color = $colors[rand(0, count($colors)-1)];
    @endphp
    <div class="sia-card">
        <div class="sia-card-top">
            <div class="sia-avatar {{ $color }}">{{ $inisial }}</div>
            <div style="flex:1; min-width:0">
                <div class="sia-card-name">{{ $d->nama }}</div>
                <div class="sia-card-sub">{{ $d->nidn }}</div>
                <div class="sia-card-badges">
                    @if($d->status === 'Active')
                        <span class="badge-pill badge-Aktif">● Aktif</span>
                    @else
                        <span class="badge-pill bg-secondary text-white">● Non-Aktif</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="sia-card-section">
            <i class="bi bi-mortarboard"></i> Data Akademik
        </div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label"><i class="bi bi-building"></i> Program Studi</div>
                <div class="sia-info-val">{{ $d->programStudi->nama_prodi ?? '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label"><i class="bi bi-briefcase"></i> Jabatan</div>
                <div class="sia-info-val">{{ $d->jabatan ?? '—' }}</div>
            </div>
        </div>

        <div class="sia-card-footer">
            <a href="{{ route('dosen.show', $d->id) }}" class="btn-edit-card">
                <i class="bi bi-eye"></i> Detail
            </a>

            @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
            <a href="{{ route('dosen.edit', $d->id) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endif

            @if(strtolower(trim(auth()->user()->role)) === 'admin')
            <form action="{{ route('dosen.destroy', $d->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-del-card"
                    onclick="return confirm('Yakin ingin menghapus dosen {{ $d->nama }}?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="bi bi-person-badge"></i>
        <p>Belum ada data dosen</p>
    </div>
    @endforelse
</div>

{{ $dosen->links() }}

@endsection
