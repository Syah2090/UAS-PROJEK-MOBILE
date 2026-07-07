@extends('layouts.siakad')

@section('title', 'Nilai Mahasiswa')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('tugas.index') }}" class="nav-link-item {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i> Tugas
    </a>
    <a href="{{ route('pengumpulan-tugas.index') }}" class="nav-link-item {{ request()->routeIs('pengumpulan-tugas.*') ? 'active' : '' }}">
        <i class="bi bi-upload"></i> Pengumpulan
    </a>
    <a href="{{ route('nilai.index') }}" class="nav-link-item {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
        <i class="bi bi-award"></i> Nilai
    </a>
    @if(strtolower(auth()->user()->role) === 'admin')
    <a href="{{ route('users.index') }}" class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .stat-card { background:#fff;border:1px solid #e9ecef;border-radius:14px;padding:20px 24px; }
    .stat-val  { font-size:28px;font-weight:800;color:#1e40af; }
    .stat-lbl  { font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-top:2px; }

    .table-wrap { background:#fff;border:1px solid #e9ecef;border-radius:16px;overflow:hidden; }
    .table-header { padding:16px 20px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px; }
    .table-header-left { display:flex;align-items:center;gap:10px; }
    .table-icon { width:34px;height:34px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center; }
    .table-icon i { color:#1d4ed8;font-size:15px; }
    .table-title { font-size:14px;font-weight:600;color:#212529; }

    .data-table { width:100%;border-collapse:collapse;font-size:13px; }
    .data-table th { background:#f8fafc;padding:10px 16px;border-bottom:1px solid #e9ecef;font-size:10px;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;font-weight:600;text-align:left;white-space:nowrap; }
    .data-table td { padding:12px 16px;border-bottom:1px solid #f8f9fa;color:#374151;vertical-align:middle; }
    .data-table tr:last-child td { border-bottom:none; }
    .data-table tr:hover td { background:#f8fafc; }

    .badge-pill { font-size:11px;font-weight:500;padding:3px 10px;border-radius:100px;display:inline-flex;align-items:center;gap:4px; }
    .badge-lulus      { background:#dcfce7;color:#166534; }
    .badge-tidak-lulus{ background:#fee2e2;color:#991b1b; }
    .badge-belum      { background:#f1f5f9;color:#94a3b8; }

    .grade-badge { font-size:13px;font-weight:700;width:34px;height:34px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center; }
    .grade-a  { background:#dcfce7;color:#166534; }
    .grade-b  { background:#dbeafe;color:#1e40af; }
    .grade-c  { background:#fef9c3;color:#854d0e; }
    .grade-d  { background:#ffedd5;color:#9a3412; }
    .grade-e  { background:#fee2e2;color:#991b1b; }
    .grade-na { background:#f1f5f9;color:#94a3b8; }

    .btn-action { display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:8px;font-size:12px;text-decoration:none;border:1px solid #dee2e6;background:#fff;color:#495057;transition:all .15s;cursor:pointer; }
    .btn-action:hover { background:#dbeafe;border-color:#1d4ed8;color:#1d4ed8; }
    .btn-action.primary { background:#1d4ed8;color:#fff;border-color:#1d4ed8; }
    .btn-action.primary:hover { background:#1e40af;color:#fff; }
    .btn-action.danger { color:#dc3545; }
    .btn-action.danger:hover { background:#fee2e2;border-color:#dc3545;color:#dc3545; }

    .filter-bar { display:flex;gap:10px;align-items:center;flex-wrap:wrap; }
    .filter-select { border:1px solid #dee2e6;border-radius:9px;padding:7px 12px;font-size:13px;color:#374151;background:#fff;cursor:pointer; }
    .filter-select:focus { outline:none;border-color:#1d4ed8; }

    .avatar { width:30px;height:30px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;background:#dbeafe;color:#1e40af;flex-shrink:0; }

    .empty-state { text-align:center;padding:60px 20px;color:#9ca3af; }
    .empty-state i { font-size:40px;opacity:.3;display:block;margin-bottom:12px; }

    .nilai-bar-wrap { display:flex;align-items:center;gap:8px; }
    .nilai-bar-bg { flex:1;height:6px;border-radius:100px;background:#f1f5f9;min-width:60px; }
    .nilai-bar-fill { height:6px;border-radius:100px;background:#1d4ed8;transition:width .3s; }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-award" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Nilai Mahasiswa</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola & pantau nilai akhir mahasiswa</p>
        </div>
    </div>
    @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
    <a href="{{ route('nilai.create') }}" class="btn-action primary">
        <i class="bi bi-plus-lg"></i> Tambah Nilai
    </a>
    @endif
</div>

{{-- Alert --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius:12px;font-size:13px">
    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-val">{{ $stats['total'] }}</div>
            <div class="stat-lbl">Total Nilai</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-val" style="color:#16a34a">{{ $stats['lulus'] }}</div>
            <div class="stat-lbl">Lulus</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-val" style="color:#dc2626">{{ $stats['tidak_lulus'] }}</div>
            <div class="stat-lbl">Tidak Lulus</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-val" style="color:#d97706">{{ $stats['belum_dinilai'] }}</div>
            <div class="stat-lbl">Belum Dinilai</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="mb-3">
    <div class="filter-bar">
        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua Status —</option>
            <option value="Lulus" {{ request('status') === 'Lulus' ? 'selected' : '' }}>Lulus</option>
            <option value="Tidak_Lulus" {{ request('status') === 'Tidak_Lulus' ? 'selected' : '' }}>Tidak Lulus</option>
        </select>
        <select name="krs_id" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua KRS —</option>
            @foreach($krsList as $krs)
            <option value="{{ $krs->id }}" {{ request('krs_id') == $krs->id ? 'selected' : '' }}>
                {{ $krs->mahasiswa->nama ?? '—' }} — {{ $krs->kelas->mataKuliah->nama_mk ?? '—' }}
            </option>
            @endforeach
        </select>
        @if(request('status') || request('krs_id'))
        <a href="{{ route('nilai.index') }}" class="btn-action">
            <i class="bi bi-x"></i> Reset
        </a>
        @endif
    </div>
</form>

{{-- Table --}}
<div class="table-wrap">
    <div class="table-header">
        <div class="table-header-left">
            <div class="table-icon"><i class="bi bi-table"></i></div>
            <div class="table-title">Daftar Nilai</div>
        </div>
        <span style="font-size:12px;color:#9ca3af">{{ $nilai->count() }} data</span>
    </div>

    @if($nilai->isEmpty())
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        Belum ada data nilai mahasiswa
    </div>
    @else
    <div style="overflow-x:auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Mahasiswa</th>
                    <th>Mata Kuliah</th>
                    <th>Nilai Akhir</th>
                    <th>Grade</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nilai as $i => $n)
                @php
                    $gradeClass = match(strtoupper($n->grade ?? '')) {
                        'A'         => 'grade-a',
                        'B', 'B+'   => 'grade-b',
                        'C', 'C+'   => 'grade-c',
                        'D'         => 'grade-d',
                        'E'         => 'grade-e',
                        default     => 'grade-na',
                    };
                    $nilaiPct = $n->nilai_akhir !== null ? min(100, (float)$n->nilai_akhir) : 0;
                @endphp
                <tr>
                    <td style="color:#9ca3af;font-size:11px">{{ $i + 1 }}</td>

                    {{-- Mahasiswa --}}
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div class="avatar">{{ strtoupper(substr($n->krs->mahasiswa->nama ?? 'MH', 0, 2)) }}</div>
                            <div>
                                <div style="font-weight:500">{{ $n->krs->mahasiswa->nama ?? '—' }}</div>
                                <div style="font-size:11px;color:#9ca3af">{{ $n->krs->mahasiswa->nim ?? '—' }}</div>
                            </div>
                        </div>
                    </td>

                    {{-- Mata Kuliah --}}
                    <td>
                        <div style="font-weight:500;font-size:13px">{{ $n->krs->kelas->mataKuliah->nama_mk ?? '—' }}</div>
                        <div style="font-size:11px;color:#9ca3af">{{ $n->krs->kelas->mataKuliah->kode_mk ?? '—' }}</div>
                    </td>

                    {{-- Nilai Akhir + bar --}}
                    <td>
                        @if($n->nilai_akhir !== null)
                        <div class="nilai-bar-wrap">
                            <span style="font-weight:700;font-size:13px;min-width:36px">{{ number_format($n->nilai_akhir, 2) }}</span>
                            <div class="nilai-bar-bg">
                                <div class="nilai-bar-fill" style="width:{{ $nilaiPct }}%"></div>
                            </div>
                        </div>
                        @else
                        <span style="font-size:11px;color:#d1d5db">—</span>
                        @endif
                    </td>

                    {{-- Grade --}}
                    <td>
                        @if($n->grade)
                        <span class="grade-badge {{ $gradeClass }}">{{ strtoupper($n->grade) }}</span>
                        @else
                        <span class="grade-badge grade-na">—</span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($n->status === 'Lulus')
                        <span class="badge-pill badge-lulus">● Lulus</span>
                        @elseif($n->status === 'Tidak_Lulus')
                        <span class="badge-pill badge-tidak-lulus">● Tidak Lulus</span>
                        @else
                        <span class="badge-pill badge-belum">Belum Dinilai</span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('nilai.show', $n->id) }}" class="btn-action">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']))
                            <a href="{{ route('nilai.edit', $n->id) }}" class="btn-action">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('nilai.destroy', $n->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action danger"
                                        onclick="return confirm('Yakin hapus data nilai ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection