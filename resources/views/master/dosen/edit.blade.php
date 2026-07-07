@extends('layouts.siakad')

@section('title', 'Edit Dosen')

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
        background: #dbeafe;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 14px;
    }
    .icon-wrap i { font-size: 22px; color: #1e40af; }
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
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .btn-batal {
        border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px;
        padding: 10px 20px; font-size: 14px;
    }
    .btn-batal:hover { background: #f8fafc; }
    .btn-update {
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 10px 24px; font-size: 14px; font-weight: 500;
    }
    .btn-update:hover { background: #1e40af; color: #fff; }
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
        <a href="{{ route('dosen.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar
        </a>
        <div class="icon-wrap">
            <i class="bi bi-pencil-square"></i>
        </div>
        <h5 class="fw-semibold mb-1">Edit Dosen</h5>
        <p class="text-muted mb-0" style="font-size:13px">Perbarui data dosen di bawah ini</p>
    </div>

    <div class="form-card-body">

        @if($errors->any())
        <div class="alert alert-danger mb-4">
            ⚠️ Terdapat {{ $errors->count() }} kesalahan. Periksa kembali form di bawah.
        </div>
        @endif

        <form action="{{ route('dosen.update', $dosen) }}" method="POST">
            @csrf @method('PUT')

            {{-- Data Dosen --}}
            <p class="section-title">Data Dosen</p>
            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $dosen->nama) }}"
                           placeholder="Nama lengkap dosen" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">NIDN <span class="text-danger">*</span></label>
                    <input type="text" name="nidn"
                           class="form-control @error('nidn') is-invalid @enderror"
                           value="{{ old('nidn', $dosen->nidn) }}"
                           maxlength="20" placeholder="Nomor Induk Dosen Nasional" required>
                    @error('nidn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Program Studi <span class="text-danger">*</span></label>
                    <select name="program_studi_id"
                            class="form-select @error('program_studi_id') is-invalid @enderror" required>
                        <option value="">— Pilih Program Studi —</option>
                        @foreach($programStudi as $ps)
                            <option value="{{ $ps->id }}"
                                {{ old('program_studi_id', $dosen->program_studi_id) == $ps->id ? 'selected' : '' }}>
                                {{ $ps->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                    @error('program_studi_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jabatan Akademik</label>
                    <select name="jabatan"
                            class="form-select @error('jabatan') is-invalid @enderror">
                        <option value="">— Pilih —</option>
                        @foreach(['Asisten Ahli','Lektor','Lektor Kepala','Profesor','Dosen Luar Biasa','Dosen Tidak Tetap','Dosen Tetap'] as $j)
                            <option value="{{ $j }}"
                                {{ old('jabatan', $dosen->jabatan) === $j ? 'selected' : '' }}>
                                {{ $j }}
                            </option>
                        @endforeach
                    </select>
                    @error('jabatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Active"   {{ old('status', $dosen->status) === 'Active'   ? 'selected' : '' }}>Aktif</option>
                        <option value="Inactive" {{ old('status', $dosen->status) === 'Inactive' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-3">

            {{-- Akun Login --}}
            <p class="section-title">Update Akun Login (opsional)</p>
            <div class="row g-3 mb-4">

                <div class="col-12">
                    <label class="form-label">Email Baru</label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $dosen->user->email ?? '') }}"
                           placeholder="Kosongkan jika tidak diubah">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Kosongkan jika tidak diubah">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-3">

            <div class="d-flex gap-2">
                <a href="{{ route('dosen.index') }}" class="btn btn-batal w-100">Batal</a>
                <button type="submit" class="btn btn-update w-100">
                    <i class="bi bi-floppy me-1"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection