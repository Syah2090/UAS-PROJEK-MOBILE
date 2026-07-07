@extends('layouts.siakad')

@section('title', 'Tambah Dosen')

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
        max-width: 760px;
        overflow: hidden;
        margin: 0 auto;
    }
    .form-card-header {
        padding: 28px 32px 24px;
        border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 12px;
    }
    .form-card-header-left { display: flex; align-items: center; gap: 14px; }
    .icon-wrap {
        width: 44px; height: 44px;
        background: #dbeafe;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .icon-wrap i { font-size: 22px; color: #1d4ed8; }
    .form-card-body { padding: 28px 32px; }
    .section-title {
        font-size: 11px; font-weight: 600;
        text-transform: uppercase; letter-spacing: 0.06em;
        color: #6c757d; margin-bottom: 16px;
        padding-bottom: 8px; border-bottom: 1px solid #f0f0f0;
    }
    .form-label { font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
    .form-label .req { color: #dc3545; }
    .form-control, .form-select {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 14px; height: 42px;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.1);
    }
    .is-invalid { border-color: #dc3545 !important; }
    .error-msg { font-size: 12px; color: #dc3545; margin-top: 4px; }
    .btn-batal {
        border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px;
        padding: 10px 20px; font-size: 14px;
        text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-batal:hover { background: #f8fafc; color: #212529; }
    .btn-simpan {
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 10px 24px; font-size: 14px; font-weight: 500;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-simpan:hover { background: #1e40af; color: #fff; }
    .back-link {
        font-size: 12px; color: #6c757d; text-decoration: none;
        display: inline-flex; align-items: center; gap: 4px;
    }
    .back-link:hover { color: #212529; }

    /* Mode selector */
    .mode-selector { display: flex; gap: 10px; flex-wrap: wrap; }
    .mode-label {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 16px;
        border: 2px solid #dee2e6; border-radius: 8px;
        font-size: 13px; font-weight: 500; cursor: pointer;
        transition: all .15s;
    }
    .mode-label:has(input:checked) {
        border-color: #1d4ed8;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .alert-error {
        display: flex; align-items: center; gap: 10px;
        background: #fef2f2; border: 1px solid #fecaca;
        border-radius: 10px; padding: 12px 16px;
        margin-bottom: 20px; font-size: 13px; color: #991b1b;
    }
</style>
@endpush

@section('content')

@if($errors->any())
<div class="alert-error">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <span>Terdapat {{ $errors->count() }} kesalahan. Periksa kembali form di bawah.</span>
</div>
@endif

<div class="form-card">
    <div class="form-card-header">
        <div class="form-card-header-left">
            <div class="icon-wrap">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div>
                <h5 class="fw-semibold mb-0">Tambah Dosen Baru</h5>
                <p class="text-muted mb-0" style="font-size:13px">Isi data dosen dan akun login yang akan digunakan</p>
            </div>
        </div>
        <a href="{{ route('dosen.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-card-body">
        <form method="POST" action="{{ route('dosen.store') }}">
            @csrf

            {{-- Mode Akun --}}
            <p class="section-title"><i class="bi bi-shield-lock me-1"></i> Mode Akun Login</p>
            <div class="mode-selector mb-4">
                <label class="mode-label">
                    <input type="radio" name="mode" value="new"
                           {{ old('mode','new') === 'new' ? 'checked' : '' }}
                           onchange="switchMode(this.value)">
                    <i class="bi bi-plus-circle"></i> Buat Akun Baru
                </label>
                <label class="mode-label">
                    <input type="radio" name="mode" value="existing"
                           {{ old('mode') === 'existing' ? 'checked' : '' }}
                           onchange="switchMode(this.value)">
                    <i class="bi bi-link-45deg"></i> Gunakan Akun yang Ada
                </label>
            </div>

            {{-- Pilih user existing --}}
            <div id="existingUserField"
                 style="display:{{ old('mode', 'new') === 'existing' ? 'block' : 'none' }};">
                <div class="mb-4">
                    <label class="form-label">Pilih Akun Pengguna (Role: Dosen) <span class="req">*</span></label>
                    <select name="user_id" class="form-select {{ $errors->has('user_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Pengguna --</option>
                        @foreach($availableUsers as $u)
                            <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->nama }} — {{ $u->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Buat user baru --}}
            <div id="newUserField"
                 style="display:{{ old('mode', 'new') === 'new' ? 'block' : 'none' }};">
                <p class="section-title"><i class="bi bi-key me-1"></i> Akun Login</p>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Email <span class="req">*</span></label>
                        <input type="email" name="email"
                               class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               value="{{ old('email') }}" placeholder="email@kampus.ac.id">
                        @error('email')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password <span class="req">*</span></label>
                        <input type="password" name="password"
                               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="Min 8 karakter">
                        @error('password')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Data Dosen --}}
            <p class="section-title"><i class="bi bi-person-badge me-1"></i> Data Dosen</p>
            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                    <input type="text" name="nama"
                           class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                           value="{{ old('nama') }}" placeholder="Nama lengkap dosen">
                    @error('nama')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">NIDN <span class="req">*</span></label>
                    <input type="text" name="nidn"
                           class="form-control {{ $errors->has('nidn') ? 'is-invalid' : '' }}"
                           value="{{ old('nidn') }}" placeholder="Nomor Induk Dosen Nasional" maxlength="20">
                    @error('nidn')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Program Studi <span class="req">*</span></label>
                    <select name="program_studi_id"
                            class="form-select {{ $errors->has('program_studi_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach($programStudi as $ps)
                            <option value="{{ $ps->id }}"
                                {{ old('program_studi_id') == $ps->id ? 'selected' : '' }}>
                                {{ $ps->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                    @error('program_studi_id')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jabatan Akademik</label>
                    <select name="jabatan" class="form-select">
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach(['Asisten Ahli','Lektor','Lektor Kepala','Profesor','Dosen Luar Biasa','Dosen Tidak Tetap','Dosen Tetap'] as $j)
                            <option value="{{ $j }}" {{ old('jabatan') === $j ? 'selected' : '' }}>
                                {{ $j }}
                            </option>
                        @endforeach
                    </select>
                    @error('jabatan')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="req">*</span></label>
                    <select name="status" class="form-select">
                        <option value="Active"   {{ old('status','Active') === 'Active'   ? 'selected' : '' }}>Aktif</option>
                        <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                    @error('status')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

            </div>

            <hr class="my-3">

            <div class="d-flex gap-2">
                <a href="{{ route('dosen.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-simpan">
                    <i class="bi bi-floppy"></i> Simpan Dosen
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function switchMode(val) {
    document.getElementById('newUserField').style.display      = val === 'new'      ? 'block' : 'none';
    document.getElementById('existingUserField').style.display = val === 'existing' ? 'block' : 'none';
}
</script>
@endpush