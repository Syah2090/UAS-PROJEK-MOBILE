<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiAkad — Sistem Informasi Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #0b1120;
            color: #e2e8f0;
            overflow-x: hidden;
        }

        /* ── ANIMATED BACKGROUND ── */
        .bg-canvas {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
        }
        .orb {
            position: absolute; border-radius: 50%;
            filter: blur(80px); opacity: .35;
            animation: orbFloat 20s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; background: #3b82f6; top: -10%; left: -5%; animation-delay: 0s; }
        .orb-2 { width: 400px; height: 400px; background: #8b5cf6; top: 30%; right: -8%; animation-delay: -5s; }
        .orb-3 { width: 350px; height: 350px; background: #06b6d4; bottom: -5%; left: 30%; animation-delay: -10s; }
        .orb-4 { width: 300px; height: 300px; background: #f59e0b; top: 60%; left: 10%; animation-delay: -15s; opacity: .2; }
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -40px) scale(1.05); }
            50% { transform: translate(-20px, 20px) scale(.95); }
            75% { transform: translate(40px, 30px) scale(1.02); }
        }

        .grid-overlay {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.02) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* ── STARS ── */
        .stars { position: fixed; inset: 0; z-index: 0; pointer-events: none; }
        .star {
            position: absolute; width: 2px; height: 2px;
            background: #fff; border-radius: 50%;
            animation: twinkle 3s ease-in-out infinite;
        }
        @keyframes twinkle {
            0%, 100% { opacity: .2; }
            50% { opacity: .8; }
        }

        /* ── NAVBAR ── */
        .nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            padding: 16px 40px;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(11,17,32,.6);
            backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,.06);
            transition: all .3s;
        }
        .nav.scrolled {
            background: rgba(11,17,32,.9);
            box-shadow: 0 4px 24px rgba(0,0,0,.3);
        }
        .nav-brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }
        .nav-logo {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 17px;
            box-shadow: 0 2px 12px rgba(59,130,246,.3);
        }
        .nav-brand-text {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 18px; font-weight: 700; color: #f1f5f9;
        }
        .nav-links { display: flex; align-items: center; gap: 32px; }
        .nav-link {
            font-size: 13px; color: #94a3b8; text-decoration: none;
            transition: color .2s; font-weight: 500;
        }
        .nav-link:hover { color: #f1f5f9; }
        .nav-cta {
            display: inline-flex; align-items: center; gap: 7px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: #fff; padding: 9px 20px; border-radius: 10px;
            font-size: 13px; font-weight: 600; text-decoration: none;
            transition: all .2s;
            box-shadow: 0 2px 12px rgba(59,130,246,.3);
        }
        .nav-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(59,130,246,.4);
            color: #fff;
        }

        /* ── HERO ── */
        .hero {
            position: relative; z-index: 1;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 120px 40px 80px;
            text-align: center;
        }
        .hero-content { max-width: 720px; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(59,130,246,.12); border: 1px solid rgba(59,130,246,.2);
            padding: 6px 16px; border-radius: 100px;
            font-size: 12px; font-weight: 500; color: #60a5fa;
            margin-bottom: 24px;
            animation: fadeUp .6s ease .2s both;
        }
        .hero-badge i { font-size: 14px; }
        .hero h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 800; line-height: 1.1;
            margin-bottom: 20px;
            animation: fadeUp .6s ease .3s both;
        }
        .hero h1 .gradient-text {
            background: linear-gradient(135deg, #60a5fa, #a78bfa, #34d399);
            background-size: 200% 200%;
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 4s ease infinite;
        }
        @keyframes gradientShift {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .hero p {
            font-size: 17px; color: #94a3b8; line-height: 1.7;
            max-width: 560px; margin: 0 auto 36px;
            animation: fadeUp .6s ease .4s both;
        }
        .hero-actions {
            display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;
            animation: fadeUp .6s ease .5s both;
        }
        .btn-hero-primary {
            display: inline-flex; align-items: center; gap: 8px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: #fff; padding: 14px 28px; border-radius: 12px;
            font-size: 15px; font-weight: 600; text-decoration: none;
            transition: all .25s;
            box-shadow: 0 4px 20px rgba(59,130,246,.3);
        }
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(59,130,246,.4);
            color: #fff;
        }
        .btn-hero-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
            color: #e2e8f0; padding: 14px 28px; border-radius: 12px;
            font-size: 15px; font-weight: 500; text-decoration: none;
            transition: all .25s;
        }
        .btn-hero-secondary:hover {
            background: rgba(255,255,255,.1);
            border-color: rgba(255,255,255,.2);
            transform: translateY(-2px);
            color: #f1f5f9;
        }

        .hero-stats {
            display: flex; gap: 40px; justify-content: center; flex-wrap: wrap;
            margin-top: 60px;
            animation: fadeUp .6s ease .6s both;
        }
        .hero-stat { text-align: center; }
        .hero-stat-val {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px; font-weight: 700; color: #f1f5f9;
        }
        .hero-stat-label { font-size: 12px; color: #64748b; margin-top: 2px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── SECTIONS ── */
        section { position: relative; z-index: 1; padding: 100px 40px; }
        .section-label {
            font-size: 12px; font-weight: 600; text-transform: uppercase;
            letter-spacing: .1em; color: #3b82f6;
            margin-bottom: 12px; text-align: center;
        }
        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(28px, 3.5vw, 40px);
            font-weight: 700; text-align: center;
            margin-bottom: 16px; color: #f1f5f9;
        }
        .section-desc {
            font-size: 15px; color: #94a3b8; text-align: center;
            max-width: 520px; margin: 0 auto 48px; line-height: 1.6;
        }

        /* ── FEATURES ── */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px; max-width: 1100px; margin: 0 auto;
        }
        .feature-card {
            background: rgba(255,255,255,.03);
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 16px; padding: 28px 24px;
            transition: all .3s cubic-bezier(.22,1,.36,1);
            position: relative; overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
            opacity: 0; transition: opacity .3s;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            background: rgba(255,255,255,.05);
            border-color: rgba(255,255,255,.1);
            box-shadow: 0 8px 32px rgba(0,0,0,.2);
        }
        .feature-card:hover::before { opacity: 1; }
        .feature-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; margin-bottom: 16px;
            transition: transform .3s;
        }
        .feature-card:hover .feature-icon { transform: scale(1.1) rotate(-5deg); }
        .fi-blue   { background: rgba(59,130,246,.12); color: #60a5fa; --accent: #3b82f6; }
        .fi-purple { background: rgba(139,92,246,.12); color: #a78bfa; --accent: #8b5cf6; }
        .fi-cyan   { background: rgba(6,182,212,.12); color: #22d3ee; --accent: #06b6d4; }
        .fi-green  { background: rgba(34,197,94,.12); color: #4ade80; --accent: #22c55e; }
        .fi-amber  { background: rgba(245,158,11,.12); color: #fbbf24; --accent: #f59e0b; }
        .fi-rose   { background: rgba(244,63,94,.12); color: #fb7185; --accent: #f43f5e; }
        .feature-card h3 {
            font-size: 16px; font-weight: 600; color: #f1f5f9;
            margin-bottom: 8px;
        }
        .feature-card p {
            font-size: 13px; color: #94a3b8; line-height: 1.6;
        }

        /* ── STATS SECTION ── */
        .stats-section {
            background: linear-gradient(135deg, rgba(59,130,246,.08), rgba(139,92,246,.08));
            border-top: 1px solid rgba(255,255,255,.05);
            border-bottom: 1px solid rgba(255,255,255,.05);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 20px; max-width: 900px; margin: 0 auto;
        }
        .stat-item { text-align: center; }
        .stat-icon {
            width: 56px; height: 56px; border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; margin: 0 auto 12px;
        }
        .stat-number {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px; font-weight: 700; color: #f1f5f9;
        }
        .stat-label { font-size: 13px; color: #94a3b8; margin-top: 4px; }

        /* ── ABOUT ── */
        .about-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 48px; max-width: 1000px; margin: 0 auto;
            align-items: center;
        }
        .about-visual {
            background: linear-gradient(135deg, rgba(59,130,246,.1), rgba(139,92,246,.1));
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 20px; padding: 40px;
            text-align: center;
        }
        .about-visual i { font-size: 64px; color: #3b82f6; opacity: .6; }
        .about-text h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px; font-weight: 700; color: #f1f5f9;
            margin-bottom: 16px;
        }
        .about-text p {
            font-size: 14px; color: #94a3b8; line-height: 1.7;
            margin-bottom: 16px;
        }
        .about-list { list-style: none; padding: 0; }
        .about-list li {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 0; font-size: 14px; color: #cbd5e1;
        }
        .about-list li i {
            color: #22c55e; font-size: 16px;
        }

        /* ── CTA ── */
        .cta-section { text-align: center; }
        .cta-box {
            background: linear-gradient(135deg, rgba(59,130,246,.12), rgba(139,92,246,.12));
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 24px; padding: 60px 40px;
            max-width: 700px; margin: 0 auto;
        }
        .cta-box h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px; font-weight: 700; color: #f1f5f9;
            margin-bottom: 12px;
        }
        .cta-box p {
            font-size: 15px; color: #94a3b8; margin-bottom: 32px;
        }

        /* ── FOOTER ── */
        .footer {
            position: relative; z-index: 1;
            border-top: 1px solid rgba(255,255,255,.05);
            padding: 32px 40px;
            text-align: center;
        }
        .footer-text { font-size: 12px; color: #475569; }
        .footer-text a { color: #60a5fa; text-decoration: none; }

        /* ── SCROLL ANIMATIONS ── */
        .reveal {
            opacity: 0; transform: translateY(30px);
            transition: opacity .6s ease, transform .6s ease;
        }
        .reveal.visible {
            opacity: 1; transform: translateY(0);
        }

        /* ── MOUSE GLOW ── */
        .mouse-glow {
            position: fixed; width: 400px; height: 400px;
            border-radius: 50%; pointer-events: none; z-index: 0;
            background: radial-gradient(circle, rgba(59,130,246,.08) 0%, transparent 70%);
            transform: translate(-50%, -50%);
            transition: opacity .3s;
        }

        /* ── PARTICLE CANVAS ── */
        #particleCanvas {
            position: fixed; inset: 0; z-index: 0;
            pointer-events: none;
        }

        /* ── RIPPLE ── */
        .ripple {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,.25);
            transform: scale(0); animation: rippleAnim .6s ease-out;
            pointer-events: none;
        }
        @keyframes rippleAnim {
            to { transform: scale(4); opacity: 0; }
        }

        /* ── TYPING CURSOR ── */
        .typing-cursor {
            display: inline-block; width: 3px; height: 1em;
            background: #60a5fa; margin-left: 4px;
            animation: blink .8s step-end infinite;
            vertical-align: text-bottom;
        }
        @keyframes blink { 50% { opacity: 0; } }

        /* ── FLOATING BADGES (hero) ── */
        .float-badge {
            position: absolute; z-index: 2;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
            backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            border-radius: 14px; padding: 12px 18px;
            display: flex; align-items: center; gap: 10px;
            font-size: 13px; color: #e2e8f0;
            box-shadow: 0 8px 32px rgba(0,0,0,.2);
            animation: floatBadge 6s ease-in-out infinite;
            pointer-events: none;
        }
        .float-badge i { font-size: 18px; }
        .float-badge-1 { top: 18%; left: 8%; animation-delay: 0s; }
        .float-badge-2 { top: 25%; right: 8%; animation-delay: -2s; }
        .float-badge-3 { bottom: 22%; left: 12%; animation-delay: -4s; }
        .float-badge-4 { bottom: 18%; right: 10%; animation-delay: -1s; }
        @keyframes floatBadge {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* ── MAGNETIC BTN ── */
        .btn-magnetic { position: relative; transition: transform .2s ease; }

        /* ── FEATURE CARD TILT GLOW ── */
        .feature-card .card-glow {
            position: absolute; inset: 0; border-radius: 16px;
            opacity: 0; transition: opacity .3s;
            pointer-events: none;
        }
        .feature-card:hover .card-glow { opacity: 1; }

        /* ── ACTIVE NAV INDICATOR ── */
        .nav-link { position: relative; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -4px; left: 50%; width: 0; height: 2px;
            background: #60a5fa; border-radius: 2px;
            transition: all .3s; transform: translateX(-50%);
        }
        .nav-link.active::after { width: 100%; }
        .nav-link.active { color: #f1f5f9; }

        /* ── SMOOTH SECTION TRANSITIONS ── */
        section { transition: opacity .4s; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .nav { padding: 12px 20px; }
            .nav-links { display: none; }
            .hero { padding: 100px 20px 60px; }
            section { padding: 60px 20px; }
            .about-grid { grid-template-columns: 1fr; }
            .hero-stats { gap: 24px; }
            .cta-box { padding: 40px 24px; }
            .float-badge { display: none; }
        }
    </style>
</head>
<body>

    <!-- Mouse Glow -->
    <div class="mouse-glow" id="mouseGlow"></div>

    <!-- Particle Canvas -->
    <canvas id="particleCanvas"></canvas>

    <!-- Animated Background -->
    <div class="bg-canvas">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="orb orb-4"></div>
    </div>
    <div class="grid-overlay"></div>
    <div class="stars" id="stars"></div>

    <!-- Navbar -->
    <nav class="nav" id="navbar">
        <a href="/" class="nav-brand">
            <div class="nav-logo"><i class="bi bi-mortarboard-fill"></i></div>
            <span class="nav-brand-text">SiAkad</span>
        </a>
        <div class="nav-links">
            <a href="#fitur" class="nav-link">Fitur</a>
            <a href="#statistik" class="nav-link">Statistik</a>
            <a href="#tentang" class="nav-link">Tentang</a>
            <a href="{{ route('login') }}" class="nav-cta">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <!-- Floating Badges -->
        <div class="float-badge float-badge-1">
            <i class="bi bi-braces" style="color:#60a5fa"></i> Fuzzy Logic
        </div>
        <div class="float-badge float-badge-2">
            <i class="bi bi-shield-lock" style="color:#a78bfa"></i> Multi-Role
        </div>
        <div class="float-badge float-badge-3">
            <i class="bi bi-lightning-charge" style="color:#fbbf24"></i> Real-time
        </div>
        <div class="float-badge float-badge-4">
            <i class="bi bi-phone" style="color:#4ade80"></i> Responsive
        </div>

        <div class="hero-content">
            <div class="hero-badge">
                <i class="bi bi-lightning-charge-fill"></i>
                Sistem Informasi Akademik Terintegrasi
            </div>
            <h1>
                Kelola Akademik<br>
                <span class="gradient-text">Lebih Cerdas & Mudah</span>
            </h1>
            <p>
                Platform akademik modern untuk mengelola KRS, kehadiran, tugas, nilai, dan evaluasi belajar mahasiswa — berbasis logika fuzzy.
            </p>
            <div class="hero-actions">
                <a href="{{ route('login') }}" class="btn-hero-primary">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem
                </a>
                <a href="#fitur" class="btn-hero-secondary">
                    <i class="bi bi-arrow-down"></i> Pelajari Lebih Lanjut
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-val" data-count="{{ $stats['mahasiswa'] ?? 29 }}">0</div>
                    <div class="hero-stat-label">Mahasiswa Aktif</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-val" data-count="{{ $stats['dosen'] ?? 10 }}">0</div>
                    <div class="hero-stat-label">Dosen</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-val" data-count="{{ $stats['mata_kuliah'] ?? 10 }}">0</div>
                    <div class="hero-stat-label">Mata Kuliah</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-val" data-count="{{ $stats['prodi'] ?? 4 }}">0</div>
                    <div class="hero-stat-label">Program Studi</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="fitur">
        <div class="section-label reveal">Fitur Unggulan</div>
        <h2 class="section-title reveal">Semua Kebutuhan Akademik dalam Satu Platform</h2>
        <p class="section-desc reveal">
            Dirancang untuk memudahkan mahasiswa, dosen, dan operator dalam mengelola aktivitas akademik sehari-hari.
        </p>
        <div class="features-grid">
            <div class="feature-card reveal" style="--accent:#3b82f6">
                <div class="card-glow"></div>
                <div class="feature-icon fi-blue"><i class="bi bi-card-checklist"></i></div>
                <h3>KRS Online</h3>
                <p>Pendaftaran mata kuliah secara online dengan validasi otomatis prasyarat, batas SKS, dan kelayakan semester.</p>
            </div>
            <div class="feature-card reveal" style="--accent:#8b5cf6">
                <div class="card-glow"></div>
                <div class="feature-icon fi-purple"><i class="bi bi-calendar-check"></i></div>
                <h3>Absensi Digital</h3>
                <p>Pencatatan kehadiran mahasiswa per kelas dan tanggal dengan rekapitulasi otomatis.</p>
            </div>
            <div class="feature-card reveal" style="--accent:#06b6d4">
                <div class="card-glow"></div>
                <div class="feature-icon fi-cyan"><i class="bi bi-journal-text"></i></div>
                <h3>Manajemen Tugas</h3>
                <p>Pembagian tugas, pengumpulan online, dan penilaian langsung oleh dosen pengampu.</p>
            </div>
            <div class="feature-card reveal" style="--accent:#22c55e">
                <div class="card-glow"></div>
                <div class="feature-icon fi-green"><i class="bi bi-clipboard-check"></i></div>
                <h3>Penilaian & Nilai</h3>
                <p>Sistem penilaian terintegrasi dari tugas, UTS, UAS hingga perhitungan IPK otomatis.</p>
            </div>
            <div class="feature-card reveal" style="--accent:#f59e0b">
                <div class="card-glow"></div>
                <div class="feature-icon fi-amber"><i class="bi bi-lightbulb"></i></div>
                <h3>Evaluasi Fuzzy</h3>
                <p>Evaluasi belajar mahasiswa berbasis logika fuzzy dari kehadiran, nilai tugas, dan keaktifan diskusi.</p>
            </div>
            <div class="feature-card reveal" style="--accent:#f43f5e">
                <div class="card-glow"></div>
                <div class="feature-icon fi-rose"><i class="bi bi-graph-up-arrow"></i></div>
                <h3>Dashboard Analitik</h3>
                <p>Visualisasi data akademik real-time dengan grafik, statistik, dan rekap komprehensif.</p>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section id="statistik" class="stats-section">
        <div class="section-label reveal">Dukungan Statistik</div>
        <h2 class="section-title reveal">Angka yang Berbicara</h2>
        <p class="section-desc reveal">
            Sistem kami mendukung pengelolaan data akademik dalam skala besar.
        </p>
        <div class="stats-grid">
            <div class="stat-item reveal">
                <div class="stat-icon fi-blue"><i class="bi bi-people-fill"></i></div>
                <div class="stat-number" data-count="{{ $stats['mahasiswa'] ?? 29 }}">0</div>
                <div class="stat-label">Mahasiswa</div>
            </div>
            <div class="stat-item reveal">
                <div class="stat-icon fi-purple"><i class="bi bi-person-badge-fill"></i></div>
                <div class="stat-number" data-count="{{ $stats['dosen'] ?? 10 }}">0</div>
                <div class="stat-label">Dosen</div>
            </div>
            <div class="stat-item reveal">
                <div class="stat-icon fi-cyan"><i class="bi bi-book-fill"></i></div>
                <div class="stat-number" data-count="{{ $stats['mata_kuliah'] ?? 10 }}">0</div>
                <div class="stat-label">Mata Kuliah</div>
            </div>
            <div class="stat-item reveal">
                <div class="stat-icon fi-green"><i class="bi bi-building"></i></div>
                <div class="stat-number" data-count="{{ $stats['prodi'] ?? 4 }}">0</div>
                <div class="stat-label">Program Studi</div>
            </div>
            <div class="stat-item reveal">
                <div class="stat-icon fi-amber"><i class="bi bi-easel2-fill"></i></div>
                <div class="stat-number" data-count="{{ $stats['kelas'] ?? 11 }}">0</div>
                <div class="stat-label">Kelas Aktif</div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="tentang">
        <div class="about-grid">
            <div class="about-visual reveal">
                <i class="bi bi-mortarboard-fill"></i>
                <div style="margin-top:16px;font-size:14px;color:#94a3b8">SiAkad v1.0</div>
                <div style="font-size:12px;color:#64748b;margin-top:4px">Sistem Informasi Akademik</div>
            </div>
            <div class="about-text reveal">
                <div class="section-label" style="text-align:left">Tentang SiAkad</div>
                <h2>Platform Akademik Berbasis Teknologi Modern</h2>
                <p>
                    SiAkad dibangun menggunakan Laravel dengan pendekatan modular untuk mengelola seluruh siklus akademik — dari pendaftaran mata kuliah hingga evaluasi belajar mahasiswa.
                </p>
                <ul class="about-list">
                    <li><i class="bi bi-check-circle-fill"></i> Autentikasi multi-role (Admin, Operator, Dosen, Mahasiswa)</li>
                    <li><i class="bi bi-check-circle-fill"></i> Validasi KRS otomatis berbasis fuzzy logic</li>
                    <li><i class="bi bi-check-circle-fill"></i> Perhitungan IPK dan status akademik real-time</li>
                    <li><i class="bi bi-check-circle-fill"></i> Dark mode support untuk kenyamanan visual</li>
                    <li><i class="bi bi-check-circle-fill"></i> Responsive design — akses dari perangkat apapun</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="cta-box reveal">
            <h2>Siap Memulai?</h2>
            <p>Masuk ke sistem untuk mengelola aktivitas akademik Anda.</p>
            <a href="{{ route('login') }}" class="btn-hero-primary">
                <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <div class="footer">
        <p class="footer-text">
            &copy; {{ date('Y') }} SiAkad — Sistem Informasi Akademik.
            Dibuat untuk tugas akhir.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function(){
        'use strict';

        /* ══════════════════════════════════════
           1. STARS
        ══════════════════════════════════════ */
        const starContainer = document.getElementById('stars');
        for(let i = 0; i < 150; i++){
            const s = document.createElement('div');
            s.className = 'star';
            s.style.left = Math.random()*100+'%';
            s.style.top = Math.random()*100+'%';
            s.style.animationDelay = Math.random()*4+'s';
            s.style.animationDuration = (2+Math.random()*3)+'s';
            s.style.width = s.style.height = (1+Math.random()*2)+'px';
            starContainer.appendChild(s);
        }

        /* ══════════════════════════════════════
           2. PARTICLE CANVAS (floating dots)
        ══════════════════════════════════════ */
        const canvas = document.getElementById('particleCanvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        function resizeCanvas(){
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        class Particle {
            constructor(){
                this.reset();
            }
            reset(){
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.vx = (Math.random() - .5) * .3;
                this.vy = (Math.random() - .5) * .3;
                this.size = Math.random() * 2 + .5;
                this.alpha = Math.random() * .3 + .1;
                this.color = ['#3b82f6','#8b5cf6','#06b6d4','#22c55e'][Math.floor(Math.random()*4)];
            }
            update(){
                this.x += this.vx;
                this.y += this.vy;
                if(this.x < 0 || this.x > canvas.width) this.vx *= -1;
                if(this.y < 0 || this.y > canvas.height) this.vy *= -1;
            }
            draw(){
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI*2);
                ctx.fillStyle = this.color;
                ctx.globalAlpha = this.alpha;
                ctx.fill();
                ctx.globalAlpha = 1;
            }
        }
        for(let i = 0; i < 60; i++) particles.push(new Particle());

        function drawLines(){
            for(let i = 0; i < particles.length; i++){
                for(let j = i+1; j < particles.length; j++){
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx*dx + dy*dy);
                    if(dist < 120){
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = particles[i].color;
                        ctx.globalAlpha = .06 * (1 - dist/120);
                        ctx.lineWidth = .5;
                        ctx.stroke();
                        ctx.globalAlpha = 1;
                    }
                }
            }
        }

        function animateParticles(){
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => { p.update(); p.draw(); });
            drawLines();
            requestAnimationFrame(animateParticles);
        }
        animateParticles();

        /* ══════════════════════════════════════
           3. MOUSE GLOW FOLLOW
        ══════════════════════════════════════ */
        const mouseGlow = document.getElementById('mouseGlow');
        let mouseX = -500, mouseY = -500;
        document.addEventListener('mousemove', e => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });
        function updateGlow(){
            mouseGlow.style.left = mouseX + 'px';
            mouseGlow.style.top = mouseY + 'px';
            requestAnimationFrame(updateGlow);
        }
        updateGlow();

        /* ══════════════════════════════════════
           4. NAVBAR SCROLL + ACTIVE NAV
        ══════════════════════════════════════ */
        const nav = document.getElementById('navbar');
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');

        function onScroll(){
            const y = window.scrollY;
            nav.classList.toggle('scrolled', y > 50);

            let current = '';
            sections.forEach(sec => {
                if(y >= sec.offsetTop - 200) current = sec.getAttribute('id');
            });
            navLinks.forEach(link => {
                link.classList.toggle('active', link.getAttribute('href') === '#' + current);
            });
        }
        window.addEventListener('scroll', onScroll);
        onScroll();

        /* ══════════════════════════════════════
           5. COUNTER ANIMATION
        ══════════════════════════════════════ */
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(!entry.isIntersecting) return;
                const el = entry.target;
                if(el.dataset.done) return;
                el.dataset.done = '1';
                const target = parseInt(el.dataset.count);
                let current = 0;
                const duration = 1200;
                const step = Math.max(1, Math.ceil(target / (duration / 16)));
                const timer = setInterval(() => {
                    current += step;
                    if(current >= target){ current = target; clearInterval(timer); }
                    el.textContent = current;
                }, 16);
            });
        }, { threshold: .5 });
        document.querySelectorAll('[data-count]').forEach(el => counterObserver.observe(el));

        /* ══════════════════════════════════════
           6. SCROLL REVEAL (staggered)
        ══════════════════════════════════════ */
        let revealDelay = 0;
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(!entry.isIntersecting) return;
                const el = entry.target;
                const delay = el.dataset.delay || 0;
                setTimeout(() => el.classList.add('visible'), delay);
                revealObserver.unobserve(el);
            });
        }, { threshold: .1 });
        document.querySelectorAll('.reveal').forEach((el, i) => {
            el.dataset.delay = (i % 6) * 80;
            revealObserver.observe(el);
        });

        /* ══════════════════════════════════════
           7. FEATURE CARD 3D TILT
        ══════════════════════════════════════ */
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mousemove', e => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - .5;
                const y = (e.clientY - rect.top) / rect.height - .5;
                card.style.transform = `perspective(600px) rotateY(${x*8}deg) rotateX(${-y*8}deg) translateY(-4px)`;

                const glow = card.querySelector('.card-glow');
                if(glow){
                    glow.style.background = `radial-gradient(300px circle at ${(e.clientX-rect.left)}px ${(e.clientY-rect.top)}px, rgba(255,255,255,.04), transparent 60%)`;
                }
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

        /* ══════════════════════════════════════
           8. MAGNETIC BUTTONS
        ══════════════════════════════════════ */
        document.querySelectorAll('.btn-hero-primary, .btn-hero-secondary, .nav-cta').forEach(btn => {
            btn.addEventListener('mousemove', e => {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width/2;
                const y = e.clientY - rect.top - rect.height/2;
                btn.style.transform = `translate(${x*.2}px, ${y*.2}px)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = '';
            });
        });

        /* ══════════════════════════════════════
           9. RIPPLE EFFECT ON BUTTONS
        ══════════════════════════════════════ */
        document.querySelectorAll('.btn-hero-primary, .btn-hero-secondary, .nav-cta').forEach(btn => {
            btn.style.position = 'relative';
            btn.style.overflow = 'hidden';
            btn.addEventListener('click', e => {
                const ripple = document.createElement('span');
                ripple.className = 'ripple';
                const rect = btn.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size/2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size/2) + 'px';
                btn.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });

        /* ══════════════════════════════════════
           10. TYPING EFFECT ON HERO BADGE
        ══════════════════════════════════════ */
        const badge = document.querySelector('.hero-badge');
        if(badge){
            const fullText = badge.textContent.trim();
            badge.textContent = '';
            const icon = document.createElement('i');
            icon.className = 'bi bi-lightning-charge-fill';
            badge.appendChild(icon);
            badge.appendChild(document.createTextNode(' '));
            const textSpan = document.createElement('span');
            badge.appendChild(textSpan);
            const cursor = document.createElement('span');
            cursor.className = 'typing-cursor';
            badge.appendChild(cursor);
            let charIdx = 0;
            function typeChar(){
                if(charIdx < fullText.length){
                    textSpan.textContent += fullText[charIdx];
                    charIdx++;
                    setTimeout(typeChar, 35 + Math.random()*30);
                } else {
                    setTimeout(() => cursor.style.display = 'none', 2000);
                }
            }
            setTimeout(typeChar, 800);
        }

        /* ══════════════════════════════════════
           11. PARALLAX ORBS ON SCROLL
        ══════════════════════════════════════ */
        const orbs = document.querySelectorAll('.orb');
        window.addEventListener('scroll', () => {
            const y = window.scrollY;
            orbs.forEach((orb, i) => {
                const speed = (i + 1) * .03;
                orb.style.transform = `translateY(${y * speed}px)`;
            });
        });

        /* ══════════════════════════════════════
           12. SMOOTH SCROLL FOR ANCHOR LINKS
        ══════════════════════════════════════ */
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', e => {
                const target = document.querySelector(anchor.getAttribute('href'));
                if(target){
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        /* ══════════════════════════════════════
           13. ABOUT LIST STAGGER REVEAL
        ══════════════════════════════════════ */
        const aboutItems = document.querySelectorAll('.about-list li');
        aboutItems.forEach((li, i) => {
            li.style.opacity = '0';
            li.style.transform = 'translateX(-20px)';
            li.style.transition = `all .4s ease ${i * .1}s`;
        });
        const aboutObserver = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if(!entry.isIntersecting) return;
                aboutItems.forEach(li => {
                    li.style.opacity = '1';
                    li.style.transform = 'translateX(0)';
                });
                aboutObserver.unobserve(entry.target);
            });
        }, { threshold: .3 });
        const aboutList = document.querySelector('.about-list');
        if(aboutList) aboutObserver.observe(aboutList);

        /* ══════════════════════════════════════
           14. STAT ITEMS BOUNCE IN
        ══════════════════════════════════════ */
        document.querySelectorAll('.stat-item').forEach((item, i) => {
            item.style.transition = `all .5s cubic-bezier(.22,1,.36,1) ${i * .1}s`;
        });

        /* ══════════════════════════════════════
           15. HERO CONTENT PARALLAX
        ══════════════════════════════════════ */
        const heroContent = document.querySelector('.hero-content');
        window.addEventListener('scroll', () => {
            if(!heroContent) return;
            const y = window.scrollY;
            if(y < window.innerHeight){
                heroContent.style.transform = `translateY(${y * .15}px)`;
                heroContent.style.opacity = 1 - (y / window.innerHeight) * .8;
            }
        });

    })();
    </script>
</body>
</html>
