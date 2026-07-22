@extends('layouts.siakad')

@section('title', 'Nilai Saya')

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

    .badge-Tidak-Lulus  { background: #fee2e2; color: #991b1b; }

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
            <i class="bi bi-award"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Nilai Saya</h5>
            <p class="text-muted mb-0" style="font-size:13px">
                {{ $mahasiswa->nama }} &mdash; {{ $mahasiswa->nim }}
            </p>
        </div>
    </div>
</div>

{{-- Info Banner --}}
<div class="info-banner">
    <i class="bi bi-info-circle-fill" style="font-size:16px;flex-shrink:0"></i>
    Nilai ditampilkan berdasarkan mata kuliah yang telah kamu ambil. Hubungi admin jika ada kesalahan data.
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total MK</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub">Mata kuliah dinilai</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Lulus</div>
            <div class="stat-value text-success">{{ $stats['lulus'] }}</div>
            <div class="stat-sub">Nilai &ge; 60</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Tidak Lulus</div>
            <div class="stat-value text-danger">{{ $stats['tidak_lulus'] }}</div>
            <div class="stat-sub">Nilai &lt; 60</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">IPK</div>
            <div class="stat-value text-primary">{{ number_format($stats['ipk'] ?? 0, 2) }}</div>
            <div class="stat-sub">SKS lulus: {{ $stats['sks_lulus'] ?? 0 }}/{{ $stats['total_sks'] ?? 0 }} ({{ $stats['sks_pct'] ?? 0 }}%)</div>
        </div>
    </div>
</div>

{{-- Table --}}
@if($nilai->count() > 0)
<div class="tbl-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Mata Kuliah</th>
                <th>Kelas</th>
                <th>Dosen</th>
                <th>SKS</th>
                <th>Nilai Akhir</th>
                <th>Grade</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilai as $i => $item)
            @php
                $gradeClass = match($item->grade) {
                    'A'  => 'grade-A',
                    'B+' => 'grade-Bp',
                    'B'  => 'grade-B',
                    'C+' => 'grade-Cp',
                    'C'  => 'grade-C',
                    'D'  => 'grade-D',
                    default => 'grade-E',
                };
                $statusClass = $item->status === 'Lulus' ? 'badge-Lulus' : 'badge-Tidak-Lulus';
            @endphp
            <tr>
                <td style="color:#9ca3af">{{ $i + 1 }}</td>
                <td>
                    <div style="font-weight:500">{{ $item->krs->kelas->mataKuliah->nama_mk ?? '—' }}</div>
                    <div style="font-size:11px;color:#9ca3af">{{ $item->krs->kelas->mataKuliah->kode_mk ?? '' }}</div>
                </td>
                <td>
                    <span style="font-weight:600;color:#1d4ed8">{{ $item->krs->kelas->kode_kelas ?? '—' }}</span>
                </td>
                <td>{{ $item->krs->kelas->dosen->nama ?? '—' }}</td>
                <td>
                    <span style="font-weight:600">{{ $item->krs->kelas->mataKuliah->sks ?? '—' }}</span>
                    <span style="font-size:11px;color:#9ca3af"> SKS</span>
                </td>
                <td>
                    <span style="font-weight:600;font-size:15px">{{ $item->nilai_akhir }}</span>
                </td>
                <td>
                    <span class="grade-badge {{ $gradeClass }}">{{ $item->grade }}</span>
                </td>
                <td>
                    <span class="badge-pill {{ $statusClass }}">● {{ $item->status }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    <small class="text-muted" style="font-size:12px">
        Menampilkan {{ $nilai->count() }} mata kuliah
    </small>
</div>

@else
<div class="empty-state">
    <i class="bi bi-award"></i>
    <p class="mb-0" style="font-size:14px">Belum ada data nilai</p>
    <p class="text-muted mt-1" style="font-size:12px">Nilai akan muncul setelah dosen menginputkan penilaian</p>
</div>
@endif

@endsection
