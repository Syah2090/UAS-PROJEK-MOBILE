@extends('layouts.siakad')

@section('title', 'Pengumpulan Tugas')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('tugas.index') }}" class="nav-link-item {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i> Tugas
    </a>
    <a href="{{ strtolower(auth()->user()->role) === 'mahasiswa' ? route('pengumpulan-tugas.mahasiswa') : route('pengumpulan-tugas.index') }}" class="nav-link-item {{ request()->routeIs('pengumpulan-tugas.*') ? 'active' : '' }}">
        <i class="bi bi-upload"></i> Pengumpulan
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
    .badge-tepat    { background:#dcfce7;color:#166534; }
    .badge-terlambat{ background:#fee2e2;color:#991b1b; }
    .badge-nilai    { background:#dbeafe;color:#1e40af; }
    .badge-belum    { background:#f1f5f9;color:#94a3b8; }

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
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-upload" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Pengumpulan Tugas</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola pengumpulan & penilaian tugas mahasiswa</p>
        </div>
    </div>
    @if(strtolower(auth()->user()->role) === 'mahasiswa')
    <a href="{{ route('pengumpulan-tugas.create.mahasiswa') }}" class="btn-action primary">
        <i class="bi bi-plus-lg"></i> Tambah Pengumpulan
    </a>
    @elseif(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']) && Route::has('pengumpulan-tugas.create'))
    <a href="{{ route('pengumpulan-tugas.create') }}" class="btn-action primary">
        <i class="bi bi-plus-lg"></i> Tambah Pengumpulan
    </a>
    @endif
</div>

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
            <div class="stat-lbl">Total</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-val" style="color:#16a34a">{{ $stats['tepat_waktu'] }}</div>
            <div class="stat-lbl">Tepat Waktu</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-val" style="color:#dc2626">{{ $stats['terlambat'] }}</div>
            <div class="stat-lbl">Terlambat</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-val" style="color:#d97706">{{ $stats['sudah_nilai'] }}</div>
            <div class="stat-lbl">Sudah Dinilai</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="mb-3">
    <div class="filter-bar">
        <select name="tugas_id" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua Tugas —</option>
            @foreach($tugasList as $t)
            <option value="{{ $t->id }}" {{ request('tugas_id') == $t->id ? 'selected' : '' }}>
                {{ $t->judul_tugas }} ({{ $t->kelas->kode_kelas ?? '—' }})
            </option>
            @endforeach
        </select>
        @if(request('tugas_id'))
        <a href="{{ strtolower(auth()->user()->role) === 'mahasiswa' ? route('pengumpulan-tugas.mahasiswa') : route('pengumpulan-tugas.index') }}" class="btn-action">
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
            <div class="table-title">Daftar Pengumpulan</div>
        </div>
        <span style="font-size:12px;color:#9ca3af">{{ $pengumpulan->count() }} data</span>
    </div>

    @if($pengumpulan->isEmpty())
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        Belum ada data pengumpulan tugas
    </div>
    @else
    <div style="overflow-x:auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Mahasiswa</th>
                    <th>Tugas</th>
                    <th>Tgl Kumpul</th>
                    <th>Status</th>
                    <th>Nilai</th>
                    <th>File</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengumpulan as $i => $p)
                <tr>
                    <td style="color:#9ca3af;font-size:11px">{{ $i + 1 }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div class="avatar">{{ strtoupper(substr($p->mahasiswa->nama ?? 'MH', 0, 2)) }}</div>
                            <div>
                                <div style="font-weight:500">{{ $p->mahasiswa->nama ?? '—' }}</div>
                                <div style="font-size:11px;color:#9ca3af">{{ $p->mahasiswa->nim ?? '—' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:500;font-size:13px">{{ Str::limit($p->tugas->judul_tugas ?? '—', 40) }}</div>
                        <div style="font-size:11px;color:#9ca3af">{{ $p->tugas->kelas->kode_kelas ?? '—' }}</div>
                    </td>
                    <td style="white-space:nowrap">{{ $p->tgl_kumpul->format('d M Y, H:i') }}</td>
                    <td>
                        <span class="badge-pill {{ $p->status === 'Tepat_waktu' ? 'badge-tepat' : 'badge-terlambat' }}">
                            ● {{ $p->status === 'Tepat_waktu' ? 'Tepat Waktu' : 'Terlambat' }}
                        </span>
                    </td>
                    <td>
                        @if($p->nilai !== null)
                        <span class="badge-pill badge-nilai">{{ number_format($p->nilai, 1) }}</span>
                        @else
                        <span class="badge-pill badge-belum">Belum dinilai</span>
                        @endif
                    </td>
                    <td>
                        @if($p->file_tugas)
                        <a href="{{ Storage::url($p->file_tugas) }}" target="_blank" class="btn-action" style="font-size:11px">
                            <i class="bi bi-download"></i>
                        </a>
                        @else
                        <span style="font-size:11px;color:#d1d5db">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1 align-items-center">
                            @if(strtolower(auth()->user()->role) === 'dosen')
                            <a href="{{ route('pengumpulan-tugas.show', $p->id) }}" class="btn-action">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('pengumpulan-tugas.input-nilai', $p->id) }}" method="POST" class="d-inline d-flex gap-1 align-items-center">
                                @csrf
                                <input type="number" name="nilai" min="0" max="100"
                                       value="{{ $p->nilai }}"
                                       placeholder="0-100"
                                       style="width:65px;padding:4px 8px;border:1px solid #dee2e6;border-radius:8px;font-size:12px">
                                <button type="submit" class="btn-action primary" title="Simpan Nilai">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            @elseif(in_array(strtolower(auth()->user()->role), ['admin', 'operator']))
                            <a href="{{ route('pengumpulan-tugas.show', $p->id) }}" class="btn-action">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('pengumpulan-tugas.edit', $p->id) }}" class="btn-action">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('pengumpulan-tugas.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action danger"
                                        onclick="return confirm('Yakin hapus data ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @elseif(strtolower(auth()->user()->role) === 'mahasiswa')
                            <a href="{{ route('pengumpulan-tugas.show.mahasiswa', $p->id) }}" class="btn-action">
                                <i class="bi bi-eye"></i>
                            </a>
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