@extends('layouts.siakad')

@section('title', 'Dashboard')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; }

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
    --purple:     #7c3aed;
    --purple-soft:#ede9fe;
    --shadow:     0 4px 24px rgba(0,0,0,.06);
    font-family: 'Inter', system-ui, sans-serif;
    color: var(--ink);
}
.sia-dash.dark {
    --ink:        #e8edf5;
    --ink-soft:   #8b9ab5;
    --paper:      #0d111c;
    --surface:    #141b2b;
    --line:       #1f2942;
    --brand-soft: #0f1f4a;
    --gold-soft:  #2d240c;
    --teal-soft:  #0d2424;
    --coral-soft: #2d0e16;
    --green-soft:#0d2418;
    --purple-soft:#1f1242;
    --shadow:     0 4px 24px rgba(0,0,0,.3);
}
.sia-dash .font-display { font-family: 'Space Grotesk', 'Inter', sans-serif; }
.sia-dash .font-mono { font-family: 'IBM Plex Mono', monospace; }

/* ══ THEME TOGGLE ══ */
.theme-toggle {
    position: fixed; bottom: 24px; right: 24px;
    z-index: 999;
    width: 44px; height: 44px;
    border: none; border-radius: 14px;
    background: var(--surface);
    border: 1px solid var(--line);
    color: var(--ink-soft);
    font-size: 18px;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all .25s;
    box-shadow: var(--shadow);
}
.theme-toggle:hover {
    background: var(--brand);
    color: #fff;
    border-color: var(--brand);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(29,78,216,.25);
}

/* ══ ID CARD — WELCOME BANNER ══ */
.id-card {
    position: relative;
    display: flex;
    background: linear-gradient(155deg, var(--brand-deep) 0%, var(--brand) 62%, #3563e9 100%);
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 22px;
    box-shadow: 0 16px 40px -18px rgba(15,42,122,.55);
    animation: idIn .7s ease both;
}
@keyframes idIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.id-card::before {
    content: '';
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,.14) 1px, transparent 1px);
    background-size: 16px 16px;
    opacity: .5;
    pointer-events: none;
}
.id-card::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,.04) 50%, transparent 100%);
    animation: shimmerSlide 4s ease-in-out infinite;
    pointer-events: none;
}
@keyframes shimmerSlide {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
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
/* Floating particles inside id-card */
.id-particles {
    position: absolute; inset: 0;
    pointer-events: none;
    overflow: hidden;
}
.id-particle {
    position: absolute;
    width: 4px; height: 4px;
    background: rgba(255,255,255,.3);
    border-radius: 50%;
    animation: idParticleFloat linear infinite;
}
@keyframes idParticleFloat {
    0%   { transform: translateY(100%) translateX(0); opacity: 0; }
    10%  { opacity: 1; }
    90%  { opacity: 1; }
    100% { transform: translateY(-100%) translateX(30px); opacity: 0; }
}

@media (max-width: 720px) {
    .id-card { flex-direction: column; }
    .id-stub { width: auto; border-left: none; border-top: 2px dashed rgba(255,255,255,.28); flex-direction: row; padding: 16px 22px; }
}

/* ══ GREETING BADGE ══ */
.greet-badge {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11px; font-weight: 600;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 20px;
    padding: 3px 12px;
    color: rgba(255,255,255,.9);
}

/* ══ STAT CARDS ══ */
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
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease, background .25s;
    animation: statIn .4s ease both;
    animation-delay: calc(var(--i) * .05s);
}
@keyframes statIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
.stat-card::before {
    content: '';
    position: absolute; top: 0; left: 14px; right: 14px;
    height: 3px; border-radius: 0 0 3px 3px;
    background: var(--accent, var(--brand));
    transform: scaleX(0); transform-origin: left;
    transition: transform .25s ease;
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow);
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

.stat-value .counter { display: inline-block; }

.sc-blue   { --accent: var(--brand); --accent-soft: var(--brand-soft); }
.sc-green  { --accent: var(--green); --accent-soft: var(--green-soft); }
.sc-gold   { --accent: var(--gold);  --accent-soft: var(--gold-soft); }
.sc-teal   { --accent: var(--teal);  --accent-soft: var(--teal-soft); }
.sc-coral  { --accent: var(--coral); --accent-soft: var(--coral-soft); }
.sc-purple { --accent: var(--purple); --accent-soft: var(--purple-soft); }
.sc-slate  { --accent: #475569; --accent-soft: #f1f5f9; }

/* ══ SECTION CARDS ══ */
.sec-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
}
.sec-head {
    padding: 14px 18px;
    border-bottom: 1px solid var(--line);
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

/* Prodi bars */
.prodi-item { margin-bottom: 11px; }
.prodi-item:last-child { margin-bottom: 0; }
.prodi-row  { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 5px; }
.prodi-name { font-size: 12px; font-weight: 500; color: var(--ink); }
.prodi-num  { font-family: 'IBM Plex Mono', monospace; font-size: 12px; font-weight: 600; color: var(--brand); }

.bar-track { height: 6px; background: #f1f5f9; border-radius: 4px; overflow: hidden; }
.dark .bar-track { background: #1f2942; }
.bar-fill {
    height: 100%;
    border-radius: 4px;
    background: linear-gradient(90deg, var(--brand), #60a5fa);
    transition: width .8s cubic-bezier(.22,1,.36,1);
    width: 0;
}

/* Lists */
.row-item {
    display: flex; align-items: center; gap: 11px;
    padding: 9px 0;
    border-bottom: 1px solid var(--line);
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
.row-title { font-size: 12.5px; font-weight: 600; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.row-sub   { font-size: 11px; color: var(--ink-soft); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.row-bdg   { font-size: 10.5px; padding: 2px 8px; border-radius: 20px; font-weight: 500; flex-shrink: 0; }
.bdg-aktif { background: #dcfce7; color: #166534; }
.bdg-cuti  { background: #fef9c3; color: #854d0e; }
.bdg-lulus { background: #dbeafe; color: #1e40af; }
.row-time  { font-family: 'IBM Plex Mono', monospace; font-size: 10.5px; color: var(--ink-soft); flex-shrink: 0; }
.empty-mini { font-size: 12.5px; color: #9ca3af; text-align: center; padding: 26px 0; }

/* Attendance chips */
.att-strip { display: flex; gap: 10px; flex-wrap: wrap; }
.att-chip {
    flex: 1; min-width: 110px;
    display: flex; align-items: center; gap: 10px;
    background: var(--surface); border: 1px solid var(--line);
    border-radius: 12px; padding: 10px 12px;
}
.att-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }
.att-val { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 16px; color: var(--ink); line-height: 1; }
.att-lbl { font-size: 10.5px; color: var(--ink-soft); margin-top: 2px; }

/* Quick panel */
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
.quick-panel h3 { font-size: 15px; font-weight: 600; margin-bottom: 4px; color: var(--ink); }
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

/* deadline countdown */
.countdown-tag {
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 20px;
    font-weight: 600;
    font-family: 'IBM Plex Mono', monospace;
    flex-shrink: 0;
}
.cd-urgent { background: #fee2e2; color: #991b1b; }
.cd-soon   { background: #fef9c3; color: #854d0e; }
.cd-ok     { background: #dcfce7; color: #166534; }
</style>
@endpush

@section('content')
<div class="sia-dash" id="appDash">
@php
    $role         = strtolower(auth()->user()->role);
    $isStaff      = in_array($role, ['admin', 'operator', 'dosen']);
    $isMahasiswa  = $role === 'mahasiswa';
    $isEditable   = in_array($role, ['admin', 'operator']);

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
    } else {
        $currentTerm = 'Genap';
        $yearStart = $currentYear - 1;
        $yearEnd = $currentYear;
    }
    $currentAcademicYear = $currentTerm . ' ' . $yearStart . '/' . $yearEnd;

    $avColors = ['av-blue','av-teal','av-purple','av-amber','av-coral'];

    $hour = now()->hour;
    if ($hour < 11) $greeting = 'Selamat Pagi';
    elseif ($hour < 15) $greeting = 'Selamat Siang';
    elseif ($hour < 18) $greeting = 'Selamat Sore';
    else $greeting = 'Selamat Malam';
@endphp

{{-- ══ WELCOME BANNER ══ --}}
<div class="id-card">
    <div class="id-particles" id="idParticles"></div>
    <div class="id-main">
        <div class="id-eyebrow"><i class="bi bi-mortarboard-fill"></i> Sistem Informasi Akademik</div>
        <div class="id-name">{{ $greeting }}, {{ auth()->user()->name }} <span class="greet-badge" id="liveClock"><i class="bi bi-clock"></i> {{ now()->format('H:i:s') }}</span></div>
        <p class="id-sub">Berikut ringkasan data akademik hari ini.</p>
        <div class="id-meta">
            <div class="id-meta-chip"><i class="bi bi-calendar3"></i> <span id="liveDate">{{ now()->translatedFormat('l, d F Y') }}</span></div>
            <div class="id-meta-chip"><i class="bi bi-mortarboard"></i> {{ $currentAcademicYear }}</div>
            <div class="id-meta-chip"><i class="bi bi-person-badge"></i> {{ $roleLabel }}</div>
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
<div class="stat-grid" id="statGrid">

    @if ($isStaff && ($settings['staff_stat_mahasiswa'] ?? true))
    <a href="{{ route('data-mahasiswa') }}" class="stat-card sc-blue" style="--i:1">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div>
            <div class="stat-label">Mahasiswa</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['mahasiswa'] }}">0</span></div>
        </div>
        <div class="stat-trend up"><i class="bi bi-arrow-up-short"></i> {{ $stats['mahasiswa_aktif'] }} aktif</div>
    </a>
    @endif

    @if ($isStaff && ($settings['staff_stat_dosen'] ?? true))
    <a href="{{ route('dosen.index') }}" class="stat-card sc-green" style="--i:2">
        <div class="stat-icon"><i class="bi bi-person-badge-fill"></i></div>
        <div>
            <div class="stat-label">Dosen</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['dosen'] }}">0</span></div>
        </div>
        <div class="stat-trend">Terdaftar</div>
    </a>
    @endif

    @if ($isStaff && ($settings['staff_stat_mata_kuliah'] ?? true))
    <a href="{{ route('mata-kuliah.index') }}" class="stat-card sc-gold" style="--i:3">
        <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
        <div>
            <div class="stat-label">Mata Kuliah</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['mata_kuliah'] }}">0</span></div>
        </div>
        <div class="stat-trend">Tersedia</div>
    </a>
    @endif

    @if ($isStaff && ($settings['staff_stat_prodi'] ?? true))
    <a href="{{ route('program-studi.index') }}" class="stat-card sc-gold" style="--i:4">
        <div class="stat-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="stat-label">Prodi</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['program_studi'] }}">0</span></div>
        </div>
        <div class="stat-trend">Program studi</div>
    </a>
    @endif

    @if ($isStaff && ($settings['staff_stat_ruang'] ?? true))
    <a href="{{ route('ruang.index') }}" class="stat-card sc-teal" style="--i:5">
        <div class="stat-icon"><i class="bi bi-door-open-fill"></i></div>
        <div>
            <div class="stat-label">Ruang</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['ruang'] }}">0</span></div>
        </div>
        <div class="stat-trend">Tersedia</div>
    </a>
    @endif

    @if ($role === 'admin' && ($settings['staff_stat_users'] ?? true))
    <a href="{{ route('users.index') }}" class="stat-card sc-slate" style="--i:6">
        <div class="stat-icon"><i class="bi bi-person-gear"></i></div>
        <div>
            <div class="stat-label">Pengguna</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['users'] }}">0</span></div>
        </div>
        <div class="stat-trend">Akun aktif</div>
    </a>
    @endif

    @if ($isMahasiswa && ($settings['mhs_stat_krs'] ?? true))
    <a href="{{ route('krs.mahasiswa') }}" class="stat-card sc-blue" style="--i:1">
        <div class="stat-icon"><i class="bi bi-card-checklist"></i></div>
        <div>
            <div class="stat-label">KRS Saya</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['krs_saya'] ?? 0 }}">0</span></div>
        </div>
        <div class="stat-trend">Kartu rencana studi</div>
    </a>
    @endif

    @if ($isMahasiswa && ($settings['mhs_stat_kelas'] ?? true))
    <a href="{{ route('kelas.saya') }}" class="stat-card sc-teal" style="--i:2">
        <div class="stat-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="stat-label">Kelas Saya</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['kelas_saya'] ?? 0 }}">0</span></div>
        </div>
        <div class="stat-trend">Kelas aktif</div>
    </a>
    @endif

    @if ($isMahasiswa && ($settings['mhs_stat_kehadiran'] ?? true))
    <a href="{{ route('kehadiran.mahasiswa') }}" class="stat-card sc-green" style="--i:3">
        <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
        <div>
            <div class="stat-label">Kehadiran Saya</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['kehadiran_saya'] ?? 0 }}">0</span></div>
        </div>
        <div class="stat-trend">Semester ini</div>
    </a>
    @endif

    @if ($isMahasiswa && ($settings['mhs_stat_tugas'] ?? true))
    <a href="{{ route('tugas.mahasiswa') }}" class="stat-card sc-gold" style="--i:4">
        <div class="stat-icon"><i class="bi bi-journal-text"></i></div>
        <div>
            <div class="stat-label">Tugas Saya</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['tugas_saya'] ?? 0 }}">0</span></div>
        </div>
        <div class="stat-trend">
            {{ ($stats['tugas_saya'] ?? 0) > 0 ? 'Sudah dikumpulkan' : 'Belum ada tugas dikumpulkan' }}
        </div>
    </a>
    @endif

    @if ($isMahasiswa && ($settings['mhs_stat_semester'] ?? true))
    <a class="stat-card sc-purple" style="--i:5">
        <div class="stat-icon"><i class="bi bi-mortarboard"></i></div>
        <div>
            <div class="stat-label">Status Semester Depan</div>
            <div class="stat-value" style="font-size:13px">{{ $stats['semester_depan'] ?? '—' }}</div>
            @if($stats['semester_depan_dosen'] ?? false)
            <div class="stat-trend" style="color:#166534">Keputusan dosen</div>
            @endif
        </div>
    </a>
    @endif

    @if ($isMahasiswa && ($settings['mhs_stat_nilai'] ?? true))
    <a href="{{ route('nilai.mahasiswa') }}" class="stat-card sc-coral" style="--i:6">
        <div class="stat-icon"><i class="bi bi-clipboard-check"></i></div>
        <div>
            <div class="stat-label">Nilai Saya</div>
            <div class="stat-value"><span class="counter" data-target="{{ $stats['nilai_saya'] ?? 0 }}">0</span></div>
        </div>
        <div class="stat-trend">Lihat rekap nilai</div>
    </a>
    @endif

</div>

@if ($isStaff)
{{-- ══ KEHADIRAN MINGGU INI ══ --}}
@if ($settings['staff_kehadiran_minggu'] ?? true)
<div class="sec-card" style="margin-bottom:16px">
    <div class="sec-head">
        <div class="sec-title" style="color:var(--brand)"><i class="bi bi-calendar-week"></i> Kehadiran Minggu Ini</div>
    </div>
    <div class="sec-body">
        <div class="att-strip">
            <div class="att-chip">
                <span class="att-dot" style="background:var(--green)"></span>
                <div><div class="att-val"><span class="counter" data-target="{{ $kehadiran_stats['Hadir'] }}">0</span></div><div class="att-lbl">Hadir</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:#3b82f6"></span>
                <div><div class="att-val"><span class="counter" data-target="{{ $kehadiran_stats['Izin'] }}">0</span></div><div class="att-lbl">Izin</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--gold)"></span>
                <div><div class="att-val"><span class="counter" data-target="{{ $kehadiran_stats['Sakit'] }}">0</span></div><div class="att-lbl">Sakit</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--coral)"></span>
                <div><div class="att-val"><span class="counter" data-target="{{ $kehadiran_stats['Alpha'] }}">0</span></div><div class="att-lbl">Alpha</div></div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ══ CHART ROW ══ --}}
@if (($settings['staff_chart_prodi'] ?? true) || ($settings['staff_chart_status'] ?? true) || ($settings['staff_chart_nilai'] ?? true))
<div class="chart-row">

    @if ($settings['staff_chart_prodi'] ?? true)
    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:var(--brand)"><i class="bi bi-bar-chart-fill"></i> Mahasiswa per Prodi</div>
            <span class="sec-badge">Top 5</span>
        </div>
        <div class="sec-body">
            @if($mahasiswa_per_prodi->count())
                <div class="chart-box"><canvas id="chartProdi"></canvas></div>
                <div style="margin-top:12px">
                    @php $maxCount = $mahasiswa_per_prodi->max('mahasiswa_count') ?: 1; @endphp
                    @foreach($mahasiswa_per_prodi as $prodi)
                    <div class="prodi-item">
                        <div class="prodi-row">
                            <span class="prodi-name">{{ $prodi->nama_prodi }}</span>
                            <span class="prodi-num">{{ $prodi->mahasiswa_count }}</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="--pct: {{ ($prodi->mahasiswa_count / $maxCount) * 100 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="empty-mini">Belum ada data.</p>
            @endif
        </div>
    </div>
    @endif

    @if ($settings['staff_chart_status'] ?? true)
    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:var(--green)"><i class="bi bi-pie-chart-fill"></i> Status Mahasiswa</div>
        </div>
        <div class="sec-body">
            <div class="chart-box" style="height:170px"><canvas id="chartStatus"></canvas></div>
        </div>
    </div>
    @endif

    @if ($settings['staff_chart_nilai'] ?? true)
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
    @endif

</div>
@endif

{{-- ══ LIST ROW ══ --}}
@if (($settings['staff_list_mahasiswa'] ?? true) || ($settings['staff_list_kelas'] ?? true) || ($settings['staff_list_tugas'] ?? true))
<div class="list-row">

    @if ($settings['staff_list_mahasiswa'] ?? true)
    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:#d97706"><i class="bi bi-clock-history"></i> Mahasiswa Terbaru</div>
            <a href="{{ route('data-mahasiswa') }}" class="see-all">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="sec-body">
            @forelse($mahasiswa_terbaru as $i => $mhs)
                @php $bdg = match($mhs->status) { 'Aktif' => 'bdg-aktif', 'Cuti' => 'bdg-cuti', default => 'bdg-lulus' }; @endphp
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
    @endif

    @if ($settings['staff_list_kelas'] ?? true)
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
    @endif

    @if ($settings['staff_list_tugas'] ?? true)
    <div class="sec-card">
        <div class="sec-head">
            <div class="sec-title" style="color:var(--coral)"><i class="bi bi-hourglass-split"></i> Deadline Terdekat</div>
        </div>
        <div class="sec-body">
            @forelse($tugas_deadline as $i => $tgs)
                @php
                    $diffHours = now()->diffInHours($tgs->tgl_deadline, false);
                    $diffDays = now()->diffInDays($tgs->tgl_deadline, false);
                    $cdClass = $diffDays <= 2 ? 'cd-urgent' : ($diffDays <= 7 ? 'cd-soon' : 'cd-ok');
                    if ($diffDays <= 0) {
                        $cdLabel = 'Hari ini!';
                    } elseif ($diffDays < 1) {
                        $cdLabel = ceil(abs($diffHours)) . ' jam';
                    } elseif ($diffDays == 1) {
                        $cdLabel = 'Besok';
                    } else {
                        $cdLabel = floor($diffDays) . ' hari';
                    }
                @endphp
                <div class="row-item">
                    <div class="row-av {{ $avColors[$i % count($avColors)] }}"><i class="bi bi-journal-text"></i></div>
                    <div class="row-info">
                        <div class="row-title">{{ $tgs->judul_tugas }}</div>
                        <div class="row-sub">{{ $tgs->kelas->mataKuliah->nama_mk ?? $tgs->kelas->kode_kelas ?? '—' }}</div>
                    </div>
                    <span class="countdown-tag {{ $cdClass }}">{{ $cdLabel }}</span>
                </div>
            @empty
                <p class="empty-mini">Tidak ada deadline mendatang.</p>
            @endforelse
        </div>
    </div>
    @endif

</div>
@endif
@endif

@if ($isMahasiswa)
{{-- ══ KEHADIRAN SAYA MINGGU INI ══ --}}
@if ($settings['mhs_kehadiran_minggu'] ?? true)
<div class="sec-card" style="margin-bottom:16px">
    <div class="sec-head">
        <div class="sec-title" style="color:var(--brand)"><i class="bi bi-calendar-week"></i> Kehadiran Saya Minggu Ini</div>
    </div>
    <div class="sec-body">
        <div class="att-strip">
            <div class="att-chip">
                <span class="att-dot" style="background:var(--green)"></span>
                <div><div class="att-val"><span class="counter" data-target="{{ $kehadiran_stats_saya['Hadir'] }}">0</span></div><div class="att-lbl">Hadir</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:#3b82f6"></span>
                <div><div class="att-val"><span class="counter" data-target="{{ $kehadiran_stats_saya['Izin'] }}">0</span></div><div class="att-lbl">Izin</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--gold)"></span>
                <div><div class="att-val"><span class="counter" data-target="{{ $kehadiran_stats_saya['Sakit'] }}">0</span></div><div class="att-lbl">Sakit</div></div>
            </div>
            <div class="att-chip">
                <span class="att-dot" style="background:var(--coral)"></span>
                <div><div class="att-val"><span class="counter" data-target="{{ $kehadiran_stats_saya['Alpha'] }}">0</span></div><div class="att-lbl">Alpha</div></div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ══ DEADLINE TUGAS SAYA ══ --}}
@if ($settings['mhs_deadline_tugas'] ?? true)
<div class="sec-card" style="margin-bottom:16px">
    <div class="sec-head">
        <div class="sec-title" style="color:var(--coral)"><i class="bi bi-hourglass-split"></i> Deadline Tugas Saya</div>
        <a href="{{ route('tugas.mahasiswa') }}" class="see-all">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="sec-body">
        @forelse($tugas_deadline_saya as $i => $tgs)
            @php
                $diffHours = now()->diffInHours($tgs->tgl_deadline, false);
                $diffDays = now()->diffInDays($tgs->tgl_deadline, false);
                $cdClass = $diffDays <= 2 ? 'cd-urgent' : ($diffDays <= 7 ? 'cd-soon' : 'cd-ok');
                if ($diffDays <= 0) {
                    $cdLabel = 'Hari ini!';
                } elseif ($diffDays < 1) {
                    $cdLabel = ceil(abs($diffHours)) . ' jam';
                } elseif ($diffDays == 1) {
                    $cdLabel = 'Besok';
                } else {
                    $cdLabel = floor($diffDays) . ' hari';
                }
            @endphp
            <div class="row-item">
                <div class="row-av {{ $avColors[$i % count($avColors)] }}"><i class="bi bi-journal-text"></i></div>
                <div class="row-info">
                    <div class="row-title">{{ $tgs->judul_tugas }}</div>
                    <div class="row-sub">{{ $tgs->kelas->mataKuliah->nama_mk ?? $tgs->kelas->kode_kelas ?? '—' }}</div>
                </div>
                <span class="countdown-tag {{ $cdClass }}">{{ $cdLabel }}</span>
            </div>
        @empty
            <p class="empty-mini">Tidak ada deadline mendatang. Semua tugas beres 🎉</p>
        @endforelse
    </div>
</div>
@endif

{{-- ══ STATISTIK NILAI SAYA ══ --}}
@if ($settings['mhs_statistik_nilai'] ?? true)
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
@endif

{{-- ══ PANEL AKSES CEPAT ══ --}}
@if ($settings['mhs_quick_access'] ?? true)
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
@endif

</div>

<button class="theme-toggle" id="themeToggle" title="Toggle tema">
    <i class="bi bi-moon-stars" id="themeIcon"></i>
</button>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';

    const dash = document.getElementById('appDash');

    // ── Sync with global dark mode ──
    const themeBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const isDark = document.documentElement.classList.contains('dark');
    if (isDark) {
        dash.classList.add('dark');
        themeIcon.className = 'bi bi-sun-fill';
    }

    themeBtn.addEventListener('click', () => {
        const dark = document.documentElement.classList.toggle('dark');
        dash.classList.toggle('dark', dark);
        themeIcon.className = dark ? 'bi bi-sun-fill' : 'bi bi-moon-stars';
        localStorage.setItem('sia_theme', dark ? 'dark' : 'light');
        // Sync topbar toggle icon
        var topIcon = document.getElementById('darkIcon');
        var topBtn = document.getElementById('darkToggle');
        if (topIcon) topIcon.className = dark ? 'bi bi-sun-fill' : 'bi bi-moon';
        if (topBtn) { topBtn.style.background = dark ? '#1e293b' : '#fff'; topBtn.style.color = dark ? '#fbbf24' : '#6c757d'; }
    });

    // ── Live Clock ──
    function tick() {
        const now = new Date();
        const time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

        const clockEl = document.getElementById('liveClock');
        if (clockEl) clockEl.innerHTML = '<i class="bi bi-clock"></i> ' + time;

        const dateEl = document.getElementById('liveDate');
        if (dateEl) {
            const opts = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            dateEl.textContent = now.toLocaleDateString('id-ID', opts);
        }
    }
    tick();
    setInterval(tick, 1000);

    // ── ID Card Particles ──
    const particlesContainer = document.getElementById('idParticles');
    if (particlesContainer) {
        for (let i = 0; i < 20; i++) {
            const p = document.createElement('div');
            p.className = 'id-particle';
            p.style.left = Math.random() * 100 + '%';
            p.style.animationDuration = (3 + Math.random() * 4) + 's';
            p.style.animationDelay = (Math.random() * 5) + 's';
            p.style.width = p.style.height = (2 + Math.random() * 4) + 'px';
            p.style.opacity = .2 + Math.random() * .4;
            particlesContainer.appendChild(p);
        }
    }

    // ── Counter Animation ──
    const counters = document.querySelectorAll('.counter');
    let countersAnimated = false;

    function animateCounters() {
        if (countersAnimated) return;
        countersAnimated = true;
        counters.forEach(counter => {
            const target = parseInt(counter.dataset.target, 10);
            const duration = 1200 + Math.random() * 800;
            const start = performance.now();

            function update(now) {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                counter.textContent = Math.floor(eased * target);
                if (progress < 1) requestAnimationFrame(update);
                else counter.textContent = target;
            }
            requestAnimationFrame(update);
        });
    }

    const statGrid = document.getElementById('statGrid');
    if (statGrid) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) animateCounters();
            });
        }, { threshold: .2 });
        io.observe(statGrid);
    }
    setTimeout(animateCounters, 800);

    // ── Bar fill animation ──
    setTimeout(() => {
        document.querySelectorAll('.bar-fill').forEach(bar => {
            const pct = bar.style.getPropertyValue('--pct');
            if (pct) bar.style.width = pct;
        });
    }, 400);

    // ── Chart.js ──
    if (typeof Chart === 'undefined') {
        console.warn('Chart.js not loaded. Charts will not render.');
    } else {

    const inkSoft = '#94a3b8';
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 11.5;
    Chart.defaults.color = inkSoft;

    // Gradient helper
    function gradient(ctx, chartArea, c1, c2) {
        if (!chartArea) return c1;
        const g = ctx.createLinearGradient(chartArea.left, 0, chartArea.right, 0);
        g.addColorStop(0, c1);
        g.addColorStop(1, c2);
        return g;
    }

    @if($isStaff && $mahasiswa_per_prodi->count())
    new Chart(document.getElementById('chartProdi'), {
        type: 'bar',
        data: {
            labels: @json($mahasiswa_per_prodi->pluck('nama_prodi')),
            datasets: [{
                data: @json($mahasiswa_per_prodi->pluck('mahasiswa_count')),
                backgroundColor: function(ctx) { return gradient(ctx.chart.ctx, ctx.chart.chartArea, '#1d4ed8', '#60a5fa'); },
                borderRadius: 6,
                maxBarThickness: 26,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 1200, easing: 'easeOutQuart' },
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } },
                y: { grid: { display: false } }
            }
        }
    });
    @endif

    @if($isStaff && ($settings['staff_chart_status'] ?? true))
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
            animation: { animateRotate: true, duration: 1500, easing: 'easeOutQuart' },
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, boxHeight: 8, padding: 12 } } }
        }
    });
    @endif

    @if($isStaff && $distribusi_nilai->count())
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
            animation: { duration: 1000, easing: 'easeOutBounce' },
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
            }
        }
    });
    @endif

    @if(($settings['mhs_statistik_nilai'] ?? true) && $distribusi_nilai_saya->count())
    new Chart(document.getElementById('chartNilaiSaya'), {
        type: 'bar',
        data: {
            labels: @json($distribusi_nilai_saya->pluck('grade')),
            datasets: [{
                data: @json($distribusi_nilai_saya->pluck('total')),
                backgroundColor: function(ctx) { return gradient(ctx.chart.ctx, ctx.chart.chartArea, '#d9930b', '#f59e0b'); },
                borderRadius: 6,
                maxBarThickness: 30,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 1000, easing: 'easeOutBounce' },
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
            }
        }
    });
    @endif

    } // end typeof Chart check
})();
</script>
@endpush
