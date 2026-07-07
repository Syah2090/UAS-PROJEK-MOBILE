@extends('layouts.siakad')

@section('title', 'Detail Mata Kuliah')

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
    .detail-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
    }
    .detail-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #f0f0f0;
    }
    .info-item {
        margin-bottom: 16px;
    }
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
        font-size: 14px;
        font-weight: 600;
        color: #212529;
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
    .badge-green { background: #dcfce7; color: #166534; }
    .badge-gray  { background: #f1f5f9; color: #64748b; }
    .badge-blue  { background: #dbeafe; color: #1e40af; }
    .badge-yellow { background: #fef9c3; color: #854d0e; }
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
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-semibold mb-0">{{ $mataKuliah->nama_mk }}</h5>
        <p class="text-muted mb-0" style="font-size:13px">
            Kode: {{ $mataKuliah->kode_mk }}
        </p>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('mata-kuliah.edit', $mataKuliah->id) }}" class="btn-edit">
            <i class="bi bi-pencil"></i> Edit
        </a>
        @endif
        <a href="{{ route('mata-kuliah.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- Detail --}}
<div class="detail-card">
    <div class="detail-card-header">
        <h6 class="fw-semibold mb-0">
            <i class="bi bi-book me-1"></i> Informasi Mata Kuliah
        </h6>
    </div>
    <div class="p-4">
        <div class="row g-4">

            <div class="col-md-6">
                <div class="info-item">
                    <div class="info-item-label">Nama Mata Kuliah</div>
                    <div class="info-item-value">{{ $mataKuliah->nama_mk }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-item">
                    <div class="info-item-label">Kode MK</div>
                    <div class="info-item-value" style="font-family:monospace">
                        {{ $mataKuliah->kode_mk }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-item">
                    <div class="info-item-label">Program Studi</div>
                    <div class="info-item-value">
                        {{ $mataKuliah->programStudi->nama_prodi ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-item">
                    <div class="info-item-label">Dosen Pengampu</div>
                    <div class="info-item-value">
                        {{ $mataKuliah->dosen->nama ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="info-item">
                    <div class="info-item-label">SKS</div>
                    <div class="info-item-value">{{ $mataKuliah->sks }} SKS</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="info-item">
                    <div class="info-item-label">Semester</div>
                    <div class="info-item-value">Semester {{ $mataKuliah->semester }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-item">
                    <div class="info-item-label">Tipe</div>
                    <div class="info-item-value">
                        <span class="badge-pill {{ $mataKuliah->tipe === 'Wajib' ? 'badge-blue' : 'badge-yellow' }}">
                            {{ $mataKuliah->tipe }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-item">
                    <div class="info-item-label">Status</div>
                    <div class="info-item-value">
                        @if($mataKuliah->status === 'Active')
                            <span class="badge-pill badge-green">
                                <i class="bi bi-circle-fill" style="font-size:7px"></i> Aktif
                            </span>
                        @else
                            <span class="badge-pill badge-gray">
                                <i class="bi bi-circle-fill" style="font-size:7px"></i> Non-Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            @if($mataKuliah->deskripsi)
            <div class="col-12">
                <div class="info-item">
                    <div class="info-item-label">Deskripsi</div>
                    <div class="info-item-value" style="font-weight:400;line-height:1.6">
                        {{ $mataKuliah->deskripsi }}
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

@endsection