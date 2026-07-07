@extends('layouts.siakad')

@section('title', 'Detail Program Studi')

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
    .profile-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 28px;
        text-align: center;
    }
    .profile-avatar {
        width: 72px; height: 72px;
        border-radius: 50%;
        background: #dbeafe;
        color: #1e40af;
        font-size: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }
    .profile-name {
        font-size: 18px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 4px;
    }
    .profile-sub {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 12px;
    }
    .badge-pill {
        font-size: 12px;
        font-weight: 500;
        padding: 4px 14px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-blue   { background: #dbeafe; color: #1e40af; }
    .badge-green  { background: #dcfce7; color: #166534; }
    .badge-yellow { background: #fef9c3; color: #854d0e; }
    .badge-purple { background: #ede9fe; color: #5b21b6; }
    .badge-gray   { background: #f1f5f9; color: #64748b; }
    .info-divider {
        border: none;
        border-top: 1px solid #f0f0f0;
        margin: 20px 0;
    }
    .info-item { margin-bottom: 14px; }
    .info-item:last-child { margin-bottom: 0; }
    .info-item-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #9ca3af;
        margin-bottom: 4px;
    }
    .info-item-value {
        font-size: 13px;
        font-weight: 600;
        color: #212529;
    }
    .detail-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
    }
    .detail-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .detail-card-title {
        font-weight: 600;
        font-size: 14px;
        color: #212529;
    }
    .detail-card-body { padding: 20px; }
    .btn-back {
        border: 1px solid #dee2e6;
        background: #fff;
        color: #6c757d;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-back:hover { background: #f8fafc; color: #212529; }
    .btn-edit {
        background: #1d4ed8;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-edit:hover { background: #1e40af; color: #fff; }
    .kode-mono {
        font-family: monospace;
        font-size: 14px;
        font-weight: 700;
        background: #f1f5f9;
        color: #374151;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-semibold mb-0">Detail Program Studi</h5>
        <p class="text-muted mb-0" style="font-size:13px">Informasi lengkap program studi</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('program-studi.edit', $programStudi) }}" class="btn-edit">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('program-studi.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4 align-items-start">

    {{-- Sidebar --}}
    <div class="col-12 col-md-4">
        <div class="profile-card">

            <div class="profile-avatar">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div class="profile-name">{{ $programStudi->nama_prodi }}</div>
            <div class="profile-sub">{{ $programStudi->fakultas }}</div>

            @php
                $jenjangClass = match($programStudi->jenjang) {
                    'D3' => 'badge-gray',
                    'D4' => 'badge-blue',
                    'S1' => 'badge-green',
                    'S2' => 'badge-yellow',
                    'S3' => 'badge-purple',
                    default => 'badge-gray',
                };
            @endphp
            <span class="badge-pill {{ $jenjangClass }} mb-3">{{ $programStudi->jenjang }}</span>

            <hr class="info-divider">

            <div class="info-item">
                <div class="info-item-label">Kode Program Studi</div>
                <div class="info-item-value">
                    <span class="kode-mono">{{ $programStudi->kode_prodi }}</span>
                </div>
            </div>

            <div class="info-item">
                <div class="info-item-label">Terdaftar</div>
                <div class="info-item-value">{{ $programStudi->created_at?->format('d M Y') ?? '—' }}</div>
            </div>

        </div>
    </div>

    {{-- Detail --}}
    <div class="col-12 col-md-8">
        <div class="detail-card">

            <div class="detail-card-header">
                <div class="detail-card-title">
                    <i class="bi bi-mortarboard me-1"></i> Informasi Program Studi
                </div>
            </div>

            <div class="detail-card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Kode Prodi</div>
                            <div class="info-item-value">
                                <span class="kode-mono">{{ $programStudi->kode_prodi }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Nama Program Studi</div>
                            <div class="info-item-value">{{ $programStudi->nama_prodi }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Jenjang</div>
                            <div class="info-item-value">
                                <span class="badge-pill {{ $jenjangClass }}">{{ $programStudi->jenjang }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Fakultas</div>
                            <div class="info-item-value">{{ $programStudi->fakultas }}</div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection