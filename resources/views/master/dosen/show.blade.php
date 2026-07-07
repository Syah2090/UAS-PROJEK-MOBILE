@extends('layouts.siakad')

@section('title', 'Detail Dosen')

@php $isAdmin = auth()->user()->isAdmin(); @endphp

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
    @if($isAdmin)
    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .profile-card {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; padding: 28px; text-align: center;
    }
    .profile-avatar {
        width: 72px; height: 72px; border-radius: 50%;
        background: #dbeafe; color: #1e40af;
        font-size: 24px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
    }
    .profile-name  { font-size: 18px; font-weight: 700; color: #212529; margin-bottom: 4px; }
    .profile-email { font-size: 13px; color: #6c757d; margin-bottom: 12px; }
    .badge-pill {
        font-size: 12px; font-weight: 500; padding: 4px 14px;
        border-radius: 100px; display: inline-flex; align-items: center; gap: 4px;
    }
    .badge-green { background: #dcfce7; color: #166534; }
    .badge-gray  { background: #f1f5f9; color: #64748b; }
    .badge-blue  { background: #dbeafe; color: #1e40af; }
    .info-divider { border: none; border-top: 1px solid #f0f0f0; margin: 20px 0; }
    .info-item { text-align: left; margin-bottom: 14px; }
    .info-item:last-child { margin-bottom: 0; }
    .info-item-label {
        font-size: 10px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .06em; color: #9ca3af; margin-bottom: 4px;
    }
    .info-item-value { font-size: 13px; font-weight: 600; color: #212529; }
    .info-item-sub   { font-size: 11px; color: #6c757d; margin-top: 2px; }
    .nidn-val { font-family: monospace; font-size: 14px; }
    .btn-toggle-aktif {
        width: 100%; border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px; padding: 10px;
        font-size: 13px; font-weight: 500; cursor: pointer;
        transition: all .15s; display: flex; align-items: center;
        justify-content: center; gap: 6px;
    }
    .btn-toggle-aktif:hover { background: #f8fafc; }
    .btn-toggle-nonaktif {
        width: 100%; background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px; padding: 10px;
        font-size: 13px; font-weight: 500; cursor: pointer;
        transition: background .15s; display: flex; align-items: center;
        justify-content: center; gap: 6px;
    }
    .btn-toggle-nonaktif:hover { background: #1e40af; }
    .detail-card {
        background: #fff; border: 1px solid #e9ecef; border-radius: 16px; overflow: hidden;
    }
    .detail-card-header {
        padding: 16px 20px; border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; justify-content: space-between;
    }
    .detail-card-title { font-weight: 600; font-size: 14px; color: #212529; }
    .detail-card table { width: 100%; border-collapse: collapse; }
    .detail-card thead tr { background: #f8fafc; border-bottom: 1px solid #e9ecef; }
    .detail-card th {
        font-size: 11px; font-weight: 600; text-transform: uppercase;
        letter-spacing: .06em; color: #6c757d; padding: 12px 16px;
    }
    .detail-card td {
        padding: 12px 16px; font-size: 13px; color: #374151;
        border-bottom: 1px solid #f0f0f0; vertical-align: middle;
    }
    .detail-card tbody tr:last-child td { border-bottom: none; }
    .detail-card tbody tr:hover { background: #f8fafc; }
    .mk-name  { font-size: 13px; font-weight: 500; color: #212529; }
    .mk-kode  { font-size: 11px; color: #6c757d; margin-top: 2px; }
    .empty-state { padding: 40px 20px; text-align: center; color: #9ca3af; }
    .empty-state i { font-size: 32px; display: block; margin-bottom: 10px; opacity: .4; }
    .btn-back {
        border: 1px solid #dee2e6; background: #fff; color: #6c757d;
        border-radius: 8px; padding: 8px 16px; font-size: 13px;
        text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s;
    }
    .btn-back:hover { background: #f8fafc; color: #212529; }
    .btn-edit {
        background: #1d4ed8; color: #fff; border: none; border-radius: 8px;
        padding: 8px 16px; font-size: 13px; font-weight: 500;
        text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s;
    }
    .btn-edit:hover { background: #1e40af; color: #fff; }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-semibold mb-0">{{ $dosen->nama }}</h5>
        <p class="text-muted mb-0" style="font-size:13px">NIDN: {{ $dosen->nidn }}</p>
    </div>
    <div class="d-flex gap-2">
        @if($isAdmin)
        <a href="{{ route('dosen.edit', $dosen) }}" class="btn-edit">
            <i class="bi bi-pencil"></i> Edit
        </a>
        @endif
        <a href="{{ route('dosen.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4 align-items-start">

    {{-- Profil Card --}}
    <div class="col-12 col-md-4">
        <div class="profile-card">
            <div class="profile-avatar">
                {{ strtoupper(substr($dosen->nama, 0, 2)) }}
            </div>
            <div class="profile-name">{{ $dosen->nama }}</div>
            <div class="profile-email">{{ $dosen->user->email ?? '-' }}</div>

            @if($dosen->status === 'Active')
                <span class="badge-pill badge-green">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i> Aktif
                </span>
            @else
                <span class="badge-pill badge-gray">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i> Non-Aktif
                </span>
            @endif

            <hr class="info-divider">

            <div class="info-item">
                <div class="info-item-label">NIDN</div>
                <div class="info-item-value nidn-val">{{ $dosen->nidn }}</div>
            </div>
            <div class="info-item">
                <div class="info-item-label">Program Studi</div>
                <div class="info-item-value">{{ $dosen->programStudi->nama ?? '-' }}</div>
                <div class="info-item-sub">{{ $dosen->programStudi->jenjang ?? '' }}</div>
            </div>
            <div class="info-item">
                <div class="info-item-label">Jabatan</div>
                <div class="info-item-value">{{ $dosen->jabatan ?? '—' }}</div>
            </div>
            <div class="info-item">
                <div class="info-item-label">Terdaftar</div>
                <div class="info-item-value">{{ $dosen->created_at->format('d M Y') }}</div>
            </div>

            @if($isAdmin)
            <hr class="info-divider">
            <form method="POST" action="{{ route('dosen.toggle-status', $dosen) }}">
                @csrf
                @method('PATCH')
                @if($dosen->status === 'Active')
                    <button type="submit" class="btn-toggle-aktif">
                        <i class="bi bi-lock"></i> Nonaktifkan
                    </button>
                @else
                    <button type="submit" class="btn-toggle-nonaktif">
                        <i class="bi bi-unlock"></i> Aktifkan
                    </button>
                @endif
            </form>
            @endif
        </div>
    </div>

    {{-- Kelas yang Diajar --}}
    <div class="col-12 col-md-8">
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-title">
                    <i class="bi bi-book me-1"></i> Kelas yang Diajar
                </div>
                <span class="badge-pill badge-blue">{{ $dosen->kelas->count() }} kelas</span>
            </div>

            @if($dosen->kelas->count())
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Mata Kuliah</th>
                            <th>Ruangan</th>
                            <th>Jadwal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dosen->kelas as $kls)
                        <tr>
                            <td>
                                <div class="mk-name">{{ $kls->mataKuliah->nama_mk ?? '-' }}</div>
                                <div class="mk-kode">{{ $kls->mataKuliah->kode_mk ?? '' }}</div>
                            </td>
                            <td>{{ $kls->ruangan->nama_ruangan ?? '—' }}</td>
                            <td>
                                <div>{{ $kls->hari ?? '—' }}</div>
                                <div class="mk-kode">
                                    {{ $kls->jam_mulai ? \Carbon\Carbon::parse($kls->jam_mulai)->format('H:i') : '' }}
                                    {{ $kls->jam_selesai ? '– ' . \Carbon\Carbon::parse($kls->jam_selesai)->format('H:i') : '' }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state">
                <i class="bi bi-journal-x"></i>
                <p class="mb-0" style="font-size:13px">Belum ada kelas yang diajar</p>
            </div>
            @endif
        </div>
    </div>

</div>

@endsection