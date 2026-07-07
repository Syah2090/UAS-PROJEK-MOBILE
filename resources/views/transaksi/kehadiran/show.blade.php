@extends('layouts.siakad')
@section('title', 'Detail Absensi')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item">
        <i class="bi bi-speedometer2"></i> Dashboard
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
    .detail-card { background:#fff; border:1px solid #e9ecef; border-radius:16px; overflow:hidden; margin-bottom:16px; }
    .detail-card-header { padding:14px 20px; border-bottom:1px solid #f0f0f0; display:flex; align-items:center; gap:10px; }
    .detail-card-icon { width:32px; height:32px; border-radius:9px; background:#dbeafe; display:flex; align-items:center; justify-content:center; }
    .detail-card-icon i { color:#1d4ed8; font-size:14px; }
    .detail-card-title { font-size:13px; font-weight:600; color:#212529; }

    .rekap-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; padding:16px 20px; }
    .rekap-box { border-radius:10px; padding:12px 14px; text-align:center; }
    .rekap-val { font-size:24px; font-weight:700; }
    .rekap-lbl { font-size:10px; text-transform:uppercase; letter-spacing:.05em; margin-top:3px; }
    .rb-hadir { background:#dcfce7; color:#166534; }
    .rb-izin  { background:#dbeafe; color:#1e40af; }
    .rb-sakit { background:#fef3c7; color:#92400e; }
    .rb-alpha { background:#fee2e2; color:#991b1b; }

    .absen-table { width:100%; border-collapse:collapse; font-size:13px; }
    .absen-table th { padding:10px 16px; font-size:11px; font-weight:600; color:#6c757d; text-transform:uppercase; background:#f8f9fb; border-bottom:1px solid #e9ecef; text-align:left; }
    .absen-table td { padding:12px 16px; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
    .absen-table tbody tr:last-child td { border-bottom:none; }
    .absen-table tbody tr:hover td { background:#fafbff; }

    .badge-status { font-size:11px; font-weight:500; padding:3px 10px; border-radius:100px; display:inline-flex; align-items:center; gap:4px; }
    .bs-Hadir { background:#dcfce7; color:#166534; }
    .bs-Izin  { background:#dbeafe; color:#1e40af; }
    .bs-Sakit { background:#fef3c7; color:#92400e; }
    .bs-Alpha { background:#fee2e2; color:#991b1b; }

    .btn-act { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:9px; font-size:13px; text-decoration:none; border:1px solid #dee2e6; background:#fff; color:#495057; transition:all .15s; cursor:pointer; }
    .btn-act:hover { background:#dbeafe; border-color:#1d4ed8; color:#1d4ed8; }
    .btn-act.primary { background:#1d4ed8; color:#fff; border-color:#1d4ed8; }
    .btn-act.primary:hover { background:#1e40af; color:#fff; }
    .btn-act.danger { color:#dc3545; }
    .btn-act.danger:hover { background:#fee2e2; border-color:#dc3545; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div style="width:42px;height:42px;background:#dbeafe;border-radius:12px;display:flex;align-items:center;justify-content:center">
            <i class="bi bi-calendar-check-fill" style="font-size:20px;color:#1d4ed8"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Detail Absensi</h5>
            <p class="text-muted mb-0" style="font-size:13px">
                {{ $kelas->kode_kelas }} —
                {{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}
            </p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('kehadiran.create', ['kelas_id' => $kelas->id, 'tanggal' => $tanggal]) }}"
           class="btn-act primary">
            <i class="bi bi-pencil"></i> Edit Absensi
        </a>
        <a href="{{ route('kehadiran.rekap', $kelas->id) }}" class="btn-act">
            <i class="bi bi-bar-chart"></i> Rekap
        </a>
        <a href="{{ route('kehadiran.index') }}" class="btn-act">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- Info Kelas --}}
<div class="detail-card">
    <div class="detail-card-header">
        <div class="detail-card-icon"><i class="bi bi-easel2"></i></div>
        <div class="detail-card-title">Info Kelas</div>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:0">
        @foreach([['Kode Kelas',$kelas->kode_kelas],['Mata Kuliah',$kelas->mataKuliah->nama_mk??'—'],['Dosen',$kelas->dosen->nama??'—'],['Ruangan',$kelas->ruangan->nama_ruangan??'—']] as [$label,$val])
        <div style="padding:12px 20px;border-right:1px solid #f0f0f0;min-width:180px;flex:1">
            <div style="font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:4px">{{ $label }}</div>
            <div style="font-size:13px;font-weight:600;color:#212529">{{ $val }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- Rekap --}}
<div class="detail-card">
    <div class="detail-card-header">
        <div class="detail-card-icon"><i class="bi bi-pie-chart"></i></div>
        <div class="detail-card-title">Rekap Kehadiran</div>
    </div>
    <div class="rekap-grid">
        <div class="rekap-box rb-hadir">
            <div class="rekap-val">{{ $rekap['hadir'] }}</div>
            <div class="rekap-lbl">Hadir</div>
        </div>
        <div class="rekap-box rb-izin">
            <div class="rekap-val">{{ $rekap['izin'] }}</div>
            <div class="rekap-lbl">Izin</div>
        </div>
        <div class="rekap-box rb-sakit">
            <div class="rekap-val">{{ $rekap['sakit'] }}</div>
            <div class="rekap-lbl">Sakit</div>
        </div>
        <div class="rekap-box rb-alpha">
            <div class="rekap-val">{{ $rekap['alpha'] }}</div>
            <div class="rekap-lbl">Alpha</div>
        </div>
    </div>
</div>

{{-- Tabel --}}
<div class="detail-card">
    <div class="detail-card-header" style="justify-content:space-between">
        <div style="display:flex;align-items:center;gap:10px">
            <div class="detail-card-icon"><i class="bi bi-people"></i></div>
            <div class="detail-card-title">Daftar Kehadiran</div>
        </div>
        <span style="font-size:12px;color:#6c757d">{{ $rekap['total'] }} mahasiswa</span>
    </div>
    <div style="overflow-x:auto">
        <table class="absen-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mahasiswa</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Waktu Absen</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kehadiran as $item)
                <tr>
                    <td style="color:#adb5bd">{{ $loop->iteration }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="width:30px;height:30px;border-radius:50%;background:#dbeafe;color:#1e40af;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0">
                                {{ strtoupper(substr($item->mahasiswa->nama??'MH',0,2)) }}
                            </div>
                            <span style="font-weight:500">{{ $item->mahasiswa->nama ?? '—' }}</span>
                        </div>
                    </td>
                    <td style="color:#6c757d;font-size:12px">{{ $item->mahasiswa->nim ?? '—' }}</td>
                    <td style="font-size:12px">{{ $item->mahasiswa->programStudi->nama_prodi ?? '—' }}</td>
                    <td>
                        <span class="badge-status bs-{{ $item->status }}">
                            ● {{ $item->status }}
                        </span>
                    </td>
                    <td style="color:#6c757d;font-size:12px">{{ $item->keterangan ?: 'Tidak ada keterangan' }}</td>
                    <td style="color:#6c757d;font-size:12px">
                        {{ $item->tgl_absen ? \Carbon\Carbon::parse($item->tgl_absen)->format('H:i') : '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:#adb5bd">
                        Belum ada data absensi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection