@extends('layouts.siakad')

@section('title', 'Kehadiran')

@section('content')

{{-- Flash Message --}}
@if(session('success'))
<div class="flash-msg success">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

{{-- Page Header --}}
<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap"><i class="bi bi-calendar-check"></i></div>
        <div>
            <h5>Kehadiran Mahasiswa</h5>
            <p>Kelola absensi per kelas dan tanggal</p>
        </div>
    </div>
    <a href="{{ route('kehadiran.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Input Absensi
    </a>
</div>

{{-- Filter Semester --}}
<div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;flex-wrap:wrap">
    <form method="GET" action="{{ route('kehadiran.index') }}" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
        <label style="font-size:13px;font-weight:500;color:#374151">Semester:</label>
        <select name="semester" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;background:#fff;cursor:pointer">
            <option value="">Semua Semester</option>
            @foreach($semesters as $s)
            <option value="{{ $s }}" {{ ($semester ?? '') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
            @endforeach
        </select>
        <label style="font-size:13px;font-weight:500;color:#374151">Mahasiswa:</label>
        <select name="mahasiswa_nim" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;background:#fff;cursor:pointer;max-width:280px">
            <option value="">Semua Mahasiswa</option>
            @foreach($mahasiswaList as $mhs)
            <option value="{{ $mhs->nim }}" {{ request('mahasiswa_nim') == $mhs->nim ? 'selected' : '' }}>
                {{ $mhs->nama }} ({{ $mhs->nim }})
            </option>
            @endforeach
        </select>
        @if(request('mahasiswa_nim') || $semester)
        <a href="{{ route('kehadiran.index') }}" style="font-size:12px;color:#6c757d;text-decoration:none;display:flex;align-items:center">
            <i class="bi bi-x-circle"></i> Reset
        </a>
        @endif
    </form>
</div>

{{-- Stats --}}
<div class="stat-row">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Pertemuan</div>
        <div class="stat-sub">Tanggal unik tercatat</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#166534">{{ $stats['hadir'] }}</div>
        <div class="stat-label">Hadir</div>
        <div class="stat-sub text-success">● Hadir</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#1d4ed8">{{ $stats['izin'] }}</div>
        <div class="stat-label">Izin</div>
        <div class="stat-sub text-primary">● Izin</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#d97706">{{ $stats['sakit'] }}</div>
        <div class="stat-label">Sakit</div>
        <div class="stat-sub text-warning">● Sakit</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#dc3545">{{ $stats['alpha'] }}</div>
        <div class="stat-label">Alpha</div>
        <div class="stat-sub text-danger">● Alpha</div>
    </div>
</div>

{{-- Card Grid --}}
@if($kelas->isEmpty())
<div class="empty-state">
    <i class="bi bi-easel2"></i>
    <p>Belum ada data kelas</p>
</div>
@else
<div class="sia-grid">
    @foreach($kelas as $item)
    <div class="sia-card">
        {{-- Card Top: Kelas Info --}}
        <div class="sia-card-top">
            <div class="sia-avatar av-blue">
                {{ strtoupper(substr($item->kode_kelas ?? 'KL', 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $item->kode_kelas }}</div>
                <div class="sia-card-sub">{{ $item->mataKuliah->nama_mk ?? '—' }}</div>
                <div class="sia-card-badges">
                    <span class="badge-pill badge-{{ $item->status }}">
                        ● {{ $item->status === 'Active' ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Section: Detail --}}
        <div class="sia-card-section">
            <i class="bi bi-info-circle"></i> Detail Kelas
        </div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label">Dosen</div>
                <div class="sia-info-val">{{ $item->dosen->nama ?? '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label">Hari</div>
                <div class="sia-info-val">{{ $item->hari ?? '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label">Jam Mulai</div>
                <div class="sia-info-val">{{ $item->jam_mulai ? \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') : '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label">Jam Selesai</div>
                <div class="sia-info-val">{{ $item->jam_selesai ? \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') : '—' }}</div>
            </div>
            <div style="grid-column:1/-1">
                <div class="sia-info-label">Mata Kuliah</div>
                <div class="sia-info-val">{{ $item->mataKuliah->nama_mk ?? '—' }} ({{ $item->mataKuliah->kode_mk ?? '—' }})</div>
            </div>
        </div>

        {{-- Footer: Actions --}}
        <div class="sia-card-footer">
            <a href="{{ route('kehadiran.create', ['kelas_id' => $item->id, 'tanggal' => now()->toDateString()]) }}"
               class="btn-edit-card" style="flex:1">
                <i class="bi bi-pencil-square"></i> Absen
            </a>
            @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
            <a href="{{ route('kehadiran.rekap', $item->id) }}" class="btn-detail-card" style="flex:1">
                <i class="bi bi-bar-chart"></i> Rekap
            </a>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
