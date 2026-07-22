@extends('layouts.siakad')

@section('title', 'Nilai Mahasiswa')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap"><i class="bi bi-award"></i></div>
        <div>
            <h5>Nilai Mahasiswa</h5>
            <p>Kelola &amp; pantau nilai akhir mahasiswa</p>
        </div>
    </div>
    @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
    <a href="{{ route('nilai.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Nilai
    </a>
    @endif
</div>

{{-- Flash Message --}}
@if(session('success'))
<div class="flash-msg success">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div class="stat-row">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Nilai</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#16a34a">{{ $stats['lulus'] }}</div>
        <div class="stat-label">Lulus</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#dc2626">{{ $stats['tidak_lulus'] }}</div>
        <div class="stat-label">Tidak Lulus</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#d97706">{{ $stats['belum_dinilai'] }}</div>
        <div class="stat-label">Belum Dinilai</div>
    </div>
</div>

{{-- Filter --}}
<form method="GET">
    <div class="toolbar">
        <select name="semester" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua Semester —</option>
            @foreach($semesters as $s)
            <option value="{{ $s }}" {{ $semester == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
            @endforeach
        </select>
        <select name="mahasiswa" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua Mahasiswa —</option>
            @foreach($mahasiswaList as $mhs)
            <option value="{{ $mhs->nim }}" {{ request('mahasiswa') === $mhs->nim ? 'selected' : '' }}>
                {{ $mhs->nama }} ({{ $mhs->nim }})
            </option>
            @endforeach
        </select>
        <select name="krs_id" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua KRS —</option>
            @foreach($krsList as $krs)
            <option value="{{ $krs->id }}" {{ request('krs_id') == $krs->id ? 'selected' : '' }}>
                {{ $krs->mahasiswa->nama ?? '—' }} — {{ $krs->kelas->mataKuliah->nama_mk ?? '—' }}
            </option>
            @endforeach
        </select>
        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua Status —</option>
            <option value="Lulus" {{ request('status') === 'Lulus' ? 'selected' : '' }}>Lulus</option>
            <option value="Tidak Lulus" {{ request('status') === 'Tidak Lulus' ? 'selected' : '' }}>Tidak Lulus</option>
        </select>
        @if(request('status') || request('krs_id') || request('mahasiswa') || request('semester'))
        <a href="{{ route('nilai.index') }}" class="btn-reset">
            <i class="bi bi-x"></i> Reset
        </a>
        @endif
    </div>
</form>

{{-- Card Grid --}}
@php $colors = ['av-blue','av-teal','av-coral','av-purple','av-amber']; @endphp

@if($nilai->isEmpty())
<div class="empty-state">
    <i class="bi bi-inbox"></i>
    <p>Belum ada data nilai mahasiswa</p>
</div>
@else
<div class="sia-grid">
    @foreach($nilai as $i => $n)
    @php
        $color = $colors[$loop->index % count($colors)];
        $gradeClass = match(strtoupper($n->grade ?? '')) {
            'A'         => 'grade-A',
            'B', 'B+'   => 'grade-Bp',
            'C', 'C+'   => 'grade-Cp',
            'D'         => 'grade-D',
            'E'         => 'grade-E',
            default     => 'grade-C',
        };
        $nilaiPct = $n->nilai_akhir !== null ? min(100, (float)$n->nilai_akhir) : 0;
    @endphp
    <div class="sia-card">
        {{-- Card Top: Mahasiswa --}}
        <div class="sia-card-top">
            <div class="sia-avatar {{ $color }}">
                {{ strtoupper(substr($n->krs->mahasiswa->nama ?? 'MH', 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $n->krs->mahasiswa->nama ?? '—' }}</div>
                <div class="sia-card-sub">{{ $n->krs->mahasiswa->nim ?? '—' }}</div>
                <div class="sia-card-badges">
                    @if($n->grade)
                    <span class="grade-badge {{ $gradeClass }}">{{ strtoupper($n->grade) }}</span>
                    @else
                    <span class="grade-badge grade-C">—</span>
                    @endif
                    @if($n->status === 'Lulus')
                    <span class="badge-pill badge-success">● Lulus</span>
                    @elseif($n->status === 'Tidak Lulus')
                    <span class="badge-pill badge-danger">● Tidak Lulus</span>
                    @else
                    <span class="badge-pill badge-secondary">Belum Dinilai</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Section: Mata Kuliah --}}
        <div class="sia-card-section">
            <i class="bi bi-book"></i> Mata Kuliah
        </div>
        <div class="sia-card-info">
            <div style="grid-column:1/-1">
                <div class="sia-info-label">Nama MK</div>
                <div class="sia-info-val">{{ $n->krs->kelas->mataKuliah->nama_mk ?? '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label">Kode MK</div>
                <div class="sia-info-val">{{ $n->krs->kelas->mataKuliah->kode_mk ?? '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label">Kelas</div>
                <div class="sia-info-val">{{ $n->krs->kelas->kode_kelas ?? '—' }}</div>
            </div>
            <div style="grid-column:1/-1">
                <div class="sia-info-label">Nilai Akhir</div>
                @if($n->nilai_akhir !== null)
                <div class="sia-info-val" style="display:flex;align-items:center;gap:8px">
                    <span style="font-weight:700;font-size:14px;min-width:44px">{{ number_format($n->nilai_akhir, 2) }}</span>
                    <div class="progress-track" style="flex:1">
                        <div class="progress-fill" style="width:{{ $nilaiPct }}%"></div>
                    </div>
                </div>
                @else
                <div class="sia-info-val empty">Belum dinilai</div>
                @endif
            </div>
        </div>

        {{-- Footer: Actions --}}
        <div class="sia-card-footer">
            <a href="{{ route('nilai.show', $n->id) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
            <a href="{{ route('nilai.edit', $n->id) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form action="{{ route('nilai.destroy', $n->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del-card"
                        onclick="return confirm('Yakin hapus data nilai ini?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
