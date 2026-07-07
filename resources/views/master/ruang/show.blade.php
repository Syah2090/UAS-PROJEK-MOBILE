@extends('layouts.siakad')

@section('title', 'Detail Ruang')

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
    .profile-card { background:#fff;border:1px solid #e9ecef;border-radius:16px;padding:28px;text-align:center; }
    .profile-avatar { width:72px;height:72px;border-radius:16px;background:#dbeafe;color:#1e40af;font-size:28px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px; }
    .profile-name { font-size:18px;font-weight:700;color:#212529;margin-bottom:4px; }
    .profile-sub  { font-size:13px;color:#6c757d;margin-bottom:12px; }
    .badge-pill   { font-size:12px;font-weight:500;padding:4px 14px;border-radius:100px;display:inline-flex;align-items:center;gap:4px; }
    .badge-gray   { background:#f1f5f9;color:#64748b; }
    .info-divider { border:none;border-top:1px solid #f0f0f0;margin:20px 0; }
    .info-item { margin-bottom:14px;text-align:left; }
    .info-item-label { font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:4px; }
    .info-item-value { font-size:13px;font-weight:600;color:#212529; }
    .kapasitas-bar-wrap { background:#f1f5f9;border-radius:100px;height:6px;margin-top:6px; }
    .kapasitas-bar { background:#1d4ed8;border-radius:100px;height:6px; }
    .detail-card { background:#fff;border:1px solid #e9ecef;border-radius:16px;overflow:hidden; }
    .detail-card-header { padding:16px 20px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;justify-content:space-between; }
    .detail-card-title { font-weight:600;font-size:14px;color:#212529; }
    .detail-card-body { padding:20px; }
    .btn-back { border:1px solid #dee2e6;background:#fff;color:#6c757d;border-radius:8px;padding:8px 16px;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;gap:6px; }
    .btn-back:hover { background:#f8fafc;color:#212529; }
    .btn-edit { background:#1d4ed8;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:13px;font-weight:500;display:inline-flex;align-items:center;gap:6px;text-decoration:none;transition:background .15s; }
    .btn-edit:hover { background:#1e40af;color:#fff; }
    .btn-del { background:#fff;color:#dc3545;border:1px solid #dee2e6;border-radius:8px;padding:8px 16px;font-size:13px;font-weight:500;display:inline-flex;align-items:center;gap:6px;cursor:pointer;transition:background .15s,border-color .15s; }
    .btn-del:hover { background:#fee2e2;border-color:#dc3545; }
    .info-row { display:grid;grid-template-columns:1fr 1fr;gap:16px 24px;margin-bottom:0; }
    .info-block { }
    .info-block-label { font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:4px;display:flex;align-items:center;gap:5px; }
    .info-block-label i { font-size:13px; }
    .info-block-value { font-size:13px;font-weight:600;color:#212529; }
    .fasilitas-box { background:#f8fafc;border:1px solid #e9ecef;border-radius:10px;padding:12px 14px;font-size:13px;color:#374151;line-height:1.6; }
    .kelas-chip { display:inline-flex;align-items:center;gap:6px;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:8px;padding:6px 12px;font-size:12px;font-weight:500;color:#374151; }
    .kelas-chip i { color:#1d4ed8; }
    .empty-kelas { color:#9ca3af;font-size:13px;text-align:center;padding:20px 0; }
</style>
@endpush

@section('content')

{{-- Alert --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius:12px;font-size:13px;">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-semibold mb-0">Detail Ruang</h5>
        <p class="text-muted mb-0" style="font-size:13px">Informasi lengkap ruangan</p>
    </div>
    <a href="{{ route('ruang.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-4 align-items-start">

    {{-- Sidebar --}}
    <div class="col-12 col-md-4">
        <div class="profile-card">
            <div class="profile-avatar">
                <i class="bi bi-door-open-fill"></i>
            </div>

            <div class="profile-name">{{ $ruang->nama_ruangan }}</div>
            <div class="profile-sub">{{ $ruang->gedung }}</div>

            <span class="badge-pill badge-gray">
                <span style="font-family:monospace;font-weight:700">{{ $ruang->kode_ruangan }}</span>
            </span>

            <hr class="info-divider">

            <div class="info-item">
                <div class="info-item-label">Kapasitas</div>
                <div class="info-item-value">{{ $ruang->kapasitas }} kursi</div>
                <div class="kapasitas-bar-wrap">
                    <div class="kapasitas-bar" style="width:{{ min(100, ($ruang->kapasitas / 200) * 100) }}%"></div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-item-label">Terdaftar</div>
                <div class="info-item-value">{{ $ruang->created_at?->format('d M Y') ?? '—' }}</div>
            </div>

            <div class="info-item">
                <div class="info-item-label">Terakhir Diperbarui</div>
                <div class="info-item-value">{{ $ruang->updated_at?->format('d M Y') ?? '—' }}</div>
            </div>

            {{-- Edit: admin & operator | Hapus: admin only --}}
            @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
            <hr class="info-divider">
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('ruang.edit', $ruang->id) }}" class="btn-edit justify-content-center">
                    <i class="bi bi-pencil"></i> Edit Ruang
                </a>
                @if(strtolower(trim(auth()->user()->role)) === 'admin')
                <form action="{{ route('ruang.destroy', $ruang->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-del w-100 justify-content-center"
                        onclick="return confirm('Yakin ingin menghapus ruang {{ $ruang->nama_ruangan }}?')">
                        <i class="bi bi-trash"></i> Hapus Ruang
                    </button>
                </form>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- Detail --}}
    <div class="col-12 col-md-8">

        {{-- Info Ruangan --}}
        <div class="detail-card mb-3">
            <div class="detail-card-header">
                <div class="detail-card-title">
                    <i class="bi bi-info-circle me-1"></i> Informasi Ruangan
                </div>
            </div>
            <div class="detail-card-body">
                <div class="info-row mb-4">
                    <div class="info-block">
                        <div class="info-block-label"><i class="bi bi-upc"></i> Kode Ruangan</div>
                        <div class="info-block-value" style="font-family:monospace">{{ $ruang->kode_ruangan }}</div>
                    </div>
                    <div class="info-block">
                        <div class="info-block-label"><i class="bi bi-door-open"></i> Nama Ruangan</div>
                        <div class="info-block-value">{{ $ruang->nama_ruangan }}</div>
                    </div>
                    <div class="info-block">
                        <div class="info-block-label"><i class="bi bi-building"></i> Gedung</div>
                        <div class="info-block-value">{{ $ruang->gedung }}</div>
                    </div>
                    <div class="info-block">
                        <div class="info-block-label"><i class="bi bi-people"></i> Kapasitas</div>
                        <div class="info-block-value">{{ $ruang->kapasitas }} kursi</div>
                    </div>
                </div>

                <div class="info-block-label mb-2"><i class="bi bi-stars"></i> Fasilitas</div>
                @if($ruang->fasilitas)
                <div class="fasilitas-box">{{ $ruang->fasilitas }}</div>
                @else
                <div style="color:#9ca3af;font-size:13px">Tidak ada informasi fasilitas.</div>
                @endif
            </div>
        </div>

        {{-- Kelas yang menggunakan ruang ini --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-title">
                    <i class="bi bi-calendar3 me-1"></i> Kelas yang Menggunakan Ruang Ini
                </div>
                <span class="badge-pill badge-gray">{{ $ruang->kelas->count() }} kelas</span>
            </div>
            <div class="detail-card-body">
                @if($ruang->kelas->count() > 0)
                <div class="d-flex flex-wrap gap-2">
                    @foreach($ruang->kelas as $kelas)
                    <div class="kelas-chip">
                        <i class="bi bi-journal-bookmark"></i>
                        {{ $kelas->nama_kelas ?? $kelas->kode_kelas ?? 'Kelas #'.$kelas->id }}
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-kelas">
                    <i class="bi bi-calendar-x" style="font-size:28px;display:block;margin-bottom:8px;opacity:.4"></i>
                    Belum ada kelas yang menggunakan ruangan ini.
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection