@extends('layouts.siakad')

@section('title', 'Rekap Kehadiran — ' . $kelas->kode_kelas)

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
    <a href="{{ route('kehadiran.index') }}"
       class="nav-link-item {{ request()->routeIs('kehadiran.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Kehadiran
    </a>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .hero-card {
        background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 60%, #2563eb 100%);
        border-radius: 16px; padding: 24px 28px; color: #fff;
        position: relative; overflow: hidden; margin-bottom: 20px;
    }
    .hero-card::before {
        content: ''; position: absolute; top: -40px; right: -40px;
        width: 200px; height: 200px; border-radius: 50%;
        background: rgba(255,255,255,.06);
    }
    .hero-title { font-size: 24px; font-weight: 800; }
    .hero-sub { font-size: 13px; opacity: .8; margin-top: 4px; }
    .hero-badge {
        font-size: 12px; font-weight: 500; padding: 4px 12px;
        border-radius: 100px; display: inline-flex; align-items: center; gap: 5px;
        background: rgba(255,255,255,.18); color: #fff; margin-top: 12px; margin-right: 6px;
    }

    .stat-card {
        background: #fff; border: 1px solid #e9ecef; border-radius: 14px;
        padding: 16px 20px; text-align: center;
    }
    .stat-val { font-size: 26px; font-weight: 800; color: #1e40af; }
    .stat-lbl { font-size: 11px; color: #9ca3af; text-transform: uppercase;
                letter-spacing: .06em; margin-top: 2px; }
    .stat-card.hadir  .stat-val { color: #16a34a; }
    .stat-card.izin   .stat-val { color: #d97706; }
    .stat-card.sakit  .stat-val { color: #2563eb; }
    .stat-card.alpha  .stat-val { color: #dc2626; }

    .table-wrap {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; overflow: hidden;
    }
    .table-header {
        padding: 16px 20px; border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
    }
    .table-header-left { display: flex; align-items: center; gap: 10px; }
    .table-icon {
        width: 34px; height: 34px; border-radius: 10px;
        background: #dbeafe; display: flex; align-items: center; justify-content: center;
    }
    .table-icon i { color: #1d4ed8; font-size: 15px; }
    .table-title { font-size: 14px; font-weight: 600; color: #212529; }

    .rekap-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .rekap-table th {
        background: #f8fafc; padding: 10px 12px;
        border-bottom: 1px solid #e9ecef; font-size: 10px;
        text-transform: uppercase; letter-spacing: .06em;
        color: #9ca3af; font-weight: 600; white-space: nowrap;
        text-align: center;
    }
    .rekap-table th.left { text-align: left; }
    .rekap-table td {
        padding: 10px 12px; border-bottom: 1px solid #f8f9fa;
        text-align: center; color: #374151; vertical-align: middle;
    }
    .rekap-table td.left { text-align: left; }
    .rekap-table tr:last-child td { border-bottom: none; }
    .rekap-table tr:hover td { background: #f8fafc; }

    .status-dot {
        display: inline-flex; align-items: center; justify-content: center;
        width: 28px; height: 28px; border-radius: 8px;
        font-size: 11px; font-weight: 600;
    }
    .s-H { background: #dcfce7; color: #166534; }
    .s-I { background: #fef3c7; color: #92400e; }
    .s-S { background: #dbeafe; color: #1e40af; }
    .s-A { background: #fee2e2; color: #991b1b; }
    .s-x { background: #f1f5f9; color: #94a3b8; }
    .status-empty { background: #f8fafc; color: #6b7280; }

    .pct-bar-bg { height: 6px; background: #f1f5f9; border-radius: 99px; overflow: hidden; width: 60px; display: inline-block; vertical-align: middle; margin-right: 4px; }
    .pct-bar-fill { height: 100%; border-radius: 99px; background: linear-gradient(90deg,#1d4ed8,#60a5fa); }

    .avatar {
        width: 30px; height: 30px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; flex-shrink: 0;
        background: #dbeafe; color: #1e40af;
    }

    .btn-action {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px; border-radius: 9px; font-size: 13px;
        text-decoration: none; border: 1px solid #dee2e6;
        background: #fff; color: #495057; transition: all .15s; cursor: pointer;
    }
    .btn-action:hover { background: #dbeafe; border-color: #1d4ed8; color: #1d4ed8; }
    .btn-action.primary { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }
    .btn-action.primary:hover { background: #1e40af; color: #fff; }

    .empty-state { text-align: center; padding: 48px 20px; color: #9ca3af; }
    .empty-state i { font-size: 36px; opacity: .3; display: block; margin-bottom: 10px; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-calendar2-check" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <div style="font-size:12px;color:#9ca3af;margin-bottom:2px">
                <a href="{{ route('kehadiran.index') }}" style="color:#9ca3af;text-decoration:none">Kehadiran</a>
                <i class="bi bi-chevron-right" style="font-size:10px;margin:0 4px"></i>
                Rekap
            </div>
            <h5 class="fw-semibold mb-0">Rekap Kehadiran — Kelas {{ $kelas->kode_kelas }}</h5>
        </div>
    </div>
    <a href="{{ route('kehadiran.index') }}" class="btn-action">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

{{-- Hero --}}
<div class="hero-card mb-4">
    <div class="hero-title">Kelas {{ $kelas->kode_kelas }}</div>
    <div class="hero-sub">{{ $kelas->mataKuliah->nama_mk ?? $kelas->mataKuliah->nama_mata_kuliah ?? '—' }}</div>
    <div>
        <span class="hero-badge"><i class="bi bi-person-badge"></i> {{ $kelas->dosen->nama ?? '—' }}</span>
        <span class="hero-badge"><i class="bi bi-calendar3"></i> {{ $kelas->hari ?? '—' }}</span>
        <span class="hero-badge"><i class="bi bi-clock"></i> {{ $kelas->jam_mulai ? \Carbon\Carbon::parse($kelas->jam_mulai)->format('H:i') : '—' }} – {{ $kelas->jam_selesai ? \Carbon\Carbon::parse($kelas->jam_selesai)->format('H:i') : '—' }}</span>
        <span class="hero-badge"><i class="bi bi-journal-check"></i> {{ $tanggalList->count() }} Pertemuan</span>
    </div>
</div>

@php
    // Hitung statistik global berdasarkan mahasiswa unik per pertemuan
    $hadirSet = collect();
    $izinSet  = collect();
    $sakitSet = collect();
    $alphaSet = collect();

    foreach ($kehadiran as $mahasiswaNim => $records) {
        foreach ($records as $record) {
            $recordDate = optional($record->tanggal)->toDateString();
            $key = $recordDate . '|' . $mahasiswaNim;
            if ($record->status === 'Hadir') {
                $hadirSet->push($key);
            }
            if ($record->status === 'Izin') {
                $izinSet->push($key);
            }
            if ($record->status === 'Sakit') {
                $sakitSet->push($key);
            }
            if ($record->status === 'Alpha') {
                $alphaSet->push($key);
            }
        }
    }

    $totalHadir = $hadirSet->unique()->count();
    $totalIzin  = $izinSet->unique()->count();
    $totalSakit = $sakitSet->unique()->count();
    $totalAlpha = $alphaSet->unique()->count();

    // Daftar mahasiswa dari KRS dan catatan kehadiran.
    $mahasiswaList = $kelas->krs->pluck('mahasiswa')
                          ->filter()
                          ->merge($kehadiran->flatten()->pluck('mahasiswa')->filter())
                          ->unique('nim');
@endphp

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card hadir">
            <div class="stat-val">{{ $totalHadir }}</div>
            <div class="stat-lbl">Hadir</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card izin">
            <div class="stat-val">{{ $totalIzin }}</div>
            <div class="stat-lbl">Izin</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card sakit">
            <div class="stat-val">{{ $totalSakit }}</div>
            <div class="stat-lbl">Sakit</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card alpha">
            <div class="stat-val">{{ $totalAlpha }}</div>
            <div class="stat-lbl">Alpha</div>
        </div>
    </div>
</div>

{{-- Tabel Rekap --}}
<div class="table-wrap">
    <div class="table-header">
        <div class="table-header-left">
            <div class="table-icon"><i class="bi bi-table"></i></div>
            <div class="table-title">Rekap Per Mahasiswa</div>
        </div>
        <span style="font-size:12px;color:#9ca3af">{{ $tanggalList->count() }} pertemuan · {{ $mahasiswaList->count() }} mahasiswa</span>
    </div>

    @if($mahasiswaList->isEmpty())
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        Belum ada data kehadiran untuk kelas ini
    </div>
    @else
    <div style="overflow-x:auto">
        <table class="rekap-table">
            <thead>
                <tr>
                    <th class="left" style="min-width:200px">#&nbsp;&nbsp;Mahasiswa</th>
                    @foreach($tanggalList as $tgl)
                    <th title="{{ \Carbon\Carbon::parse($tgl)->format('l, d M Y') }}">
                        {{ \Carbon\Carbon::parse($tgl)->format('d/m') }}
                    </th>
                    @endforeach
                    <th>H</th>
                    <th>I</th>
                    <th>S</th>
                    <th>A</th>
                    <th>% Hadir</th>
                </tr>
            </thead>
            <tbody>
                @php $avatarColors = ['#dbeafe|#1e40af','#ccfbf1|#065f46','#ede9fe|#5b21b6','#fef3c7|#92400e','#fee2e2|#991b1b']; @endphp
                @foreach($mahasiswaList as $i => $mhs)
                @php
                    $records = $kehadiran->get($mhs->nim, collect());
                    $h = $records->where('status','Hadir')->count();
                    $iz = $records->where('status','Izin')->count();
                    $s = $records->where('status','Sakit')->count();
                    $a = $records->where('status','Alpha')->count();
                    $total = $tanggalList->count();
                    $pct = $total > 0 ? round($h / $total * 100) : 0;
                    [$bg, $fg] = explode('|', $avatarColors[$i % count($avatarColors)]);
                @endphp
                <tr>
                    <td class="left">
                        <div style="display:flex;align-items:center;gap:8px">
                            <div class="avatar" style="background:{{ $bg }};color:{{ $fg }}">
                                {{ strtoupper(substr($mhs->nama, 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-weight:500;font-size:13px">{{ $mhs->nama }}</div>
                                <div style="font-size:11px;color:#9ca3af">{{ $mhs->nim }}</div>
                            </div>
                        </div>
                    </td>
                    @foreach($tanggalList as $tgl)
                    @php
                        $rec = $records->get(\Carbon\Carbon::parse($tgl)->toDateString());
                        if ($rec) {
                            $st = strtoupper(substr($rec->status, 0, 1));
                            $cls = 's-' . $st;
                            $label = $rec->status;
                        } else {
                            $st = 'Belum ada data';
                            $cls = 'status-empty';
                            $label = 'Belum ada data';
                        }
                    @endphp
                    <td title="{{ $label }}">
                        @if ($rec)
                            <span class="status-dot {{ $cls }}">{{ $st }}</span>
                        @else
                            <span class="status-empty">{{ $st }}</span>
                        @endif
                    </td>
                    @endforeach
                    <td><strong style="color:#16a34a">{{ $h }}</strong></td>
                    <td><strong style="color:#d97706">{{ $iz }}</strong></td>
                    <td><strong style="color:#2563eb">{{ $s }}</strong></td>
                    <td><strong style="color:#dc2626">{{ $a }}</strong></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:4px;justify-content:center">
                            <div class="pct-bar-bg">
                                <div class="pct-bar-fill" style="width:{{ $pct }}%"></div>
                            </div>
                            <span style="font-size:11px;font-weight:600;color:{{ $pct >= 75 ? '#16a34a' : '#dc2626' }}">
                                {{ $pct }}%
                            </span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Legend --}}
<div class="d-flex gap-3 mt-3 flex-wrap" style="font-size:12px;color:#6c757d">
    <span><span class="status-dot s-H" style="width:20px;height:20px;font-size:10px">H</span> Hadir</span>
    <span><span class="status-dot s-I" style="width:20px;height:20px;font-size:10px">I</span> Izin</span>
    <span><span class="status-dot s-S" style="width:20px;height:20px;font-size:10px">S</span> Sakit</span>
    <span><span class="status-dot s-A" style="width:20px;height:20px;font-size:10px">A</span> Alpha</span>
    <span><span class="status-dot s-x" style="width:20px;height:20px;font-size:10px">—</span> Tidak ada data</span>
</div>

@endsection