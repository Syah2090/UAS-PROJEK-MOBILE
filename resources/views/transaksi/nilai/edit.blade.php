@extends('layouts.siakad')

@section('title', 'Edit Nilai')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('tugas.index') }}" class="nav-link-item {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i> Tugas
    </a>
    <a href="{{ route('pengumpulan-tugas.index') }}" class="nav-link-item {{ request()->routeIs('pengumpulan-tugas.*') ? 'active' : '' }}">
        <i class="bi bi-upload"></i> Pengumpulan
    </a>
    <a href="{{ route('nilai.index') }}" class="nav-link-item {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
        <i class="bi bi-award"></i> Nilai
    </a>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('users.index') }}" class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .form-card { background:#fff;border:1px solid #e9ecef;border-radius:16px;overflow:hidden; }
    .form-card-header { padding:18px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:10px; }
    .form-card-icon { width:34px;height:34px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center; }
    .form-card-icon i { color:#1d4ed8;font-size:15px; }
    .form-card-title { font-size:14px;font-weight:600;color:#212529; }
    .form-card-body { padding:24px; }

    .form-section-title { font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.07em;color:#9ca3af;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid #f0f0f0; }

    .field-group { margin-bottom:18px; }
    .field-label { font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;display:block; }
    .field-label span { color:#dc3545;margin-left:2px; }
    .field-hint  { font-size:11px;color:#9ca3af;margin-top:4px; }

    .form-control-custom {
        width:100%;border:1px solid #dee2e6;border-radius:10px;
        padding:9px 13px;font-size:13px;color:#374151;
        background:#fff;transition:border-color .15s, box-shadow .15s;
        appearance:none;
    }
    .form-control-custom:focus { outline:none;border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.08); }
    .form-control-custom.is-invalid { border-color:#dc3545; }
    .invalid-msg { font-size:11px;color:#dc3545;margin-top:4px;display:flex;align-items:center;gap:4px; }

    .select-wrap { position:relative; }
    .select-wrap::after { content:"";position:absolute;right:12px;top:50%;transform:translateY(-50%);width:0;height:0;border-left:4px solid transparent;border-right:4px solid transparent;border-top:5px solid #9ca3af;pointer-events:none; }

    /* Nilai Preview */
    .nilai-preview-box {
        background:#f8fafc;border:1px solid #e9ecef;border-radius:12px;
        padding:16px 20px;display:flex;align-items:center;justify-content:space-between;
        flex-wrap:wrap;gap:12px;
    }
    .preview-grade-badge {
        width:52px;height:52px;border-radius:12px;display:flex;align-items:center;
        justify-content:center;font-size:22px;font-weight:800;transition:all .2s;
    }
    .preview-info { flex:1; }
    .preview-range { font-size:11px;color:#9ca3af;margin-top:2px; }
    .preview-status-text { font-size:13px;font-weight:600; }
    .grade-a  { background:#dcfce7;color:#166534; }
    .grade-b  { background:#dbeafe;color:#1e40af; }
    .grade-c  { background:#fef9c3;color:#854d0e; }
    .grade-d  { background:#ffedd5;color:#9a3412; }
    .grade-e  { background:#fee2e2;color:#991b1b; }
    .grade-na { background:#f1f5f9;color:#94a3b8; }

    .progress-bar-wrap { width:100%;height:6px;background:#e9ecef;border-radius:100px;margin-top:6px;overflow:hidden; }
    .progress-bar-fill { height:6px;border-radius:100px;background:#1d4ed8;transition:width .3s; }

    .btn-action { display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;font-size:13px;text-decoration:none;border:1px solid #dee2e6;background:#fff;color:#495057;transition:all .15s;cursor:pointer;font-weight:500; }
    .btn-action:hover { background:#f1f5f9;color:#212529; }
    .btn-action.primary { background:#1d4ed8;color:#fff;border-color:#1d4ed8; }
    .btn-action.primary:hover { background:#1e40af;color:#fff; }
    .btn-action.secondary { background:#f8fafc;color:#374151;border-color:#dee2e6; }
</style>
@endpush

@section('content')

{{-- Breadcrumb / Header --}}
<div class="d-flex align-items-center gap-3 mb-4">
    <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
        <i class="bi bi-award" style="font-size:20px;color:#1d4ed8"></i>
    </div>
    <div>
        <div style="font-size:11px;color:#9ca3af;margin-bottom:1px">
            <a href="{{ route('nilai.index') }}" style="color:#9ca3af;text-decoration:none">Nilai</a>
            <i class="bi bi-chevron-right" style="font-size:9px;margin:0 4px"></i>
            <span style="color:#374151">Edit Nilai</span>
        </div>
        <h5 class="fw-semibold mb-0">Edit Nilai Mahasiswa</h5>
    </div>
</div>

<div class="row g-4">

    {{-- Form --}}
    <div class="col-lg-7">
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-pencil-square"></i></div>
                <div class="form-card-title">Formulir Edit Nilai</div>
            </div>
            <div class="form-card-body">
                <form action="{{ route('nilai.update', $nilai->id) }}" method="POST" id="formNilai">
                    @csrf
                    @method('PUT')

                    {{-- KRS --}}
                    <div class="field-group">
                        <label class="field-label" for="krs_id">
                            KRS Mahasiswa <span>*</span>
                        </label>
                        <div class="select-wrap">
                            <select name="krs_id" id="krs_id"
                                    class="form-control-custom {{ $errors->has('krs_id') ? 'is-invalid' : '' }}"
                                    required>
                                <option value="">— Pilih KRS —</option>
                                @foreach($krsList as $krs)
                                <option value="{{ $krs->id }}"
                                    {{ old('krs_id', $nilai->krs_id) == $krs->id ? 'selected' : '' }}>
                                    {{ $krs->mahasiswa->nama ?? '—' }}
                                    ({{ $krs->mahasiswa->nim ?? '—' }})
                                    — {{ $krs->mataKuliah->nama_mk ?? '—' }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @error('krs_id')
                        <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                        <div class="field-hint">Pilih kombinasi mahasiswa dan mata kuliah dari data KRS.</div>
                    </div>

                    {{-- Nilai Akhir --}}
                    <div class="field-group">
                        <label class="field-label" for="nilai_akhir">
                            Nilai Akhir <span>*</span>
                        </label>
                        <input type="number" name="nilai_akhir" id="nilai_akhir"
                               class="form-control-custom {{ $errors->has('nilai_akhir') ? 'is-invalid' : '' }}"
                               value="{{ old('nilai_akhir', $nilai->nilai_akhir) }}"
                               min="0" max="100" step="0.01"
                               placeholder="0 — 100"
                               oninput="updatePreview(this.value)"
                               required>
                        @error('nilai_akhir')
                        <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                        <div class="field-hint">Masukkan nilai antara 0 hingga 100 (maks 2 desimal).</div>
                    </div>

                    {{-- Grade --}}
                    <div class="field-group">
                        <label class="field-label" for="grade">Grade</label>
                        <div class="select-wrap">
                            <select name="grade" id="grade"
                                    class="form-control-custom {{ $errors->has('grade') ? 'is-invalid' : '' }}">
                                <option value="">— Otomatis / Pilih Manual —</option>
                                @foreach(['A','B+','B','C+','C','D','E'] as $g)
                                <option value="{{ $g }}"
                                    {{ old('grade', $nilai->grade) === $g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('grade')
                        <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                        <div class="field-hint">Kosongkan agar grade dihitung otomatis dari nilai akhir.</div>
                    </div>

                    {{-- Status --}}
                    <div class="field-group">
                        <label class="field-label" for="status">Status Kelulusan</label>
                        <div class="select-wrap">
                            <select name="status" id="status"
                                    class="form-control-custom {{ $errors->has('status') ? 'is-invalid' : '' }}">
                                <option value="">— Otomatis / Pilih Manual —</option>
                                <option value="Lulus"
                                    {{ old('status', $nilai->status) === 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                <option value="Tidak_Lulus"
                                    {{ old('status', $nilai->status) === 'Tidak_Lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                            </select>
                        </div>
                        @error('status')
                        <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                        <div class="field-hint">Kosongkan agar status ditetapkan otomatis (≥ 40 = Lulus).</div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn-action primary">
                            <i class="bi bi-check-lg"></i> Perbarui Nilai
                        </button>
                        <a href="{{ route('nilai.index') }}" class="btn-action secondary">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Preview & Info --}}
    <div class="col-lg-5">

        {{-- Nilai Preview Card --}}
        <div class="form-card mb-4">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-eye"></i></div>
                <div class="form-card-title">Pratinjau Nilai</div>
            </div>
            <div class="form-card-body">
                <div class="nilai-preview-box">
                    <div class="preview-grade-badge grade-na" id="previewGrade">—</div>
                    <div class="preview-info">
                        <div class="preview-status-text" id="previewStatusText" style="color:#94a3b8">Masukkan nilai akhir</div>
                        <div class="preview-range" id="previewRange">—</div>
                        <div class="progress-bar-wrap mt-2">
                            <div class="progress-bar-fill" id="previewBar" style="width:0%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Konversi Grade --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-info-circle"></i></div>
                <div class="form-card-title">Konversi Grade</div>
            </div>
            <div class="form-card-body" style="padding-top:12px">
                <table style="width:100%;font-size:12px;border-collapse:collapse">
                    <thead>
                        <tr>
                            <th style="padding:6px 10px;text-align:left;color:#9ca3af;font-size:10px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f0f0f0">Range Nilai</th>
                            <th style="padding:6px 10px;text-align:center;color:#9ca3af;font-size:10px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f0f0f0">Grade</th>
                            <th style="padding:6px 10px;text-align:center;color:#9ca3af;font-size:10px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f0f0f0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['80 – 100', 'A',  'Lulus',       'grade-a',  'badge-lulus'],
                            ['75 – 79',  'B+', 'Lulus',       'grade-b',  'badge-lulus'],
                            ['70 – 74',  'B',  'Lulus',       'grade-b',  'badge-lulus'],
                            ['65 – 69',  'C+', 'Lulus',       'grade-c',  'badge-lulus'],
                            ['55 – 64',  'C',  'Lulus',       'grade-c',  'badge-lulus'],
                            ['40 – 54',  'D',  'Lulus',       'grade-d',  'badge-lulus'],
                            ['0 – 39',   'E',  'Tidak Lulus', 'grade-e',  'badge-tidak-lulus'],
                        ] as [$range, $grade, $status, $gc, $sc])
                        <tr style="border-bottom:1px solid #f8f9fa">
                            <td style="padding:8px 10px;color:#374151">{{ $range }}</td>
                            <td style="padding:8px 10px;text-align:center">
                                <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:7px;font-weight:700;font-size:12px" class="{{ $gc }}">{{ $grade }}</span>
                            </td>
                            <td style="padding:8px 10px;text-align:center">
                                <span style="font-size:11px;font-weight:500;padding:2px 9px;border-radius:100px;display:inline-flex;align-items:center;gap:4px" class="{{ $sc }}">{{ $status }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p style="font-size:11px;color:#9ca3af;margin-top:12px;margin-bottom:0">
                    <i class="bi bi-lightbulb me-1"></i>
                    Grade & status akan dihitung otomatis jika tidak diisi manual.
                </p>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    function updatePreview(val) {
        const v       = parseFloat(val);
        const grade   = document.getElementById('previewGrade');
        const barEl   = document.getElementById('previewBar');
        const status  = document.getElementById('previewStatusText');
        const range   = document.getElementById('previewRange');

        const gradeClasses = ['grade-a','grade-b','grade-c','grade-d','grade-e','grade-na'];
        grade.classList.remove(...gradeClasses);

        if (isNaN(v) || val === '') {
            grade.textContent   = '—';
            grade.classList.add('grade-na');
            status.textContent  = 'Masukkan nilai akhir';
            status.style.color  = '#94a3b8';
            range.textContent   = '—';
            barEl.style.width   = '0%';
            barEl.style.background = '#1d4ed8';
            return;
        }

        let g, r, s, color, barColor;
        if      (v >= 80) { g='A';  r='80 – 100'; s='Lulus';       color='#166534'; barColor='#16a34a'; grade.classList.add('grade-a'); }
        else if (v >= 75) { g='B+'; r='75 – 79';  s='Lulus';       color='#1e40af'; barColor='#1d4ed8'; grade.classList.add('grade-b'); }
        else if (v >= 70) { g='B';  r='70 – 74';  s='Lulus';       color='#1e40af'; barColor='#1d4ed8'; grade.classList.add('grade-b'); }
        else if (v >= 65) { g='C+'; r='65 – 69';  s='Lulus';       color='#854d0e'; barColor='#ca8a04'; grade.classList.add('grade-c'); }
        else if (v >= 55) { g='C';  r='55 – 64';  s='Lulus';       color='#854d0e'; barColor='#ca8a04'; grade.classList.add('grade-c'); }
        else if (v >= 40) { g='D';  r='40 – 54';  s='Lulus';       color='#9a3412'; barColor='#ea580c'; grade.classList.add('grade-d'); }
        else              { g='E';  r='0 – 39';   s='Tidak Lulus'; color='#991b1b'; barColor='#dc2626'; grade.classList.add('grade-e'); }

        grade.textContent          = g;
        status.textContent         = s;
        status.style.color         = color;
        range.textContent          = 'Rentang: ' + r;
        barEl.style.width          = Math.min(v, 100) + '%';
        barEl.style.background     = barColor;

        // Sync grade dropdown jika masih kosong
        const gradeSelect = document.getElementById('grade');
        if (!gradeSelect.value) gradeSelect.value = g;

        // Sync status dropdown jika masih kosong
        const statusSelect = document.getElementById('status');
        if (!statusSelect.value) statusSelect.value = s === 'Lulus' ? 'Lulus' : 'Tidak_Lulus';
    }

    // Jalankan saat load — tampilkan preview dari data existing
    document.addEventListener('DOMContentLoaded', function () {
        const v = document.getElementById('nilai_akhir').value;
        if (v) updatePreview(v);
    });
</script>
@endpush