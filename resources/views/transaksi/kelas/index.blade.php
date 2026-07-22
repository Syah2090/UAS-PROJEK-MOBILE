@extends('layouts.siakad')

@section('title', 'Data Kelas')

@push('styles')
<style>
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

    .card-mk {
        font-size: 12px; color: #6c757d; margin-top: 2px;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 240px;
    }
    .badge-hari {
        font-size: 11px; font-weight: 600;
        padding: 2px 9px; border-radius: 100px;
        background: #dbeafe; color: #1e40af;
    }
    .sia-info-label { display: flex; align-items: center; gap: 4px; margin-bottom: 3px; }
    .sia-info-label i { font-size: 12px; }

    .chip-kelas {
        font-size: 11px;
        padding: 2px 8px; border-radius: 100px;
        display: inline-block;
        max-width: 100%; overflow: hidden;
        text-overflow: ellipsis; white-space: nowrap;
    }
    .chip-gray   { background: #f1f5f9; color: #64748b; }
    .chip-indigo { background: #e0e7ff; color: #3730a3; }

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
</style>
@endpush

@section('content')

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

    @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
    <a href="{{ route('kelas.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Kelas
    </a>
    @endif
</div>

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

<div class="d-flex gap-2 mb-4 flex-wrap">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" class="search-box" placeholder="Cari kode kelas atau mata kuliah...">
    </div>
    <form method="GET" action="{{ route('kelas.index') }}" style="display:flex;align-items:center;gap:8px">
        <select name="mahasiswa_nim" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;background:#fff;cursor:pointer;max-width:280px">
            <option value="">Semua Mahasiswa</option>
            @foreach($mahasiswaList as $mhs)
            <option value="{{ $mhs->nim }}" {{ request('mahasiswa_nim') == $mhs->nim ? 'selected' : '' }}>
                {{ $mhs->nama }} ({{ $mhs->nim }})
            </option>
            @endforeach
        </select>
        <select name="semester" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;background:#fff;cursor:pointer">
            <option value="">Semua Semester</option>
            @foreach($semesters as $s)
            <option value="{{ $s }}" {{ ($semester ?? '') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
            @endforeach
        </select>
    </form>
    @if(request('mahasiswa_nim') || $semester)
    <a href="{{ route('kelas.index') }}" style="font-size:12px;color:#6c757d;text-decoration:none;display:flex;align-items:center">
        <i class="bi bi-x-circle"></i> Reset
    </a>
    @endif
    <button class="btn-toolbar">
        <i class="bi bi-download"></i> Export
    </button>
</div>

@php $colors = ['ki-blue','ki-teal','ki-coral','ki-purple','ki-amber']; @endphp

@if($kelas->count() > 0)
<div class="sia-grid" id="kelasGrid">
    @foreach($kelas as $item)
    @php $color = $colors[$loop->index % count($colors)]; @endphp
    <div class="sia-card">

        <div class="sia-card-top">
            <div class="kelas-icon {{ $color }}">
                <i class="bi bi-easel2"></i>
            </div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $item->kode_kelas }}</div>
                <div class="card-mk">{{ $item->mataKuliah->nama_mk ?? '—' }}</div>
                <div class="sia-card-badges">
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

        <div class="sia-card-section">
            <i class="bi bi-clock"></i> Jadwal & Ruangan
        </div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label"><i class="bi bi-clock-history"></i> Jam Mulai</div>
                <div class="sia-info-val">{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}</div>
            </div>
            <div>
                <div class="sia-info-label"><i class="bi bi-clock-fill"></i> Jam Selesai</div>
                <div class="sia-info-val">{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</div>
            </div>
            <div style="grid-column:1/-1">
                <div class="sia-info-label"><i class="bi bi-door-open"></i> Ruangan</div>
                <div class="sia-info-val">
                    <span class="chip-kelas chip-indigo">{{ $item->ruangan->nama_ruangan ?? '—' }}</span>
                </div>
            </div>
        </div>

        <div class="sia-card-section">
            <i class="bi bi-mortarboard"></i> Info Akademik
        </div>
        <div class="sia-card-info">
            <div style="grid-column:1/-1">
                <div class="sia-info-label"><i class="bi bi-person-badge"></i> Dosen Pengampu</div>
                <div class="sia-info-val">
                    <span class="chip-kelas chip-gray">{{ $item->dosen->nama ?? '—' }}</span>
                </div>
            </div>
            <div style="grid-column:1/-1">
                <div class="sia-info-label"><i class="bi bi-book"></i> Mata Kuliah</div>
                <div class="sia-info-val">
                    <span class="chip-kelas chip-gray">
                        {{ $item->mataKuliah->kode_mk ?? '' }}
                        @if($item->mataKuliah)
                            · {{ $item->mataKuliah->sks }} SKS
                        @endif
                    </span>
                </div>
            </div>
            <div style="grid-column:1/-1">
                <div class="sia-info-label"><i class="bi bi-people"></i> Kapasitas</div>
                <div class="kapasitas-wrap">
                    <div class="kapasitas-bar-bg">
                        <div class="kapasitas-bar-fill" style="width:{{ min(($item->krs_count ?? 0) / max($item->kapasitas, 1) * 100, 100) }}%"></div>
                    </div>
                    <span class="kapasitas-num">{{ $item->kapasitas }} kursi</span>
                </div>
            </div>
        </div>

        @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
        <div class="sia-card-footer">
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

<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $kelas->count() }} dari {{ $kelas->total() }} kelas
    </small>
    <div class="d-flex gap-1">
        @if($kelas->onFirstPage())
            <span class="pg-btn disabled">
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
            <span class="pg-btn disabled">
                <i class="bi bi-chevron-right" style="font-size:11px"></i>
            </span>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.sia-card');

    searchInput?.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        cards.forEach(card => {
            const kode = card.querySelector('.sia-card-name')?.textContent.toLowerCase() ?? '';
            const mk   = card.querySelector('.card-mk')?.textContent.toLowerCase() ?? '';
            card.style.display = (!q || kode.includes(q) || mk.includes(q)) ? '' : 'none';
        });
    });
</script>
@endpush
