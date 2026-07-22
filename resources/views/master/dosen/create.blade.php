@extends('layouts.siakad')

@section('title', 'Tambah Dosen')

@push('styles')
<style>
    .form-card-header {
        justify-content: space-between; flex-wrap: wrap;
    }
    .form-card-header-left { display: flex; align-items: center; gap: 14px; }
    .section-title { padding-bottom: 8px; border-bottom: 1px solid #f0f0f0; }
    .mode-selector { display: flex; gap: 10px; flex-wrap: wrap; }
    .mode-label {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 16px;
        border: 2px solid #dee2e6; border-radius: 8px;
        font-size: 13px; font-weight: 500; cursor: pointer;
        transition: all .15s;
    }
    .mode-label:has(input:checked) {
        border-color: #1d4ed8; background: #eff6ff; color: #1d4ed8;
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
