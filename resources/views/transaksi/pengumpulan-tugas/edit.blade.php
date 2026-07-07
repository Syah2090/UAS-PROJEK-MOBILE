@extends('layouts.siakad')

@section('title', 'Edit Pengumpulan Tugas')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ strtolower(auth()->user()->role) === 'mahasiswa' ? route('pengumpulan-tugas.mahasiswa') : route('pengumpulan-tugas.index') }}" class="nav-link-item {{ request()->routeIs('pengumpulan-tugas.*') ? 'active' : '' }}">
        <i class="bi bi-upload"></i> Pengumpulan
    </a>
@endsection

@push('styles')
<style>
    .form-card { background:#fff;border:1px solid #e9ecef;border-radius:16px;overflow:hidden; }
    .form-card-header { padding:16px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:10px; }
    .form-card-icon { width:34px;height:34px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center; }
    .form-card-icon i { color:#1d4ed8;font-size:15px; }
    .form-card-title { font-size:14px;font-weight:600;color:#212529; }
    .form-card-body { padding:24px; }
    .form-label { font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;text-transform:uppercase;letter-spacing:.04em; }
    .form-control, .form-select { border-radius:10px;border:1px solid #dee2e6;font-size:13px;padding:10px 14px;transition:border-color .15s,box-shadow .15s; }
    .form-control:focus, .form-select:focus { border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.1); }
    .form-text { font-size:11px;color:#9ca3af;margin-top:4px; }
    .btn-submit { background:#1d4ed8;color:#fff;border:none;border-radius:10px;padding:11px 28px;font-size:14px;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:background .15s; }
    .btn-submit:hover { background:#1e40af; }
    .btn-cancel { background:#fff;color:#6c757d;border:1px solid #dee2e6;border-radius:10px;padding:11px 24px;font-size:14px;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:all .15s; }
    .btn-cancel:hover { background:#f8fafc;color:#495057; }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-pencil-square" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <div style="font-size:12px;color:#9ca3af;margin-bottom:2px">
                <a href="{{ strtolower(auth()->user()->role) === 'mahasiswa' ? route('pengumpulan-tugas.mahasiswa') : route('pengumpulan-tugas.index') }}" style="color:#9ca3af;text-decoration:none">Pengumpulan</a>
                <i class="bi bi-chevron-right" style="font-size:10px;margin:0 4px"></i> Edit
            </div>
            <h5 class="fw-semibold mb-0">Edit Pengumpulan Tugas</h5>
        </div>
    </div>
    <a href="{{ strtolower(auth()->user()->role) === 'mahasiswa' ? route('pengumpulan-tugas.mahasiswa') : route('pengumpulan-tugas.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-icon"><i class="bi bi-upload"></i></div>
        <div class="form-card-title">Form Edit Pengumpulan</div>
    </div>
    <div class="form-card-body">
        <form action="{{ route('pengumpulan-tugas.update', $pengumpulan_tugas->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Tugas <span style="color:#dc3545">*</span></label>
                    <select name="tugas_id" class="form-select @error('tugas_id') is-invalid @enderror" required>
                        <option value="">— Pilih Tugas —</option>
                        @foreach($tugasList as $t)
                        <option value="{{ $t->id }}" {{ old('tugas_id', $pengumpulan_tugas->tugas_id) == $t->id ? 'selected' : '' }}>
                            {{ $t->judul_tugas }} ({{ $t->kelas->kode_kelas ?? '—' }})
                        </option>
                        @endforeach
                    </select>
                    @error('tugas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Mahasiswa <span style="color:#dc3545">*</span></label>
                        <select name="mahasiswa_nim" class="form-select @error('mahasiswa_nim') is-invalid @enderror" required>
                            <option value="">— Pilih Mahasiswa —</option>
                            @foreach($mahasiswas as $m)
                            <option value="{{ $m->nim }}" {{ old('mahasiswa_nim', $pengumpulan_tugas->mahasiswa_nim) == $m->nim ? 'selected' : '' }}>
                                {{ $m->nama }} — {{ $m->nim }}
                            </option>
                            @endforeach
                        </select>
                        @error('mahasiswa_nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="col-md-6">
                    <label class="form-label">Tanggal Kumpul <span style="color:#dc3545">*</span></label>
                    <input type="datetime-local" name="tgl_kumpul" class="form-control @error('tgl_kumpul') is-invalid @enderror"
                           value="{{ old('tgl_kumpul', optional($pengumpulan_tugas->tgl_kumpul)->format('Y-m-d\TH:i')) }}" required>
                    <div class="form-text">Status terlambat atau tepat waktu akan dihitung otomatis.</div>
                    @error('tgl_kumpul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nilai</label>
                    <input type="number" name="nilai" class="form-control @error('nilai') is-invalid @enderror"
                           value="{{ old('nilai', $pengumpulan_tugas->nilai) }}" min="0" max="100" step="0.01" placeholder="Isi jika sudah dinilai">
                    @error('nilai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">File Tugas</label>
                    <input type="file" name="file_tugas" class="form-control @error('file_tugas') is-invalid @enderror">
                    @if($pengumpulan_tugas->file_tugas)
                    <div class="form-text">
                        File tersimpan: <a href="{{ Storage::url($pengumpulan_tugas->file_tugas) }}" target="_blank">Download file saat ini</a>
                    </div>
                    @endif
                    @error('file_tugas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

            </div>

            <hr style="margin:28px 0;border-color:#f0f0f0">

            <div class="d-flex gap-3">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <a href="{{ route('pengumpulan-tugas.show', $pengumpulan_tugas->id) }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection