@extends('layouts.siakad')

@section('title', 'Detail Evaluasi — ' . $fuzzyManajemenBelajar->mahasiswa->nama)

@push('styles')
<style>
    .detail-card h6 { font-weight: 600; margin-bottom: 16px; }

    .stat-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 0; border-bottom: 1px solid #f0f0f0;
    }
    .stat-row:last-child { border-bottom: none; }
    .stat-label { font-size: 13px; color: #6c757d; }
    .stat-value { font-size: 14px; font-weight: 600; }

    .score-display {
        text-align: center; padding: 30px;
        background: linear-gradient(135deg, #eff6ff, #f0fdf4);
        border-radius: 16px; border: 1px solid #e9ecef;
    }
    .score-display .score { font-size: 56px; font-weight: 700; color: #1d4ed8; }
    .score-display .label { font-size: 14px; color: #6c757d; margin-top: 4px; }

    .input-bar {
        height: 8px; border-radius: 4px; background: #e9ecef; overflow: hidden; margin-top: 4px;
    }
    .input-bar-fill { height: 100%; border-radius: 4px; background: #3b82f6; }
</style>
@endpush

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('manajemen-belajar.index') }}" class="btn-action">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="mb-0" style="font-weight:600">Detail Evaluasi</h5>
        <p class="mb-0" style="font-size:13px;color:#6c757d">{{ $fuzzyManajemenBelajar->mahasiswa_nim }} — {{ $fuzzyManajemenBelajar->mahasiswa->nama }}</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="score-display">
            @php $label = str_replace('_', ' ', $fuzzyManajemenBelajar->rekomendasi); @endphp
            <div class="score">{{ number_format($fuzzyManajemenBelajar->skor_evaluasi, 1) }}</div>
            <div class="label">Skor Evaluasi</div>
            <div class="mt-3">
                <span class="badge-pill badge-{{ $fuzzyManajemenBelajar->rekomendasi }}">● {{ $label }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="detail-card mb-4">
            <h6><i class="bi bi-person me-2"></i>Data Mahasiswa</h6>
            <div class="stat-row">
                <span class="stat-label">NIM</span>
                <span class="stat-value">{{ $fuzzyManajemenBelajar->mahasiswa_nim }}</span>
            </div>
            <div class="stat-row">
                <span class="stat-label">Nama</span>
                <span class="stat-value">{{ $fuzzyManajemenBelajar->mahasiswa->nama ?? '—' }}</span>
            </div>
            <div class="stat-row">
                <span class="stat-label">Program Studi</span>
                <span class="stat-value">{{ $fuzzyManajemenBelajar->mahasiswa->programStudi->nama_prodi ?? '—' }}</span>
            </div>
            <div class="stat-row">
                <span class="stat-label">Semester</span>
                <span class="stat-value">{{ $fuzzyManajemenBelajar->semester }}</span>
            </div>
            <div class="stat-row">
                <span class="stat-label">Dosen Penilai</span>
                <span class="stat-value">{{ $fuzzyManajemenBelajar->dosen->nama ?? '—' }}</span>
            </div>
        </div>

        <div class="detail-card">
            <h6><i class="bi bi-sliders me-2"></i>Data Evaluasi</h6>
            <div class="stat-row">
                <span class="stat-label">Kehadiran <span style="font-size:10px;background:#f0fdf4;color:#166534;padding:1px 6px;border-radius:4px;margin-left:4px">Otomatis</span></span>
                <div style="flex:1;margin:0 16px">
                    <div class="input-bar"><div class="input-bar-fill" style="width:{{ $fuzzyManajemenBelajar->kehadiran }}%"></div></div>
                </div>
                <span class="stat-value">{{ $fuzzyManajemenBelajar->kehadiran }}%</span>
            </div>
            <div class="stat-row">
                <span class="stat-label">Nilai Tugas <span style="font-size:10px;background:#f0fdf4;color:#166534;padding:1px 6px;border-radius:4px;margin-left:4px">Otomatis</span></span>
                <div style="flex:1;margin:0 16px">
                    <div class="input-bar"><div class="input-bar-fill" style="width:{{ $fuzzyManajemenBelajar->nilai_tugas }}%"></div></div>
                </div>
                <span class="stat-value">{{ $fuzzyManajemenBelajar->nilai_tugas }}</span>
            </div>
            <div class="stat-row">
                <span class="stat-label">Keaktifan Diskusi <span style="font-size:10px;background:#eff6ff;color:#1d4ed8;padding:1px 6px;border-radius:4px;margin-left:4px">Manual</span></span>
                <div style="flex:1;margin:0 16px">
                    <div class="input-bar"><div class="input-bar-fill" style="width:{{ $fuzzyManajemenBelajar->keaktifan_diskusi }}%"></div></div>
                </div>
                <span class="stat-value">{{ $fuzzyManajemenBelajar->keaktifan_diskusi }}</span>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('manajemen-belajar.edit', $fuzzyManajemenBelajar) }}" class="btn-action">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form action="{{ route('manajemen-belajar.destroy', $fuzzyManajemenBelajar) }}" method="POST"
                  onsubmit="return confirm('Hapus evaluasi ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-action" style="color:#dc3545">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
