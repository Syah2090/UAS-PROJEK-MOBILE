@extends('layouts.siakad')

@section('title', 'Detail Kelas — ' . $kelas->kode_kelas)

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
        background: #dbeafe; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .icon-wrap i { font-size: 20px; color: #1d4ed8; }

    /* ── Breadcrumb ── */
    .breadcrumb-wrap {
        display: flex; align-items: center; gap: 6px;
        font-size: 12px; color: #6c757d; margin-bottom: 4px;
    }
    .breadcrumb-wrap a { color: #6c757d; text-decoration: none; }
    .breadcrumb-wrap a:hover { color: #1d4ed8; }

    /* ── Hero card ── */
    .hero-card {
        background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 60%, #2563eb 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .hero-card::before {
        content: '';
        position: absolute; top: -40px; right: -40px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
    }
    .hero-card::after {
        content: '';
        position: absolute; bottom: -60px; right: 80px;
        width: 140px; height: 140px;
        border-radius: 50%;
        background: rgba(255,255,255,.04);
    }
    .hero-kode {
        font-size: 28px; font-weight: 800;
        letter-spacing: .02em; line-height: 1;
    }
    .hero-mk {
        font-size: 14px; opacity: .85;
        margin-top: 6px; margin-bottom: 16px;
        max-width: 420px;
    }
    .hero-badges { display: flex; gap: 8px; flex-wrap: wrap; }
    .hero-badge {
        font-size: 12px; font-weight: 500;
        padding: 4px 12px; border-radius: 100px;
        display: inline-flex; align-items: center; gap: 5px;
        backdrop-filter: blur(4px);
    }
    .hb-white  { background: rgba(255,255,255,.18); color: #fff; }
    .hb-green  { background: #dcfce7; color: #166534; }
    .hb-red    { background: #fee2e2; color: #991b1b; }
    .hero-meta {
        position: absolute; top: 24px; right: 28px;
        font-size: 11px; opacity: .6; text-align: right;
    }

    /* ── Info card ── */
    .info-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
    }
    .info-card-header {
        padding: 14px 20px;
        border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; gap: 9px;
    }
    .info-card-header-icon {
        width: 30px; height: 30px;
        background: #dbeafe; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .info-card-header-icon i { font-size: 14px; color: #1d4ed8; }
    .info-card-header-title { font-size: 13px; font-weight: 600; color: #212529; }
    .info-card-body { padding: 16px 20px; }

    /* ── Detail rows ── */
    .detail-row {
        display: flex; align-items: flex-start;
        padding: 10px 0;
        border-bottom: 1px solid #f8f9fa;
        gap: 12px;
    }
    .detail-row:last-child { border-bottom: none; padding-bottom: 0; }
    .detail-row:first-child { padding-top: 0; }
    .detail-icon {
        width: 30px; height: 30px;
        border-radius: 8px; background: #f1f5f9;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; margin-top: 1px;
    }
    .detail-icon i { font-size: 13px; color: #64748b; }
    .detail-label {
        font-size: 10px; text-transform: uppercase;
        letter-spacing: .06em; color: #9ca3af;
        margin-bottom: 3px; font-weight: 500;
    }
    .detail-value { font-size: 13px; font-weight: 500; color: #212529; }
    .detail-value.muted { color: #c4c9d4; font-weight: 400; }

    /* Chips */
    .chip {
        font-size: 12px; padding: 3px 10px;
        border-radius: 100px; display: inline-block;
    }
    .chip-blue   { background: #dbeafe; color: #1e40af; }
    .chip-gray   { background: #f1f5f9; color: #475569; }
    .chip-indigo { background: #e0e7ff; color: #3730a3; }
    .chip-green  { background: #dcfce7; color: #166534; }
    .chip-red    { background: #fee2e2; color: #991b1b; }

    /* ── Schedule visual ── */
    .schedule-block {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 14px 18px;
        display: flex; align-items: center; gap: 16px;
        flex-wrap: wrap;
    }
    .schedule-day {
        font-size: 22px; font-weight: 800;
        color: #1d4ed8; min-width: 80px;
    }
    .schedule-divider {
        width: 1px; height: 36px;
        background: #bfdbfe; flex-shrink: 0;
    }
    .schedule-time {
        display: flex; align-items: center; gap: 8px;
    }
    .time-box {
        background: #fff; border: 1px solid #bfdbfe;
        border-radius: 8px; padding: 6px 12px;
        font-size: 18px; font-weight: 700; color: #1e40af;
        font-variant-numeric: tabular-nums;
    }
    .time-arrow { color: #93c5fd; font-size: 14px; }
    .schedule-duration {
        font-size: 11px; color: #64748b;
        background: #fff; border: 1px solid #e2e8f0;
        border-radius: 6px; padding: 3px 8px;
        margin-left: auto;
    }

    /* ── Kapasitas bar ── */
    .kap-bar-wrap {
        background: #f1f5f9; border-radius: 12px;
        padding: 14px 16px;
    }
    .kap-bar-label {
        display: flex; justify-content: space-between;
        align-items: center; margin-bottom: 8px;
    }
    .kap-bar-label span { font-size: 12px; color: #64748b; }
    .kap-bar-label strong { font-size: 20px; font-weight: 700; color: #1e40af; }
    .kap-bar-bg {
        height: 8px; background: #e2e8f0;
        border-radius: 99px; overflow: hidden;
    }
    .kap-bar-fill {
        height: 100%; background: linear-gradient(90deg,#1d4ed8,#60a5fa);
        border-radius: 99px;
        transition: width .6s ease;
    }
    .kap-bar-sub { font-size: 11px; color: #94a3b8; margin-top: 6px; }

    /* ── Stat mini ── */
    .mini-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .mini-stat {
        background: #f8fafc; border: 1px solid #e9ecef;
        border-radius: 10px; padding: 12px 14px;
        text-align: center;
    }
    .mini-stat-val { font-size: 22px; font-weight: 700; color: #212529; }
    .mini-stat-lbl { font-size: 10px; color: #9ca3af; text-transform: uppercase;
                     letter-spacing: .05em; margin-top: 2px; }

    /* ── KRS table ── */
    .krs-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .krs-table th {
        font-size: 10px; text-transform: uppercase; letter-spacing: .06em;
        color: #9ca3af; font-weight: 600;
        padding: 8px 12px; border-bottom: 1px solid #f0f0f0;
        background: #f8fafc; text-align: left;
    }
    .krs-table td {
        padding: 10px 12px; border-bottom: 1px solid #f8f9fa;
        color: #374151;
    }
    .krs-table tr:last-child td { border-bottom: none; }
    .krs-table tr:hover td { background: #f8fafc; }
    .krs-avatar {
        width: 28px; height: 28px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 10px; font-weight: 600; flex-shrink: 0;
    }
    .krs-empty {
        text-align: center; padding: 32px 20px;
        color: #9ca3af; font-size: 13px;
    }
    .krs-empty i { font-size: 28px; display: block; margin-bottom: 8px; opacity: .4; }

    /* ── Action buttons ── */
    .btn-action {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 18px; border-radius: 8px;
        font-size: 13px; font-weight: 500; cursor: pointer;
        text-decoration: none; transition: all .15s;
        border: 1px solid transparent;
    }
    .btn-edit {
        background: #1d4ed8; color: #fff; border-color: #1d4ed8;
    }
    .btn-edit:hover { background: #1e40af; color: #fff; }
    .btn-back {
        background: #fff; color: #6c757d; border-color: #dee2e6;
    }
    .btn-back:hover { background: #f8fafc; color: #495057; }
    .btn-delete {
        background: #fff; color: #dc3545; border-color: #dee2e6;
    }
    .btn-delete:hover { background: #fee2e2; border-color: #dc3545; }

    /* ── Meta footer ── */
    .meta-footer {
        font-size: 11px; color: #9ca3af;
        display: flex; gap: 16px; flex-wrap: wrap;
        align-items: center;
    }
    .meta-footer span { display: flex; align-items: center; gap: 4px; }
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
            <div class="breadcrumb-wrap">
                <a href="{{ route('kelas.index') }}">Kelas</a>
                <span><i class="bi bi-chevron-right" style="font-size:10px"></i></span>
                <span>Detail</span>
            </div>
            <h5 class="fw-semibold mb-0">Detail Kelas</h5>
            <div class="meta-footer mt-1">
                <span><i class="bi bi-clock-history"></i> Dibuat {{ $kelas->created_at->format('d M Y, H:i') }}</span>
                <span><i class="bi bi-pencil"></i> Diperbarui {{ $kelas->updated_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('kelas.edit', $kelas->id) }}" class="btn-action btn-edit">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('kelas.destroy', $kelas->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn-action btn-delete"
                    onclick="return confirm('Yakin ingin menghapus kelas {{ $kelas->kode_kelas }}?')">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </form>
        @endif
        <a href="{{ route('kelas.index') }}" class="btn-action btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- ── Hero ────────────────────────────────────────────── --}}
<div class="hero-card">
    <div class="hero-meta">
        ID #{{ $kelas->id }}<br>
        {{ $kelas->created_at->format('d M Y') }}
    </div>
    <div class="hero-kode">Kelas {{ $kelas->kode_kelas }}</div>
    <div class="hero-mk">{{ $kelas->mataKuliah->nama_mata_kuliah ?? '—' }}</div>
    <div class="hero-badges">
        <span class="hero-badge {{ $kelas->status === 'Active' ? 'hb-green' : 'hb-red' }}">
            ● {{ $kelas->status === 'Active' ? 'Aktif' : 'Tidak Aktif' }}
        </span>
        <span class="hero-badge hb-white">
            <i class="bi bi-calendar3"></i> {{ $kelas->hari }}
        </span>
        <span class="hero-badge hb-white">
            <i class="bi bi-book"></i>
            {{ $kelas->mataKuliah->kode_mk ?? '—' }}
            @if($kelas->mataKuliah) · {{ $kelas->mataKuliah->sks }} SKS @endif
        </span>
        <span class="hero-badge hb-white">
            <i class="bi bi-people"></i> {{ $kelas->kapasitas }} Kursi
        </span>
    </div>
</div>

{{-- ── Row 1: Jadwal + Kapasitas ───────────────────────── --}}
<div class="row g-3 mb-3">

    {{-- Jadwal --}}
    <div class="col-lg-8">
        <div class="info-card">
            <div class="info-card-header">
                <div class="info-card-header-icon"><i class="bi bi-calendar-week"></i></div>
                <div class="info-card-header-title">Jadwal Perkuliahan</div>
            </div>
            <div class="info-card-body">
                <div class="schedule-block">
                    <div class="schedule-day">{{ $kelas->hari }}</div>
                    <div class="schedule-divider"></div>
                    <div class="schedule-time">
                        <div class="time-box">
                            {{ \Carbon\Carbon::parse($kelas->jam_mulai)->format('H:i') }}
                        </div>
                        <span class="time-arrow"><i class="bi bi-arrow-right"></i></span>
                        <div class="time-box">
                            {{ \Carbon\Carbon::parse($kelas->jam_selesai)->format('H:i') }}
                        </div>
                    </div>
                    @php
                        $durasi = \Carbon\Carbon::parse($kelas->jam_mulai)
                                    ->diffInMinutes(\Carbon\Carbon::parse($kelas->jam_selesai));
                        $jam    = intdiv($durasi, 60);
                        $menit  = $durasi % 60;
                    @endphp
                    <div class="schedule-duration">
                        <i class="bi bi-clock me-1"></i>
                        {{ $jam > 0 ? $jam . ' jam ' : '' }}{{ $menit > 0 ? $menit . ' menit' : '' }}
                    </div>
                </div>

                {{-- Ruangan --}}
                <div class="detail-row mt-3">
                    <div class="detail-icon"><i class="bi bi-door-open"></i></div>
                    <div>
                        <div class="detail-label">Ruangan</div>
                        <div class="detail-value">
                            <span class="chip chip-indigo">{{ $kelas->ruangan->nama_ruangan ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kapasitas --}}
    <div class="col-lg-4">
        <div class="info-card">
            <div class="info-card-header">
                <div class="info-card-header-icon"><i class="bi bi-people-fill"></i></div>
                <div class="info-card-header-title">Kapasitas</div>
            </div>
            <div class="info-card-body">
                <div class="kap-bar-wrap mb-3">
                    @php
                        $terisi  = $kelas->krs_count ?? 0;
                        $persen  = $kelas->kapasitas > 0
                                    ? min(round($terisi / $kelas->kapasitas * 100), 100)
                                    : 0;
                    @endphp
                    <div class="kap-bar-label">
                        <span>Terisi</span>
                        <strong>{{ $kelas->kapasitas }}</strong>
                    </div>
                    <div class="kap-bar-bg">
                        <div class="kap-bar-fill" style="width:{{ $persen }}%"></div>
                    </div>
                    <div class="kap-bar-sub">
                        {{ $terisi }} dari {{ $kelas->kapasitas }} kursi terisi ({{ $persen }}%)
                    </div>
                </div>
                <div class="mini-stats">
                    <div class="mini-stat">
                        <div class="mini-stat-val">{{ $terisi }}</div>
                        <div class="mini-stat-lbl">Terdaftar</div>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-stat-val">{{ max($kelas->kapasitas - $terisi, 0) }}</div>
                        <div class="mini-stat-lbl">Tersisa</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Row 2: Mata Kuliah + Dosen ───────────────────────── --}}
<div class="row g-3 mb-3">

    {{-- Mata Kuliah --}}
    <div class="col-md-6">
        <div class="info-card">
            <div class="info-card-header">
                <div class="info-card-header-icon"><i class="bi bi-book"></i></div>
                <div class="info-card-header-title">Mata Kuliah</div>
            </div>
            <div class="info-card-body">
                <div class="detail-row">
                    <div class="detail-icon"><i class="bi bi-hash"></i></div>
                    <div>
                        <div class="detail-label">Kode</div>
                        <div class="detail-value">
                            <span class="chip chip-blue">{{ $kelas->mataKuliah->kode_mk ?? '—' }}</span>
                        </div>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-icon"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <div class="detail-label">Nama Mata Kuliah</div>
                        <div class="detail-value">{{ $kelas->mataKuliah->nama_mk ?? '—' }}</div>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-icon"><i class="bi bi-layers"></i></div>
                    <div>
                        <div class="detail-label">SKS</div>
                        <div class="detail-value">{{ $kelas->mataKuliah->sks ?? '—' }} SKS</div>
                    </div>
                </div>
                @if($kelas->mataKuliah && $kelas->mataKuliah->programStudi)
                <div class="detail-row">
                    <div class="detail-icon"><i class="bi bi-building"></i></div>
                    <div>
                        <div class="detail-label">Program Studi</div>
                        <div class="detail-value">
                            <span class="chip chip-gray">{{ $kelas->mataKuliah->programStudi->nama_prodi }}</span>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Dosen --}}
    <div class="col-md-6">
        <div class="info-card">
            <div class="info-card-header">
                <div class="info-card-header-icon"><i class="bi bi-person-badge"></i></div>
                <div class="info-card-header-title">Dosen Pengampu</div>
            </div>
            <div class="info-card-body">
                @if($kelas->dosen)
                <div style="display:flex;align-items:center;gap:12px;
                            padding:12px;background:#f8fafc;border-radius:12px;margin-bottom:14px">
                    <div style="width:44px;height:44px;border-radius:50%;
                                background:#dbeafe;display:flex;align-items:center;
                                justify-content:center;font-size:15px;font-weight:700;
                                color:#1e40af;flex-shrink:0">
                        {{ strtoupper(substr($kelas->dosen->nama, 0, 2)) }}
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:600;color:#212529">
                            {{ $kelas->dosen->nama }}
                        </div>
                        <div style="font-size:11px;color:#9ca3af;margin-top:2px">
                            Dosen Pengampu
                        </div>
                    </div>
                </div>
                <div class="detail-row" style="padding-top:0">
                    <div class="detail-icon"><i class="bi bi-credit-card-2-front"></i></div>
                    <div>
                        <div class="detail-label">NIDN / Kode Dosen</div>
                        <div class="detail-value">{{ $kelas->dosen->nidn ?? '—' }}</div>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-icon"><i class="bi bi-envelope"></i></div>
                    <div>
                        <div class="detail-label">Email</div>
                        <div class="detail-value {{ !$kelas->dosen->email ? 'muted' : '' }}">
                            {{ $kelas->dosen->email ?? '—' }}
                        </div>
                    </div>
                </div>
                @else
                <div style="text-align:center;padding:24px;color:#9ca3af;font-size:13px">
                    <i class="bi bi-person-x" style="font-size:28px;display:block;opacity:.4;margin-bottom:8px"></i>
                    Dosen belum ditentukan
                </div>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- ── Row 3: Daftar Mahasiswa (KRS) ────────────────────── --}}
<div class="info-card">
    <div class="info-card-header" style="justify-content:space-between">
        <div style="display:flex;align-items:center;gap:9px">
            <div class="info-card-header-icon"><i class="bi bi-people"></i></div>
            <div>
                <div class="info-card-header-title">Mahasiswa Terdaftar</div>
            </div>
        </div>
        <span style="font-size:12px;color:#9ca3af">
            {{ $kelas->krs_count ?? 0 }} / {{ $kelas->kapasitas }} mahasiswa
        </span>
    </div>
    <div style="overflow-x:auto">
        @if(isset($kelas->krs) && $kelas->krs->count() > 0)
        <table class="krs-table">
            <thead>
                <tr>
                    <th style="width:36px">#</th>
                    <th>Mahasiswa</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Semester</th>
                    <th>Status KRS</th>
                </tr>
            </thead>
            <tbody>
                @php $avatarColors = ['#dbeafe|#1e40af','#ccfbf1|#065f46','#fee2e2|#991b1b','#ede9fe|#5b21b6','#fef3c7|#92400e']; @endphp
                @foreach($kelas->krs as $krs)
                @php
                    [$bg, $fg] = explode('|', $avatarColors[$loop->index % count($avatarColors)]);
                @endphp
                <tr>
                    <td style="color:#9ca3af;font-size:11px">{{ $loop->iteration }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div class="krs-avatar" style="background:{{ $bg }};color:{{ $fg }}">
                                {{ strtoupper(substr($krs->mahasiswa->nama ?? 'MH', 0, 2)) }}
                            </div>
                            <span style="font-weight:500">{{ $krs->mahasiswa->nama ?? '—' }}</span>
                        </div>
                    </td>
                    <td style="font-size:12px;color:#64748b">{{ $krs->mahasiswa->nim ?? '—' }}</td>
                    <td>
                        <span style="font-size:11px;background:#f1f5f9;color:#64748b;
                                     padding:2px 8px;border-radius:100px">
                            {{ $krs->mahasiswa->programStudi->nama_prodi ?? '—' }}
                        </span>
                    </td>
                    <td style="font-size:12px">{{ $krs->mahasiswa->semester ?? '—' }}</td>
                    <td>
                        @php $st = $krs->status ?? 'Diajukan'; @endphp
                        <span style="font-size:11px;font-weight:500;padding:2px 9px;border-radius:100px;
                            background:{{ $st === 'Disetujui' ? '#dcfce7' : ($st === 'Ditolak' ? '#fee2e2' : '#fef3c7') }};
                            color:{{ $st === 'Disetujui' ? '#166534' : ($st === 'Ditolak' ? '#991b1b' : '#92400e') }}">
                            ● {{ $st }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="krs-empty">
            <i class="bi bi-inbox"></i>
            Belum ada mahasiswa yang mendaftar di kelas ini
        </div>
        @endif
    </div>
</div>

@endsection