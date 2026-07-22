@extends('layouts.siakad')

@section('title', 'Manajemen Belajar — Evaluasi Fuzzy')

@section('content')

@if(session('success'))
<div class="flash-msg success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="flash-msg error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
@endif

<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap" style="background:#dbeafe;color:#1d4ed8"><i class="bi bi-lightbulb"></i></div>
        <div>
            <h5>Manajemen Belajar</h5>
            <p>Evaluasi otomatis berbasis logika fuzzy: Kehadiran, Nilai Tugas, Keaktifan Diskusi</p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('manajemen-belajar.hitung-ulang') }}" method="POST"
              onsubmit="return confirm('Hitung ulang semua evaluasi?')">
            @csrf
            <button type="submit" class="btn-tambah" style="background:#fff;color:#495057;border:1px solid #dee2e6">
                <i class="bi bi-arrow-clockwise"></i> Hitung Ulang
            </button>
        </form>
        <a href="{{ route('manajemen-belajar.create') }}" class="btn-tambah">
            <i class="bi bi-plus-lg"></i> Tambah Evaluasi
        </a>
    </div>
</div>

<form method="GET" class="toolbar">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Cari nama atau NIM..." class="search-box">
    </div>
    <select name="semester" class="filter-select" onchange="this.form.submit()">
        <option value="">Semua Semester</option>
        @foreach($semesters as $s)
        <option value="{{ $s }}" {{ ($semester ?? '') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
        @endforeach
    </select>
    @if($search || $semester)
    <a href="{{ route('manajemen-belajar.index') }}" class="btn-reset"><i class="bi bi-x-lg"></i> Reset</a>
    @endif
</form>

@php $colors = ['av-blue','av-teal','av-coral','av-purple','av-amber']; @endphp

@forelse($data as $i => $item)
@if($i === 0 || $i % 4 === 0)
<div class="sia-grid" style="grid-template-columns:repeat(4,1fr)">
@endif
    <div class="sia-card">
        <div class="sia-card-top">
            @php
                $label = str_replace('_', ' ', $item->rekomendasi);
                $avatarClass = $colors[$i % count($colors)];
                $initials = strtoupper(substr($item->mahasiswa->nama ?? $item->mahasiswa_nim, 0, 2));
            @endphp
            <div class="sia-avatar {{ $avatarClass }}">{{ $initials }}</div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $item->mahasiswa->nama ?? '—' }}</div>
                <div class="sia-card-sub mono">{{ $item->mahasiswa_nim }}</div>
                <div class="sia-card-badges">
                    <span class="badge-pill badge-info">Sem {{ $item->semester }}</span>
                    <span class="badge-pill badge-{{ $item->rekomendasi }}">● {{ $label }}</span>
                </div>
            </div>
        </div>

        <div class="sia-card-section">
            <div class="sia-card-info">
                <div class="sia-info-label">Kehadiran</div>
                <div class="sia-info-val">{{ $item->kehadiran }}%</div>
            </div>
            <div class="sia-card-info">
                <div class="sia-info-label">Nilai Tugas</div>
                <div class="sia-info-val">{{ $item->nilai_tugas }}</div>
            </div>
            <div class="sia-card-info">
                <div class="sia-info-label">Keaktifan Diskusi</div>
                <div class="sia-info-val">{{ $item->keaktifan_diskusi }}</div>
            </div>
        </div>

        <div class="sia-card-section">
            <div class="sia-info-label">Skor Evaluasi</div>
            <div style="display:flex;align-items:center;gap:8px;margin-top:4px">
                <span class="sia-info-val" style="font-size:14px">{{ $item->skor_evaluasi }}</span>
                <div class="progress-track" style="flex:1">
                    <div class="progress-fill badge-{{ $item->rekomendasi }}" style="width:{{ $item->skor_evaluasi }}%"></div>
                </div>
            </div>
        </div>

        <div class="sia-card-footer">
            <a href="{{ route('manajemen-belajar.show', $item) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="{{ route('manajemen-belajar.edit', $item) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form action="{{ route('manajemen-belajar.destroy', $item) }}" method="POST"
                  onsubmit="return confirm('Hapus evaluasi ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del-card"><i class="bi bi-trash"></i></button>
            </form>
        </div>
    </div>
@if(($i + 1) % 4 === 0 || $loop->last)
</div>
@endif
@empty
<div class="empty-state">
    <i class="bi bi-lightbulb"></i>
    <p>Belum ada data evaluasi. Klik "Tambah Evaluasi" untuk mulai.</p>
</div>
@endforelse

@if($data->hasPages())
<div class="pagination-wrap">
    <span class="pagination-info">Menampilkan {{ $data->firstItem() }}–{{ $data->lastItem() }} dari {{ $data->total() }} data</span>
    <div class="pagination-btns">
        @if($data->onFirstPage())
        <span class="pg-btn disabled"><i class="bi bi-chevron-left"></i></span>
        @else
        <a href="{{ $data->previousPageUrl() }}" class="pg-btn"><i class="bi bi-chevron-left"></i></a>
        @endif
        @foreach($data->getUrlRange(max(1, $data->currentPage() - 2), min($data->lastPage(), $data->currentPage() + 2)) as $page => $url)
        <a href="{{ $url }}" class="pg-btn {{ $page == $data->currentPage() ? 'active' : '' }}">{{ $page }}</a>
        @endforeach
        @if($data->currentPage() < $data->lastPage())
        <a href="{{ $data->nextPageUrl() }}" class="pg-btn"><i class="bi bi-chevron-right"></i></a>
        @else
        <span class="pg-btn disabled"><i class="bi bi-chevron-right"></i></span>
        @endif
    </div>
</div>
@endif

@endsection
