@extends('layouts.siakad')

@section('title', 'Tambah KRS')

@php $isMahasiswa = $isMahasiswa ?? false; @endphp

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
    <a href="{{ route('kelas.index') }}"
       class="nav-link-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
        <i class="bi bi-easel2"></i> Kelas
    </a>
    <a href="{{ route('krs.index') }}"
       class="nav-link-item {{ request()->routeIs('krs.*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> KRS
    </a>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .form-card {
        background: #fff; border: 1px solid #e9ecef;
        border-radius: 16px; overflow: hidden; margin-bottom: 16px;
    }
    .form-card-header {
        padding: 16px 20px; border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; gap: 10px;
    }
    .form-card-icon {
        width: 34px; height: 34px; border-radius: 10px;
        background: #dbeafe; display: flex;
        align-items: center; justify-content: center;
    }
    .form-card-icon i { color: #1d4ed8; font-size: 15px; }
    .form-card-title { font-size: 14px; font-weight: 600; color: #212529; }
    .form-card-body { padding: 20px; }

    .form-label-custom {
        font-size: 12px; font-weight: 600; color: #374151;
        text-transform: uppercase; letter-spacing: .04em;
        margin-bottom: 6px; display: block;
    }
    .form-control-custom {
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 8px 12px; font-size: 14px; width: 100%;
        background: #fff; transition: border-color .15s, box-shadow .15s;
    }
    .form-control-custom:focus {
        border-color: #1d4ed8; outline: none;
        box-shadow: 0 0 0 3px rgba(29,78,216,.1);
    }
    .form-control-custom.is-invalid { border-color: #dc3545; }
    .invalid-msg { font-size: 12px; color: #dc3545; margin-top: 4px; }

    .status-toggle { display: flex; gap: 8px; }
    .status-option { flex: 1; }
    .status-option input { display: none; }
    .status-option label {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        padding: 8px; border: 1px solid #dee2e6; border-radius: 8px;
        font-size: 13px; cursor: pointer; transition: all .15s;
        background: #fff; color: #6c757d;
    }
    .status-option input:checked + label {
        border-color: #1d4ed8; background: #dbeafe; color: #1d4ed8; font-weight: 500;
    }

    .btn-save {
        background: #1d4ed8; color: #fff; border: none;
        border-radius: 10px; padding: 10px 28px;
        font-size: 14px; font-weight: 500;
        display: inline-flex; align-items: center; gap: 7px;
        transition: background .15s; cursor: pointer;
    }
    .btn-save:hover { background: #1e40af; }
    .btn-cancel {
        background: #fff; color: #6c757d;
        border: 1px solid #dee2e6; border-radius: 10px;
        padding: 10px 20px; font-size: 14px;
        display: inline-flex; align-items: center; gap: 7px;
        text-decoration: none; transition: background .15s;
    }
    .btn-cancel:hover { background: #f8fafc; color: #495057; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-journal-plus" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Tambah KRS</h5>
            <p class="text-muted mb-0" style="font-size:13px">Daftarkan mahasiswa ke kelas</p>
        </div>
    </div>
    <a href="{{ strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa' ? route('krs.mahasiswa') : route('krs.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form action="{{ route('krs.store') }}" method="POST">
@csrf

<div class="row g-3">
    <div class="col-lg-8">

        {{-- Mahasiswa & Kelas --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-people"></i></div>
                <div>
                    <div class="form-card-title">Data Pendaftaran</div>
                    <div style="font-size:12px;color:#6c757d">Pilih mahasiswa dan kelas yang dituju</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Mahasiswa <span class="text-danger">*</span></label>
                        @if($isMahasiswa)
                            <input type="hidden" name="mahasiswa_nim" value="{{ $mahasiswa->nim }}">
                            <div class="form-control-custom" style="background:#f8fafc;border:1px solid #dee2e6;">
                                {{ $mahasiswa->nama }} ({{ $mahasiswa->nim }})
                            </div>
                        @else
                            <select name="mahasiswa_nim"
                                    class="form-control-custom {{ $errors->has('mahasiswa_nim') ? 'is-invalid' : '' }}">
                                <option value="">— Pilih Mahasiswa —</option>
                                @foreach($mahasiswa as $mhs)
                                    <option value="{{ $mhs->nim }}"
                                        {{ old('mahasiswa_nim') == $mhs->nim ? 'selected' : '' }}>
                                        {{ $mhs->nama }} ({{ $mhs->nim }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                        @error('mahasiswa_nim')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Kelas <span class="text-danger">*</span></label>
                        <select name="kelas_id"
                                class="form-control-custom {{ $errors->has('kelas_id') ? 'is-invalid' : '' }}">
                            <option value="">— Pilih Kelas —</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->kode_kelas }} — {{ $k->mataKuliah->nama_mk ?? '—' }}
                                    ({{ $k->hari }}, {{ \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') }})
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Tanggal Daftar <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_daftar"
                               class="form-control-custom {{ $errors->has('tgl_daftar') ? 'is-invalid' : '' }}"
                               value="{{ old('tgl_daftar', date('Y-m-d')) }}">
                        @error('tgl_daftar')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Status <span class="text-danger">*</span></label>
                        @if($isMahasiswa)
                            <input type="hidden" name="status" value="Inactive">
                            <div class="form-control-custom" style="background:#f8fafc;border:1px solid #dee2e6;">
                                Menunggu validasi dosen
                            </div>
                        @else
                            <div class="status-toggle">
                                <div class="status-option">
                                    <input type="radio" name="status" id="st-active" value="Active"
                                        {{ old('status', 'Active') == 'Active' ? 'checked' : '' }}>
                                    <label for="st-active">● Aktif</label>
                                </div>
                                <div class="status-option">
                                    <input type="radio" name="status" id="st-inactive" value="Inactive"
                                        {{ old('status') == 'Inactive' ? 'checked' : '' }}>
                                    <label for="st-inactive">● Tidak Aktif</label>
                                </div>
                            </div>
                        @endif
                        @error('status')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        <div class="form-card">
            <div class="form-card-body">
                <p style="font-size:12px;color:#6c757d;margin-bottom:14px">
                    <i class="bi bi-info-circle me-1"></i>
                    Pastikan mahasiswa belum terdaftar di kelas yang sama sebelum menyimpan.
                </p>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn-save w-100 justify-content-center">
                        <i class="bi bi-check-lg"></i> Simpan KRS
                    </button>
                    <a href="{{ route('krs.index') }}" class="btn-cancel w-100 justify-content-center">
                        <i class="bi bi-x"></i> Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</form>
@endsection