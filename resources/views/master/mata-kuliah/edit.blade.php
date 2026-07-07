@extends('layouts.siakad')

@section('title', 'Edit Mata Kuliah')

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
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .form-card-header-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .icon-wrap {
        width: 44px;
        height: 44px;
        background: #dbeafe;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .icon-wrap i { font-size: 22px; color: #1d4ed8; }
    .form-card-body { padding: 28px 32px; }
    .section-title {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #6c757d;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid #f0f0f0;
    }
    .form-label { font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
    .form-label .req { color: #dc3545; }
    .form-control, .form-select {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 14px;
        height: 42px;
        transition: border-color .15s, box-shadow .15s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29,78,216,.1);
    }
    textarea.form-control { height: auto; }
    .is-invalid { border-color: #dc3545 !important; }
    .error-msg { font-size: 12px; color: #dc3545; margin-top: 4px; }
    .btn-batal {
        border: 1px solid #dee2e6;
        background: #fff;
        color: #6c757d;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-batal:hover { background: #f8fafc; color: #212529; }
    .btn-simpan {
        background: #1d4ed8;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 24px;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-simpan:hover { background: #1e40af; color: #fff; }
    .back-link {
        font-size: 12px;
        color: #6c757d;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .back-link:hover { color: #212529; }
    .alert-error {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 20px;
        font-size: 13px;
        color: #991b1b;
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
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h5 class="fw-semibold mb-0">Edit Mata Kuliah</h5>
                <p class="text-muted mb-0" style="font-size:13px">
                    {{ $mataKuliah->nama_mk }} — Kode: {{ $mataKuliah->kode_mk }}
                </p>
            </div>
        </div>
        <a href="{{ route('mata-kuliah.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-card-body">

        <form method="POST" action="{{ route('mata-kuliah.update', $mataKuliah->id) }}">
            @csrf
            @method('PUT')

            <p class="section-title">
                <i class="bi bi-book me-1"></i> Data Mata Kuliah
            </p>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">Kode MK <span class="req">*</span></label>
                    <input type="text"
                           name="kode_mk"
                           value="{{ old('kode_mk', $mataKuliah->kode_mk) }}"
                           class="form-control {{ $errors->has('kode_mk') ? 'is-invalid' : '' }}"
                           placeholder="Contoh: TI101" maxlength="20">
                    @error('kode_mk')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Mata Kuliah <span class="req">*</span></label>
                    <input type="text"
                           name="nama_mk"
                           value="{{ old('nama_mk', $mataKuliah->nama_mk) }}"
                           class="form-control {{ $errors->has('nama_mk') ? 'is-invalid' : '' }}"
                           placeholder="Nama mata kuliah">
                    @error('nama_mk')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Program Studi <span class="req">*</span></label>
                    <select name="program_studi_id"
                            class="form-select {{ $errors->has('program_studi_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach($programStudi as $ps)
                            <option value="{{ $ps->id }}"
                                {{ old('program_studi_id', $mataKuliah->program_studi_id) == $ps->id ? 'selected' : '' }}>
                                {{ $ps->nama_prodi }} ({{ $ps->jenjang }})
                            </option>
                        @endforeach
                    </select>
                    @error('program_studi_id')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                 <div class="col-12">
                    <label class="form-label">Dosen Pengampu</label>
                    <select name="dosen_id"
                            class="form-select {{ $errors->has('dosen_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosen as $d)
                            <option value="{{ $d->id }}"
                                {{ old('dosen_id', $mataKuliah->dosen_id) == $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">SKS <span class="req">*</span></label>
                    <select name="sks"
                            class="form-select {{ $errors->has('sks') ? 'is-invalid' : '' }}">
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}"
                                {{ old('sks', $mataKuliah->sks) == $i ? 'selected' : '' }}>
                                {{ $i }} SKS
                            </option>
                        @endfor
                    </select>
                    @error('sks')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Semester <span class="req">*</span></label>
                    <select name="semester"
                            class="form-select {{ $errors->has('semester') ? 'is-invalid' : '' }}">
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}"
                                {{ old('semester', $mataKuliah->semester) == $i ? 'selected' : '' }}>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('semester')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tipe <span class="req">*</span></label>
                    <select name="tipe"
                            class="form-select {{ $errors->has('tipe') ? 'is-invalid' : '' }}">
                        <option value="Wajib"   {{ old('tipe', $mataKuliah->tipe) === 'Wajib'   ? 'selected' : '' }}>Wajib</option>
                        <option value="Pilihan" {{ old('tipe', $mataKuliah->tipe) === 'Pilihan' ? 'selected' : '' }}>Pilihan</option>
                    </select>
                    @error('tipe')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="req">*</span></label>
                    <select name="status"
                            class="form-select {{ $errors->has('status') ? 'is-invalid' : '' }}">
                        <option value="Active"   {{ old('status', $mataKuliah->status) === 'Active'   ? 'selected' : '' }}>Aktif</option>
                        <option value="Inactive" {{ old('status', $mataKuliah->status) === 'Inactive' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                    @error('status')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi"
                              rows="3"
                              class="form-control {{ $errors->has('deskripsi') ? 'is-invalid' : '' }}"
                              placeholder="Deskripsi singkat mata kuliah (opsional)">{{ old('deskripsi', $mataKuliah->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-3">

            <div class="d-flex gap-2">
                <a href="{{ route('mata-kuliah.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-simpan">
                    <i class="bi bi-floppy"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection