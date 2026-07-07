@extends('layouts.siakad')

@section('title', 'Edit Mahasiswa')

@section('header-nav')
    <a href="{{ route('dashboard') }}"
       class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('data-mahasiswa') }}"
       class="nav-link-item {{ request()->routeIs('data-mahasiswa') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Mahasiswa
    </a>

    <a href="{{ route('dosen.index') }}"
       class="nav-link-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i> Dosen
    </a>

    <a href="{{ route('program-studi.index') }}"
       class="nav-link-item {{ request()->routeIs('program-studi.*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard"></i> Program Studi
    </a>

    <a href="{{ route('mata-kuliah.index') }}"
       class="nav-link-item {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Mata Kuliah
    </a>


    <a href="{{ route('ruang.index') }}"
   class="nav-link-item {{ request()->routeIs('ruang.*') ? 'active' : '' }}">
    <i class="bi bi-door-open"></i> Ruang
    </a>

    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
@endsection


@push('styles')
<style>
    .form-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        width: 100%;
        max-width: 600px;
        overflow: hidden;
        margin: 0 auto;
    }
    .form-card-header {
        padding: 28px 32px 24px;
        border-bottom: 1px solid #f0f0f0;
    }
    .icon-wrap {
        width: 44px; height: 44px;
        background: #fef3c7;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 14px;
    }
    .icon-wrap i { font-size: 22px; color: #92400e; }
    .form-card-body { padding: 28px 32px; }
    .section-title {
        font-size: 11px; font-weight: 500;
        text-transform: uppercase; letter-spacing: 0.06em;
        color: #6c757d; margin-bottom: 16px;
    }
    .form-label { font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
    .form-control, .form-select {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 14px; height: 42px;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1);
    }
    .btn-batal {
        border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px;
        padding: 10px 20px; font-size: 14px;
    }
    .btn-batal:hover { background: #f8fafc; }
    .btn-update {
        background: #d97706; color: #fff;
        border: none; border-radius: 8px;
        padding: 10px 24px; font-size: 14px; font-weight: 500;
    }
    .btn-update:hover { background: #b45309; color: #fff; }
    .back-link {
        font-size: 12px; color: #6c757d; text-decoration: none;
        display: inline-flex; align-items: center; gap: 4px;
        margin-bottom: 16px;
    }
    .back-link:hover { color: #212529; }
</style>
@endpush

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