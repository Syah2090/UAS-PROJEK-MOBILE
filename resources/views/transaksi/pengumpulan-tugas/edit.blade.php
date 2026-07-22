@extends('layouts.siakad')

@section('title', 'Edit Pengumpulan Tugas')

@push('styles')
<style>
    .form-card-icon { width:34px;height:34px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center; }
    .form-card-icon i { color:#1d4ed8;font-size:15px; }
    .form-text { font-size:11px;color:#9ca3af;margin-top:4px; }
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
                        File tersimpan: <a href="{{ route('pengumpulan-tugas.download', $pengumpulan_tugas->id) }}" target="_blank">Download file saat ini</a>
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
