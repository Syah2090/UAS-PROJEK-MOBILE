@extends('layouts.siakad')

@section('title', 'Tambah KRS')

@php $isMahasiswa = $isMahasiswa ?? false; @endphp

@push('styles')
<style>
    .form-card-icon {
        width: 34px; height: 34px; border-radius: 10px;
        background: #dbeafe; display: flex;
        align-items: center; justify-content: center;
    }
    .form-card-icon i { color: #1d4ed8; font-size: 15px; }
    .form-card-title { font-size: 14px; font-weight: 600; color: #212529; }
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

    .section-card {
        background: #fff; border-radius: 12px;
        border: 1px solid #e5e7eb; margin-bottom: 16px;
        overflow: hidden;
    }
    .section-header {
        padding: 14px 18px; font-size: 14px; font-weight: 600;
        display: flex; align-items: center; gap: 8px;
    }
    .section-header-warn { background: #fef3c7; color: #92400e; border-bottom: 1px solid #fde68a; }
    .section-header-info { background: #dbeafe; color: #1e40af; border-bottom: 1px solid #93c5fd; }
    .section-body { padding: 0; }

    .mk-item {
        display: flex; align-items: center; padding: 12px 18px;
        border-bottom: 1px solid #f3f4f6; gap: 12px;
        transition: background .1s;
    }
    .mk-item:last-child { border-bottom: none; }
    .mk-item:hover { background: #f9fafb; }

    .mk-item input[type="checkbox"] {
        width: 18px; height: 18px; accent-color: #1d4ed8; flex-shrink: 0; cursor: pointer;
    }
    .mk-item input[type="checkbox"]:disabled {
        accent-color: #9ca3af; cursor: not-allowed;
    }
    .mk-item.locked { opacity: .7; background: #fef2f2; }
    .mk-item.locked input[type="checkbox"] { accent-color: #dc3545; cursor: not-allowed; }

    .mk-info { flex: 1; min-width: 0; }
    .mk-nama { font-size: 13px; font-weight: 600; color: #1f2937; }
    .mk-sub { font-size: 11px; color: #6b7280; margin-top: 1px; }
    .mk-badges { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 4px; }
    .badge-sm {
        font-size: 10px; padding: 2px 8px; border-radius: 100px; font-weight: 500;
    }
    .badge-sks { background: #e0e7ff; color: #3730a3; }
    .badge-jadwal { background: #dbeafe; color: #1e40af; }
    .badge-ulang { background: #fee2e2; color: #991b1b; }
    .badge-locked { background: #fee2e2; color: #991b1b; }

    .mk-right { text-align: right; flex-shrink: 0; }
    .mk-sks { font-size: 13px; font-weight: 600; color: #1d4ed8; }

    .lock-reason {
        font-size: 11px; color: #dc3545; font-style: italic; margin-top: 2px;
    }

    .sks-summary {
        padding: 12px 18px; background: #f8fafc; border-top: 1px solid #e5e7eb;
        font-size: 12px; color: #374151; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 4px;
    }
    .sks-summary strong { color: #1d4ed8; }
    .sks-over { color: #dc3545; font-weight: 600; }

    .empty-msg { padding: 20px; text-align: center; color: #9ca3af; font-size: 13px; }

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
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-journal-plus"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Tambah KRS</h5>
            <p class="text-muted mb-0" style="font-size:13px">Daftarkan mahasiswa ke kelas</p>
        </div>
    </div>
    <a href="{{ $isMahasiswa ? route('krs.mahasiswa') : route('krs.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form action="{{ route('krs.store') }}" method="POST" id="krsForm">
@csrf

<div class="row g-3">
    <div class="col-lg-8">

        <div class="section-card">
            <div class="section-header">
                <div class="form-card-icon"><i class="bi bi-people"></i></div>
                <div>
                    <div class="form-card-title">Data Pendaftaran</div>
                    <div style="font-size:12px;color:#6c757d">Informasi mahasiswa dan tanggal pendaftaran</div>
                </div>
            </div>
            <div class="section-body" style="padding:16px 18px">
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
                        <label class="form-label-custom">Tanggal Daftar <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_daftar"
                               class="form-control-custom {{ $errors->has('tgl_daftar') ? 'is-invalid' : '' }}"
                               value="{{ old('tgl_daftar', date('Y-m-d')) }}">
                        @error('tgl_daftar')
                            <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    @if(!$isMahasiswa)
                    <div class="col-md-6">
                        <label class="form-label-custom">Status <span class="text-danger">*</span></label>
                        <div class="status-toggle">
                            <div class="status-option">
                                <input type="radio" name="status" id="st-active" value="Active"
                                    {{ old('status', 'Active') == 'Active' ? 'checked' : '' }}>
                                <label for="st-active">Aktif</label>
                            </div>
                            <div class="status-option">
                                <input type="radio" name="status" id="st-inactive" value="Inactive"
                                    {{ old('status') == 'Inactive' ? 'checked' : '' }}>
                                <label for="st-inactive">Tidak Aktif</label>
                            </div>
                        </div>
                    </div>
                    @else
                        <input type="hidden" name="status" value="Inactive">
                    @endif
                </div>
            </div>
        </div>

        @if($isMahasiswa)

        @if($mkGagal->count() > 0)
        <div class="section-card">
            <div class="section-header section-header-warn">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Wajib Diambil Kembali (Mengulang) — {{ $mkGagal->count() }} mata kuliah
            </div>
            <div class="section-body">
                @foreach($mkGagal as $mk)
                <div class="mk-item">
                    <input type="checkbox" checked disabled
                           name="mk_ulang[]" value="{{ $mk->id }}">
                    <div class="mk-info">
                        <div class="mk-nama">{{ $mk->nama_mk }}</div>
                        <div class="mk-sub">{{ $mk->kode_mk }}</div>
                        <div class="mk-badges">
                            <span class="badge-sm badge-ulang"><i class="bi bi-arrow-repeat"></i> Mengulang</span>
                            <span class="badge-sm badge-sks">{{ $mk->sks }} SKS</span>
                        </div>
                    </div>
                    <div class="mk-right">
                        <div class="mk-sks">{{ $mk->sks }} SKS</div>
                    </div>
                </div>
                @endforeach
                <div class="sks-summary">
                    <span>Total SKS Wajib Ulang: <strong>{{ $sksUlang }} SKS</strong></span>
                    @if($isEligibleForNext)
                    <span>Batas Maks: <strong>{{ $maksSks }} SKS</strong></span>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <div class="section-card">
            <div class="section-header section-header-info">
                <i class="bi bi-book"></i>
                Mata Kuliah Semester {{ $nextSemester }} Baru
                @if($isEligibleForNext && $mkGagal->count() > 0)
                    <span style="font-size:11px;font-weight:400;margin-left:auto">Sisa kuota: <strong>{{ max(0, $maksSks - $sksUlang) }} SKS</strong></span>
                @endif
            </div>
            <div class="section-body">
                @if(!$isEligibleForNext)
                <div style="padding:14px 18px;background:#fef2f2;border-bottom:1px solid #fecaca;font-size:12px;color:#991b1b">
                    <i class="bi bi-shield-lock-fill me-1"></i>
                    <strong>Anda belum memenuhi syarat untuk mengambil semester {{ $nextSemester }}.</strong>
                    Selesaikan mata kuliah wajib ulang terlebih dahulu, lalu hubungi dosen untuk penilaian kelayakan.
                </div>
                @endif
                @php $totalSksBaru = 0; @endphp
                @forelse($kelasBaru as $k)
                @php
                    $isLocked = !$isEligibleForNext || isset($lockedMkIds[$k->mata_kuliah_id]);
                    $lockReason = $lockedMkIds[$k->mata_kuliah_id] ?? (!$isEligibleForNext ? 'Belum memenuhi syarat kelayakan' : '');
                    $remaining = max(0, $maksSks - $sksUlang - $totalSksBaru);
                    $mkSks = $k->mataKuliah->sks ?? 0;
                    $overQuota = $mkSks > $remaining;
                @endphp
                <div class="mk-item {{ $isLocked ? 'locked' : '' }}">
                    @if($isLocked)
                    <input type="checkbox" disabled name="kelas_id_disabled[]">
                    @else
                    <input type="checkbox" name="kelas_ids[]" value="{{ $k->id }}"
                           class="kelas-check" data-sks="{{ $mkSks }}"
                           {{ $overQuota ? 'disabled title="Melebihi kuota SKS"' : '' }}>
                    @endif
                    <div class="mk-info">
                        <div class="mk-nama">{{ $k->mataKuliah->nama_mk ?? '—' }}</div>
                        <div class="mk-sub">{{ $k->kode_kelas }} — {{ $k->dosen->nama ?? '—' }}</div>
                        <div class="mk-badges">
                            <span class="badge-sm badge-sks">{{ $mkSks }} SKS</span>
                            <span class="badge-sm badge-jadwal">
                                <i class="bi bi-clock"></i> {{ $k->hari }}, {{ \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($k->jam_selesai)->format('H:i') }}
                            </span>
                            @if(!$isEligibleForNext)
                                <span class="badge-sm badge-locked"><i class="bi bi-shield-lock-fill"></i> Tidak layak</span>
                            @elseif($isLocked)
                                <span class="badge-sm badge-locked"><i class="bi bi-lock-fill"></i> Prasyarat belum lulus</span>
                            @endif
                        </div>
                        @if($isLocked && $lockReason)
                        <div class="lock-reason"><i class="bi bi-info-circle"></i> {{ $lockReason }}</div>
                        @endif
                    </div>
                    <div class="mk-right">
                        <div class="mk-sks">{{ $mkSks }} SKS</div>
                    </div>
                </div>
                @if(!$isLocked)
                    @php $totalSksBaru += $mkSks; @endphp
                @endif
                @empty
                <div class="empty-msg">
                    <i class="bi bi-inbox"></i><br>
                    Tidak ada mata kuliah tersedia untuk semester {{ $nextSemester }}
                </div>
                @endforelse
                @if($isEligibleForNext)
                <div class="sks-summary" id="sksSummary">
                    <span>SKS Dipilih Baru: <strong id="sksDipilih">0</strong> SKS</span>
                    <span>Total (Ulang + Baru): <strong id="sksTotal">{{ $sksUlang }}</strong> / {{ $maksSks }} SKS</span>
                </div>
                @endif
            </div>
        </div>

        @else
        <div class="section-card">
            <div class="section-header">
                <div class="form-card-icon"><i class="bi bi-book"></i></div>
                <div>
                    <div class="form-card-title">Pilih Kelas</div>
                    <div style="font-size:12px;color:#6c757d">Pilih kelas yang dituju</div>
                </div>
            </div>
            <div class="section-body" style="padding:16px 18px">
                <label class="form-label-custom">Kelas <span class="text-danger">*</span></label>
                <select name="kelas_id"
                        class="form-control-custom {{ $errors->has('kelas_id') ? 'is-invalid' : '' }}">
                    <option value="">— Pilih Kelas —</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}"
                            {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                            [Semester {{ $k->mataKuliah->semester }}] {{ $k->kode_kelas }} — {{ $k->mataKuliah->nama_mk ?? '—' }}
                            ({{ $k->hari }}, {{ \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') }})
                        </option>
                    @endforeach
                </select>
                @error('kelas_id')
                    <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>
        @endif

    </div>

    <div class="col-lg-4">
        <div class="section-card">
            <div class="section-body" style="padding:16px 18px">
                <p style="font-size:12px;color:#6c757d;margin-bottom:14px">
                    <i class="bi bi-info-circle me-1"></i>
                    @if($isMahasiswa)
                        Mata kuliah wajib ulang otomatis terdaftar. Pilih mata kuliah baru sesuai kuota SKS tersisa.
                    @else
                        Pastikan mahasiswa belum terdaftar di kelas yang sama sebelum menyimpan.
                    @endif
                </p>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn-submit w-100 justify-content-center">
                        <i class="bi bi-check-lg"></i> Simpan KRS
                    </button>
                    <a href="{{ $isMahasiswa ? route('krs.mahasiswa') : route('krs.index') }}" class="btn-cancel w-100 justify-content-center">
                        <i class="bi bi-x"></i> Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</form>

@if($isMahasiswa)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checks = document.querySelectorAll('.kelas-check');
    const sksDipilih = document.getElementById('sksDipilih');
    const sksTotal = document.getElementById('sksTotal');
    const sksUlang = {{ $sksUlang }};
    const maksSks = {{ $maksSks }};

    function updateSks() {
        let total = 0;
        checks.forEach(c => {
            if (c.checked && !c.disabled) total += parseInt(c.dataset.sks || 0);
        });
        sksDipilih.textContent = total;
        const grand = sksUlang + total;
        sksTotal.textContent = grand;
        sksTotal.className = grand > maksSks ? 'sks-over' : '';
    }

    checks.forEach(c => c.addEventListener('change', updateSks));
});
</script>
@endif

@endsection
