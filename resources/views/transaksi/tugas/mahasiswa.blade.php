@extends('layouts.siakad')

@section('title', 'Tugas Saya')

@push('styles')
<style>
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

    .badge-aktif   { background: #dcfce7; color: #166534; }
    .badge-selesai { background: #f1f5f9; color: #64748b; }
    .badge-mepet   { background: #fee2e2; color: #991b1b; }

    .info-banner {
        background: #eff6ff; border: 1px solid #bfdbfe;
        border-radius: 12px; padding: 12px 16px;
        display: flex; align-items: center; gap: 10px;
        font-size: 13px; color: #1e40af; margin-bottom: 20px;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Tugas Saya</h5>
            <p class="text-muted mb-0" style="font-size:13px">
                {{ $mahasiswa->nama }} &mdash; {{ $mahasiswa->nim }}
            </p>
        </div>
    </div>
</div>

{{-- Info Banner --}}
<div class="info-banner">
    <i class="bi bi-info-circle-fill" style="font-size:16px;flex-shrink:0"></i>
    Tugas ditampilkan berdasarkan kelas yang kamu ikuti. Perhatikan batas waktu pengumpulan.
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Total Tugas</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub">Semua tugas</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Aktif</div>
            <div class="stat-value text-success">{{ $stats['aktif'] }}</div>
            <div class="stat-sub">Belum melewati deadline</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="stat-label">Selesai</div>
            <div class="stat-value text-secondary">{{ $stats['selesai'] }}</div>
            <div class="stat-sub">Sudah melewati deadline</div>
        </div>
    </div>
</div>

{{-- Table --}}
@if($tugas->count() > 0)
<div class="tbl-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Judul Tugas</th>
                <th>Mata Kuliah</th>
                <th>Dosen</th>
                <th>Tgl Diberikan</th>
                <th>Deadline</th>
                <th>Bobot</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tugas as $i => $item)
            @php
                $isSelesai = now()->gte($item->tgl_deadline);
                $isMepet   = !$isSelesai && now()->diffInHours($item->tgl_deadline) <= 24;
            @endphp
            <tr>
                <td style="color:#9ca3af">{{ $i + 1 }}</td>
                <td>
                    <div style="font-weight:500">{{ $item->judul_tugas }}</div>
                    @if($item->deskripsi)
                    <div style="font-size:11px;color:#9ca3af">
                        {{ \Str::limit($item->deskripsi, 60) }}
                    </div>
                    @endif
                </td>
                <td>
                    <div style="font-weight:500">{{ $item->kelas->mataKuliah->nama_mk ?? '—' }}</div>
                    <div style="font-size:11px;color:#9ca3af">{{ $item->kelas->kode_kelas ?? '' }}</div>
                </td>
                <td>{{ $item->kelas->dosen->nama ?? '—' }}</td>
                <td>{{ $item->tgl_diberikan ? $item->tgl_diberikan->format('d M Y') : '—' }}</td>
                <td>
                    <div style="font-weight:500{{ $isMepet ? ';color:#991b1b' : '' }}">
                        {{ $item->tgl_deadline ? $item->tgl_deadline->format('d M Y') : '—' }}
                    </div>
                    <div style="font-size:11px;color:#9ca3af">
                        {{ $item->tgl_deadline ? $item->tgl_deadline->format('H:i') : '' }}
                    </div>
                </td>
                <td>
                    <span style="font-weight:600">{{ $item->bobot_nilai }}</span>
                    <span style="font-size:11px;color:#9ca3af"> poin</span>
                </td>
                <td>
                    @if($isSelesai)
                        <span class="badge-pill badge-selesai">● Selesai</span>
                    @elseif($isMepet)
                        <span class="badge-pill badge-mepet">● Mepet</span>
                    @else
                        <span class="badge-pill badge-aktif">● Aktif</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $tugas->count() }} tugas
    </small>
</div>

@else
<div class="empty-state">
    <i class="bi bi-pencil-square"></i>
    <p class="mb-0" style="font-size:14px">Belum ada tugas</p>
    <p class="text-muted mt-1" style="font-size:12px">Tugas akan muncul setelah dosen menambahkan tugas</p>
</div>
@endif

@endsection
