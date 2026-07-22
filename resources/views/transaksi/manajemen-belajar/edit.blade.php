@extends('layouts.siakad')

@section('title', 'Edit Evaluasi — ' . $fuzzyManajemenBelajar->mahasiswa->nama)

@push('styles')
<style>
    .form-card h6 { font-weight: 600; margin-bottom: 16px; }

    .slider-group { margin-bottom: 20px; }
    .slider-label {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 6px;
    }
    .slider-label span { font-size: 13px; font-weight: 500; }
    .slider-value {
        font-size: 13px; font-weight: 600; color: #1d4ed8;
        background: #eff6ff; padding: 2px 10px; border-radius: 6px;
    }
    input[type="range"] {
        width: 100%; height: 6px; border-radius: 3px;
        background: #e9ecef; outline: none;
        -webkit-appearance: none; appearance: none;
    }
    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none; width: 18px; height: 18px;
        border-radius: 50%; background: #1d4ed8; cursor: pointer;
        border: 2px solid #fff; box-shadow: 0 1px 4px rgba(0,0,0,.2);
    }
    input[type="range"]:disabled {
        opacity: .6;
    }
    input[type="range"]:disabled::-webkit-slider-thumb {
        background: #94a3b8; cursor: not-allowed;
    }

    .auto-field {
        background: #f8fafc; border: 1px dashed #cbd5e1;
        border-radius: 10px; padding: 14px 18px;
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 16px;
    }
    .auto-field-label { font-size: 13px; font-weight: 500; color: #475569; }
    .auto-field-value {
        font-size: 20px; font-weight: 700; color: #1d4ed8;
    }
    .auto-field-sub { font-size: 11px; color: #94a3b8; margin-top: 2px; }

    .info-box {
        background: #f8f9fa; border: 1px solid #e9ecef;
        border-radius: 12px; padding: 14px 18px; margin-bottom: 20px;
        font-size: 12px; color: #6c757d;
    }
    .info-box strong { color: #495057; }

    .preview-card {
        background: linear-gradient(135deg, #eff6ff, #f0fdf4);
        border: 1px solid #e9ecef; border-radius: 16px;
        padding: 24px; text-align: center;
    }
    .preview-score {
        font-size: 48px; font-weight: 700; color: #1d4ed8;
        line-height: 1;
    }
    .preview-label { font-size: 14px; color: #6c757d; margin-top: 4px; }

    .loading-spinner {
        display: none; width: 18px; height: 18px;
        border: 2px solid #e2e8f0; border-top-color: #1d4ed8;
        border-radius: 50%; animation: spin .6s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('manajemen-belajar.index') }}" class="btn-action">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="mb-0" style="font-weight:600">Edit Evaluasi</h5>
        <p class="mb-0" style="font-size:13px;color:#6c757d">{{ $fuzzyManajemenBelajar->mahasiswa_nim }} — {{ $fuzzyManajemenBelajar->mahasiswa->nama }} — Semester {{ $fuzzyManajemenBelajar->semester }}</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <form action="{{ route('manajemen-belajar.update', $fuzzyManajemenBelajar) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-card mb-4">
                <h6><i class="bi bi-sliders me-2"></i>Data Evaluasi</h6>

                <div class="info-box">
                    <strong>Cara kerja:</strong> Kehadiran dan nilai tugas diambil otomatis dari database. Anda hanya perlu mengatur <strong>keaktifan diskusi</strong> secara manual.
                    <br><a href="javascript:void(0)" onclick="refreshData()" style="color:#1d4ed8;font-weight:500;font-size:12px;text-decoration:none">↻ Muat ulang data dari database</a>
                </div>

                <div class="auto-field" id="kehadiran-field">
                    <div>
                        <div class="auto-field-label"><i class="bi bi-calendar-check me-1"></i> Kehadiran (%)</div>
                        <div class="auto-field-sub">Dihitung dari data absen kehadiran</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="loading-spinner" id="kehadiran-loading"></div>
                        <div class="auto-field-value" id="kehadiran-val">{{ $fuzzyManajemenBelajar->kehadiran }}%</div>
                    </div>
                </div>
                <input type="hidden" name="kehadiran" id="kehadiran-input" value="{{ $fuzzyManajemenBelajar->kehadiran }}">

                <div class="auto-field" id="tugas-field">
                    <div>
                        <div class="auto-field-label"><i class="bi bi-journal-text me-1"></i> Nilai Tugas</div>
                        <div class="auto-field-sub">Rata-rata dari semua tugas yang sudah dinilai</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="loading-spinner" id="tugas-loading"></div>
                        <div class="auto-field-value" id="tugas-val">{{ $fuzzyManajemenBelajar->nilai_tugas }}</div>
                    </div>
                </div>
                <input type="hidden" name="nilai_tugas" id="tugas-input" value="{{ $fuzzyManajemenBelajar->nilai_tugas }}">

                <div class="slider-group">
                    <div class="slider-label">
                        <span><i class="bi bi-chat-dots me-1"></i> Keaktifan Diskusi</span>
                        <span class="slider-value" id="diskusi-val">{{ old('keaktifan_diskusi', $fuzzyManajemenBelajar->keaktifan_diskusi) }}</span>
                    </div>
                    <input type="range" name="keaktifan_diskusi" id="diskusi"
                           min="0" max="100" value="{{ old('keaktifan_diskusi', $fuzzyManajemenBelajar->keaktifan_diskusi) }}"
                           oninput="document.getElementById('diskusi-val').textContent = this.value; preview()">
                    <div class="d-flex justify-content-between" style="font-size:10px;color:#adb5bd;margin-top:2px">
                        <span>0</span><span>50</span><span>100</span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn-action" style="background:#1d4ed8;color:#fff;border-color:#1d4ed8;padding:10px 24px">
                    <i class="bi bi-save"></i> Perbarui Evaluasi
                </button>
                <a href="{{ route('manajemen-belajar.index') }}" class="btn-action" style="padding:10px 24px">Batal</a>
            </div>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="preview-card" id="preview-card">
            <div class="preview-score" id="preview-score">{{ number_format($fuzzyManajemenBelajar->skor_evaluasi, 1) }}</div>
            <div class="preview-label">Skor Estimasi</div>
            <div class="mt-3">
                @php $label = str_replace('_', ' ', $fuzzyManajemenBelajar->rekomendasi); @endphp
                <span class="badge-pill badge-{{ $fuzzyManajemenBelajar->rekomendasi }}" id="badge-rekomendasi">● {{ $label }}</span>
            </div>
        </div>

        <div class="form-card mt-4">
            <h6><i class="bi bi-info-circle me-2"></i>Keterangan</h6>
            <table style="font-size:12px;width:100%">
                <tr><td style="padding:4px 0;color:#6c757d">Kehadiran</td><td class="text-end">Otomatis dari data absen</td></tr>
                <tr><td style="padding:4px 0;color:#6c757d">Nilai Tugas</td><td class="text-end">Rata-rata tugas bernilai</td></tr>
                <tr><td style="padding:4px 0;color:#6c757d">Keaktifan Diskusi</td><td class="text-end">Diisi manual (slider)</td></tr>
            </table>
            <hr style="margin:10px 0;border-color:#f0f0f0">
            <table style="font-size:12px;width:100%">
                <tr><td><span class="badge-pill badge-Sangat_Baik" style="font-size:10px">● Sangat Baik</span></td><td class="text-end">Skor ≥ 75</td></tr>
                <tr><td><span class="badge-pill badge-Baik" style="font-size:10px">● Baik</span></td><td class="text-end">Skor 55–74</td></tr>
                <tr><td><span class="badge-pill badge-Cukup" style="font-size:10px">● Cukup</span></td><td class="text-end">Skor 35–54</td></tr>
                <tr><td><span class="badge-pill badge-Kurang" style="font-size:10px">● Kurang</span></td><td class="text-end">Skor &lt; 35</td></tr>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const kehadiranIn = document.getElementById('kehadiran-input');
const tugasIn     = document.getElementById('tugas-input');

function refreshData() {
    const nim = '{{ $fuzzyManajemenBelajar->mahasiswa_nim }}';
    const semester = '{{ $fuzzyManajemenBelajar->semester }}';

    document.getElementById('kehadiran-loading').style.display = 'inline-block';
    document.getElementById('tugas-loading').style.display = 'inline-block';
    document.getElementById('kehadiran-val').textContent = '...';
    document.getElementById('tugas-val').textContent = '...';

    fetch(`{{ route('manajemen-belajar.fetch-data') }}?nim=${nim}&semester=${semester}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('kehadiran-loading').style.display = 'none';
            document.getElementById('tugas-loading').style.display = 'none';

            document.getElementById('kehadiran-val').textContent = data.kehadiran + '%';
            document.getElementById('tugas-val').textContent = data.nilai_tugas;
            kehadiranIn.value = data.kehadiran;
            tugasIn.value = data.nilai_tugas;

            preview();
        })
        .catch(() => {
            document.getElementById('kehadiran-loading').style.display = 'none';
            document.getElementById('tugas-loading').style.display = 'none';
        });
}

function linearUp(x, a, b) { return x <= a ? 0 : x >= b ? 1 : (x - a) / (b - a); }
function linearDown(x, a, b) { return x <= a ? 1 : x >= b ? 0 : (b - x) / (b - a); }
function triangle(x, a, b, c) {
    if (x <= a || x >= c) return 0;
    if (x === b) return 1;
    return x < b ? (x - a) / (b - a) : (c - x) / (c - b);
}

function preview() {
    const k = +kehadiranIn.value;
    const t = +tugasIn.value;
    const d = +document.getElementById('diskusi').value;

    const f = {
        kR: linearDown(k, 30, 70), kS: triangle(k, 40, 65, 90), kT: linearUp(k, 70, 95),
        tR: linearDown(t, 30, 60), tS: triangle(t, 40, 65, 85), tT: linearUp(t, 70, 90),
        dR: linearDown(d, 25, 55), dS: triangle(d, 35, 60, 85), dT: linearUp(d, 65, 90),
    };

    const rules = [
        { a: Math.min(f.kT, f.tT, f.dT), z: 100 },
        { a: Math.min(f.kT, f.tT, f.dS), z: 90 },
        { a: Math.min(f.kT, f.tT, f.dR), z: 75 },
        { a: Math.min(f.kT, f.tS, f.dT), z: 75 },
        { a: Math.min(f.kS, f.tT, f.dT), z: 75 },
        { a: Math.min(f.kT, f.tR), z: 50 },
        { a: Math.min(f.kS, f.tS, f.dS), z: 50 },
        { a: Math.min(f.kR, f.tT), z: 50 },
        { a: Math.min(Math.max(f.kS, f.kR), f.tR), z: 25 },
        { a: Math.min(f.kR, f.tS), z: 25 },
    ];

    let p = 0, q = 0;
    rules.forEach(r => { if (r.a > 0) { p += r.a * r.z; q += r.a; } });
    const score = q > 0 ? Math.round((p / q) * 100) / 100 : 0;

    document.getElementById('preview-score').textContent = score.toFixed(1);

    const badge = document.getElementById('badge-rekomendasi');
    let cls = '', txt = '';
    if (score >= 75) { cls = 'Sangat_Baik'; txt = 'Sangat Baik'; }
    else if (score >= 55) { cls = 'Baik'; txt = 'Baik'; }
    else if (score >= 35) { cls = 'Cukup'; txt = 'Cukup'; }
    else { cls = 'Kurang'; txt = 'Kurang'; }

    badge.className = 'badge-pill badge-' + cls;
    badge.textContent = '● ' + txt;
}

preview();
</script>
@endpush
