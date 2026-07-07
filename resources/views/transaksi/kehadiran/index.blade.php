@extends('layouts.siakad')
@section('title', 'Kehadiran')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('data-mahasiswa') }}" class="nav-link-item">
        <i class="bi bi-people"></i> Mahasiswa
    </a>
    <a href="{{ route('dosen.index') }}" class="nav-link-item">
        <i class="bi bi-person-badge"></i> Dosen
    </a>
    <a href="{{ route('kelas.index') }}" class="nav-link-item">
        <i class="bi bi-easel2"></i> Kelas
    </a>
    <a href="{{ route('kehadiran.index') }}" class="nav-link-item active">
        <i class="bi bi-calendar-check"></i> Kehadiran
    </a>
    @if(strtolower(auth()->user()->role) === 'admin')
    <a href="{{ route('users.index') }}" class="nav-link-item">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .stat-card { background:#fff; border:1px solid #e9ecef; border-radius:16px; padding:18px 20px; }
    .stat-label { font-size:11px; font-weight:500; text-transform:uppercase; letter-spacing:.06em; color:#6c757d; margin-bottom:6px; }
    .stat-value { font-size:26px; font-weight:700; color:#212529; }
    .stat-sub   { font-size:11px; margin-top:4px; color:#6c757d; }

    .kelas-table { width:100%; border-collapse:collapse; font-size:13px; }
    .kelas-table thead tr { background:#f8f9fb; border-bottom:1px solid #e9ecef; }
    .kelas-table th { padding:10px 16px; font-size:11px; font-weight:600; color:#6c757d; text-transform:uppercase; letter-spacing:.4px; text-align:left; }
    .kelas-table td { padding:13px 16px; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
    .kelas-table tbody tr:hover td { background:#fafbff; }
    .kelas-table tbody tr:last-child td { border-bottom:none; }

    .btn-act { display:inline-flex; align-items:center; gap:5px; padding:6px 13px; border-radius:8px; font-size:12px; text-decoration:none; border:1px solid #dee2e6; background:#fff; color:#495057; transition:all .15s; cursor:pointer; }
    .btn-act:hover { background:#dbeafe; border-color:#1d4ed8; color:#1d4ed8; }
    .btn-act.primary { background:#1d4ed8; color:#fff; border-color:#1d4ed8; }
    .btn-act.primary:hover { background:#1e40af; color:#fff; }

    .badge-pill { font-size:11px; font-weight:500; padding:3px 10px; border-radius:100px; display:inline-flex; align-items:center; gap:4px; }
    .badge-Active   { background:#dcfce7; color:#166534; }
    .badge-Inactive { background:#fee2e2; color:#991b1b; }

    .page-card { background:#fff; border:1px solid #e9ecef; border-radius:16px; overflow:hidden; }
    .page-card-header { padding:16px 20px; border-bottom:1px solid #f0f0f0; display:flex; align-items:center; justify-content:space-between; }
</style>
@endpush

@section('content')

@if(session('success'))
<div style="background:#dcfce7;border:1px solid #bbf7d0;border-radius:10px;padding:11px 16px;font-size:13px;color:#166534;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-calendar-check-fill" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Kehadiran Mahasiswa</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola absensi per kelas dan tanggal</p>
        </div>
    </div>
    {{-- Input Absensi: semua role boleh --}}
    <a href="{{ route('kehadiran.create') }}" class="btn-act primary">
        <i class="bi bi-plus-lg"></i> Input Absensi
    </a>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="stat-label">Total Absensi</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub">Semua catatan</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="stat-label">Hadir</div>
            <div class="stat-value" style="color:#166534">{{ $stats['hadir'] }}</div>
            <div class="stat-sub" style="color:#166534">● Hadir</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="stat-label">Izin</div>
            <div class="stat-value" style="color:#1d4ed8">{{ $stats['izin'] }}</div>
            <div class="stat-sub" style="color:#1d4ed8">● Izin</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="stat-label">Sakit</div>
            <div class="stat-value" style="color:#d97706">{{ $stats['sakit'] }}</div>
            <div class="stat-sub" style="color:#d97706">● Sakit</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="stat-label">Alpha</div>
            <div class="stat-value" style="color:#dc3545">{{ $stats['alpha'] }}</div>
            <div class="stat-sub" style="color:#dc3545">● Alpha</div>
        </div>
    </div>
</div>

{{-- Tabel Kelas --}}
<div class="page-card">
    <div class="page-card-header">
        <div style="display:flex;align-items:center;gap:10px">
            <div style="width:34px;height:34px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-easel2" style="color:#1d4ed8;font-size:15px"></i>
            </div>
            <span style="font-size:14px;font-weight:600;color:#212529">Daftar Kelas</span>
        </div>
    </div>
    <div style="overflow-x:auto">
        <table class="kelas-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Kode Kelas</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Hari / Jam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $item)
                <tr>
                    <td style="color:#adb5bd">{{ $loop->iteration }}</td>
                    <td>
                        <span style="font-weight:700;color:#1d4ed8">{{ $item->kode_kelas }}</span>
                    </td>
                    <td>{{ $item->mataKuliah->nama_mk ?? '—' }}</td>
                    <td>{{ $item->dosen->nama ?? '—' }}</td>
                    <td style="color:#6c757d;font-size:12px">
                        {{ $item->hari }} ·
                        {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}–{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                    </td>
                    <td>
                        <span class="badge-pill badge-{{ $item->status }}">
                            ● {{ $item->status === 'Active' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            {{-- Absen: semua role boleh --}}
                            <a href="{{ route('kehadiran.create', ['kelas_id' => $item->id, 'tanggal' => now()->toDateString()]) }}"
                               class="btn-act primary">
                                <i class="bi bi-pencil-square"></i> Absen
                            </a>
                            {{-- Rekap: hanya admin, operator, dosen --}}
                            @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
                            <a href="{{ route('kehadiran.rekap', $item->id) }}" class="btn-act">
                                <i class="bi bi-bar-chart"></i> Rekap
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:48px;color:#adb5bd">
                        <i class="bi bi-easel2" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4"></i>
                        Belum ada data kelas
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection