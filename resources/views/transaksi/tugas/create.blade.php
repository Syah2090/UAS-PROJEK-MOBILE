@extends('layouts.siakad')

@section('title', 'Tambah Tugas')

@push('styles')
<style>
    .form-card-icon {
        width: 34px; height: 34px; border-radius: 10px;
        background: #dbeafe; display: flex; align-items: center; justify-content: center;
    }
    .form-card-icon i { color: #1d4ed8; font-size: 15px; }
    .form-text { font-size: 11px; color: #9ca3af; margin-top: 4px; }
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
