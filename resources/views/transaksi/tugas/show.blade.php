@extends('layouts.siakad')

@section('title', 'Detail Tugas')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('tugas.index') }}" class="nav-link-item {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i> Tugas
    </a>
    @if(strtolower(auth()->user()->role) === 'admin')
    <a href="{{ route('users.index') }}" class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .detail-card { background:#fff;border:1px solid #e9ecef;border-radius:16px;overflow:hidden;margin-bottom:16px; }
    .detail-card-header { padding:14px 20px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:10px; }
    .detail-card-icon { width:32px;height:32px;border-radius:9px;background:#dbeafe;display:flex;align-items:center;justify-content:center; }
    .detail-card-icon i { color:#1d4ed8;font-size:14px; }
    .detail-card-title { font-size:13px;font-weight:600;color:#212529; }
    .detail-row { display:flex;padding:12px 20px;border-bottom:1px solid #f8f8f8;font-size:13px; }
    .detail-row:last-child { border-bottom:none; }
    .detail-label { width:150px;flex-shrink:0;color:#6c757d;font-weight:500; }
    .detail-val { color:#212529;flex:1; }
    .badge-pill { font-size:11px;font-weight:500;padding:3px 10px;border-radius:100px;display:inline-flex;align-items:center;gap:4px; }
    .badge-aktif { background:#dcfce7;color:#166534; }
    .badge-selesai { background:#f1f5f9;color:#64748b; }
    .btn-action { display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;font-size:13px;text-decoration:none;border:1px solid #dee2e6;background:#fff;color:#495057;transition:all .15s;cursor:pointer; }
    .btn-action:hover { background:#dbeafe;border-color:#1d4ed8;color:#1d4ed8; }
    .btn-action.primary { background:#1d4ed8;color:#fff;border-color:#1d4ed8; }
    .btn-action.primary:hover { background:#1e40af;color:#fff; }
    .btn-action.danger { color:#dc3545; }
    .btn-action.danger:hover { background:#fee2e2;border-color:#dc3545;color:#dc3545; }
</style>
@endpush

@section('content')

@php $isAktif = now()->lt($tugas->tgl_deadline); @endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-journal-text" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <div style="font-size:12px;color:#9ca3af;margin-bottom:2px">
                <a href="{{ route('tugas.index') }}" style="color:#9ca3af;text-decoration:none">Tugas</a>
                <i class="bi bi-chevron-right" style="font-size:10px;margin:0 4px"></i> Detail
            </div>
            <h5 class="fw-semibold mb-0">Detail Tugas #{{ $tugas->id }}</h5>
        </div>
    </div>
    <div class="d-flex gap-2">
        @if(in_array(strtolower(auth()->user()->role), ['admin', 'dosen']))
        <a href="{{ route('tugas.edit', $tugas->id) }}" class="btn-action primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('tugas.destroy', $tugas->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn-action danger" onclick="return confirm('Yakin hapus tugas ini?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
        @endif
        <a href="{{ route('tugas.index') }}" class="btn-action">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">

        {{-- Info Tugas --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon"><i class="bi bi-journal-text"></i></div>
                <div class="detail-card-title">Info Tugas</div>
            </div>
            <div class="detail-row">
                <span class="detail-label">Judul</span>
                <span class="detail-val fw-600" style="font-size:14px">{{ $tugas->judul_tugas }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-val">
                    <span class="badge-pill {{ $isAktif ? 'badge-aktif' : 'badge-selesai' }}">
                        ● {{ $isAktif ? 'Aktif' : 'Selesai' }}
                    </span>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Bobot Nilai</span>
                <span class="detail-val">
                    <span style="font-size:12px;background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:100px">
                        {{ $tugas->bobot_nilai }}%
                    </span>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tgl Diberikan</span>
                <span class="detail-val">{{ $tugas->tgl_diberikan->format('d M Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Deadline</span>
                <span class="detail-val" style="color:{{ $isAktif ? '#212529' : '#9ca3af' }}">
                    {{ $tugas->tgl_deadline->format('d M Y, H:i') }}
                    @if($isAktif)
                    <span style="font-size:11px;color:#dc2626;margin-left:6px">
                        ({{ now()->diffInDays($tugas->tgl_deadline) }} hari lagi)
                    </span>
                    @endif
                </span>
            </div>
            @if($tugas->deskripsi)
            <div class="detail-row" style="flex-direction:column;gap:8px">
                <span class="detail-label">Deskripsi</span>
                <span class="detail-val" style="white-space:pre-line;line-height:1.7">{{ $tugas->deskripsi }}</span>
            </div>
            @endif
        </div>

    </div>
    <div class="col-lg-5">

        {{-- Info Kelas --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon"><i class="bi bi-easel2"></i></div>
                <div class="detail-card-title">Data Kelas</div>
            </div>
            <div class="detail-row">
                <span class="detail-label">Kode Kelas</span>
                <span class="detail-val fw-600" style="color:#1d4ed8">{{ $tugas->kelas->kode_kelas ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Mata Kuliah</span>
                <span class="detail-val">{{ $tugas->kelas->mataKuliah->nama_mk ?? $tugas->kelas->mataKuliah->nama_mata_kuliah ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Dosen</span>
                <span class="detail-val">{{ $tugas->kelas->dosen->nama ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Hari</span>
                <span class="detail-val">{{ $tugas->kelas->hari ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Jam</span>
                <span class="detail-val">
                    {{ $tugas->kelas->jam_mulai ? \Carbon\Carbon::parse($tugas->kelas->jam_mulai)->format('H:i') : '—' }}
                    – {{ $tugas->kelas->jam_selesai ? \Carbon\Carbon::parse($tugas->kelas->jam_selesai)->format('H:i') : '—' }}
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Ruangan</span>
                <span class="detail-val">{{ $tugas->kelas->ruangan->nama_ruangan ?? '—' }}</span>
            </div>
        </div>

    </div>
</div>

@endsection