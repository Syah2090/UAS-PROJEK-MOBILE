@extends('layouts.siakad')

@section('title', 'Data Program Studi')

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <h5>Data Program Studi</h5>
            <p>Kelola seluruh program studi</p>
        </div>
    </div>
    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('program-studi.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Program Studi
    </a>
    @endif
</div>

<div class="stat-row">
    <div class="stat-card">
        <div class="stat-label">Total Prodi</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">D3</div>
        <div class="stat-value">{{ $stats['d3'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">D4</div>
        <div class="stat-value">{{ $stats['d4'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">S1</div>
        <div class="stat-value">{{ $stats['s1'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">S2</div>
        <div class="stat-value">{{ $stats['s2'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">S3</div>
        <div class="stat-value">{{ $stats['s3'] }}</div>
    </div>
</div>

<form method="GET" class="toolbar">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kode / nama prodi / fakultas..." class="search-box">
    </div>
    <select name="jenjang" class="filter-select" onchange="this.form.submit()">
        <option value="">Semua Jenjang</option>
        @foreach(['D3','D4','S1','S2','S3'] as $j)
        <option value="{{ $j }}" @selected(request('jenjang') === $j)>{{ $j }}</option>
        @endforeach
    </select>
    @if(request('search') || request('jenjang'))
    <a href="{{ route('program-studi.index') }}" class="btn-reset"><i class="bi bi-x-lg"></i> Reset</a>
    @endif
</form>

@forelse($programStudis as $i => $prodi)
@if($i === 0 || $i % 4 === 0)
<div class="sia-grid" style="grid-template-columns:repeat(4,1fr)">
@endif
    <div class="sia-card">
        <div class="sia-card-top">
            <div class="sia-avatar av-blue">{{ strtoupper(substr($prodi->nama_prodi, 0, 2)) }}</div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $prodi->nama_prodi }}</div>
                <div class="sia-card-sub mono">{{ $prodi->kode_prodi }}</div>
                <div class="sia-card-badges">
                    @php
                        $jenjangClass = match($prodi->jenjang) {
                            'D3' => 'badge-secondary', 'D4' => 'badge-info',
                            'S1' => 'badge-success', 'S2' => 'badge-warning', 'S3' => 'badge-purple',
                            default => 'badge-secondary',
                        };
                    @endphp
                    <span class="badge-pill {{ $jenjangClass }}">{{ $prodi->jenjang }}</span>
                </div>
            </div>
        </div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label">Fakultas</div>
                <div class="sia-info-val">{{ $prodi->fakultas ?? '—' }}</div>
            </div>
        </div>
        <div class="sia-card-footer">
            <a href="{{ route('program-studi.show', $prodi) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
            <a href="{{ route('program-studi.edit', $prodi) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endif
            @if(strtolower(trim(auth()->user()->role)) === 'admin')
            <form action="{{ route('program-studi.destroy', $prodi) }}" method="POST"
                  onsubmit="return confirm('Hapus program studi ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del-card"><i class="bi bi-trash"></i></button>
            </form>
            @endif
        </div>
    </div>
@if(($i + 1) % 4 === 0 || $loop->last)
</div>
@endif
@empty
<div class="empty-state">
    <i class="bi bi-mortarboard"></i>
    <p>Tidak ada data program studi.</p>
</div>
@endforelse

@if($programStudis->hasPages())
<div class="pagination-wrap">
    <span class="pagination-info">Menampilkan {{ $programStudis->firstItem() }}–{{ $programStudis->lastItem() }} dari {{ $programStudis->total() }} program studi</span>
    <div class="pagination-btns">
        @if($programStudis->onFirstPage())
        <span class="pg-btn disabled"><i class="bi bi-chevron-left"></i></span>
        @else
        <a href="{{ $programStudis->previousPageUrl() }}" class="pg-btn"><i class="bi bi-chevron-left"></i></a>
        @endif

        @foreach($programStudis->getUrlRange(max(1, $programStudis->currentPage() - 2), min($programStudis->lastPage(), $programStudis->currentPage() + 2)) as $page => $url)
        <a href="{{ $url }}" class="pg-btn {{ $page == $programStudis->currentPage() ? 'active' : '' }}">{{ $page }}</a>
        @endforeach

        @if($programStudis->currentPage() < $programStudis->lastPage())
        <a href="{{ $programStudis->nextPageUrl() }}" class="pg-btn"><i class="bi bi-chevron-right"></i></a>
        @else
        <span class="pg-btn disabled"><i class="bi bi-chevron-right"></i></span>
        @endif
    </div>
</div>
@endif

@endsection
