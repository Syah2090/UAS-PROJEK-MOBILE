@extends('layouts.siakad')

@section('title', $pageTitle ?? 'KRS Saya')

@push('styles')
<style>
    .icon-wrap {
        width: 42px; height: 42px; background: #dbeafe;
        border-radius: 12px; display: flex;
        align-items: center; justify-content: center; flex-shrink: 0;
    }
    .icon-wrap i { font-size: 20px; color: #1d4ed8; }

    .stat-card {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; padding: 18px 20px;
    }
    .stat-label { font-size: 11px; font-weight: 500; text-transform: uppercase;
        letter-spacing: .06em; color: #6c757d; margin-bottom: 6px; }
    .stat-value { font-size: 24px; font-weight: 600; color: #212529; }
    .stat-sub   { font-size: 11px; margin-top: 4px; color: #6c757d; }

    .tbl-wrap {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; overflow: hidden;
    }
    .tbl-wrap table { margin: 0; }
    .tbl-wrap thead th {
        background: #f8fafc; font-size: 11px; font-weight: 600;
        text-transform: uppercase; letter-spacing: .06em;
        color: #6c757d; border-bottom: 1px solid #e9ecef;
        padding: 12px 16px; white-space: nowrap;
    }
    .tbl-wrap tbody td {
        padding: 12px 16px; font-size: 13px;
        color: #374151; border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    .tbl-wrap tbody tr:last-child td { border-bottom: none; }
    .tbl-wrap tbody tr:hover td { background: #f8fafc; }

    .badge-pill {
        font-size: 11px; font-weight: 500;
        padding: 3px 10px; border-radius: 100px;
        display: inline-flex; align-items: center; gap: 4px;
    }
    .badge-Active   { background: #dcfce7; color: #166534; }
    .badge-Inactive { background: #fee2e2; color: #991b1b; }

    .info-banner {
        background: #eff6ff; border: 1px solid #bfdbfe;
        border-radius: 12px; padding: 12px 16px;
        display: flex; align-items: center; gap: 10px;
        font-size: 13px; color: #1e40af; margin-bottom: 20px;
    }

    .empty-state {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; padding: 60px 20px;
        text-align: center; color: #9ca3af;
    }
    .empty-state i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .4; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-journal-check"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">{{ $pageTitle ?? 'KRS Saya' }}</h5>
            <p class="text-muted mb-0" style="font-size:13px">
                {{ $mahasiswa->nama }} &mdash; {{ $mahasiswa->nim }}
            </p>
        </div>
    </div>
    <div>
        <a href="{{ route('krs.mahasiswa.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah KRS
        </a>
    </div>
</div>

{{-- Info Banner --}}
<div class="info-banner">
    <i class="bi bi-info-circle-fill" style="font-size:16px;flex-shrink:0"></i>
    {{ $pageDescription ?? 'Ini adalah daftar mata kuliah yang telah kamu daftarkan. Hubungi admin jika ada kesalahan data.' }}
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">{{ $pageTitle === 'Kelas Saya' ? 'Total Kelas Aktif' : 'Total KRS' }}</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub">{{ $pageTitle === 'Kelas Saya' ? 'Hanya KRS aktif' : 'Mata kuliah diambil' }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Aktif</div>
            <div class="stat-value text-success">{{ $stats['active'] }}</div>
            <div class="stat-sub">Sedang aktif</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Tidak Aktif</div>
            <div class="stat-value text-danger">{{ $stats['inactive'] }}</div>
            <div class="stat-sub">Ditangguhkan</div>
        </div>
    </div>
</div>

{{-- Table --}}
@if($krs->count() > 0)
<div class="tbl-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Mata Kuliah</th>
                <th>Kelas</th>
                <th>Dosen</th>
                <th>Jadwal</th>
                <th>Ruang</th>
                <th>SKS</th>
                <th>Tgl Daftar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($krs as $i => $item)
            <tr>
                <td style="color:#9ca3af">{{ $i + 1 }}</td>
                <td>
                    <div style="font-weight:500">{{ $item->kelas->mataKuliah->nama_mk ?? '—' }}</div>
                    <div style="font-size:11px;color:#9ca3af">{{ $item->kelas->mataKuliah->kode_mk ?? '' }}</div>
                </td>
                <td>
                    <span style="font-weight:600;color:#1d4ed8">{{ $item->kelas->kode_kelas ?? '—' }}</span>
                    <div style="font-size:11px;color:#9ca3af">{{ $item->kelas->hari ?? '' }}</div>
                </td>
                <td>{{ $item->kelas->dosen->nama ?? '—' }}</td>
                <td>
                    {{ $item->kelas->hari ?? '—' }},
                    {{ $item->kelas->jam_mulai ? \Carbon\Carbon::parse($item->kelas->jam_mulai)->format('H:i') : '—' }}
                    &ndash;
                    {{ $item->kelas->jam_selesai ? \Carbon\Carbon::parse($item->kelas->jam_selesai)->format('H:i') : '—' }}
                </td>
                <td>{{ $item->kelas->ruangan->nama_ruangan ?? '—' }}</td>
                <td>
                    <span style="font-weight:600">{{ $item->kelas->mataKuliah->sks ?? '—' }}</span>
                    <span style="font-size:11px;color:#9ca3af"> SKS</span>
                </td>
                <td>{{ $item->tgl_daftar ? \Carbon\Carbon::parse($item->tgl_daftar)->format('d M Y') : '—' }}</td>
                <td>
                    <span class="badge-pill badge-{{ $item->status }}">
                        ● {{ $item->status === 'Active' ? 'Disetujui' : 'Menunggu' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $krs->count() }} mata kuliah
    </small>
</div>

@else
<div class="empty-state">
    <i class="bi bi-journal-x"></i>
    <p class="mb-0" style="font-size:14px">Belum ada KRS yang terdaftar</p>
    <p class="text-muted mt-1" style="font-size:12px">Hubungi admin untuk mendaftarkan mata kuliah</p>
</div>
@endif

@endsection