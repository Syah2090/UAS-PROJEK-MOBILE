@extends('layouts.siakad')

@section('title', 'Data Kelas')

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

    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
@endsection

@push('styles')
<style>
    /* ── Icon wrap ── */
    .icon-wrap {
        width: 42px; height: 42px;
        background: #dbeafe;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .icon-wrap i { font-size: 20px; color: #1d4ed8; }

    /* ── Stat cards ── */
    .stat-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 18px 20px;
    }
    .stat-label {
        font-size: 11px; font-weight: 500;
        text-transform: uppercase; letter-spacing: .06em;
        color: #6c757d; margin-bottom: 6px;
    }
    .stat-value { font-size: 24px; font-weight: 600; color: #212529; }
    .stat-sub   { font-size: 11px; margin-top: 4px; color: #6c757d; }

    /* ── Toolbar ── */
    .search-wrap { position: relative; flex: 1; }
    .search-wrap .bi-search {
        position: absolute; left: 12px; top: 50%;
        transform: translateY(-50%);
        color: #6c757d; font-size: 14px;
    }
    .search-box {
        width: 100%;
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 7px 12px 7px 36px;
        font-size: 14px; height: 42px;
        background: #fff;
        transition: border-color .15s, box-shadow .15s;
    }
    .search-box:focus {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29,78,216,.1);
        outline: none;
    }
    .btn-toolbar {
        border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px;
        padding: 0 16px; font-size: 13px; height: 42px;
        display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s; cursor: pointer;
    }
    .btn-toolbar:hover { background: #f8fafc; }
    .btn-tambah {
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 0 20px; font-size: 14px; font-weight: 500;
        height: 42px; display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s; text-decoration: none;
    }
    .btn-tambah:hover { background: #1e40af; color: #fff; }

    /* ── Card grid ── */
    .kelas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 14px;
    }
    .kelas-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
        transition: border-color .15s, box-shadow .15s;
    }
    .kelas-card:hover {
        border-color: #c7d7f8;
        box-shadow: 0 2px 12px rgba(29,78,216,.06);
    }

    /* ── Card top ── */
    .card-top {
        padding: 14px 16px 12px;
        display: flex; align-items: flex-start; gap: 12px;
        border-bottom: 1px solid #f0f0f0;
    }
    .kelas-icon {
        width: 42px; height: 42px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; flex-shrink: 0;
    }
    .ki-blue   { background: #dbeafe; color: #1e40af; }
    .ki-teal   { background: #ccfbf1; color: #065f46; }
    .ki-coral  { background: #fee2e2; color: #991b1b; }
    .ki-purple { background: #ede9fe; color: #5b21b6; }
    .ki-amber  { background: #fef3c7; color: #92400e; }

    .card-kode  { font-size: 14px; font-weight: 700; color: #212529; line-height: 1.3; }
    .card-mk    { font-size: 12px; color: #6c757d; margin-top: 2px;
                  white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 240px; }
    .card-badges { display: flex; align-items: center; gap: 6px; margin-top: 7px; flex-wrap: wrap; }
    .badge-pill {
        font-size: 11px; font-weight: 500;
        padding: 2px 9px; border-radius: 100px;
        display: inline-flex; align-items: center; gap: 3px;
    }
    .badge-Active   { background: #dcfce7; color: #166534; }
    .badge-Inactive { background: #fee2e2; color: #991b1b; }

    .badge-hari {
        font-size: 11px; font-weight: 600;
        padding: 2px 9px; border-radius: 100px;
        background: #dbeafe; color: #1e40af;
    }

    /* ── Section label ── */
    .card-section-label {
        font-size: 9px; font-weight: 600;
        text-transform: uppercase; letter-spacing: .08em;
        color: #94a3b8;
        padding: 10px 16px 4px;
        border-top: 1px solid #f0f0f0;
    }

    /* ── Body info grid ── */
    .card-body-info {
        padding: 8px 16px 12px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 14px;
    }
    .info-label {
        font-size: 10px; text-transform: uppercase;
        letter-spacing: .05em; color: #9ca3af;
        margin-bottom: 3px;
        display: flex; align-items: center; gap: 4px;
    }
    .info-label i { font-size: 12px; }
    .info-val { font-size: 12px; font-weight: 500; color: #374151; }
    .info-val.empty { color: #c4c9d4; font-weight: 400; }

    .chip {
        font-size: 11px;
        padding: 2px 8px; border-radius: 100px;
        display: inline-block;
        max-width: 100%; overflow: hidden;
        text-overflow: ellipsis; white-space: nowrap;
    }
    .chip-gray   { background: #f1f5f9; color: #64748b; }
    .chip-indigo { background: #e0e7ff; color: #3730a3; }
    .chip-green  { background: #dcfce7; color: #166534; }
    .chip-orange { background: #fff7ed; color: #9a3412; }

    .kapasitas-wrap { display: flex; align-items: center; gap: 6px; }
    .kapasitas-bar-bg {
        flex: 1; height: 4px; background: #e9ecef;
        border-radius: 99px; overflow: hidden;
    }
    .kapasitas-bar-fill {
        height: 100%; background: #1d4ed8;
        border-radius: 99px;
    }
    .kapasitas-num { font-size: 11px; font-weight: 600; color: #374151; white-space: nowrap; }

    /* ── Actions ── */
    .card-footer-act {
        padding: 10px 16px;
        border-top: 1px solid #f0f0f0;
        display: flex; gap: 6px;
    }
    .btn-edit-card {
        flex: 1;
        display: inline-flex; align-items: center;
        justify-content: center; gap: 5px;
        padding: 6px 10px;
        border: 1px solid #dee2e6; border-radius: 8px;
        background: #fff; color: #495057;
        font-size: 12px; cursor: pointer;
        text-decoration: none;
        transition: background .15s, border-color .15s, color .15s;
    }
    .btn-edit-card:hover { background: #dbeafe; border-color: #1d4ed8; color: #1d4ed8; }
    .btn-del-card {
        display: inline-flex; align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border: 1px solid #dee2e6; border-radius: 8px;
        background: #fff; color: #dc3545;
        font-size: 12px; cursor: pointer;
        transition: background .15s, border-color .15s;
    }
    .btn-del-card:hover { background: #fee2e2; border-color: #dc3545; }

    /* ── Pagination ── */
    .pg-btn {
        width: 32px; height: 32px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #dee2e6; border-radius: 8px;
        font-size: 12px; color: #6c757d;
        background: #fff; text-decoration: none;
        transition: background .15s;
    }
    .pg-btn.active { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }
    .pg-btn:hover:not(.active) { background: #f8fafc; }

    /* ── Empty state ── */
    .empty-state {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; padding: 60px 20px;
        text-align: center; color: #9ca3af;
    }
    .empty-state i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .4; }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-easel2-fill"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Data Kelas</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola jadwal dan data seluruh kelas yang tersedia</p>
        </div>
    </div>

    {{-- Tombol Tambah: admin & operator --}}
    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('kelas.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Kelas
    </a>
    @endif
</div>

{{-- Stat cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Kelas</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub text-success"><i class="bi bi-graph-up me-1"></i>Semua kelas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Aktif</div>
            <div class="stat-value">{{ $stats['active'] }}</div>
            <div class="stat-sub">Sedang berjalan</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Tidak Aktif</div>
            <div class="stat-value">{{ $stats['inactive'] }}</div>
            <div class="stat-sub text-warning">Ditangguhkan</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Kapasitas</div>
            <div class="stat-value">{{ $stats['total_kapasitas'] }}</div>
            <div class="stat-sub">Tempat tersedia</div>
        </div>
    </div>
</div>

{{-- Toolbar --}}
<div class="d-flex gap-2 mb-4 flex-wrap">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" class="search-box" placeholder="Cari kode kelas atau mata kuliah...">
    </div>
    <button class="btn-toolbar">
        <i class="bi bi-funnel"></i> Filter
    </button>
    <button class="btn-toolbar">
        <i class="bi bi-download"></i> Export
    </button>
</div>

{{-- Card grid --}}
@php $colors = ['ki-blue','ki-teal','ki-coral','ki-purple','ki-amber']; @endphp

@if($kelas->count() > 0)
<div class="kelas-grid" id="kelasGrid">
    @foreach($kelas as $item)
    @php $color = $colors[$loop->index % count($colors)]; @endphp
    <div class="kelas-card">

        {{-- Card Top --}}
        <div class="card-top">
            <div class="kelas-icon {{ $color }}">
                <i class="bi bi-easel2"></i>
            </div>
            <div style="flex:1;min-width:0">
                <div class="card-kode">{{ $item->kode_kelas }}</div>
                <div class="card-mk">{{ $item->mataKuliah->nama_mk ?? '—' }}</div>
                <div class="card-badges">
                    <span class="badge-pill badge-{{ $item->status }}">
                        ● {{ $item->status }}
                    </span>
                    <span class="badge-hari">
                        <i class="bi bi-calendar3" style="font-size:10px"></i>
                        {{ $item->hari }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Info Jadwal --}}
        <div class="card-section-label">
            <i class="bi bi-clock"></i> Jadwal & Ruangan
        </div>
        <div class="card-body-info">
            <div>
                <div class="info-label"><i class="bi bi-clock-history"></i> Jam Mulai</div>
                <div class="info-val">{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}</div>
            </div>
            <div>
                <div class="info-label"><i class="bi bi-clock-fill"></i> Jam Selesai</div>
                <div class="info-val">{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</div>
            </div>
            <div style="grid-column:1/-1">
                <div class="info-label"><i class="bi bi-door-open"></i> Ruangan</div>
                <div class="info-val">
                    <span class="chip chip-indigo">{{ $item->ruangan->nama_ruangan ?? '—' }}</span>
                </div>
            </div>
        </div>

        {{-- Info Akademik --}}
        <div class="card-section-label">
            <i class="bi bi-mortarboard"></i> Info Akademik
        </div>
        <div class="card-body-info">
            <div style="grid-column:1/-1">
                <div class="info-label"><i class="bi bi-person-badge"></i> Dosen Pengampu</div>
                <div class="info-val">
                    <span class="chip chip-gray">{{ $item->dosen->nama ?? '—' }}</span>
                </div>
            </div>
            <div style="grid-column:1/-1">
                <div class="info-label"><i class="bi bi-book"></i> Mata Kuliah</div>
                <div class="info-val">
                    <span class="chip chip-gray">
                        {{ $item->mataKuliah->kode_mk ?? '' }}
                        @if($item->mataKuliah)
                            · {{ $item->mataKuliah->sks }} SKS
                        @endif
                    </span>
                </div>
            </div>
            <div style="grid-column:1/-1">
                <div class="info-label"><i class="bi bi-people"></i> Kapasitas</div>
                <div class="kapasitas-wrap">
                    <div class="kapasitas-bar-bg">
                        <div class="kapasitas-bar-fill" style="width:{{ min(($item->krs_count ?? 0) / max($item->kapasitas, 1) * 100, 100) }}%"></div>
                    </div>
                    <span class="kapasitas-num">{{ $item->kapasitas }} kursi</span>
                </div>
            </div>
        </div>

        {{-- Actions: admin & operator bisa Detail & Edit, hanya admin yang bisa Hapus --}}
        @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
        <div class="card-footer-act">
            <a href="{{ route('kelas.show', $item->id) }}" class="btn-edit-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="{{ route('kelas.edit', $item->id) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @if(strtolower(trim(auth()->user()->role)) === 'admin')
            <form action="{{ route('kelas.destroy', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-del-card"
                    onclick="return confirm('Yakin ingin menghapus kelas {{ $item->kode_kelas }}?')">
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
    <i class="bi bi-easel2"></i>
    <p class="mb-0" style="font-size:14px">Belum ada data kelas</p>
    <p class="text-muted mt-1" style="font-size:12px">
        Klik "Tambah Kelas" untuk membuat kelas baru
    </p>
</div>
@endif

{{-- Pagination --}}
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $kelas->count() }} dari {{ $kelas->total() }} kelas
    </small>
    <div class="d-flex gap-1">
        @if($kelas->onFirstPage())
            <span class="pg-btn" style="opacity:.4;pointer-events:none">
                <i class="bi bi-chevron-left" style="font-size:11px"></i>
            </span>
        @else
            <a href="{{ $kelas->previousPageUrl() }}" class="pg-btn">
                <i class="bi bi-chevron-left" style="font-size:11px"></i>
            </a>
        @endif

        @foreach($kelas->getUrlRange(1, $kelas->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="pg-btn {{ $page == $kelas->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endforeach

        @if($kelas->hasMorePages())
            <a href="{{ $kelas->nextPageUrl() }}" class="pg-btn">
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
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.kelas-card');

    searchInput?.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        cards.forEach(card => {
            const kode = card.querySelector('.card-kode')?.textContent.toLowerCase() ?? '';
            const mk   = card.querySelector('.card-mk')?.textContent.toLowerCase() ?? '';
            card.style.display = (!q || kode.includes(q) || mk.includes(q)) ? '' : 'none';
        });
    });
</script>
@endpush