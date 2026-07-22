@extends('layouts.siakad')

@section('title', 'Detail Pengumpulan Tugas')

@push('styles')
<style>
    .detail-card-icon { width:32px;height:32px;border-radius:9px;background:#dbeafe;display:flex;align-items:center;justify-content:center; }
    .detail-card-icon i { color:#1d4ed8;font-size:14px; }
    .detail-card-title { font-size:13px;font-weight:600;color:#212529; }
    .detail-row { display:flex;padding:12px 20px;border-bottom:1px solid #f8f8f8;font-size:13px; }
    .detail-row:last-child { border-bottom:none; }
    .detail-label { width:150px;flex-shrink:0;color:#6c757d;font-weight:500; }
    .detail-val { color:#212529;flex:1; }
    .badge-tepat { background:#dcfce7;color:#166534; }
    .badge-terlambat { background:#fee2e2;color:#991b1b; }
</style>
@endpush

@section('content')

@if($errors->has('file'))
<div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:10px;padding:11px 16px;font-size:13px;color:#991b1b;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
    <i class="bi bi-exclamation-triangle-fill"></i> {{ $errors->first('file') }}
</div>
@endif

@php $isTepat = $pengumpulan_tugas->status === 'Tepat_waktu'; @endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-upload" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <div style="font-size:12px;color:#9ca3af;margin-bottom:2px">
                <a href="{{ strtolower(auth()->user()->role) === 'mahasiswa' ? route('pengumpulan-tugas.mahasiswa') : route('pengumpulan-tugas.index') }}" style="color:#9ca3af;text-decoration:none">Pengumpulan</a>
                <i class="bi bi-chevron-right" style="font-size:10px;margin:0 4px"></i> Detail
            </div>
            <h5 class="fw-semibold mb-0">Detail Pengumpulan #{{ $pengumpulan_tugas->id }}</h5>
        </div>
    </div>
    <div class="d-flex gap-2">
        @if(strtolower(auth()->user()->role) === 'admin' || strtolower(auth()->user()->role) === 'dosen')
        <a href="{{ route('pengumpulan-tugas.edit', $pengumpulan_tugas->id) }}" class="btn-action primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('pengumpulan-tugas.destroy', $pengumpulan_tugas->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn-action danger" onclick="return confirm('Yakin hapus pengumpulan ini?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
        @endif
        <a href="{{ strtolower(auth()->user()->role) === 'mahasiswa' ? route('pengumpulan-tugas.mahasiswa') : route('pengumpulan-tugas.index') }}" class="btn-action">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon"><i class="bi bi-card-checklist"></i></div>
                <div class="detail-card-title">Detail Pengumpulan</div>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tugas</span>
                <span class="detail-val fw-600">{{ $pengumpulan_tugas->tugas->judul_tugas ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Mahasiswa</span>
                <span class="detail-val">{{ $pengumpulan_tugas->mahasiswa->nama ?? '—' }} — {{ $pengumpulan_tugas->mahasiswa->nim ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Program Studi</span>
                <span class="detail-val">{{ $pengumpulan_tugas->mahasiswa->programStudi->nama_program_studi ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tanggal Kumpul</span>
                <span class="detail-val">{{ optional($pengumpulan_tugas->tgl_kumpul)->format('d M Y, H:i') ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-val">
                    <span class="badge-pill {{ $isTepat ? 'badge-tepat' : 'badge-terlambat' }}">
                        ● {{ $isTepat ? 'Tepat Waktu' : 'Terlambat' }}
                    </span>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Nilai</span>
                <span class="detail-val">{{ $pengumpulan_tugas->nilai !== null ? number_format($pengumpulan_tugas->nilai, 1) : 'Belum dinilai' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">File Tugas</span>
                <span class="detail-val">
                    @if($pengumpulan_tugas->file_tugas)
                    <a href="{{ route(strtolower(auth()->user()->role) === 'mahasiswa' ? 'pengumpulan-tugas.download.mahasiswa' : 'pengumpulan-tugas.download', $pengumpulan_tugas->id) }}" class="btn-action" style="font-size:12px;padding:6px 12px;">
                        <i class="bi bi-download"></i> Download
                    </a>
                    @else
                    <span style="color:#6c757d">Tidak ada file</span>
                    @endif
                </span>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon"><i class="bi bi-journal-bookmark"></i></div>
                <div class="detail-card-title">Info Kelas & Dosen</div>
            </div>
            <div class="detail-row">
                <span class="detail-label">Kode Kelas</span>
                <span class="detail-val">{{ $pengumpulan_tugas->tugas->kelas->kode_kelas ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Mata Kuliah</span>
                <span class="detail-val">{{ $pengumpulan_tugas->tugas->kelas->mataKuliah->nama_mk ?? $pengumpulan_tugas->tugas->kelas->mataKuliah->nama_mata_kuliah ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Dosen</span>
                <span class="detail-val">{{ $pengumpulan_tugas->tugas->kelas->dosen->nama ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Deadline</span>
                <span class="detail-val">{{ optional($pengumpulan_tugas->tugas->tgl_deadline)->format('d M Y, H:i') ?? '—' }}</span>
            </div>
        </div>
    </div>
</div>

@endsection
