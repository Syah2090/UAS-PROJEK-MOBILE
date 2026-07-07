@extends('layouts.siakad')

@section('title', 'Edit KRS')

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
    /* ── Card Shell ── */
    .form-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .form-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .form-card-icon {
        width: 34px; height: 34px;
        border-radius: 10px;
        background: #dbeafe;
        display: flex; align-items: center; justify-content: center;
    }
    .form-card-icon i { color: #1d4ed8; font-size: 15px; }
    .form-card-title { font-size: 14px; font-weight: 600; color: #212529; }
    .form-card-body { padding: 20px; }

    /* ── Form Elements ── */
    .form-row {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin-bottom: 16px;
    }
    .form-row:last-child { margin-bottom: 0; }

    .form-label-custom {
        font-size: 12px;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .form-control-custom,
    .form-select-custom {
        width: 100%;
        padding: 9px 13px;
        font-size: 13px;
        color: #212529;
        background: #f8f9fb;
        border: 1px solid #e2e6ea;
        border-radius: 10px;
        outline: none;
        transition: border-color .15s, box-shadow .15s, background .15s;
        appearance: none;
        -webkit-appearance: none;
    }
    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: #1d4ed8;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, .12);
    }
    .form-control-custom.is-invalid,
    .form-select-custom.is-invalid {
        border-color: #dc3545;
        background: #fff8f8;
    }
    .form-control-custom.is-invalid:focus,
    .form-select-custom.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(220, 53, 69, .12);
    }

    /* Custom select arrow */
    .select-wrapper { position: relative; }
    .select-wrapper::after {
        content: '\F282'; /* bi-chevron-down */
        font-family: "bootstrap-icons";
        position: absolute;
        right: 12px; top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        font-size: 12px;
        pointer-events: none;
    }

    .invalid-feedback-custom {
        font-size: 11.5px;
        color: #dc3545;
        margin-top: 3px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ── Info Preview (read-only kelas details) ── */
    .preview-box {
        background: #f8f9fb;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 13px;
        color: #495057;
    }
    .preview-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px 0;
        border-bottom: 1px dashed #e9ecef;
    }
    .preview-row:last-child { border-bottom: none; }
    .preview-key {
        color: #6c757d;
        font-size: 12px;
        font-weight: 500;
        flex-shrink: 0;
        width: 110px;
    }
    .preview-val { color: #212529; font-weight: 500; }

    /* ── Buttons ── */
    .btn-action {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px; border-radius: 9px; font-size: 13px;
        text-decoration: none; border: 1px solid #dee2e6;
        background: #fff; color: #495057;
        transition: all .15s; cursor: pointer;
    }
    .btn-action:hover { background: #dbeafe; border-color: #1d4ed8; color: #1d4ed8; }
    .btn-action.primary {
        background: #1d4ed8; color: #fff; border-color: #1d4ed8;
    }
    .btn-action.primary:hover { background: #1e40af; color: #fff; }
    .btn-action.danger { color: #dc3545; }
    .btn-action.danger:hover { background: #fee2e2; border-color: #dc3545; color: #dc3545; }

    /* ── Alert ── */
    .alert-error {
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
        color: #991b1b;
        margin-bottom: 16px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-pencil-square" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Edit KRS #{{ $krs->id }}</h5>
            <p class="text-muted mb-0" style="font-size:13px">
                Terdaftar {{ $krs->tgl_daftar ? \Carbon\Carbon::parse($krs->tgl_daftar)->format('d M Y') : '—' }}
            </p>
        </div>
    </div>
    <a href="{{ route('krs.show', $krs->id) }}" class="btn-action">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

{{-- Validation Errors --}}
@if ($errors->any())
    <div class="alert-error">
        <i class="bi bi-exclamation-circle-fill" style="margin-top:1px;flex-shrink:0"></i>
        <div>
            <strong>Terdapat kesalahan:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<form action="{{ route('krs.update', $krs->id) }}" method="POST" id="krsForm">
    @csrf
    @method('PUT')

    <div class="row g-3">

        {{-- ── Left Column ── --}}
        <div class="col-lg-6">

            {{-- Mahasiswa --}}
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon"><i class="bi bi-person"></i></div>
                    <div class="form-card-title">Data Mahasiswa</div>
                </div>
                <div class="form-card-body">
                    <div class="form-row">
                        <label class="form-label-custom" for="mahasiswa_nim">Mahasiswa</label>
                        <div class="select-wrapper">
                            <select name="mahasiswa_nim" id="mahasiswa_nim"
                                class="form-select-custom {{ $errors->has('mahasiswa_nim') ? 'is-invalid' : '' }}">
                                <option value="">— Pilih Mahasiswa —</option>
                                @foreach ($mahasiswas as $mhs)
                                    <option value="{{ $mhs->nim }}"
                                        data-nim="{{ $mhs->nim }}"
                                        data-prodi="{{ $mhs->programStudi->nama_prodi ?? '-' }}"
                                        data-angkatan="{{ $mhs->angkatan }}"
                                        {{ old('mahasiswa_nim', $krs->mahasiswa_nim) == $mhs->nim ? 'selected' : '' }}>
                                        {{ $mhs->nama }} — {{ $mhs->nim }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('mahasiswa_nim')
                            <span class="invalid-feedback-custom">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Read-only info preview --}}
                    <div class="preview-box" id="mahasiswaPreview"
                         style="{{ old('mahasiswa_nim', $krs->mahasiswa_nim) ? '' : 'display:none' }}">
                        <div class="preview-row">
                            <span class="preview-key">NIM</span>
                            <span class="preview-val" id="previewNim">{{ $krs->mahasiswa->nim ?? '—' }}</span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-key">Program Studi</span>
                            <span class="preview-val" id="previewProdi">{{ $krs->mahasiswa->programStudi->nama_prodi ?? '—' }}</span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-key">Angkatan</span>
                            <span class="preview-val" id="previewAngkatan">{{ $krs->mahasiswa->angkatan ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Info KRS --}}
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon"><i class="bi bi-journal-check"></i></div>
                    <div class="form-card-title">Info KRS</div>
                </div>
                <div class="form-card-body">
                    <div class="form-row">
                        <label class="form-label-custom" for="tgl_daftar">Tanggal Daftar</label>
                        <input type="date" name="tgl_daftar" id="tgl_daftar"
                            class="form-control-custom {{ $errors->has('tgl_daftar') ? 'is-invalid' : '' }}"
                            value="{{ old('tgl_daftar', $krs->tgl_daftar ? \Carbon\Carbon::parse($krs->tgl_daftar)->format('Y-m-d') : '') }}">
                        @error('tgl_daftar')
                            <span class="invalid-feedback-custom">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <label class="form-label-custom" for="status">Status</label>
                        <div class="select-wrapper">
                            <select name="status" id="status"
                                class="form-select-custom {{ $errors->has('status') ? 'is-invalid' : '' }}">
                                <option value="Active"   {{ old('status', $krs->status) === 'Active'   ? 'selected' : '' }}>Aktif</option>
                                <option value="Inactive" {{ old('status', $krs->status) === 'Inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        @error('status')
                            <span class="invalid-feedback-custom">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

        </div>

        {{-- ── Right Column ── --}}
        <div class="col-lg-6">

            {{-- Kelas --}}
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon"><i class="bi bi-easel2"></i></div>
                    <div class="form-card-title">Data Kelas</div>
                </div>
                <div class="form-card-body">
                    <div class="form-row">
                        <label class="form-label-custom" for="kelas_id">Kelas</label>
                        <div class="select-wrapper">
                            <select name="kelas_id" id="kelas_id"
                                class="form-select-custom {{ $errors->has('kelas_id') ? 'is-invalid' : '' }}">
                                <option value="">— Pilih Kelas —</option>
                                @foreach ($kelass as $kelas)
                                    <option value="{{ $kelas->id }}"
                                        data-kode="{{ $kelas->kode_kelas }}"
                                        data-mk="{{ $kelas->mataKuliah->nama_mk ?? '-' }}"
                                        data-sks="{{ $kelas->mataKuliah->sks ?? '-' }}"
                                        data-dosen="{{ $kelas->dosen->nama ?? '-' }}"
                                        data-hari="{{ $kelas->hari }}"
                                        data-mulai="{{ $kelas->jam_mulai ? \Carbon\Carbon::parse($kelas->jam_mulai)->format('H:i') : '-' }}"
                                        data-selesai="{{ $kelas->jam_selesai ? \Carbon\Carbon::parse($kelas->jam_selesai)->format('H:i') : '-' }}"
                                        data-ruangan="{{ $kelas->ruangan->nama_ruangan ?? '-' }}"
                                        {{ old('kelas_id', $krs->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->kode_kelas }} — {{ $kelas->mataKuliah->nama_mk ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('kelas_id')
                            <span class="invalid-feedback-custom">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Read-only kelas info preview --}}
                    <div class="preview-box" id="kelasPreview"
                         style="{{ old('kelas_id', $krs->kelas_id) ? '' : 'display:none' }}">
                        <div class="preview-row">
                            <span class="preview-key">Kode Kelas</span>
                            <span class="preview-val" id="previewKode"
                                  style="color:#1d4ed8;font-weight:600">
                                {{ $krs->kelas->kode_kelas ?? '—' }}
                            </span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-key">Mata Kuliah</span>
                            <span class="preview-val" id="previewMk">{{ $krs->kelas->mataKuliah->nama_mk ?? '—' }}</span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-key">SKS</span>
                            <span class="preview-val" id="previewSks">
                                {{ $krs->kelas->mataKuliah->sks ? $krs->kelas->mataKuliah->sks . ' SKS' : '—' }}
                            </span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-key">Dosen</span>
                            <span class="preview-val" id="previewDosen">{{ $krs->kelas->dosen->nama ?? '—' }}</span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-key">Hari</span>
                            <span class="preview-val" id="previewHari">{{ $krs->kelas->hari ?? '—' }}</span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-key">Jam</span>
                            <span class="preview-val" id="previewJam">
                                {{ $krs->kelas->jam_mulai ? \Carbon\Carbon::parse($krs->kelas->jam_mulai)->format('H:i') : '—' }}
                                –
                                {{ $krs->kelas->jam_selesai ? \Carbon\Carbon::parse($krs->kelas->jam_selesai)->format('H:i') : '—' }}
                            </span>
                        </div>
                        <div class="preview-row">
                            <span class="preview-key">Ruangan</span>
                            <span class="preview-val" id="previewRuangan">{{ $krs->kelas->ruangan->nama_ruangan ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn-action primary flex-grow-1 justify-content-center">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <a href="{{ route('krs.show', $krs->id) }}" class="btn-action">
                    <i class="bi bi-x-lg"></i> Batal
                </a>
            </div>

        </div>
    </div>

</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Mahasiswa select → update preview ── */
    const mahasiswaSelect = document.getElementById('mahasiswa_nim');
    const mahasiswaPreview = document.getElementById('mahasiswaPreview');

    mahasiswaSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (!opt.value) {
            mahasiswaPreview.style.display = 'none';
            return;
        }
        document.getElementById('previewNim').textContent      = opt.dataset.nim      || '—';
        document.getElementById('previewProdi').textContent    = opt.dataset.prodi    || '—';
        document.getElementById('previewAngkatan').textContent = opt.dataset.angkatan || '—';
        mahasiswaPreview.style.display = 'block';
    });

    /* ── Kelas select → update preview ── */
    const kelasSelect   = document.getElementById('kelas_id');
    const kelasPreview  = document.getElementById('kelasPreview');

    kelasSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (!opt.value) {
            kelasPreview.style.display = 'none';
            return;
        }
        document.getElementById('previewKode').textContent    = opt.dataset.kode    || '—';
        document.getElementById('previewMk').textContent      = opt.dataset.mk      || '—';
        document.getElementById('previewSks').textContent     = opt.dataset.sks ? opt.dataset.sks + ' SKS' : '—';
        document.getElementById('previewDosen').textContent   = opt.dataset.dosen   || '—';
        document.getElementById('previewHari').textContent    = opt.dataset.hari    || '—';
        document.getElementById('previewJam').textContent     = (opt.dataset.mulai && opt.dataset.selesai)
                                                                  ? opt.dataset.mulai + ' – ' + opt.dataset.selesai
                                                                  : '—';
        document.getElementById('previewRuangan').textContent = opt.dataset.ruangan || '—';
        kelasPreview.style.display = 'block';
    });

});
</script>
@endpush