@extends('layouts.siakad')

@section('title', 'Tambah Kelas')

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

    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
@endsection

@push('styles')
<style>
    /* ── Icon wrap ── */
    .icon-wrap {
        width: 42px; height: 42px;
        background: #dbeafe;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .icon-wrap i { font-size: 20px; color: #1d4ed8; }

    /* ── Breadcrumb ── */
    .breadcrumb-wrap {
        display: flex; align-items: center; gap: 6px;
        font-size: 12px; color: #6c757d; margin-bottom: 4px;
    }
    .breadcrumb-wrap a { color: #6c757d; text-decoration: none; }
    .breadcrumb-wrap a:hover { color: #1d4ed8; }
    .breadcrumb-wrap .sep { font-size: 10px; }

    /* Page header description */
    .page-desc { font-size: 13px; color: #6c757d; margin: 0; }

    /* ── Form card ── */
    .form-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
    }
    .form-card-header {
        padding: 16px 24px;
        border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; gap: 10px;
    }
    .form-card-header-icon {
        width: 32px; height: 32px;
        background: #dbeafe; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .form-card-header-icon i { font-size: 15px; color: #1d4ed8; }
    .form-card-header-title  { font-size: 13px; font-weight: 600; color: #212529; }
    .form-card-header-sub    { font-size: 11px; color: #6c757d; margin-top: 1px; }
    .form-card-body { padding: 20px 24px 24px; }

    /* ── Form controls ── */
    .form-label-custom {
        font-size: 12px; font-weight: 600;
        color: #374151;
        margin-bottom: 6px; display: block;
    }
    .form-label-custom .req { color: #dc3545; margin-left: 2px; }

    .form-control-custom,
    .form-select-custom {
        width: 100%;
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 9px 12px;
        height: 38px;
        font-size: 13px; color: #212529;
        background: #fff;
        transition: border-color .15s, box-shadow .15s;
        appearance: none; -webkit-appearance: none;
        box-sizing: border-box;
    }
    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29,78,216,.1);
        outline: none;
    }
    .form-control-custom.is-invalid,
    .form-select-custom.is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220,53,69,.08);
    }
    .invalid-msg {
        font-size: 11px; color: #dc3545;
        margin-top: 4px; display: flex; align-items: center; gap: 4px;
    }

    /* Select wrapper (arrow) */
    .select-wrap { position: relative; }
    .select-wrap::after {
        content: '\F282';
        font-family: 'bootstrap-icons';
        position: absolute; right: 12px; top: 50%;
        transform: translateY(-50%);
        color: #9ca3af; font-size: 12px;
        pointer-events: none;
    }

    /* Input with icon prefix */
    .input-icon-wrap { position: relative; }
    .input-icon-wrap .input-icon {
        position: absolute; left: 14px; top: 50%;
        transform: translateY(-50%);
        color: #9ca3af; font-size: 14px;
        pointer-events: none;
    }

    /* Time input side-by-side */
    .time-range { display: flex; align-items: center; gap: 8px; }
    .time-range .sep-dash { color: #9ca3af; font-size: 13px; flex-shrink: 0; }
    .time-range > div { flex: 1; }

    /* Time selects styling */
    .time-pair { display:flex; gap:8px; align-items:center; }
    .time-select {
        min-width: 88px; height: 38px;
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 8px 12px; background: #fff; font-size: 13px; color: #212529;
        appearance: none; -webkit-appearance: none;
        box-sizing: border-box;
        line-height: 1.1;
    }
    /* apply left padding only to first select so icon doesn't overlap both */
    .input-icon-wrap > .time-pair select:first-child { padding-left: 44px; }
    .input-icon-wrap .form-control-custom { padding-left: 44px; }
    .time-select:focus { border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29,78,216,.08); outline: none; }
    /* Ensure hidden inputs don't affect layout */
    input[type="hidden"] { display: none; }

    /* Hari toggle buttons */
    .hari-group { display: flex; gap: 6px; flex-wrap: wrap; }
    .hari-btn {
        padding: 6px 14px;
        border: 1px solid #dee2e6; border-radius: 8px;
        background: #fff; color: #6c757d;
        font-size: 12px; font-weight: 500;
        cursor: pointer; transition: all .15s;
        user-select: none;
    }
    .hari-btn:hover { border-color: #93c5fd; background: #eff6ff; color: #1d4ed8; }
    .hari-btn.selected {
        background: #1d4ed8; color: #fff;
        border-color: #1d4ed8;
    }
    /* hidden radio */
    .hari-radio { display: none; }

    /* Status toggle */
    .status-toggle { display: flex; gap: 8px; }
    .status-opt { position: relative; }
    .status-opt input[type="radio"] { display: none; }
    .status-opt label {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 18px;
        border: 1px solid #dee2e6; border-radius: 8px;
        font-size: 12px; font-weight: 500;
        color: #6c757d; cursor: pointer;
        transition: all .15s; user-select: none;
    }
    .status-opt input[type="radio"]:checked + label {
        border-color: #1d4ed8;
        background: #eff6ff;
        color: #1d4ed8;
    }
    .status-opt label .dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: currentColor; flex-shrink: 0;
    }

    /* Kapasitas stepper */
    .stepper-wrap {
        display: flex; align-items: center; gap: 0;
        border: 1px solid #dee2e6; border-radius: 8px;
        overflow: hidden; width: fit-content;
    }
    .stepper-btn {
        width: 38px; height: 38px;
        display: flex; align-items: center; justify-content: center;
        background: #f8fafc; border: none;
        color: #6c757d; font-size: 16px;
        cursor: pointer; transition: background .15s;
        flex-shrink: 0;
    }
    .stepper-btn:hover { background: #dbeafe; color: #1d4ed8; }
    .stepper-input {
        width: 64px; height: 38px;
        border: none; border-left: 1px solid #dee2e6; border-right: 1px solid #dee2e6;
        text-align: center; font-size: 14px; font-weight: 600; color: #212529;
        background: #fff;
    }
    .stepper-input:focus { outline: none; }

    /* Divider */
    .section-divider {
        height: 1px; background: #f0f0f0;
        margin: 4px 0 20px;
    }

    /* Preview card */
    .preview-card {
        background: #f8fafc;
        border: 1px solid #e9ecef; border-radius: 12px;
        padding: 14px 16px;
        font-size: 12px;
    }
    .preview-card .preview-title {
        font-size: 11px; font-weight: 600; text-transform: uppercase;
        letter-spacing: .06em; color: #94a3b8; margin-bottom: 10px;
    }
    .preview-row {
        display: flex; justify-content: space-between;
        align-items: center; padding: 4px 0;
        border-bottom: 1px dashed #e9ecef;
    }
    .preview-row:last-child { border-bottom: none; }
    .preview-row .pk { color: #9ca3af; }
    .preview-row .pv { font-weight: 500; color: #374151; text-align: right; }

    /* Buttons */
    .btn-submit {
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 0 28px; font-size: 14px; font-weight: 500;
        height: 42px; display: inline-flex; align-items: center; gap: 7px;
        transition: background .15s; cursor: pointer;
    }
    .btn-submit:hover { background: #1e40af; }
    .btn-submit:disabled { background: #93c5fd; cursor: not-allowed; }
    .btn-cancel {
        background: #fff; color: #6c757d;
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 0 20px; font-size: 14px;
        height: 42px; display: inline-flex; align-items: center; gap: 7px;
        text-decoration: none; transition: background .15s;
    }
    .btn-cancel:hover { background: #f8fafc; color: #495057; }

    /* Alert error */
    .alert-error {
        background: #fef2f2; border: 1px solid #fecaca;
        border-radius: 10px; padding: 12px 16px;
        font-size: 13px; color: #991b1b;
        display: flex; gap: 10px; align-items: flex-start;
        margin-bottom: 20px;
    }
    .alert-error i { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
    .alert-error ul { margin: 4px 0 0 0; padding-left: 16px; }
    .alert-error ul li { margin-bottom: 2px; }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-easel2-fill"></i>
        </div>
        <div>
            <div class="breadcrumb-wrap">
                <a href="{{ route('kelas.index') }}">Kelas</a>
                <span class="sep"><i class="bi bi-chevron-right"></i></span>
                <span>Tambah Kelas</span>
            </div>
            <h5 class="fw-semibold mb-0">Tambah Kelas Baru</h5>
            <p class="page-desc">Isi data lengkap untuk membuat kelas baru</p>
        </div>
    </div>
    <a href="{{ route('kelas.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

{{-- Validation Errors --}}
@if($errors->any())
<div class="alert-error">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div>
        <strong>Terdapat {{ $errors->count() }} kesalahan:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<form action="{{ route('kelas.store') }}" method="POST" id="formKelas">
@csrf

<div class="row g-3">

    {{-- ═══ KOLOM KIRI ═══ --}}
    <div class="col-lg-8">

        {{-- Identitas Kelas --}}
        <div class="form-card mb-3">
            <div class="form-card-header">
                <div class="form-card-header-icon">
                    <i class="bi bi-tag"></i>
                </div>
                <div>
                    <div class="form-card-header-title">Identitas Kelas</div>
                    <div class="form-card-header-sub">Kode unik dan mata kuliah yang diampu</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row g-3">

                    {{-- Kode Kelas --}}
                    <div class="col-md-4">
                        <label class="form-label-custom">
                            Kode Kelas <span class="req">*</span>
                        </label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-hash input-icon"></i>
                            <input type="text"
                                   name="kode_kelas"
                                   id="kode_kelas"
                                   class="form-control-custom {{ $errors->has('kode_kelas') ? 'is-invalid' : '' }}"
                                   placeholder="Cth: A, B, C1"
                                   maxlength="10"
                                   value="{{ old('kode_kelas') }}"
                                   style="text-transform:uppercase">
                        </div>
                        @error('kode_kelas')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Mata Kuliah --}}
                    <div class="col-md-8">
                        <label class="form-label-custom">
                            Mata Kuliah <span class="req">*</span>
                        </label>
                        <div class="select-wrap">
                            <select name="mata_kuliah_id"
                                    id="mata_kuliah_id"
                                    class="form-select-custom {{ $errors->has('mata_kuliah_id') ? 'is-invalid' : '' }}">
                                <option value="">— Pilih Mata Kuliah —</option>
                                @foreach($mataKuliah as $mk)
                                    <option value="{{ $mk->id }}"
                                            data-sks="{{ $mk->sks }}"
                                            data-kode="{{ $mk->kode_mk }}"
                                            data-nama="{{ $mk->nama_mk }}"
                                            {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                                        {{ $mk->nama_mk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('mata_kuliah_id')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Jadwal --}}
        <div class="form-card mb-3">
            <div class="form-card-header">
                <div class="form-card-header-icon">
                    <i class="bi bi-calendar-week"></i>
                </div>
                <div>
                    <div class="form-card-header-title">Jadwal Perkuliahan</div>
                    <div class="form-card-header-sub">Hari, jam mulai, dan jam selesai</div>
                </div>
            </div>
            <div class="form-card-body">

                {{-- Hari --}}
                <div class="mb-3">
                    <label class="form-label-custom">
                        Hari <span class="req">*</span>
                    </label>
                    <div class="hari-group" id="hariGroup">
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat'] as $h)
                        <label class="hari-btn {{ old('hari') == $h ? 'selected' : '' }}">
                            <input type="radio" name="hari" value="{{ $h }}" class="hari-radio"
                                   {{ old('hari') == $h ? 'checked' : '' }}>
                            {{ $h }}
                        </label>
                        @endforeach
                    </div>
                    @error('hari')
                        <div class="invalid-msg mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Jam --}}
                <div>
                    <label class="form-label-custom">
                        Jam Perkuliahan <span class="req">*</span>
                    </label>
                    <div class="time-range">
                        <div>
                            <div class="input-icon-wrap">
                                <i class="bi bi-clock input-icon"></i>
                                <div class="time-pair">
                                    <select id="jam_mulai_hour_select" class="form-select-custom time-select {{ $errors->has('jam_mulai') ? 'is-invalid' : '' }}">
                                        @for($h = 0; $h < 24; $h++)
                                            <option value="{{ sprintf('%02d', $h) }}">{{ sprintf('%02d', $h) }}</option>
                                        @endfor
                                    </select>
                                    <select id="jam_mulai_min_select" class="form-select-custom time-select {{ $errors->has('jam_mulai') ? 'is-invalid' : '' }}">
                                        @for($m = 0; $m < 60; $m++)
                                            <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                        @endfor
                                    </select>
                                    <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}">
                                </div>
                            </div>
                            @error('jam_mulai')
                                <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <span class="sep-dash">—</span>
                        <div>
                            <div class="input-icon-wrap">
                                <i class="bi bi-clock-fill input-icon"></i>
                                <div class="time-pair">
                                    <select id="jam_selesai_hour_select" class="form-select-custom time-select {{ $errors->has('jam_selesai') ? 'is-invalid' : '' }}">
                                        @for($h = 0; $h < 24; $h++)
                                            <option value="{{ sprintf('%02d', $h) }}">{{ sprintf('%02d', $h) }}</option>
                                        @endfor
                                    </select>
                                    <select id="jam_selesai_min_select" class="form-select-custom time-select {{ $errors->has('jam_selesai') ? 'is-invalid' : '' }}">
                                        @for($m = 0; $m < 60; $m++)
                                            <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                        @endfor
                                    </select>
                                    <input type="hidden" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai') }}">
                                </div>
                            </div>
                            @error('jam_selesai')
                                <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Pengampu & Ruangan --}}
        <div class="form-card mb-3">
            <div class="form-card-header">
                <div class="form-card-header-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="form-card-header-title">Pengampu & Ruangan</div>
                    <div class="form-card-header-sub">Dosen penanggung jawab dan lokasi kelas</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row g-3">

                    {{-- Dosen --}}
                    <div class="col-md-6">
                        <label class="form-label-custom">
                            Dosen Pengampu <span class="req">*</span>
                        </label>
                        <div class="select-wrap">
                            <select name="dosen_id"
                                    id="dosen_id"
                                    class="form-select-custom {{ $errors->has('dosen_id') ? 'is-invalid' : '' }}">
                                <option value="">— Pilih Dosen —</option>
                                @foreach($dosen as $d)
                                    <option value="{{ $d->id }}"
                                            {{ old('dosen_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('dosen_id')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Ruangan --}}
                    <div class="col-md-6">
                        <label class="form-label-custom">
                            Ruangan <span class="req">*</span>
                        </label>
                        <div class="select-wrap">
                            <select name="ruangan_id"
                                    id="ruangan_id"
                                    class="form-select-custom {{ $errors->has('ruangan_id') ? 'is-invalid' : '' }}">
                                <option value="">— Pilih Ruangan —</option>
                                @foreach($ruangan as $r)
                                    <option value="{{ $r->id }}"
                                            data-kapasitas="{{ $r->kapasitas }}"
                                            data-nama="{{ $r->nama_ruangan }}"
                                            {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
                                        {{ $r->nama_ruangan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('ruangan_id')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Kapasitas & Status --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon">
                    <i class="bi bi-sliders"></i>
                </div>
                <div>
                    <div class="form-card-header-title">Kapasitas & Status</div>
                    <div class="form-card-header-sub">Jumlah kursi dan keaktifan kelas</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row g-3 align-items-start">

                    {{-- Kapasitas --}}
                    <div class="col-md-6">
                        <label class="form-label-custom">
                            Kapasitas <span class="req">*</span>
                        </label>
                        <div class="stepper-wrap">
                            <button type="button" class="stepper-btn" id="btnMinus">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="number"
                                   name="kapasitas"
                                   id="kapasitas"
                                   class="stepper-input {{ $errors->has('kapasitas') ? 'is-invalid' : '' }}"
                                   value="{{ old('kapasitas', 30) }}"
                                   min="1" max="200">
                            <button type="button" class="stepper-btn" id="btnPlus">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                        @error('kapasitas')
                            <div class="invalid-msg mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                        <div style="font-size:11px;color:#9ca3af;margin-top:6px">
                            <i class="bi bi-info-circle"></i> Maks. kapasitas ruang yang dipilih
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6">
                        <label class="form-label-custom">Status Kelas</label>
                        <div class="status-toggle">
                            <div class="status-opt">
                                <input type="radio" name="status" id="statusActive" value="Active"
                                       {{ old('status', 'Active') == 'Active' ? 'checked' : '' }}>
                                <label for="statusActive">
                                    <span class="dot"></span> Aktif
                                </label>
                            </div>
                            <div class="status-opt">
                                <input type="radio" name="status" id="statusInactive" value="Inactive"
                                       {{ old('status') == 'Inactive' ? 'checked' : '' }}>
                                <label for="statusInactive">
                                    <span class="dot"></span> Tidak Aktif
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>{{-- /col-lg-8 --}}

    {{-- ═══ KOLOM KANAN (Preview) ═══ --}}
    <div class="col-lg-4">
        <div class="form-card" style="position:sticky;top:20px">
            <div class="form-card-header">
                <div class="form-card-header-icon">
                    <i class="bi bi-eye"></i>
                </div>
                <div>
                    <div class="form-card-header-title">Pratinjau Kelas</div>
                    <div class="form-card-header-sub">Ringkasan data yang diisi</div>
                </div>
            </div>
            <div class="form-card-body">

                {{-- Mini card preview --}}
                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:14px 16px;margin-bottom:16px">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
                        <div style="width:38px;height:38px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-easel2" style="font-size:17px;color:#1e40af"></i>
                        </div>
                        <div>
                            <div id="prev-kode" style="font-size:15px;font-weight:700;color:#1e40af">—</div>
                            <div id="prev-mk" style="font-size:11px;color:#64748b;margin-top:1px">Belum dipilih</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap">
                        <span id="prev-status-badge"
                              style="font-size:11px;font-weight:500;padding:2px 9px;border-radius:100px;background:#dcfce7;color:#166534">
                            ● Aktif
                        </span>
                        <span id="prev-hari-badge"
                              style="font-size:11px;font-weight:600;padding:2px 9px;border-radius:100px;background:#dbeafe;color:#1e40af;display:none">
                        </span>
                    </div>
                </div>

                <div class="preview-card">
                    <div class="preview-title"><i class="bi bi-list-ul me-1"></i> Detail</div>
                    <div class="preview-row">
                        <span class="pk">Dosen</span>
                        <span class="pv" id="prev-dosen">—</span>
                    </div>
                    <div class="preview-row">
                        <span class="pk">Ruangan</span>
                        <span class="pv" id="prev-ruang">—</span>
                    </div>
                    <div class="preview-row">
                        <span class="pk">Jam</span>
                        <span class="pv" id="prev-jam">—</span>
                    </div>
                    <div class="preview-row">
                        <span class="pk">Kapasitas</span>
                        <span class="pv" id="prev-kapasitas">30 kursi</span>
                    </div>
                    <div class="preview-row">
                        <span class="pk">SKS</span>
                        <span class="pv" id="prev-sks">—</span>
                    </div>
                </div>

                <div class="section-divider mt-3"></div>

                {{-- Submit --}}
                <div class="d-flex flex-column gap-2">
                    <button type="submit" class="btn-submit w-100 justify-content-center" id="btnSubmit">
                        <i class="bi bi-check-lg"></i> Simpan Kelas
                    </button>
                    <a href="{{ route('kelas.index') }}" class="btn-cancel w-100 justify-content-center">
                        <i class="bi bi-x"></i> Batal
                    </a>
                </div>

            </div>
        </div>
    </div>{{-- /col-lg-4 --}}

</div>{{-- /row --}}
</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Hari toggle ──────────────────────────────────────────
    document.querySelectorAll('.hari-btn').forEach(function (label) {
        label.addEventListener('click', function () {
            document.querySelectorAll('.hari-btn').forEach(l => l.classList.remove('selected'));
            this.classList.add('selected');
            updatePreview();
        });
    });

    // ── Kapasitas stepper ────────────────────────────────────
    const kapInput = document.getElementById('kapasitas');

    document.getElementById('btnMinus').addEventListener('click', function () {
        let v = parseInt(kapInput.value) || 1;
        if (v > 1) { kapInput.value = v - 1; updatePreview(); }
    });

    document.getElementById('btnPlus').addEventListener('click', function () {
        let v = parseInt(kapInput.value) || 1;
        kapInput.value = v + 1;
        updatePreview();
    });

    kapInput.addEventListener('input', updatePreview);

    // ── Kode uppercase ───────────────────────────────────────
    document.getElementById('kode_kelas').addEventListener('input', function () {
        this.value = this.value.toUpperCase();
        updatePreview();
    });

    // ── Custom 24-hour selects sync ─────────────────────────────
    function syncTime(prefix) {
        const hEl = document.getElementById(prefix + '_hour_select');
        const mEl = document.getElementById(prefix + '_min_select');
        const hidden = document.getElementById(prefix);
        if (!hidden) return;
        const h = hEl ? hEl.value : '';
        const m = mEl ? mEl.value : '';
        hidden.value = (h !== '' && m !== '') ? h + ':' + m : '';
        // trigger change so other listeners (preview) can react
        hidden.dispatchEvent(new Event('change'));
    }

    ['jam_mulai','jam_selesai'].forEach(function(prefix){
        const hidden = document.getElementById(prefix);
        if (!hidden) return;
        // initialize selects from old value
        const val = hidden.value || '';
        if (val.indexOf(':') > -1) {
            const parts = val.split(':');
            const hh = parts[0].padStart(2, '0');
            const mm = parts[1].padStart(2, '0');
            const hSel = document.getElementById(prefix + '_hour_select');
            const mSel = document.getElementById(prefix + '_min_select');
            if (hSel) hSel.value = hh;
            if (mSel) mSel.value = mm;
        }
        // attach listeners to selects
        const hSel = document.getElementById(prefix + '_hour_select');
        const mSel = document.getElementById(prefix + '_min_select');
        [hSel, mSel].forEach(function(el){ if (el) el.addEventListener('change', function(){ syncTime(prefix); updatePreview(); }); });
    });

    // ── Semua field → update preview ─────────────────────────
    ['mata_kuliah_id','dosen_id','ruangan_id','jam_mulai','jam_selesai'].forEach(function (id) {
        document.getElementById(id)?.addEventListener('change', updatePreview);
    });
    document.querySelectorAll('input[name="status"]').forEach(function (r) {
        r.addEventListener('change', updatePreview);
    });

    // ── Update Preview ────────────────────────────────────────
    function updatePreview() {
        // Kode
        const kode = document.getElementById('kode_kelas').value.trim();
        document.getElementById('prev-kode').textContent = kode || '—';

        // Mata kuliah
        const mkSel = document.getElementById('mata_kuliah_id');
        const mkOpt = mkSel.options[mkSel.selectedIndex];
        // Prefer explicit data attribute for name; fallback to parsing text
        const mkText = mkSel.value ? (mkOpt.dataset.nama || mkOpt.text.split('—')[0]?.trim() || mkOpt.text) : null;
        document.getElementById('prev-mk').textContent = mkText || 'Belum dipilih';

        const sks = mkSel.value ? (mkOpt.dataset.sks || '—') : '—';
        document.getElementById('prev-sks').textContent = sks !== '—' ? sks + ' SKS' : '—';

        // Dosen
        const dosenSel = document.getElementById('dosen_id');
        document.getElementById('prev-dosen').textContent =
            dosenSel.value ? dosenSel.options[dosenSel.selectedIndex].text : '—';

        // Ruangan
        const ruangSel = document.getElementById('ruangan_id');
        document.getElementById('prev-ruang').textContent =
            ruangSel.value ? (ruangSel.options[ruangSel.selectedIndex].dataset.nama || ruangSel.options[ruangSel.selectedIndex].text) : '—';

        // Jam
        const mulai   = document.getElementById('jam_mulai').value;
        const selesai = document.getElementById('jam_selesai').value;
        document.getElementById('prev-jam').textContent =
            (mulai && selesai) ? mulai + ' – ' + selesai : (mulai || '—');

        // Kapasitas
        const kap = parseInt(kapInput.value) || 0;
        document.getElementById('prev-kapasitas').textContent = kap ? kap + ' kursi' : '—';

        // Status badge
        const statusBadge = document.getElementById('prev-status-badge');
        const isActive = document.getElementById('statusActive').checked;
        statusBadge.textContent = isActive ? '● Aktif' : '● Tidak Aktif';
        statusBadge.style.background = isActive ? '#dcfce7' : '#fee2e2';
        statusBadge.style.color      = isActive ? '#166534' : '#991b1b';

        // Hari badge
        const hariBadge  = document.getElementById('prev-hari-badge');
        const selectedH  = document.querySelector('.hari-btn.selected');
        if (selectedH) {
            hariBadge.textContent = selectedH.textContent.trim();
            hariBadge.style.display = '';
        } else {
            hariBadge.style.display = 'none';
        }
    }

    // Jalankan sekali untuk nilai old()
    updatePreview();
});
</script>
@endpush