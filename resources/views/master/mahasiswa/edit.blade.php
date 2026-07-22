@extends('layouts.siakad')

@section('title', 'Edit Mahasiswa')

@section('content')

<div class="form-card">
    <div class="form-card-header">
        <a href="{{ route('data-mahasiswa') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar
        </a>
        <div class="icon-wrap">
            <i class="bi bi-pencil-square"></i>
        </div>
        <h5 class="fw-semibold mb-1">Edit Mahasiswa</h5>
        <p class="text-muted mb-0" style="font-size:13px">Perbarui data mahasiswa di bawah ini</p>
    </div>

    <div class="form-card-body">
        <form action="{{ route('update-mahasiswa', $mahasiswa->nim) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Data Mahasiswa --}}
            <p class="section-title">Data Mahasiswa</p>
            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">NIM <span class="text-danger">*</span></label>
                    <input type="text" name="nim"
                           class="form-control @error('nim') is-invalid @enderror"
                           value="{{ old('nim', $mahasiswa->nim) }}"
                           placeholder="Nomor Induk Mahasiswa" required>
                    @error('nim')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $mahasiswa->nama) }}"
                           placeholder="Nama sesuai KTP" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-3">

            {{-- Data Akademik --}}
            <p class="section-title">Data Akademik</p>
            <div class="row g-3 mb-4">

                <div class="col-12">
                    <label class="form-label">Program Studi <span class="text-danger">*</span></label>
                    <select name="program_studi_id"
                            class="form-select @error('program_studi_id') is-invalid @enderror" required>
                        <option value="">— Pilih Program Studi —</option>
                        @foreach($programStudi as $prodi)
                            <option value="{{ $prodi->id }}"
                                {{ old('program_studi_id', $mahasiswa->program_studi_id) == $prodi->id ? 'selected' : '' }}>
                                {{ $prodi->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                    @error('program_studi_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Angkatan <span class="text-danger">*</span></label>
                    <select name="angkatan"
                            class="form-select @error('angkatan') is-invalid @enderror" required>
                        <option value="">— Pilih Angkatan —</option>
                        @for($y = now()->year; $y >= now()->year - 10; $y--)
                            <option value="{{ $y }}"
                                {{ old('angkatan', $mahasiswa->angkatan) == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                    @error('angkatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Semester <span class="text-danger">*</span></label>
                    <select name="semester"
                            class="form-select @error('semester') is-invalid @enderror" required>
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}"
                                {{ old('semester', $mahasiswa->semester) == $i ? 'selected' : '' }}>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Aktif" {{ old('status', $mahasiswa->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Cuti"  {{ old('status', $mahasiswa->status) == 'Cuti'  ? 'selected' : '' }}>Cuti</option>
                        <option value="Lulus" {{ old('status', $mahasiswa->status) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-3">

            <div class="d-flex gap-2">
                <a href="{{ route('data-mahasiswa') }}" class="btn btn-batal w-100">Batal</a>
                <button type="submit" class="btn btn-update w-100">
                    <i class="bi bi-floppy me-1"></i> Update Data
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
