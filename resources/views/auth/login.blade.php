<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }

        body {
            background: #0b1120;
            min-height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        /* ── Animated background ── */
        .bg-canvas {
            position: fixed; inset: 0;
            overflow: hidden;
            z-index: 0;
        }
        .bg-canvas .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .4;
            animation: orbFloat 12s ease-in-out infinite;
        }
        .orb-1 { width: 520px; height: 520px; background: #1d4ed8; top: -10%; left: -8%; animation-delay: 0s; }
        .orb-2 { width: 400px; height: 400px; background: #7c3aed; bottom: -12%; right: -6%; animation-delay: -4s; }
        .orb-3 { width: 300px; height: 300px; background: #0891b2; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: -8s; }
        .orb-4 { width: 200px; height: 200px; background: #f59e0b; top: 15%; right: 20%; animation-delay: -2s; opacity: .2; }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0,0) scale(1); }
            25%      { transform: translate(30px,-40px) scale(1.05); }
            50%      { transform: translate(-20px,20px) scale(.95); }
            75%      { transform: translate(40px,30px) scale(1.02); }
        }

        .grid-overlay {
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 48px 48px;
            z-index: 0;
            pointer-events: none;
        }

        /* ── Stars ── */
        .stars-container {
            position: fixed; inset: 0;
            z-index: 0;
            pointer-events: none;
        }
        .star {
            position: absolute;
            width: 2px; height: 2px;
            background: #fff;
            border-radius: 50%;
            animation: twinkle var(--duration) ease-in-out infinite;
            opacity: 0;
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0; transform: scale(.7); }
            50%      { opacity: var(--max-opacity, .8); transform: scale(1); }
        }

        /* ── Layout ── */
        .login-wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1040px;
            background: rgba(255,255,255,.04);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(0,0,0,.45);
            animation: containerIn .7s ease both;
        }
        @keyframes containerIn {
            from { opacity: 0; transform: scale(.96) translateY(16px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* ── Left panel: Form ── */
        .form-panel {
            flex: 0 0 440px;
            padding: 48px 40px;
            background: rgba(255,255,255,.97);
        }
        .form-panel .brand {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 36px;
            transition: transform .2s;
        }
        .form-panel .brand:hover {
            transform: translateX(4px);
        }
        .form-panel .brand:hover .brand-icon {
            box-shadow: 0 4px 16px rgba(124,58,237,.3);
        }
        .form-panel .brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 20px;
        }
        .form-panel .brand-name {
            font-size: 18px; font-weight: 800;
            background: linear-gradient(135deg, #1e3a8a, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .form-panel .brand-sub {
            font-size: 11px; color: #94a3b8;
            margin-top: -2px;
        }
        .form-panel h1 {
            font-size: 24px; font-weight: 700;
            color: #0f172a; margin-bottom: 6px;
        }
        .form-panel .lead {
            font-size: 14px; color: #64748b;
            margin-bottom: 32px;
        }

        .form-label-custom {
            font-size: 12px; font-weight: 600;
            color: #334155; margin-bottom: 6px;
            display: block;
        }

        .input-wrap {
            position: relative;
            margin-bottom: 20px;
        }
        .input-wrap .input-icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
            z-index: 2;
            transition: color .25s;
        }
        .input-wrap.focused .input-icon { color: #1d4ed8; }

        .input-wrap input {
            width: 100%;
            height: 48px;
            padding: 0 14px 0 44px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            color: #0f172a;
            background: #f8fafc;
            transition: all .25s;
            outline: none;
        }
        .input-wrap input:focus {
            border-color: #1d4ed8;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(29,78,216,.1);
        }
        .input-wrap input.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239,68,68,.1);
        }
        .input-wrap .toggle-pass {
            position: absolute;
            right: 10px; top: 50%;
            transform: translateY(-50%);
            width: 36px; height: 36px;
            border: none; border-radius: 8px;
            background: transparent;
            color: #94a3b8;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all .2s;
            z-index: 2;
        }
        .input-wrap .toggle-pass:hover {
            background: #f1f5f9;
            color: #1d4ed8;
        }

        .input-wrap .input-line {
            position: absolute;
            bottom: 0; left: 50%;
            width: 0; height: 2px;
            background: linear-gradient(90deg, #1d4ed8, #7c3aed);
            transition: all .3s;
            border-radius: 2px;
            z-index: 1;
        }
        .input-wrap.focused .input-line {
            width: 100%;
            left: 0;
        }

        .input-wrap .error-text {
            font-size: 11px; color: #ef4444;
            margin-top: 4px;
            display: none;
            align-items: center; gap: 4px;
        }
        .input-wrap .error-text.show { display: flex; }

        .btn-login {
            width: 100%; height: 50px;
            border: none; border-radius: 12px;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            color: #fff;
            font-size: 15px; font-weight: 600;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            cursor: pointer;
            transition: all .25s;
            position: relative;
            overflow: hidden;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(29,78,216,.35);
        }
        .btn-login:active { transform: translateY(0); }
        .btn-login .btn-shimmer {
            position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.15), transparent);
            transform: translateX(-100%);
            transition: none;
        }
        .btn-login:hover .btn-shimmer {
            animation: shimmer 1.4s ease infinite;
        }
        @keyframes shimmer {
            0%   { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .btn-login.loading {
            pointer-events: none;
        }
        .btn-login.loading .btn-text { display: none; }
        .btn-login.loading .btn-spinner { display: flex; }

        .btn-spinner {
            display: none;
            align-items: center; gap: 8px;
        }
        .btn-spinner .spinner-icon {
            width: 20px; height: 20px;
            border: 2px solid rgba(255,255,255,.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .form-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #94a3b8;
        }

        .alert-custom {
            display: none;
            align-items: center; gap: 10px;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 24px;
            animation: alertIn .35s ease both;
        }
        .alert-custom.show { display: flex; }
        .alert-custom.error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .alert-custom.success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }
        .alert-custom i { font-size: 16px; flex-shrink: 0; }
        @keyframes alertIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Right panel: Preview ── */
        .preview-panel {
            flex: 1;
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .preview-panel::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse at 30% 50%, rgba(29,78,216,.15), transparent 55%),
                radial-gradient(ellipse at 70% 50%, rgba(124,58,237,.12), transparent 50%);
            pointer-events: none;
        }

        .pv-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 11px; font-weight: 500;
            letter-spacing: .04em;
            color: rgba(255,255,255,.8);
            margin-bottom: 20px;
            width: fit-content;
        }

        .pv-title {
            font-size: 30px; font-weight: 800;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 10px;
        }
        .pv-title .gradient-text {
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .pv-sub {
            font-size: 14px;
            color: rgba(255,255,255,.55);
            max-width: 380px;
            line-height: 1.7;
            margin-bottom: 32px;
        }

        /* Stats row */
        .pv-stats {
            display: flex; gap: 24px;
            margin-bottom: 32px;
        }
        .pv-stat {
            display: flex; align-items: center; gap: 10px;
        }
        .pv-stat-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: rgba(255,255,255,.08);
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,.7);
            font-size: 16px;
        }
        .pv-stat-num {
            font-size: 20px; font-weight: 700;
            color: #fff;
            line-height: 1;
        }
        .pv-stat-num .counter { display: inline-block; }
        .pv-stat-lbl {
            font-size: 11px; color: rgba(255,255,255,.5);
            margin-top: 2px;
        }

        /* Feature cards */
        .pv-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .pv-card {
            padding: 14px 16px;
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 14px;
            transition: all .3s;
            cursor: default;
        }
        .pv-card:hover {
            background: rgba(255,255,255,.08);
            border-color: rgba(255,255,255,.12);
            transform: translateY(-2px);
        }
        .pv-card-icon {
            width: 30px; height: 30px;
            border-radius: 8px;
            background: rgba(255,255,255,.08);
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,.7);
            font-size: 14px;
            margin-bottom: 8px;
            transition: all .3s;
        }
        .pv-card:hover .pv-card-icon {
            background: rgba(29,78,216,.2);
            color: #60a5fa;
        }
        .pv-card-title {
            font-size: 12px; font-weight: 600;
            color: #fff;
            margin-bottom: 2px;
        }
        .pv-card-sub {
            font-size: 11px;
            color: rgba(255,255,255,.4);
        }

        .pv-card:nth-child(1) .pv-card-icon { color: #60a5fa; }
        .pv-card:nth-child(2) .pv-card-icon { color: #a78bfa; }
        .pv-card:nth-child(3) .pv-card-icon { color: #34d399; }
        .pv-card:nth-child(4) .pv-card-icon { color: #fbbf24; }

        /* ── Particles ── */
        .particles-canvas {
            position: fixed; inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        /* ── Responsive ── */
        @media (max-width: 991px) {
            .preview-panel { display: none; }
            .form-panel { flex: 1; padding: 36px 28px; }
            .login-container { max-width: 460px; border-radius: 20px; }
            body { overflow-y: auto; }
        }
        @media (max-width: 480px) {
            .form-panel { padding: 28px 20px; }
            .login-wrapper { padding: 12px; }
        }
    </style>
</head>
<body>

<div class="bg-canvas">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="orb orb-4"></div>
</div>
<div class="grid-overlay"></div>
<canvas class="particles-canvas" id="particlesCanvas"></canvas>

<div class="stars-container" id="starsContainer"></div>

<div class="login-wrapper">
    <div class="login-container">

        {{-- ══ LEFT: Form ══ --}}
        <div class="form-panel">
            <a href="{{ url('/') }}" class="brand" style="text-decoration:none;cursor:pointer;">
                <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <div>
                    <div class="brand-name">SIAKAD</div>
                    <div class="brand-sub">Sistem Informasi Akademik</div>
                </div>
            </a>

            <h1>Selamat Datang</h1>
            <p class="lead">Masuk untuk melanjutkan</p>

            <div class="alert-custom error" id="serverAlert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span id="alertMessage">{{ session('error') ?? $errors->first() ?? '' }}</span>
            </div>

            <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                @csrf

                <div class="input-wrap" id="emailWrap">
                    <i class="bi bi-envelope-fill input-icon"></i>
                    <input type="email" name="email" id="emailInput"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}" required autocomplete="email">
                    <div class="input-line"></div>
                    <div class="error-text" id="emailError">
                        <i class="bi bi-exclamation-circle"></i>
                        <span></span>
                    </div>
                </div>

                <div class="input-wrap" id="passwordWrap">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" name="password" id="passwordInput"
                        placeholder="Masukkan password" required autocomplete="current-password">
                    <button type="button" class="toggle-pass" id="togglePass" tabindex="-1">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                    <div class="input-line"></div>
                    <div class="error-text" id="passwordError">
                        <i class="bi bi-exclamation-circle"></i>
                        <span></span>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    <span class="btn-shimmer"></span>
                    <span class="btn-text"><i class="bi bi-box-arrow-in-right"></i> Masuk</span>
                    <span class="btn-spinner">
                        <span class="spinner-icon"></span>
                        Memproses...
                    </span>
                </button>
            </form>

            <div class="form-footer">
                &copy; {{ now()->year }} Sistem Informasi Akademik
            </div>
        </div>

        {{-- ══ RIGHT: Preview ══ --}}
        <div class="preview-panel">
            <div class="pv-tag">
                <i class="bi bi-mortarboard-fill"></i> SIAKAD v2.0
            </div>

            <div class="pv-title">
                Kelola Akademik<br>
                <span class="gradient-text">Cepat &amp; Efisien</span>
            </div>
            <p class="pv-sub">Pantau nilai, jadwal, KRS, dan seluruh aktivitas perkuliahan dalam satu platform terintegrasi.</p>

            <div class="pv-stats">
                <div class="pv-stat">
                    <div class="pv-stat-icon"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="pv-stat-num"><span class="counter" data-target="{{ $stats['mahasiswa'] }}">0</span></div>
                        <div class="pv-stat-lbl">Mahasiswa</div>
                    </div>
                </div>
                <div class="pv-stat">
                    <div class="pv-stat-icon"><i class="bi bi-book-fill"></i></div>
                    <div>
                        <div class="pv-stat-num"><span class="counter" data-target="{{ $stats['mata_kuliah'] }}">0</span></div>
                        <div class="pv-stat-lbl">Mata Kuliah</div>
                    </div>
                </div>
                <div class="pv-stat">
                    <div class="pv-stat-icon"><i class="bi bi-person-badge-fill"></i></div>
                    <div>
                        <div class="pv-stat-num"><span class="counter" data-target="{{ $stats['dosen'] }}">0</span></div>
                        <div class="pv-stat-lbl">Dosen</div>
                    </div>
                </div>
                <div class="pv-stat">
                    <div class="pv-stat-icon"><i class="bi bi-mortarboard"></i></div>
                    <div>
                        <div class="pv-stat-num"><span class="counter" data-target="{{ $stats['prodi'] }}">0</span></div>
                        <div class="pv-stat-lbl">Prodi</div>
                    </div>
                </div>
            </div>

            <div class="pv-cards">
                <div class="pv-card">
                    <div class="pv-card-icon"><i class="bi bi-journal-check"></i></div>
                    <div class="pv-card-title">KRS Online</div>
                    <div class="pv-card-sub">Registrasi mata kuliah tiap semester</div>
                </div>
                <div class="pv-card">
                    <div class="pv-card-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <div class="pv-card-title">Nilai & IPK</div>
                    <div class="pv-card-sub">Pantau hasil akademik real-time</div>
                </div>
                <div class="pv-card">
                    <div class="pv-card-icon"><i class="bi bi-calendar-check"></i></div>
                    <div class="pv-card-title">Presensi</div>
                    <div class="pv-card-sub">Rekap kehadiran otomatis</div>
                </div>
                <div class="pv-card">
                    <div class="pv-card-icon"><i class="bi bi-files"></i></div>
                    <div class="pv-card-title">Tugas</div>
                    <div class="pv-card-sub">Upload & penilaian tugas</div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
(function () {
    'use strict';

    // ── 1. Stars ──────────────────────────────────────────────
    const starsContainer = document.getElementById('starsContainer');
    for (let i = 0; i < 140; i++) {
        const star = document.createElement('div');
        star.className = 'star';
        star.style.left = Math.random() * 100 + '%';
        star.style.top = Math.random() * 100 + '%';
        star.style.setProperty('--duration', (2 + Math.random() * 4) + 's');
        star.style.setProperty('--max-opacity', (.3 + Math.random() * .7));
        star.style.width = star.style.height = (1 + Math.random() * 2) + 'px';
        star.style.animationDelay = (Math.random() * 4) + 's';
        starsContainer.appendChild(star);
    }

    // ── 2. Particles ─────────────────────────────────────────
    const canvas = document.getElementById('particlesCanvas');
    const ctx = canvas.getContext('2d');
    let particles = [];
    let animId;

    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    function initParticles() {
        particles = [];
        const count = Math.min(60, Math.floor(canvas.width * canvas.height / 18000));
        for (let i = 0; i < count; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                vx: (Math.random() - .5) * .4,
                vy: (Math.random() - .5) * .4,
                r: Math.random() * 1.8 + .5,
                a: Math.random() * .4 + .1,
            });
        }
    }
    initParticles();
    window.addEventListener('resize', initParticles);

    function drawParticles() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => {
            p.x += p.vx;
            p.y += p.vy;
            if (p.x < 0) p.x = canvas.width;
            if (p.x > canvas.width) p.x = 0;
            if (p.y < 0) p.y = canvas.height;
            if (p.y > canvas.height) p.y = 0;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(255,255,255,${p.a})`;
            ctx.fill();
        });

        // Connect nearby particles
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 120) {
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.strokeStyle = `rgba(255,255,255,${.08 * (1 - dist / 120)})`;
                    ctx.lineWidth = .5;
                    ctx.stroke();
                }
            }
        }

        animId = requestAnimationFrame(drawParticles);
    }
    drawParticles();

    // ── 3. Counter animation ──────────────────────────────────
    const counters = document.querySelectorAll('.counter');
    let countersAnimated = false;

    function animateCounters() {
        if (countersAnimated) return;
        countersAnimated = true;
        counters.forEach(counter => {
            const target = parseInt(counter.dataset.target, 10);
            const duration = 1800;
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

    // Trigger counter when visible
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) animateCounters();
        });
    }, { threshold: .3 });
    const statEl = document.querySelector('.pv-stats');
    if (statEl) observer.observe(statEl);
    // Fallback after 1.5s
    setTimeout(animateCounters, 1500);

    // ── 4. Input focus effects ────────────────────────────────
    document.querySelectorAll('.input-wrap input').forEach(input => {
        const wrap = input.closest('.input-wrap');

        input.addEventListener('focus', () => wrap.classList.add('focused'));
        input.addEventListener('blur', () => {
            if (!input.value) wrap.classList.remove('focused');
        });
        if (input.value) wrap.classList.add('focused');
    });

    // ── 5. Toggle password ────────────────────────────────────
    const passInput = document.getElementById('passwordInput');
    const toggleBtn = document.getElementById('togglePass');
    const eyeIcon = document.getElementById('eyeIcon');

    toggleBtn.addEventListener('click', () => {
        if (passInput.type === 'password') {
            passInput.type = 'text';
            eyeIcon.className = 'bi bi-eye-slash';
            toggleBtn.classList.add('showing');
        } else {
            passInput.type = 'password';
            eyeIcon.className = 'bi bi-eye';
            toggleBtn.classList.remove('showing');
        }
        passInput.focus();
    });

    // ── 6. Client-side validation ─────────────────────────────
    const loginForm = document.getElementById('loginForm');
    const emailInput = document.getElementById('emailInput');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const serverAlert = document.getElementById('serverAlert');
    const alertMessage = document.getElementById('alertMessage');
    const btnLogin = document.getElementById('btnLogin');

    function showError(wrap, errorEl, msg) {
        wrap.classList.add('focused');
        wrap.querySelector('input').classList.add('is-invalid');
        errorEl.querySelector('span').textContent = msg;
        errorEl.classList.add('show');
    }

    function clearError(wrap, errorEl) {
        wrap.querySelector('input').classList.remove('is-invalid');
        errorEl.classList.remove('show');
    }

    emailInput.addEventListener('input', () => clearError(document.getElementById('emailWrap'), emailError));
    passInput.addEventListener('input', () => clearError(document.getElementById('passwordWrap'), passwordError));

    // Show server-side errors
    @if ($errors->any() || session('error'))
    (function() {
        serverAlert.classList.add('show');
        const msg = '{{ session('error') ?? $errors->first() }}';
        alertMessage.textContent = msg;
        if (msg.toLowerCase().includes('email') || msg.toLowerCase().includes('password')) {
            showError(document.getElementById('emailWrap'), emailError, '');
            emailError.classList.remove('show');
        }
    })();
    @endif

    loginForm.addEventListener('submit', function (e) {
        let valid = true;
        clearError(document.getElementById('emailWrap'), emailError);
        clearError(document.getElementById('passwordWrap'), passwordError);
        serverAlert.classList.remove('show');

        if (!emailInput.value.trim()) {
            showError(document.getElementById('emailWrap'), emailError, 'Email wajib diisi');
            valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
            showError(document.getElementById('emailWrap'), emailError, 'Format email tidak valid');
            valid = false;
        }

        if (!passInput.value) {
            showError(document.getElementById('passwordWrap'), passwordError, 'Password wajib diisi');
            valid = false;
        } else if (passInput.value.length < 3) {
            showError(document.getElementById('passwordWrap'), passwordError, 'Password minimal 3 karakter');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            return;
        }

        // Loading state
        btnLogin.classList.add('loading');
    });

    // ── 7. Typing effect on subtitle ──────────────────────────
    const pvSub = document.querySelector('.pv-sub');
    if (pvSub) {
        const originalText = pvSub.textContent;
        pvSub.textContent = '';
        let idx = 0;
        function typeChar() {
            if (idx < originalText.length) {
                pvSub.textContent += originalText.charAt(idx);
                idx++;
                setTimeout(typeChar, 20 + Math.random() * 30);
            }
        }
        setTimeout(typeChar, 500);
    }

    // ── 8. Orb parallax on mousemove ──────────────────────────
    document.addEventListener('mousemove', e => {
        const x = (e.clientX / window.innerWidth - .5) * 2;
        const y = (e.clientY / window.innerHeight - .5) * 2;

        document.querySelectorAll('.orb').forEach((orb, i) => {
            const speed = .03 + i * .01;
            orb.style.transform = `translate(${x * 30 * speed}px, ${y * 30 * speed}px)`;
        });
    });

    // ── 9. Card stagger animation ──────────────────────────
    document.querySelectorAll('.pv-card').forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(16px)';
        setTimeout(() => {
            card.style.transition = 'all .5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 800 + i * 120);
    });

})();
</script>

</body>
</html>
