@extends('layouts.siakad')

@section('title', 'Tambah Tugas')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('tugas.index') }}" class="nav-link-item {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i> Tugas
    </a>
    @if(strtolower(auth()->user()->role) === 'admin')
    <a href="{{ route('users.index') }}" class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .form-card {
        background: #fff; border: 1px solid #e9ecef; border-radius: 16px; overflow: hidden;
    }
    .form-card-header {
        padding: 16px 24px; border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; gap: 10px;
    }
    .form-card-icon {
        width: 34px; height: 34px; border-radius: 10px;
        background: #dbeafe; display: flex; align-items: center; justify-content: center;
    }
    .form-card-icon i { color: #1d4ed8; font-size: 15px; }
    .form-card-title { font-size: 14px; font-weight: 600; color: #212529; }
    .form-card-body { padding: 24px; }

    .form-label { font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: .04em; }
    .form-control, .form-select {
        border-radius: 10px; border: 1px solid #dee2e6; font-size: 13px;
        padding: 10px 14px; transition: border-color .15s, box-shadow .15s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29,78,216,.1);
    }
    .form-text { font-size: 11px; color: #9ca3af; margin-top: 4px; }

    .btn-submit {
        background: #1d4ed8; color: #fff; border: none; border-radius: 10px;
        padding: 11px 28px; font-size: 14px; font-weight: 500; cursor: pointer;
        display: inline-flex; align-items: center; gap: 8px; transition: background .15s;
    }
    .btn-submit:hover { background: #1e40af; }
    .btn-cancel {
        background: #fff; color: #6c757d; border: 1px solid #dee2e6; border-radius: 10px;
        padding: 11px 24px; font-size: 14px; font-weight: 500; cursor: pointer;
        display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: all .15s;
    }
    .btn-cancel:hover { background: #f8fafc; color: #495057; }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-journal-plus" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <div style="font-size:12px;color:#9ca3af;margin-bottom:2px">
                <a href="{{ route('tugas.index') }}" style="color:#9ca3af;text-decoration:none">Tugas</a>
                <i class="bi bi-chevron-right" style="font-size:10px;margin:0 4px"></i> Tambah
            </div>
            <h5 class="fw-semibold mb-0">Tambah Tugas</h5>
        </div>
    </div>
    <a href="{{ route('tugas.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-icon"><i class="bi bi-pencil-square"></i></div>
        <div class="form-card-title">Form Tugas Baru</div>
    </div>
    <div class="form-card-body">
        <form action="{{ route('tugas.store') }}" method="POST">
            @csrf
            <div class="row g-4">

                {{-- Kelas --}}
                <div class="col-12">
                    <label class="form-label">Kelas <span style="color:#dc3545">*</span></label>
                    <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                        <option value="">— Pilih Kelas —</option>
                        @foreach($kelass as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->kode_kelas }} — {{ $k->mataKuliah->nama_mk ?? $k->mataKuliah->nama_mata_kuliah ?? '—' }}
                            ({{ $k->dosen->nama ?? '—' }})
                        </option>
                        @endforeach
                    </select>
                    @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Judul --}}
                <div class="col-12">
                    <label class="form-label">Judul Tugas <span style="color:#dc3545">*</span></label>
                    <input type="text" name="judul_tugas" class="form-control @error('judul_tugas') is-invalid @enderror"
                           value="{{ old('judul_tugas') }}" placeholder="Contoh: Tugas 1 — Pemrograman Web" required>
                    @error('judul_tugas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                              rows="4" placeholder="Jelaskan detail tugas...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Tanggal Diberikan --}}
                <div class="col-md-6">
                    <label class="form-label">Tanggal Diberikan <span style="color:#dc3545">*</span></label>
                    <input type="date" name="tgl_diberikan" class="form-control @error('tgl_diberikan') is-invalid @enderror"
                           value="{{ old('tgl_diberikan', now()->toDateString()) }}" required>
                    @error('tgl_diberikan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Deadline --}}
                <div class="col-md-6">
                    <label class="form-label">Deadline <span style="color:#dc3545">*</span></label>
                    <input type="datetime-local" name="tgl_deadline" class="form-control @error('tgl_deadline') is-invalid @enderror"
                           value="{{ old('tgl_deadline') }}" required>
                    @error('tgl_deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Bobot Nilai --}}
                <div class="col-md-4">
                    <label class="form-label">Bobot Nilai (%) <span style="color:#dc3545">*</span></label>
                    <input type="number" name="bobot_nilai" class="form-control @error('bobot_nilai') is-invalid @enderror"
                           value="{{ old('bobot_nilai', 0) }}" min="0" max="100" required>
                    <div class="form-text">Masukkan nilai antara 0 – 100</div>
                    @error('bobot_nilai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

            </div>

            <hr style="margin:28px 0;border-color:#f0f0f0">

            <div class="d-flex gap-3">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-lg"></i> Simpan Tugas
                </button>
                <a href="{{ route('tugas.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection