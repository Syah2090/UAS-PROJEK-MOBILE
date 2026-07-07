@extends('layouts.siakad')

@section('title', 'Data Ruang')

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
    @if(strtolower(auth()->user()->role) === 'admin')
    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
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
    .stat-card { background: #fff; border: 1px solid #e9ecef; border-radius: 16px; padding: 18px 20px; }
    .stat-label { font-size:11px;font-weight:500;text-transform:uppercase;letter-spacing:.06em;color:#6c757d;margin-bottom:6px; }
    .stat-value { font-size:24px;font-weight:600;color:#212529; }
    .stat-sub   { font-size:11px;margin-top:4px;color:#6c757d; }
    .search-wrap { position:relative;flex:1; }
    .search-wrap .bi-search { position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#6c757d;font-size:14px; }
    .search-box {
        width:100%;border:1px solid #dee2e6;border-radius:8px;
        padding:7px 12px 7px 36px;font-size:14px;height:42px;background:#fff;
        transition:border-color .15s,box-shadow .15s;
    }
    .search-box:focus { border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.1);outline:none; }
    .btn-toolbar {
        border:1px solid #dee2e6;background:#fff;color:#6c757d;border-radius:8px;
        padding:0 16px;font-size:13px;height:42px;
        display:inline-flex;align-items:center;gap:6px;
        transition:background .15s;cursor:pointer;
    }
    .btn-toolbar:hover { background:#f8fafc; }
    .btn-tambah {
        background:#1d4ed8;color:#fff;border:none;border-radius:8px;
        padding:0 20px;font-size:14px;font-weight:500;height:42px;
        display:inline-flex;align-items:center;gap:6px;
        transition:background .15s;text-decoration:none;
    }
    .btn-tambah:hover { background:#1e40af;color:#fff; }
    .ruang-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:14px; }
    .ruang-card { background:#fff;border:1px solid #e9ecef;border-radius:16px; overflow:hidden;transition:border-color .15s,box-shadow .15s; }
    .ruang-card:hover { border-color:#c7d7f8;box-shadow:0 2px 12px rgba(29,78,216,.06); }
    .card-top { padding:14px 16px 12px; display:flex;align-items:flex-start;gap:12px; border-bottom:1px solid #f0f0f0; }
    .ruang-avatar { width:42px;height:42px;border-radius:12px; background:#dbeafe;color:#1e40af; display:flex;align-items:center;justify-content:center; font-size:20px;flex-shrink:0; }
    .card-name  { font-size:14px;font-weight:600;color:#212529;line-height:1.3; }
    .card-kode  { font-size:11px;color:#6c757d;margin-top:2px;font-family:monospace; }
    .gedung-chip { font-size:11px;background:#ede9fe;color:#5b21b6; padding:2px 8px;border-radius:100px;display:inline-block; margin-top:6px; }
    .card-section-label { font-size:9px;font-weight:600;text-transform:uppercase;letter-spacing:.08em; color:#94a3b8;padding:10px 16px 4px;border-top:1px solid #f0f0f0; }
    .card-body-info { padding:8px 16px 12px; display:grid;grid-template-columns:1fr 1fr;gap:10px 14px; }
    .info-label { font-size:10px;text-transform:uppercase;letter-spacing:.05em; color:#9ca3af;margin-bottom:3px; display:flex;align-items:center;gap:4px; }
    .info-label i { font-size:12px; }
    .info-val { font-size:12px;font-weight:500;color:#374151; }
    .fasilitas-text { font-size:11px;color:#6c757d; display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical; overflow:hidden;line-height:1.5; }
    .kapasitas-bar-wrap { background:#f1f5f9;border-radius:100px;height:6px;margin-top:4px; }
    .kapasitas-bar { background:#1d4ed8;border-radius:100px;height:6px; transition:width .3s; }
    .card-footer-act { padding:10px 16px;border-top:1px solid #f0f0f0; display:flex;gap:6px; }
    .btn-action { flex:1;display:inline-flex;align-items:center; justify-content:center;gap:5px; padding:6px 10px;border:1px solid #dee2e6;border-radius:8px; background:#fff;color:#495057;font-size:12px; cursor:pointer;text-decoration:none; transition:background .15s,border-color .15s,color .15s; }
    .btn-action:hover { background:#dbeafe;border-color:#1d4ed8;color:#1d4ed8; }
    .btn-del { display:inline-flex;align-items:center;justify-content:center; padding:6px 12px;border:1px solid #dee2e6;border-radius:8px; background:#fff;color:#dc3545;font-size:12px;cursor:pointer; transition:background .15s,border-color .15s; }
    .btn-del:hover { background:#fee2e2;border-color:#dc3545; }
    .pg-btn { width:32px;height:32px;display:flex;align-items:center;justify-content:center; border:1px solid #dee2e6;border-radius:8px;font-size:12px;color:#6c757d; background:#fff;text-decoration:none;transition:background .15s; }
    .pg-btn.active { background:#1d4ed8;color:#fff;border-color:#1d4ed8; }
    .pg-btn:hover:not(.active) { background:#f8fafc; }
    .empty-state { background:#fff;border:1px solid #e9ecef;border-radius:16px; padding:60px 20px;text-align:center;color:#9ca3af; }
    .empty-state i { font-size:40px;display:block;margin-bottom:12px;opacity:.4; }
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius:12px;font-size:13px;">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Page Header --}}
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

{{-- Stat Cards --}}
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

{{-- Toolbar --}}
<div class="d-flex gap-2 mb-4 flex-wrap">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" class="search-box" placeholder="Cari nama atau kode ruangan...">
    </div>
    <button class="btn-toolbar"><i class="bi bi-funnel"></i> Filter</button>
</div>

{{-- Card Grid --}}
@if($ruang->count() > 0)
<div class="ruang-grid" id="ruangGrid">
    @foreach($ruang as $item)
    @php
        $kapPct = min(100, ($item->kapasitas / max($stats['max_kapasitas'], 1)) * 100);
        $role   = strtolower(auth()->user()->role);
    @endphp
    <div class="ruang-card" data-name="{{ strtolower($item->nama_ruangan) }}" data-kode="{{ strtolower($item->kode_ruangan) }}">

        <div class="card-top">
            <div class="ruang-avatar"><i class="bi bi-door-open"></i></div>
            <div style="flex:1;min-width:0">
                <div class="card-name">{{ $item->nama_ruangan }}</div>
                <div class="card-kode">{{ $item->kode_ruangan }}</div>
                <span class="gedung-chip"><i class="bi bi-building me-1"></i>{{ $item->gedung }}</span>
            </div>
        </div>

        <div class="card-section-label"><i class="bi bi-info-circle"></i> Detail Ruangan</div>
        <div class="card-body-info">
            <div>
                <div class="info-label"><i class="bi bi-people"></i> Kapasitas</div>
                <div class="info-val">{{ $item->kapasitas }} kursi</div>
                <div class="kapasitas-bar-wrap">
                    <div class="kapasitas-bar" style="width:{{ $kapPct }}%"></div>
                </div>
            </div>
            <div>
                <div class="info-label"><i class="bi bi-geo-alt"></i> Gedung</div>
                <div class="info-val">{{ $item->gedung }}</div>
            </div>
            @if($item->fasilitas)
            <div style="grid-column:1/-1">
                <div class="info-label"><i class="bi bi-stars"></i> Fasilitas</div>
                <div class="fasilitas-text">{{ $item->fasilitas }}</div>
            </div>
            @endif
        </div>

        @if(in_array($role, ['admin', 'operator']))
        <div class="card-footer-act">
            <a href="{{ route('ruang.show', $item->id) }}" class="btn-action">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="{{ route('ruang.edit', $item->id) }}" class="btn-action">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @if($role === 'admin')
            <form action="{{ route('ruang.destroy', $item->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del"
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

{{-- Pagination --}}
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $ruang->count() }} dari {{ $ruang->total() }} ruangan
    </small>
    <div class="d-flex gap-1">
        @if($ruang->onFirstPage())
            <span class="pg-btn" style="opacity:.4;pointer-events:none">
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
            <span class="pg-btn" style="opacity:.4;pointer-events:none">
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
        document.querySelectorAll('#ruangGrid .ruang-card').forEach(card => {
            const name = card.dataset.name;
            const kode = card.dataset.kode;
            card.style.display = (name.includes(q) || kode.includes(q)) ? '' : 'none';
        });
    });
</script>
@endpush