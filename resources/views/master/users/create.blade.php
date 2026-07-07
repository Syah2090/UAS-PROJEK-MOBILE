@extends('layouts.siakad')

@section('title', 'Tambah Pengguna')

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
    .profile-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 28px;
        text-align: center;
    }
    .profile-avatar {
        width: 72px; height: 72px;
        border-radius: 50%;
        background: #dbeafe;
        color: #1e40af;
        font-size: 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }
    .profile-name {
        font-size: 18px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 4px;
    }
    .profile-email {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 12px;
    }
    .badge-pill {
        font-size: 12px;
        font-weight: 500;
        padding: 4px 14px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-green  { background: #dcfce7; color: #166534; }
    .badge-red    { background: #fee2e2; color: #991b1b; }
    .badge-blue   { background: #dbeafe; color: #1e40af; }
    .badge-yellow { background: #fef9c3; color: #854d0e; }
    .badge-gray   { background: #f1f5f9; color: #64748b; }
    .info-divider {
        border: none;
        border-top: 1px solid #f0f0f0;
        margin: 20px 0;
    }
    .info-item { margin-bottom: 14px; }
    .info-item:last-child { margin-bottom: 0; }
    .info-item-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #9ca3af;
        margin-bottom: 4px;
    }
    .info-item-value {
        font-size: 13px;
        font-weight: 600;
        color: #212529;
    }
    .detail-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
    }
    .detail-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .detail-card-title {
        font-weight: 600;
        font-size: 14px;
        color: #212529;
    }
    .detail-card-body { padding: 20px; }
    .btn-back {
        border: 1px solid #dee2e6;
        background: #fff;
        color: #6c757d;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-back:hover { background: #f8fafc; color: #212529; }
    .btn-save {
        background: #1d4ed8;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background .15s;
    }
    .btn-save:hover { background: #1e40af; color: #fff; }

    /* Form Styles */
    .form-label-custom {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #9ca3af;
        margin-bottom: 6px;
        display: block;
    }
    .form-control-custom {
        width: 100%;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13px;
        font-weight: 500;
        color: #212529;
        background: #fff;
        outline: none;
        transition: border-color .15s, box-shadow .15s;
        appearance: none;
        -webkit-appearance: none;
    }
    .form-control-custom:focus {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29,78,216,.08);
    }
    .form-control-custom.is-invalid {
        border-color: #ef4444;
    }
    .form-control-custom.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(239,68,68,.08);
    }
    .invalid-feedback-custom {
        font-size: 12px;
        color: #ef4444;
        margin-top: 4px;
    }
    .password-hint {
        font-size: 11px;
        color: #9ca3af;
        margin-top: 4px;
    }
    .section-divider {
        border: none;
        border-top: 1px solid #f0f0f0;
        margin: 4px 0 16px;
    }
    .preview-placeholder {
        color: #9ca3af;
        font-weight: 400;
        font-style: italic;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-semibold mb-0">Tambah Pengguna</h5>
        <p class="text-muted mb-0" style="font-size:13px">
            Buat akun pengguna baru
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="row g-4 align-items-start">

        {{-- Profil Preview Sidebar --}}
        <div class="col-12 col-md-4">
            <div class="profile-card">

                <div class="profile-avatar" id="avatar-preview">
                    <i class="bi bi-person" style="font-size:28px; font-weight:400;"></i>
                </div>

                <div class="profile-name" id="name-preview">
                    <span class="preview-placeholder">Nama Pengguna</span>
                </div>
                <div class="profile-email" id="email-preview">
                    <span class="preview-placeholder">email@contoh.com</span>
                </div>

                <span class="badge-pill badge-gray mb-2" id="role-preview">
                    <span class="preview-placeholder">Role</span>
                </span>
                <br>

                <span class="badge-pill badge-green">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i> Aktif
                </span>

                <hr class="info-divider">

                <div class="info-item">
                    <div class="info-item-label">Terdaftar</div>
                    <div class="info-item-value">
                        {{ now()->format('d M Y') }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-item-label">Terakhir Diperbarui</div>
                    <div class="info-item-value">
                        {{ now()->format('d M Y') }}
                    </div>
                </div>

            </div>
        </div>

        {{-- Form Create --}}
        <div class="col-12 col-md-8">
            <div class="detail-card">

                <div class="detail-card-header">
                    <div class="detail-card-title">
                        <i class="bi bi-person-plus me-1"></i> Informasi Akun Baru
                    </div>
                </div>

                <div class="detail-card-body">
                    <div class="row g-3">

                        {{-- Nama --}}
                        <div class="col-md-6">
                            <label for="name" class="form-label-custom">Nama Lengkap</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control-custom {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label-custom">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control-custom {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Role --}}
                        <div class="col-md-6">
                            <label for="role" class="form-label-custom">Role</label>
                            <select
                                id="role"
                                name="role"
                                class="form-control-custom {{ $errors->has('role') ? 'is-invalid' : '' }}"
                                required
                            >
                                <option value="">-- Pilih Role --</option>
                                <option value="Admin"     {{ old('role') === 'Admin'     ? 'selected' : '' }}>Admin</option>
                                <option value="Dosen"     {{ old('role') === 'Dosen'     ? 'selected' : '' }}>Dosen</option>
                                <option value="Mahasiswa" {{ old('role') === 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label for="status" class="form-label-custom">Status</label>
                            <select
                                id="status"
                                name="status"
                                class="form-control-custom {{ $errors->has('status') ? 'is-invalid' : '' }}"
                                required
                            >
                                <option value="Active"   {{ old('status', 'Active') === 'Active'   ? 'selected' : '' }}>Aktif</option>
                                <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="col-12">
                            <hr class="section-divider">
                            <div class="detail-card-title mb-3">
                                <i class="bi bi-lock me-1"></i> Password
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label-custom">Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control-custom {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                placeholder="Masukkan password"
                                autocomplete="new-password"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                            <div class="password-hint">
                                <i class="bi bi-info-circle"></i>
                                Minimal 8 karakter.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label-custom">Konfirmasi Password</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control-custom"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        {{-- Tombol --}}
                        <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                            <a href="{{ route('users.index') }}" class="btn-back">
                                <i class="bi bi-x"></i> Batal
                            </a>
                            <button type="submit" class="btn-save">
                                <i class="bi bi-plus-lg"></i> Buat Pengguna
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</form>

@endsection

@push('scripts')
<script>
    const nameInput   = document.getElementById('name');
    const emailInput  = document.getElementById('email');
    const roleSelect  = document.getElementById('role');

    const namePreview   = document.getElementById('name-preview');
    const emailPreview  = document.getElementById('email-preview');
    const avatarPreview = document.getElementById('avatar-preview');
    const rolePreview   = document.getElementById('role-preview');

    const roleBadgeMap = {
        'Admin':     'badge-blue',
        'Dosen':     'badge-yellow',
        'Mahasiswa': 'badge-gray',
        '':          'badge-gray',
    };

    nameInput.addEventListener('input', function () {
        const val = this.value.trim();
        if (val) {
            namePreview.innerHTML   = val;
            avatarPreview.innerHTML = val.substring(0, 2).toUpperCase();
        } else {
            namePreview.innerHTML   = '<span class="preview-placeholder">Nama Pengguna</span>';
            avatarPreview.innerHTML = '<i class="bi bi-person" style="font-size:28px; font-weight:400;"></i>';
        }
    });

    emailInput.addEventListener('input', function () {
        const val = this.value.trim();
        emailPreview.innerHTML = val
            ? val
            : '<span class="preview-placeholder">email@contoh.com</span>';
    });

    roleSelect.addEventListener('change', function () {
        const role = this.value;
        rolePreview.className = 'badge-pill mb-2 ' + (roleBadgeMap[role] ?? 'badge-gray');
        rolePreview.innerHTML = role
            ? role
            : '<span class="preview-placeholder">Role</span>';
    });
</script>
@endpush