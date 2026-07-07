@extends('layouts.siakad')

@section('title', 'Detail Nilai')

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
    @if(auth()->user()?->role === 'admin')
    <a href="{{ route('users.index') }}" class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .form-card { background:#fff;border:1px solid #e9ecef;border-radius:16px;overflow:hidden; }
    .form-card-header { padding:18px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:10px; }
    .form-card-icon { width:34px;height:34px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center; }
    .form-card-icon i { color:#1d4ed8;font-size:15px; }
    .form-card-title { font-size:14px;font-weight:600;color:#212529; }
    .form-card-body { padding:24px; }

    /* Detail Row */
    .detail-row { display:flex;align-items:flex-start;padding:12px 0;border-bottom:1px solid #f8f9fa; }
    .detail-row:last-child { border-bottom:none; }
    .detail-key { width:160px;min-width:160px;font-size:12px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;padding-top:2px; }
    .detail-val { flex:1;font-size:13px;color:#212529;font-weight:500; }

    /* Grade Badge */
    .grade-badge-lg {
        width:64px;height:64px;border-radius:14px;display:inline-flex;align-items:center;
        justify-content:center;font-size:26px;font-weight:800;
    }
    .grade-a  { background:#dcfce7;color:#166534; }
    .grade-b  { background:#dbeafe;color:#1e40af; }
    .grade-c  { background:#fef9c3;color:#854d0e; }
    .grade-d  { background:#ffedd5;color:#9a3412; }
    .grade-e  { background:#fee2e2;color:#991b1b; }
    .grade-na { background:#f1f5f9;color:#94a3b8; }

    /* Status Badge */
    .badge-lulus      { background:#dcfce7;color:#166534;font-size:12px;font-weight:600;padding:4px 12px;border-radius:100px; }
    .badge-tidak-lulus{ background:#fee2e2;color:#991b1b;font-size:12px;font-weight:600;padding:4px 12px;border-radius:100px; }

    /* Progress */
    .progress-bar-wrap { width:100%;height:8px;background:#e9ecef;border-radius:100px;overflow:hidden;margin-top:6px; }
    .progress-bar-fill { height:8px;border-radius:100px;transition:width .4s; }

    /* Nilai Hero */
    .nilai-hero {
        background:linear-gradient(135deg,#1d4ed8 0%,#2563eb 100%);
        border-radius:14px;padding:24px;color:#fff;
        display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;
        margin-bottom:20px;
    }
    .nilai-hero-number { font-size:48px;font-weight:800;line-height:1; }
    .nilai-hero-label  { font-size:12px;opacity:.7;margin-top:4px; }
    .nilai-hero-right  { text-align:right; }

    .btn-action { display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;font-size:13px;text-decoration:none;border:1px solid #dee2e6;background:#fff;color:#495057;transition:all .15s;cursor:pointer;font-weight:500; }
    .btn-action:hover { background:#f1f5f9;color:#212529; }
    .btn-action.primary { background:#1d4ed8;color:#fff;border-color:#1d4ed8; }
    .btn-action.primary:hover { background:#1e40af;color:#fff; }
    .btn-action.danger  { background:#fee2e2;color:#991b1b;border-color:#fecaca; }
    .btn-action.danger:hover { background:#fecaca;color:#7f1d1d; }
    .btn-action.secondary { background:#f8fafc;color:#374151;border-color:#dee2e6; }
</style>
@endpush

@section('content')

{{-- Breadcrumb / Header --}}
<div class="d-flex align-items-center gap-3 mb-4">
    <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
        <i class="bi bi-award" style="font-size:20px;color:#1d4ed8"></i>
    </div>
    <div>
        <div style="font-size:11px;color:#9ca3af;margin-bottom:1px">
            <a href="{{ route('nilai.index') }}" style="color:#9ca3af;text-decoration:none">Nilai</a>
            <i class="bi bi-chevron-right" style="font-size:9px;margin:0 4px"></i>
            <span style="color:#374151">Detail Nilai</span>
        </div>
        <h5 class="fw-semibold mb-0">Detail Nilai Mahasiswa</h5>
    </div>
</div>

<div class="row g-4">

    {{-- Kolom Kiri: Detail --}}
    <div class="col-lg-7">

        {{-- Hero Nilai --}}
        @php
            $gradeClass = match(true) {
                str_starts_with($nilai->grade ?? '', 'A') => 'grade-a',
                str_starts_with($nilai->grade ?? '', 'B') => 'grade-b',
                str_starts_with($nilai->grade ?? '', 'C') => 'grade-c',
                str_starts_with($nilai->grade ?? '', 'D') => 'grade-d',
                str_starts_with($nilai->grade ?? '', 'E') => 'grade-e',
                default => 'grade-na',
            };
            $barColor = match($gradeClass) {
                'grade-a' => '#16a34a',
                'grade-b' => '#1d4ed8',
                'grade-c' => '#ca8a04',
                'grade-d' => '#ea580c',
                'grade-e' => '#dc2626',
                default   => '#94a3b8',
            };
        @endphp

        <div class="nilai-hero">
            <div>
                <div class="nilai-hero-number">{{ number_format($nilai->nilai_akhir, 2) }}</div>
                <div class="nilai-hero-label">Nilai Akhir</div>
                <div class="progress-bar-wrap" style="background:rgba(255,255,255,.2);margin-top:10px;width:180px">
                    <div class="progress-bar-fill" style="width:{{ min($nilai->nilai_akhir, 100) }}%;background:#fff;opacity:.9"></div>
                </div>
            </div>
            <div class="nilai-hero-right">
                <div class="grade-badge-lg {{ $gradeClass }} mb-2">{{ $nilai->grade ?? '—' }}</div>
                <div>
                    @if(($nilai->status ?? '') === 'Lulus')
                        <span class="badge-lulus"><i class="bi bi-check-circle me-1"></i>Lulus</span>
                    @elseif(($nilai->status ?? '') === 'Tidak Lulus')
                        <span class="badge-tidak-lulus"><i class="bi bi-x-circle me-1"></i>Tidak Lulus</span>
                    @else
                        <span style="font-size:12px;color:rgba(255,255,255,.6)">—</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Info Mahasiswa & MK --}}
        <div class="form-card mb-4">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-person-badge"></i></div>
                <div class="form-card-title">Informasi Mahasiswa</div>
            </div>
            <div class="form-card-body" style="padding-top:8px;padding-bottom:8px">
                <div class="detail-row">
                    <div class="detail-key">Nama</div>
                    <div class="detail-val">{{ $nilai->krs->mahasiswa->nama ?? '—' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-key">NIM</div>
                    <div class="detail-val">{{ $nilai->krs->mahasiswa->nim ?? '—' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-key">Mata Kuliah</div>
                    <div class="detail-val">{{ $nilai->krs->kelas->mataKuliah->nama_mk ?? '—' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-key">Kode MK</div>
                    <div class="detail-val">{{ $nilai->krs->kelas->mataKuliah->kode_mk ?? '—' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-key">SKS</div>
                    <div class="detail-val">{{ $nilai->krs->kelas->mataKuliah->sks ?? '—' }}</div>
                </div>
            </div>
        </div>

        {{-- Info Nilai --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-award"></i></div>
                <div class="form-card-title">Informasi Nilai</div>
            </div>
            <div class="form-card-body" style="padding-top:8px;padding-bottom:8px">
                <div class="detail-row">
                    <div class="detail-key">Nilai Akhir</div>
                    <div class="detail-val">{{ number_format($nilai->nilai_akhir, 2) }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-key">Grade</div>
                    <div class="detail-val">
                        <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;font-weight:700;font-size:13px" class="{{ $gradeClass }}">
                            {{ $nilai->grade ?? '—' }}
                        </span>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-key">Status</div>
                    <div class="detail-val">
                        @if(($nilai->status ?? '') === 'Lulus')
                            <span class="badge-lulus"><i class="bi bi-check-circle me-1"></i>Lulus</span>
                        @elseif(($nilai->status ?? '') === 'Tidak Lulus')
                            <span class="badge-tidak-lulus"><i class="bi bi-x-circle me-1"></i>Tidak Lulus</span>
                        @else
                            <span style="color:#9ca3af">—</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-key">Dibuat</div>
                    <div class="detail-val">{{ $nilai->created_at?->format('d M Y, H:i') ?? '—' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-key">Diperbarui</div>
                    <div class="detail-val">{{ $nilai->updated_at?->format('d M Y, H:i') ?? '—' }}</div>
                </div>
            </div>
        </div>

    </div>

    {{-- Kolom Kanan: Aksi & Konversi --}}
    <div class="col-lg-5">

        {{-- Aksi --}}
        <div class="form-card mb-4">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-lightning"></i></div>
                <div class="form-card-title">Aksi</div>
            </div>
            <div class="form-card-body">
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('nilai.edit', $nilai->id) }}" class="btn-action primary">
                        <i class="bi bi-pencil-square"></i> Edit Nilai
                    </a>
                    <a href="{{ route('nilai.index') }}" class="btn-action secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                    @if(auth()->user()?->role === 'admin')
                    <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus nilai ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action danger w-100">
                            <i class="bi bi-trash"></i> Hapus Nilai
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Konversi Grade --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-info-circle"></i></div>
                <div class="form-card-title">Konversi Grade</div>
            </div>
            <div class="form-card-body" style="padding-top:12px">
                <table style="width:100%;font-size:12px;border-collapse:collapse">
                    <thead>
                        <tr>
                            <th style="padding:6px 10px;text-align:left;color:#9ca3af;font-size:10px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f0f0f0">Range Nilai</th>
                            <th style="padding:6px 10px;text-align:center;color:#9ca3af;font-size:10px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f0f0f0">Grade</th>
                            <th style="padding:6px 10px;text-align:center;color:#9ca3af;font-size:10px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f0f0f0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['80 – 100', 'A',  'Lulus',       'grade-a', 'badge-lulus'],
                            ['75 – 79',  'B+', 'Lulus',       'grade-b', 'badge-lulus'],
                            ['70 – 74',  'B',  'Lulus',       'grade-b', 'badge-lulus'],
                            ['65 – 69',  'C+', 'Lulus',       'grade-c', 'badge-lulus'],
                            ['55 – 64',  'C',  'Lulus',       'grade-c', 'badge-lulus'],
                            ['40 – 54',  'D',  'Lulus',       'grade-d', 'badge-lulus'],
                            ['0 – 39',   'E',  'Tidak Lulus', 'grade-e', 'badge-tidak-lulus'],
                        ] as [$range, $g, $status, $gc, $sc])
                        <tr style="border-bottom:1px solid #f8f9fa;{{ ($nilai->grade ?? '') === $g ? 'background:#f0f7ff;' : '' }}">
                            <td style="padding:8px 10px;color:#374151">{{ $range }}</td>
                            <td style="padding:8px 10px;text-align:center">
                                <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:7px;font-weight:700;font-size:12px" class="{{ $gc }}">{{ $g }}</span>
                            </td>
                            <td style="padding:8px 10px;text-align:center">
                                <span style="font-size:11px;font-weight:500;padding:2px 9px;border-radius:100px;display:inline-flex;align-items:center;gap:4px" class="{{ $sc }}">{{ $status }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p style="font-size:11px;color:#9ca3af;margin-top:12px;margin-bottom:0">
                    <i class="bi bi-lightbulb me-1"></i>
                    Baris yang disorot adalah grade mahasiswa ini.
                </p>
            </div>
        </div>

    </div>
</div>

@endsection