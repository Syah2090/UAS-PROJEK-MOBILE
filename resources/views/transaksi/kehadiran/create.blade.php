@extends('layouts.siakad')
@section('title', 'Input Absensi')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('kelas.index') }}" class="nav-link-item">
        <i class="bi bi-easel2"></i> Kelas
    </a>
    <a href="{{ route('kehadiran.index') }}" class="nav-link-item active">
        <i class="bi bi-calendar-check"></i> Kehadiran
    </a>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('users.index') }}" class="nav-link-item">
        <i class="bi bi-gear"></i> Pengguna
    </a>
    @endif
@endsection

@push('styles')
<style>
    .filter-card { background:#fff; border:1px solid #e9ecef; border-radius:16px; padding:20px; margin-bottom:16px; }
    .form-label-custom { font-size:12px; font-weight:600; color:#6c757d; text-transform:uppercase; letter-spacing:.4px; margin-bottom:5px; display:block; }
    .form-control-custom, .form-select-custom {
        width:100%; padding:9px 13px; font-size:13px; color:#212529;
        background:#f8f9fb; border:1px solid #e2e6ea; border-radius:10px;
        outline:none; transition:all .15s; appearance:none;
    }
    .form-control-custom:focus, .form-select-custom:focus {
        border-color:#1d4ed8; background:#fff; box-shadow:0 0 0 3px rgba(29,78,216,.12);
    }
    .select-wrapper { position:relative; }
    .select-wrapper::after { content:'\F282'; font-family:"bootstrap-icons"; position:absolute; right:12px; top:50%; transform:translateY(-50%); color:#6c757d; font-size:12px; pointer-events:none; }

    .absen-table { width:100%; border-collapse:collapse; font-size:13px; }
    .absen-table thead tr { background:#f8f9fb; }
    .absen-table th { padding:10px 16px; font-size:11px; font-weight:600; color:#6c757d; text-transform:uppercase; letter-spacing:.4px; text-align:left; border-bottom:1px solid #e9ecef; }
    .absen-table td { padding:12px 16px; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
    .absen-table tbody tr:last-child td { border-bottom:none; }
    .absen-table tbody tr:hover td { background:#fafbff; }

    .status-radio { display:none; }
    .status-label {
        display:inline-flex; align-items:center; gap:4px;
        padding:5px 12px; border-radius:100px; font-size:12px; font-weight:500;
        border:1px solid #dee2e6; background:#fff; color:#495057;
        cursor:pointer; transition:all .15s;
        white-space:nowrap;
    }
    .status-radio:checked + .status-label { border-width:2px; }
    input[value="Hadir"]:checked  + .status-label { background:#dcfce7; color:#166534; border-color:#86efac; }
    input[value="Izin"]:checked   + .status-label { background:#dbeafe; color:#1e40af; border-color:#93c5fd; }
    input[value="Sakit"]:checked  + .status-label { background:#fef3c7; color:#92400e; border-color:#fcd34d; }
    input[value="Alpha"]:checked  + .status-label { background:#fee2e2; color:#991b1b; border-color:#fca5a5; }

    .btn-act { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:9px; font-size:13px; text-decoration:none; border:1px solid #dee2e6; background:#fff; color:#495057; transition:all .15s; cursor:pointer; }
    .btn-act:hover { background:#dbeafe; border-color:#1d4ed8; color:#1d4ed8; }
    .btn-act.primary { background:#1d4ed8; color:#fff; border-color:#1d4ed8; }
    .btn-act.primary:hover { background:#1e40af; color:#fff; }

    .info-banner { background:linear-gradient(135deg,#eff6ff,#dbeafe); border:1px solid #bfdbfe; border-radius:12px; padding:14px 18px; margin-bottom:16px; font-size:13px; color:#1e40af; display:flex; align-items:center; gap:10px; }

    .bulk-bar { background:#f8f9fb; border:1px solid #e9ecef; border-radius:10px; padding:10px 16px; margin-bottom:12px; display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .bulk-btn { padding:5px 14px; border-radius:100px; font-size:12px; font-weight:500; border:1px solid; cursor:pointer; transition:all .15s; background:#fff; }
    .bulk-hadir { color:#166534; border-color:#86efac; } .bulk-hadir:hover { background:#dcfce7; }
    .bulk-izin  { color:#1e40af; border-color:#93c5fd; } .bulk-izin:hover  { background:#dbeafe; }
    .bulk-sakit { color:#92400e; border-color:#fcd34d; } .bulk-sakit:hover { background:#fef3c7; }
    .bulk-alpha { color:#991b1b; border-color:#fca5a5; } .bulk-alpha:hover { background:#fee2e2; }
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
            <h5 class="fw-semibold mb-0">Input Absensi</h5>
            <p class="text-muted mb-0" style="font-size:13px">Catat kehadiran mahasiswa per kelas dan tanggal</p>
        </div>
    </div>
    <a href="{{ route('kehadiran.index') }}" class="btn-act">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

{{-- Filter Form --}}
<div class="filter-card">
    <form method="GET" action="{{ route('kehadiran.create') }}" id="filterForm">
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label-custom">Kelas</label>
                <div class="select-wrapper">
                    <select name="kelas_id" class="form-select-custom" onchange="document.getElementById('filterForm').submit()">
                        <option value="">— Pilih Kelas —</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}"
                                {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->kode_kelas }} — {{ $k->mataKuliah->nama_mk ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label-custom">Tanggal</label>
                <input type="date" name="tanggal" class="form-control-custom"
                       value="{{ $tanggal }}"
                       onchange="document.getElementById('filterForm').submit()">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn-act primary w-100 justify-content-center">
                    <i class="bi bi-funnel"></i> Tampilkan
                </button>
            </div>
        </div>
    </form>
</div>

@if($selected)

    {{-- Info Kelas --}}
    <div class="info-banner">
        <i class="bi bi-info-circle-fill" style="font-size:18px;flex-shrink:0"></i>
        <div>
            <strong>{{ $selected->kode_kelas }}</strong> —
            {{ $selected->mataKuliah->nama_mk ?? '—' }} ·
            {{ $selected->dosen->nama ?? '—' }} ·
            {{ $selected->hari }},
            {{ \Carbon\Carbon::parse($selected->jam_mulai)->format('H:i') }}–{{ \Carbon\Carbon::parse($selected->jam_selesai)->format('H:i') }}
            <span style="opacity:.7;margin-left:8px">
                | Tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}</strong>
            </span>
        </div>
    </div>

    @if($mahasiswas->count() > 0)
    <form method="POST" action="{{ route('kehadiran.store') }}">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ $selected->id }}">
        <input type="hidden" name="tanggal"   value="{{ $tanggal }}">

        <div style="background:#fff;border:1px solid #e9ecef;border-radius:16px;overflow:hidden">

            {{-- Bulk actions --}}
            <div class="bulk-bar">
                <span style="font-size:12px;color:#6c757d;font-weight:500">Tandai semua:</span>
                <button type="button" class="bulk-btn bulk-hadir" onclick="setAll('Hadir')">
                    ● Hadir
                </button>
                <button type="button" class="bulk-btn bulk-izin" onclick="setAll('Izin')">
                    ● Izin
                </button>
                <button type="button" class="bulk-btn bulk-sakit" onclick="setAll('Sakit')">
                    ● Sakit
                </button>
                <button type="button" class="bulk-btn bulk-alpha" onclick="setAll('Alpha')">
                    ● Alpha
                </button>
                <span class="ms-auto" style="font-size:12px;color:#6c757d">
                    {{ $mahasiswas->count() }} mahasiswa terdaftar
                </span>
            </div>

            <div style="overflow-x:auto">
                <table class="absen-table">
                    <thead>
                        <tr>
                            <th style="width:36px">#</th>
                            <th>Mahasiswa</th>
                            <th>NIM</th>
                            <th>Program Studi</th>
                            <th>Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswas as $i => $mhs)
                        @php $ex = $existing->get($mhs->nim); @endphp
                        <tr>
                            <td style="color:#adb5bd">{{ $i + 1 }}</td>
                            <td>
                                <input type="hidden" name="absensi[{{ $i }}][mahasiswa_nim]" value="{{ $mhs->nim }}">
                                <div style="display:flex;align-items:center;gap:8px">
                                    <div style="width:30px;height:30px;border-radius:50%;background:#dbeafe;color:#1e40af;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0">
                                        {{ strtoupper(substr($mhs->nama, 0, 2)) }}
                                    </div>
                                    <span style="font-weight:500">{{ $mhs->nama }}</span>
                                </div>
                            </td>
                            <td style="color:#6c757d;font-size:12px">{{ $mhs->nim }}</td>
                            <td style="font-size:12px">{{ $mhs->programStudi->nama_prodi ?? '—' }}</td>
                            <td>
                                <div style="display:flex;gap:5px;flex-wrap:wrap">
                                    @foreach(['Hadir','Izin','Sakit','Alpha'] as $st)
                                    <input type="radio" class="status-radio status-radio-row"
                                           name="absensi[{{ $i }}][status]"
                                           id="st_{{ $mhs->id }}_{{ $st }}"
                                           value="{{ $st }}"
                                           {{ ($ex?->status ?? 'Hadir') === $st ? 'checked' : '' }}>
                                    <label class="status-label" for="st_{{ $mhs->id }}_{{ $st }}">
                                        {{ $st }}
                                    </label>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <input type="text"
                                       name="absensi[{{ $i }}][keterangan]"
                                       class="form-control-custom"
                                       style="min-width:140px"
                                       placeholder="Opsional..."
                                       value="{{ $ex?->keterangan ?? '' }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding:16px 20px;border-top:1px solid #f0f0f0;display:flex;gap:8px;justify-content:flex-end">
                <a href="{{ route('kehadiran.index') }}" class="btn-act">
                    <i class="bi bi-x-lg"></i> Batal
                </a>
                <button type="submit" class="btn-act primary">
                    <i class="bi bi-check-lg"></i> Simpan Absensi
                </button>
            </div>
        </div>
    </form>

    @else
    <div style="background:#fff;border:1px solid #e9ecef;border-radius:16px;padding:48px;text-align:center;color:#adb5bd">
        <i class="bi bi-people" style="font-size:36px;display:block;margin-bottom:10px;opacity:.4"></i>
        <p style="font-size:13px;margin:0">Belum ada mahasiswa terdaftar di kelas ini.</p>
    </div>
    @endif

@else
<div style="background:#fff;border:1px solid #e9ecef;border-radius:16px;padding:60px;text-align:center;color:#adb5bd">
    <i class="bi bi-calendar-check" style="font-size:40px;display:block;margin-bottom:12px;opacity:.3"></i>
    <p style="font-size:14px;margin:0">Pilih kelas dan tanggal untuk mulai input absensi</p>
</div>
@endif

@endsection

@push('scripts')
<script>
function setAll(status) {
    document.querySelectorAll('.status-radio-row').forEach(radio => {
        if (radio.value === status) radio.checked = true;
    });
}
</script>
@endpush