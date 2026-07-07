@extends('layouts.siakad')

@section('title', 'Dashboard')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
<style>
    .sia-dash {
        --ink:        #0b1220;
        --ink-soft:   #4b5872;
        --paper:      #f5f7fb;
        --surface:    #ffffff;
        --line:       #e7eaf2;
        --brand:      #1d4ed8;
        --brand-deep: #0f2a7a;
        --brand-soft: #eaf0ff;
        --gold:       #d9930b;
        --gold-soft:  #fdf3dd;
        --teal:       #0d9488;
        --teal-soft:  #e6faf7;
        --coral:      #e11d48;
        --coral-soft: #fdeaef;
        --green:      #16a34a;
        --green-soft: #eafbf1;
        font-family: 'Inter', system-ui, sans-serif;
        color: var(--ink);
    }
    .sia-dash h1, .sia-dash h2, .sia-dash h3, .sia-dash .font-display {
        font-family: 'Space Grotesk', 'Inter', sans-serif;
    }
    .sia-dash .font-mono { font-family: 'IBM Plex Mono', monospace; }

    /* ══════════ ID CARD WELCOME BANNER ══════════ */
    .id-card {
        position: relative;
        display: flex;
        background: linear-gradient(155deg, var(--brand-deep) 0%, var(--brand) 62%, #3563e9 100%);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 16px 40px -18px rgba(15,42,122,.55);
    }
    .id-card::before {
        content: '';
        position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,.14) 1px, transparent 1px);
        background-size: 16px 16px;
        opacity: .5;
        pointer-events: none;
    }
    .id-main {
        position: relative;
        flex: 1;
        padding: 26px 30px;
        color: #fff;
        min-width: 0;
    }
    .id-eyebrow {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 20px;
        padding: 3px 12px;
        font-size: 10.5px; font-weight: 600;
        letter-spacing: .08em; text-transform: uppercase;
        margin-bottom: 14px;
    }
    .id-name { font-size: 23px; font-weight: 700; line-height: 1.2; margin-bottom: 3px; }
    .id-sub { font-size: 13px; color: rgba(255,255,255,.72); margin-bottom: 18px; }
    .id-meta { display: flex; gap: 10px; flex-wrap: wrap; }
    .id-meta-chip {
        display: flex; align-items: center; gap: 7px;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 10px;
        padding: 6px 12px;
        font-size: 11.5px; color: rgba(255,255,255,.88);
    }
    .id-meta-chip i { font-size: 13px; opacity: .85; }

    .id-stub {
        position: relative;
        width: 216px; flex-shrink: 0;
        border-left: 2px dashed rgba(255,255,255,.28);
        padding: 24px 22px;
        display: flex; flex-direction: column; align-items: center;
        justify-content: center; gap: 12px;
        color: #fff;
    }
    .id-avatar {
        width: 56px; height: 56px; border-radius: 16px;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.3);
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; font-weight: 700;
        letter-spacing: .02em;
    }
    .id-role {
        font-size: 10px; font-weight: 600; letter-spacing: .1em;
        text-transform: uppercase; color: rgba(255,255,255,.75);
    }
    .id-number { font-size: 12px; letter-spacing: .06em; color: rgba(255,255,255,.92); }
    .id-barcode {
        width: 100%; height: 20px; border-radius: 3px;
        background: repeating-linear-gradient(90deg,
            rgba(255,255,255,.9) 0 2px, transparent 2px 4px,
            rgba(255,255,255,.55) 4px 5px, transparent 5px 8px,
            rgba(255,255,255,.9) 8px 9px, transparent 9px 12px);
        opacity: .85;
    }

    @media (max-width: 720px) {
        .id-card { flex-direction: column; }
        .id-stub { width: auto; border-left: none; border-top: 2px dashed rgba(255,255,255,.28); flex-direction: row; padding: 16px 22px; }
    }

    /* ══════════ STAT CARDS ══════════ */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    @media (max-width: 1200px) { .stat-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 640px)  { .stat-grid { grid-template-columns: repeat(2, 1fr); } }

    .stat-card {
        position: relative;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 16px 16px 15px;
        text-decoration: none;
        color: inherit;
        display: flex; flex-direction: column; gap: 10px;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .stat-card::before {
        content: '';
        position: absolute; top: 0; left: 14px; right: 14px;
        height: 3px; border-radius: 0 0 3px 3px;
        background: var(--accent, var(--brand));
        transform: scaleX(0); transform-origin: left;
        transition: transform .18s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 26px -14px rgba(15,23,42,.25);
        border-color: transparent;
        color: inherit;
    }
    .stat-card:hover::before { transform: scaleX(1); }

    .stat-icon {
        width: 38px; height: 38px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 17px;
        background: var(--accent-soft, var(--brand-soft));
        color: var(--accent, var(--brand));
    }
    .stat-label { font-family: 'IBM Plex Mono', monospace; font-size: 10px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: #94a3b8; }
    .stat-value { font-family: 'Space Grotesk', sans-serif; font-size: 25px; font-weight: 700; color: var(--ink); line-height: 1; }
    .stat-trend { font-size: 11px; color: #94a3b8; }
    .stat-trend.up { color: var(--green); font-weight: 600; }

    .sc-blue   { --accent: var(--brand); --accent-soft: var(--brand-soft); }
    .sc-green  { --accent: var(--green); --accent-soft: var(--green-soft); }
    .sc-gold   { --accent: var(--gold);  --accent-soft: var(--gold-soft); }
    .sc-teal   { --accent: var(--teal);  --accent-soft: var(--teal-soft); }
    .sc-coral  { --accent: var(--coral); --accent-soft: var(--coral-soft); }
    .sc-slate  { --accent: #475569; --accent-soft: #f1f5f9; }

    /* ══════════ SECTION CARDS ══════════ */
    .sec-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
    }
    .sec-head {
        padding: 14px 18px;
        border-bottom: 1px solid #f4f5f9;
        display: flex; align-items: center; justify-content: space-between;
        gap: 10px;
    }
    .sec-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 13.5px; font-weight: 600; color: var(--ink);
        display: flex; align-items: center; gap: 8px;
    }
    .sec-title i { font-size: 15px; }
    .sec-badge {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 10px; font-weight: 600;
        padding: 3px 9px; border-radius: 20px;
        background: var(--brand-soft); color: var(--brand-deep);
        white-space: nowrap;
    }
    .sec-body { padding: 16px 18px; }
    .see-all { font-size: 11.5px; color: var(--brand); text-decoration: none; display: flex; align-items: center; gap: 3px; white-space: nowrap; }
    .see-all:hover { text-decoration: underline; }

    .chart-row, .list-row {
        display: grid;
        grid-template-columns: 5fr 4fr 5fr;
        gap: 16px;
        margin-bottom: 16px;
    }
    @media (max-width: 1100px) { .chart-row, .list-row { grid-template-columns: 1fr; } }
    .chart-box { position: relative; height: 210px; }

    /* Prodi bars (fallback list under chart) */
    .prodi-item { margin-bottom: 11px; }
    .prodi-item:last-child { margin-bottom: 0; }
    .prodi-row  { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 5px; }
    .prodi-name { font-size: 12px; font-weight: 500; color: #374151; }
    .prodi-num  { font-family: 'IBM Plex Mono', monospace; font-size: 12px; font-weight: 600; color: var(--brand); }

    /* Generic row list (mahasiswa / kelas / tugas) */
    .row-item {
        display: flex; align-items: center; gap: 11px;
        padding: 9px 0;
        border-bottom: 1px solid #f8f9fa;
    }
    .row-item:last-child { border-bottom: none; padding-bottom: 0; }
    .row-item:first-child { padding-top: 0; }
    .row-av {
        width: 34px; height: 34px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 600; flex-shrink: 0;
    }
    .av-blue   { background: #dbeafe; color: #1e40af; }
    .av-teal   { background: #ccfbf1; color: #065f46; }
    .av-purple { background: #ede9fe; color: #5b21b6; }
    .av-amber  { background: #fef3c7; color: #92400e; }
    .av-coral  { background: #fee2e2; color: #991b1b; }
    .row-info  { flex: 1; min-width: 0; }
    .row-title { font-size: 12.5px; font-weight: 600; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .row-sub   { font-size: 11px; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .row-bdg   { font-size: 10.5px; padding: 2px 8px; border-radius: 20px; font-weight: 500; flex-shrink: 0; }
    .bdg-aktif { background: #dcfce7; color: #166534; }
    .bdg-cuti  { background: #fef9c3; color: #854d0e; }
    .bdg-lulus { background: #dbeafe; color: #1e40af; }
    .row-time  { font-family: 'IBM Plex Mono', monospace; font-size: 10.5px; color: #94a3b8; flex-shrink: 0; }
    .empty-mini { font-size: 12.5px; color: #9ca3af; text-align: center; padding: 26px 0; }

    /* Kehadiran mini strip */
    .att-strip { display: flex; gap: 10px; flex-wrap: wrap; }
    .att-chip {
        flex: 1; min-width: 110px;
        display: flex; align-items: center; gap: 10px;
        background: #fafbfd; border: 1px solid var(--line);
        border-radius: 12px; padding: 10px 12px;
    }
    .att-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }
    .att-val { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 16px; color: var(--ink); line-height: 1; }
    .att-lbl { font-size: 10.5px; color: #94a3b8; margin-top: 2px; }

    /* ══════════ MAHASISWA: quick-access panel ══════════ */
    .quick-panel {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 22px;
        text-align: center;
    }
    .quick-panel .qp-icon {
        width: 46px; height: 46px; border-radius: 13px;
        background: var(--brand-soft); color: var(--brand);
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; margin: 0 auto 12px;
    }
    .quick-panel h3 { font-size: 15px; font-weight: 600; margin-bottom: 4px; }
    .quick-panel p  { font-size: 12.5px; color: var(--ink-soft); max-width: 420px; margin: 0 auto 16px; }
    .qp-links { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; }
    .qp-link {
        display: inline-flex; align-items: center; gap: 6px;
        border: 1px solid var(--line); border-radius: 10px;
        padding: 7px 13px; font-size: 12px; font-weight: 500;
        color: var(--ink); text-decoration: none;
        transition: border-color .15s, color .15s, background .15s;
    }
    .qp-link:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-soft); }
</style>
@endpush

@section('content')
<div class="sia-dash">
@php
    $role         = strtolower(auth()->user()->role);
    $isStaff      = in_array($role, ['admin', 'operator', 'dosen']);
    $isMahasiswa  = $role === 'mahasiswa';

    $roleLabel = match($role) {
        'admin'     => 'Administrator',
        'operator'  => 'Operator',
        'dosen'     => 'Dosen',
        'mahasiswa' => 'Mahasiswa',
        default     => ucfirst($role),
    };

    $initials  = collect(explode(' ', trim(auth()->user()->name)))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
    $cardCode  = 'SIA-' . now()->format('y') . '-' . str_pad(auth()->id(), 4, '0', STR_PAD_LEFT);

    $currentMonth = now()->month;
    $currentYear = now()->year;
    if ($currentMonth >= 8 || $currentMonth <= 1) {
        $currentTerm = 'Ganjil';
        $yearStart = $currentMonth === 1 ? $currentYear - 1 : $currentYear;
        $yearEnd = $yearStart + 1;
        $prevTerm = 'Genap ' . ($yearStart - 1) . '/' . $yearStart;
        $nextTerm = 'Genap ' . $yearStart . '/' . $yearEnd;
    } else {
        $currentTerm = 'Genap';
        $yearStart = $currentYear - 1;
        $yearEnd = $currentYear;
        $prevTerm = 'Ganjil ' . $yearStart . '/' . $yearEnd;
        $nextTerm = 'Ganjil ' . $yearEnd . '/' . ($yearEnd + 1);
    }
    $currentAcademicYear = $currentTerm . ' ' . $yearStart . '/' . $yearEnd;

    $avColors = ['av-blue','av-teal','av-purple','av-amber','av-coral'];
@endphp

{{-- ══ WELCOME BANNER — kartu akademik digital ══ --}}
<div class="id-card">
    <div class="id-main">
        <div class="id-eyebrow"><i class="bi bi-mortarboard-fill"></i> Sistem Informasi Akademik</div>
        <div class="id-name">Selamat datang, {{ auth()->user()->name }} 👋</div>
        <p class="id-sub">Berikut ringkasan data akademik hari ini.</p>
        <div class="id-meta">
            <div class="id-meta-chip"><i class="bi bi-calendar3"></i> {{ now()->translatedFormat('l, d F Y') }}</div>
            <div class="id-meta-chip"><i class="bi bi-clock"></i> {{ $currentAcademicYear }}</div>
        </div>
    </div>
    <div class="id-stub">
        <div class="id-avatar">{{ strtoupper($initials) ?: 'SA' }}</div>
        <div style="text-align:center">
            <div class="id-role">{{ $roleLabel }}</div>
            <div class="id-number font-mono">{{ $cardCode }}</div>
        </div>
        <div class="id-barcode"></div>
    </div>
</div>

{{-- ══ STAT CARDS ══ --}}
<div class="stat-grid">

    @if ($isStaff)
    <a href="{{ route('data-mahasiswa') }}" class="stat-card sc-blue">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div>
            <div class="stat-label">Mahasiswa</div>
            <div class="stat-value">{{ $stats['mahasiswa'] }}</div>
        </div>
        <div class="stat-trend up"><i class="bi bi-arrow-up-short"></i> {{ $stats['mahasiswa_aktif'] }} aktif</div>
    </a>

    <a href="{{ route('dosen.index') }}" class="stat-card sc-green">
        <div class="stat-icon"><i class="bi bi-person-badge-fill"></i></div>
        <div>
            <div class="stat-label">Dosen</div>
            <div class="stat-value">{{ $stats['dosen'] }}</div>
        </div>
        <div class="stat-trend">Terdaftar</div>
    </a>
    @endif

    <a href="{{ route('mata-kuliah.index') }}" class="stat-card sc-gold">
        <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
        <div>
            <div class="stat-label">Mata Kuliah</div>
            <div class="stat-value">{{ $stats['mata_kuliah'] }}</div>
        </div>
        <div class="stat-trend">Tersedia</div>
    </a>

    @if ($isStaff)
    <a href="{{ route('program-studi.index') }}" class="stat-card sc-gold">
        <div class="stat-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="stat-label">Prodi</div>
            <div class="stat-value">{{ $stats['program_studi'] }}</div>
        </div>
        <div class="stat-trend">Program studi</div>
    </a>

    <a href="{{ route('ruang.index') }}" class="stat-card sc-teal">
        <div class="stat-icon"><i class="bi bi-door-open-fill"></i></div>
        <div>
            <div class="stat-label">Ruang</div>
            <div class="stat-value">{{ $stats['ruang'] }}</div>
        </div>
        <div class="stat-trend">Tersedia</div>
    </a>
    @endif

    @if ($role === 'admin')
    <a href="{{ route('users.index') }}" class="stat-card sc-slate">
        <div class="stat-icon"><i class="bi bi-person-gear"></i></div>
        <div>
            <div class="stat-label">Pengguna</div>
            <div class="stat-value">{{ $stats['users'] }}</div>
        </div>
        <div class="stat-trend">Akun aktif</div>
    </a>
    @endif

    @if ($isMahasiswa)
    <a href="{{ route('krs.mahasiswa') }}" class="stat-card sc-blue">
        <div class="stat-icon"><i class="bi bi-card-checklist"></i></div>
        <div>
            <div class="stat-label">KRS Saya</div>
            <div class="stat-value">{{ $stats['krs_saya'] ?? '—' }}</div>
        </div>
        <div class="stat-trend">Kartu rencana studi</div>
    </a>

    <a href="{{ route('kelas.saya') }}" class="stat-card sc-teal">
        <div class="stat-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="stat-label">Kelas Saya</div>
            <div class="stat-value">{{ $stats['kelas_saya'] ?? '—' }}</div>
        </div>
        <div class="stat-trend">Kelas aktif</div>
    </a>

    <a href="{{ route('kehadiran.mahasiswa') }}" class="stat-card sc-green">
        <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
        <div>
            <div class="stat-label">Kehadiran Saya</div>
            <div class="stat-value">{{ $stats['kehadiran_saya'] ?? '—' }}</div>
        </div>
        <div class="stat-trend">Semester ini</div>
    </a>

    <a href="{{ route('tugas.mahasiswa') }}" class="stat-card sc-gold">
        <div class="stat-icon"><i class="bi bi-journal-text"></i></div>
        <div>
            <div class="stat-label">Tugas Saya</div>
            <div class="stat-value">{{ $stats['tugas_saya'] ?? '—' }}</div>
        </div>
        <div class="stat-trend">
            {{ ($stats['tugas_saya'] ?? 0) > 0 ? 'Sudah dikumpulkan' : 'Belum ada tugas dikumpulkan' }}
        </div>
    </a>

    <a class="stat-card sc-purple">
        <div class="stat-icon"><i class="bi bi-mortarboard"></i></div>
        <div>
            <div class="stat-label">Status Semester Depan</div>
            <div class="stat-value">{{ $stats['semester_depan'] ?? '—' }}</div>
        </div>
    </a>

    <a href="{{ route('nilai.mahasiswa') }}" class="stat-card sc-coral">
        <div class="stat-icon"><i class="bi bi-clipboard-check"></i></div>
        <div>
            <div class="stat-label">Nilai Saya</div>
            <div class="stat-value">{{ $stats['nilai_saya'] ?? '—' }}</div>
        </div>
        <div class="stat-trend">Lihat rekap nilai</div>
    </a>
    @endif

</div>

@if ($isStaff)
{{-- ══ KEHADIRAN MINGGU INI ══ --}}
<div class="sec-card" style="margin-bottom:16px">
    <div class="sec-head">
        <div class="sec-title" style="color:var(--brand)"><i class="bi bi-calendar-week"></i> Kehadiran Minggu Ini</div>
    </div>
    <div class="sec-body">
        <div class="att-strip">
            <div class="att-chip">
                <span class="att-dot" style="background:var(--green)"></span>
                <div><div class="att-val">{{ $kehadiran_stats['Hadir'] }}</div><div class="att-lbl">Hadir</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:#3b82f6"></span>
                <div><div class="att-val">{{ $kehadiran_stats['Izin'] }}</div><div class="att-lbl">Izin</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--gold)"></span>
                <div><div class="att-val">{{ $kehadiran_stats['Sakit'] }}</div><div class="att-lbl">Sakit</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--coral)"></span>
                <div><div class="att-val">{{ $kehadiran_stats['Alpha'] }}</div><div class="att-lbl">Alpha</div></div>
            </div>
        </div>
    </div>
</div>

{{-- ══ CHART ROW ══ --}}
<div class="chart-row">

    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:var(--brand)"><i class="bi bi-bar-chart-fill"></i> Mahasiswa per Prodi</div>
            <span class="sec-badge">Top 5</span>
        </div>
        <div class="sec-body">
            @if($mahasiswa_per_prodi->count())
                <div class="chart-box"><canvas id="chartProdi"></canvas></div>
            @else
                <p class="empty-mini">Belum ada data.</p>
            @endif
        </div>
    </div>

    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:var(--green)"><i class="bi bi-pie-chart-fill"></i> Status Mahasiswa</div>
        </div>
        <div class="sec-body">
            <div class="chart-box" style="height:170px"><canvas id="chartStatus"></canvas></div>
        </div>
    </div>

    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:var(--gold)"><i class="bi bi-graph-up"></i> Distribusi Nilai</div>
        </div>
        <div class="sec-body">
            @if($distribusi_nilai->count())
                <div class="chart-box"><canvas id="chartNilai"></canvas></div>
            @else
                <p class="empty-mini">Belum ada data nilai.</p>
            @endif
        </div>
    </div>

</div>

{{-- ══ LIST ROW ══ --}}
<div class="list-row">

    {{-- Mahasiswa Terbaru --}}
    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:#d97706"><i class="bi bi-clock-history"></i> Mahasiswa Terbaru</div>
            <a href="{{ route('data-mahasiswa') }}" class="see-all">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="sec-body">
            @forelse($mahasiswa_terbaru as $i => $mhs)
                @php
                    $bdg = match($mhs->status) {
                        'Aktif' => 'bdg-aktif',
                        'Cuti'  => 'bdg-cuti',
                        default => 'bdg-lulus',
                    };
                @endphp
                <div class="row-item">
                    <div class="row-av {{ $avColors[$i % count($avColors)] }}">{{ strtoupper(substr($mhs->nama, 0, 2)) }}</div>
                    <div class="row-info">
                        <div class="row-title">{{ $mhs->nama }}</div>
                        <div class="row-sub">{{ $mhs->nim }} · {{ $mhs->programStudi->nama_prodi ?? '—' }}</div>
                    </div>
                    <span class="row-bdg {{ $bdg }}">{{ $mhs->status }}</span>
                </div>
            @empty
                <p class="empty-mini">Belum ada data.</p>
            @endforelse
        </div>
    </div>

    {{-- Kelas Aktif Terbaru --}}
    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:var(--teal)"><i class="bi bi-easel2-fill"></i> Kelas Aktif Terbaru</div>
        </div>
        <div class="sec-body">
            @forelse($kelas_terbaru as $i => $kls)
                <div class="row-item">
                    <div class="row-av {{ $avColors[$i % count($avColors)] }}"><i class="bi bi-easel2"></i></div>
                    <div class="row-info">
                        <div class="row-title">{{ $kls->mataKuliah->nama_mk ?? $kls->mataKuliah->nama ?? $kls->kode_kelas }}</div>
                        <div class="row-sub">{{ $kls->dosen->nama ?? '—' }} · {{ $kls->hari ?? '—' }}</div>
                    </div>
                    <span class="row-time">{{ $kls->jam_mulai ?? '' }}</span>
                </div>
            @empty
                <p class="empty-mini">Belum ada kelas aktif.</p>
            @endforelse
        </div>
    </div>

    {{-- Tugas Deadline Terdekat --}}
    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:var(--coral)"><i class="bi bi-hourglass-split"></i> Deadline Terdekat</div>
        </div>
        <div class="sec-body">
            @forelse($tugas_deadline as $i => $tgs)
                <div class="row-item">
                    <div class="row-av {{ $avColors[$i % count($avColors)] }}"><i class="bi bi-journal-text"></i></div>
                    <div class="row-info">
                        <div class="row-title">{{ $tgs->judul_tugas }}</div>
                        <div class="row-sub">{{ $tgs->kelas->mataKuliah->nama_mk ?? $tgs->kelas->kode_kelas ?? '—' }}</div>
                    </div>
                    <span class="row-time">{{ optional($tgs->tgl_deadline)->format('d M') }}</span>
                </div>
            @empty
                <p class="empty-mini">Tidak ada deadline mendatang.</p>
            @endforelse
        </div>
    </div>

</div>
@endif

@if ($isMahasiswa)
{{-- ══ KEHADIRAN SAYA MINGGU INI ══ --}}
<div class="sec-card" style="margin-bottom:16px">
    <div class="sec-head">
        <div class="sec-title" style="color:var(--brand)"><i class="bi bi-calendar-week"></i> Kehadiran Saya Minggu Ini</div>
    </div>
    <div class="sec-body">
        <div class="att-strip">
            <div class="att-chip">
                <span class="att-dot" style="background:var(--green)"></span>
                <div><div class="att-val">{{ $kehadiran_stats_saya['Hadir'] }}</div><div class="att-lbl">Hadir</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:#3b82f6"></span>
                <div><div class="att-val">{{ $kehadiran_stats_saya['Izin'] }}</div><div class="att-lbl">Izin</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--gold)"></span>
                <div><div class="att-val">{{ $kehadiran_stats_saya['Sakit'] }}</div><div class="att-lbl">Sakit</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--coral)"></span>
                <div><div class="att-val">{{ $kehadiran_stats_saya['Alpha'] }}</div><div class="att-lbl">Alpha</div></div>
            </div>
        </div>
    </div>
</div>

{{-- ══ DEADLINE TUGAS SAYA ══ --}}
<div class="sec-card" style="margin-bottom:16px">
    <div class="sec-head">
        <div class="sec-title" style="color:var(--coral)"><i class="bi bi-hourglass-split"></i> Deadline Tugas Saya</div>
        <a href="{{ route('tugas.mahasiswa') }}" class="see-all">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="sec-body">
        @forelse($tugas_deadline_saya as $i => $tgs)
            <div class="row-item">
                <div class="row-av {{ $avColors[$i % count($avColors)] }}"><i class="bi bi-journal-text"></i></div>
                <div class="row-info">
                    <div class="row-title">{{ $tgs->judul_tugas }}</div>
                    <div class="row-sub">{{ $tgs->kelas->mataKuliah->nama_mk ?? $tgs->kelas->kode_kelas ?? '—' }}</div>
                </div>
                <span class="row-time">{{ optional($tgs->tgl_deadline)->format('d M') }}</span>
            </div>
        @empty
            <p class="empty-mini">Tidak ada deadline mendatang. Semua tugas beres 🎉</p>
        @endforelse
    </div>
</div>

{{-- ══ STATISTIK NILAI SAYA ══ --}}
<div class="sec-card" style="margin-bottom:16px">
    <div class="sec-head">
        <div class="sec-title" style="color:var(--gold)"><i class="bi bi-graph-up"></i> Statistik Nilai Saya</div>
        <a href="{{ route('nilai.mahasiswa') }}" class="see-all">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="sec-body">
        <div class="att-strip" style="margin-bottom:16px">
            <div class="att-chip">
                <span class="att-dot" style="background:var(--brand)"></span>
                <div><div class="att-val">{{ number_format($nilai_stats_saya['ipk'] ?? 0, 2) }}</div><div class="att-lbl">IPK</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--gold)"></span>
                <div><div class="att-val">{{ $nilai_stats_saya['sks_pct'] ?? 0 }}%</div><div class="att-lbl">SKS Lulus</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--green)"></span>
                <div><div class="att-val">{{ $nilai_stats_saya['lulus'] }}</div><div class="att-lbl">Lulus</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--coral)"></span>
                <div><div class="att-val">{{ $nilai_stats_saya['tidak_lulus'] }}</div><div class="att-lbl">Tidak Lulus</div></div>
            </div>
        </div>
        @if($distribusi_nilai_saya->count())
            <div class="chart-box" style="height:180px"><canvas id="chartNilaiSaya"></canvas></div>
        @else
            <p class="empty-mini">Belum ada nilai yang keluar.</p>
        @endif
    </div>
</div>

{{-- ══ PANEL AKSES CEPAT — MAHASISWA ══ --}}
<div class="quick-panel">
    <div class="qp-icon"><i class="bi bi-compass"></i></div>
    <h3>Jelajahi menu perkuliahanmu</h3>
    <p>Gunakan kartu di atas atau tautan cepat berikut untuk memantau KRS, kehadiran, tugas, dan nilai kamu semester ini.</p>
    <div class="qp-links">
        <a href="{{ route('krs.mahasiswa') }}" class="qp-link"><i class="bi bi-card-checklist"></i> KRS Saya</a>
        <a href="{{ route('kehadiran.mahasiswa') }}" class="qp-link"><i class="bi bi-calendar-check"></i> Kehadiran Saya</a>
        <a href="{{ route('tugas.mahasiswa') }}" class="qp-link"><i class="bi bi-journal-text"></i> Tugas Saya</a>
        <a href="{{ route('nilai.mahasiswa') }}" class="qp-link"><i class="bi bi-clipboard-check"></i> Nilai Saya</a>
        <a href="{{ route('mata-kuliah.index') }}" class="qp-link"><i class="bi bi-book"></i> Mata Kuliah</a>
    </div>
</div>
@endif

</div>
@endsection

@if ($isStaff ?? false)
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    const inkSoft = '#94a3b8';
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 11.5;
    Chart.defaults.color = inkSoft;

    @if($mahasiswa_per_prodi->count())
    new Chart(document.getElementById('chartProdi'), {
        type: 'bar',
        data: {
            labels: @json($mahasiswa_per_prodi->pluck('nama_prodi')),
            datasets: [{
                data: @json($mahasiswa_per_prodi->pluck('mahasiswa_count')),
                backgroundColor: '#1d4ed8',
                borderRadius: 6,
                maxBarThickness: 26,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } },
                y: { grid: { display: false } }
            }
        }
    });
    @endif

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Cuti', 'Lulus'],
            datasets: [{
                data: [
                    {{ $mahasiswa_status['Aktif'] ?? 0 }},
                    {{ $mahasiswa_status['Cuti'] ?? 0 }},
                    {{ $mahasiswa_status['Lulus'] ?? 0 }}
                ],
                backgroundColor: ['#16a34a', '#d9930b', '#1d4ed8'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, boxHeight: 8, padding: 12 } } }
        }
    });

    @if($distribusi_nilai->count())
    new Chart(document.getElementById('chartNilai'), {
        type: 'bar',
        data: {
            labels: @json($distribusi_nilai->pluck('grade')),
            datasets: [{
                data: @json($distribusi_nilai->pluck('total')),
                backgroundColor: '#d9930b',
                borderRadius: 6,
                maxBarThickness: 30,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
            }
        }
    });
    @endif
})();
</script>
@endpush
@endif

@if ($isMahasiswa ?? false)
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    const inkSoft = '#94a3b8';
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 11.5;
    Chart.defaults.color = inkSoft;

    @if($distribusi_nilai_saya->count())
    new Chart(document.getElementById('chartNilaiSaya'), {
        type: 'bar',
        data: {
            labels: @json($distribusi_nilai_saya->pluck('grade')),
            datasets: [{
                data: @json($distribusi_nilai_saya->pluck('total')),
                backgroundColor: '#d9930b',
                borderRadius: 6,
                maxBarThickness: 30,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
            }
        }
    });
    @endif
})();
</script>
@endpush
@endif