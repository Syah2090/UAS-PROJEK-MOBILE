@extends('layouts.siakad')

@section('title', 'Data Ruang')

@push('styles')
<style>
    .ruang-avatar {
        width: 42px; height: 42px; border-radius: 12px;
        background: #dbeafe; color: #1e40af;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; flex-shrink: 0;
    }
    .gedung-chip {
        font-size: 11px; background: #ede9fe; color: #5b21b6;
        padding: 2px 8px; border-radius: 100px;
        display: inline-block; margin-top: 6px;
    }
    .sia-info-label { display: flex; align-items: center; gap: 4px; margin-bottom: 3px; }
    .sia-info-label i { font-size: 12px; }
    .fasilitas-text {
        font-size: 11px; color: #6c757d;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;
    }
    .kapasitas-bar-wrap { background: #f1f5f9; border-radius: 100px; height: 6px; margin-top: 4px; }
    .kapasitas-bar { background: #1d4ed8; border-radius: 100px; height: 6px; transition: width .3s; }
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius:12px;font-size:13px;">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap"><i class="bi bi-door-open-fill"></i></div>
        <div>
            <h5 class="fw-semibold mb-0">Data Ruang</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola ruangan dan fasilitas yang tersedia</p>
        </div>
    </div>
    @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator']))
    <a href="{{ route('ruang.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Ruang
    </a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Ruang</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub">Ruangan terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Kapasitas</div>
            <div class="stat-value">{{ number_format($stats['total_kapasitas']) }}</div>
            <div class="stat-sub">Kursi tersedia</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Kapasitas Terbesar</div>
            <div class="stat-value">{{ $stats['max_kapasitas'] }}</div>
            <div class="stat-sub">Kursi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Rata-rata Kapasitas</div>
            <div class="stat-value">{{ $stats['avg_kapasitas'] }}</div>
            <div class="stat-sub">Kursi per ruang</div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mb-4 flex-wrap">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" class="search-box" placeholder="Cari nama atau kode ruangan...">
    </div>
    <button class="btn-toolbar"><i class="bi bi-funnel"></i> Filter</button>
</div>

@if($ruang->count() > 0)
<div class="sia-grid" id="ruangGrid">
    @foreach($ruang as $item)
    @php
        $kapPct = min(100, ($item->kapasitas / max($stats['max_kapasitas'], 1)) * 100);
        $role   = strtolower(auth()->user()->role);
    @endphp
    <div class="sia-card" data-name="{{ strtolower($item->nama_ruangan) }}" data-kode="{{ strtolower($item->kode_ruangan) }}">

        <div class="sia-card-top">
            <div class="ruang-avatar"><i class="bi bi-door-open"></i></div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $item->nama_ruangan }}</div>
                <div class="sia-card-sub" style="font-family:monospace">{{ $item->kode_ruangan }}</div>
                <span class="gedung-chip"><i class="bi bi-building me-1"></i>{{ $item->gedung }}</span>
            </div>
        </div>

        <div class="sia-card-section"><i class="bi bi-info-circle"></i> Detail Ruangan</div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label"><i class="bi bi-people"></i> Kapasitas</div>
                <div class="sia-info-val">{{ $item->kapasitas }} kursi</div>
                <div class="kapasitas-bar-wrap">
                    <div class="kapasitas-bar" style="width:{{ $kapPct }}%"></div>
                </div>
            </div>
            <div>
                <div class="sia-info-label"><i class="bi bi-geo-alt"></i> Gedung</div>
                <div class="sia-info-val">{{ $item->gedung }}</div>
            </div>
            @if($item->fasilitas)
            <div style="grid-column:1/-1">
                <div class="sia-info-label"><i class="bi bi-stars"></i> Fasilitas</div>
                <div class="fasilitas-text">{{ $item->fasilitas }}</div>
            </div>
            @endif
        </div>

        @if(in_array($role, ['admin', 'operator']))
        <div class="sia-card-footer">
            <a href="{{ route('ruang.show', $item->id) }}" class="btn-edit-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="{{ route('ruang.edit', $item->id) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @if($role === 'admin')
            <form action="{{ route('ruang.destroy', $item->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del-card"
                    onclick="return confirm('Yakin ingin menghapus ruang {{ $item->nama_ruangan }}?')">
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
    <i class="bi bi-door-closed"></i>
    <p class="mb-0" style="font-size:14px">Belum ada data ruangan</p>
    <p class="text-muted mt-1" style="font-size:12px">Klik "Tambah Ruang" untuk menambahkan ruangan baru</p>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $ruang->count() }} dari {{ $ruang->total() }} ruangan
    </small>
    <div class="d-flex gap-1">
        @if($ruang->onFirstPage())
            <span class="pg-btn disabled">
                <i class="bi bi-chevron-left" style="font-size:11px"></i>
            </span>
        @else
            <a href="{{ $ruang->previousPageUrl() }}" class="pg-btn">
                <i class="bi bi-chevron-left" style="font-size:11px"></i>
            </a>
        @endif

        @foreach($ruang->getUrlRange(1, $ruang->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="pg-btn {{ $page == $ruang->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endforeach

        @if($ruang->hasMorePages())
            <a href="{{ $ruang->nextPageUrl() }}" class="pg-btn">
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

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#ruangGrid .sia-card').forEach(card => {
            const name = card.dataset.name;
            const kode = card.dataset.kode;
            card.style.display = (name.includes(q) || kode.includes(q)) ? '' : 'none';
        });
    });
</script>
@endpush
