<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            min-height: 100vh;
            margin: 0;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeSlideRight {
            from { opacity: 0; transform: translateX(-14px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* ── Wrapper: 2 kolom ── */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* ── Kolom kiri: Form Login ── */
        .login-col {
            flex: 0 0 460px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
            background:
                radial-gradient(circle at 0% 0%, rgba(29,78,216,.04), transparent 45%),
                radial-gradient(circle at 100% 100%, rgba(29,78,216,.03), transparent 45%),
                #fff;
        }
        .login-card {
            width: 100%;
            max-width: 380px;
            background: #fff;
            border: 1px solid #f1f3f5;
            border-radius: 22px;
            padding: 36px 32px;
            box-shadow: 0 10px 40px rgba(15,23,42,.06);
            animation: fadeSlideUp .5s ease both;
        }
        .icon-wrap {
            width: 48px; height: 48px;
            background: #dbeafe;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
        }
        .icon-wrap i { font-size: 22px; color: #1d4ed8; }
        .login-title {
            font-size: 21px; font-weight: 700;
            color: #212529; margin-bottom: 4px;
        }
        .login-sub {
            font-size: 13px; color: #6c757d;
            margin-bottom: 28px;
        }
        .login-footer {
            text-align: center;
            font-size: 11.5px;
            color: #adb5bd;
            margin-top: 20px;
        }
        .form-label {
            font-size: 13px; font-weight: 500;
            color: #374151; margin-bottom: 6px;
        }
        .form-control {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            height: 44px;
            transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus {
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29,78,216,.1);
        }
        .input-group:focus-within .input-group-text {
            border-color: #1d4ed8 !important;
        }
        .input-group .form-control { border-radius: 10px 0 0 10px; }
        .input-group-text { transition: border-color .15s; }
        .btn-toggle-pass {
            border: 1px solid #dee2e6; border-left: none;
            background: #fff; color: #6c757d;
            border-radius: 0 10px 10px 0;
            padding: 0 14px;
            transition: background .15s, color .15s;
        }
        .btn-toggle-pass:hover { background: #f8fafc; color: #1d4ed8; }
        .btn-login {
            background: #1d4ed8; color: #fff;
            border: none; border-radius: 10px;
            padding: 12px; font-size: 14px;
            font-weight: 600; width: 100%;
            transition: background .15s, transform .15s, box-shadow .15s;
            display: flex; align-items: center;
            justify-content: center; gap: 6px;
            box-shadow: 0 4px 14px rgba(29,78,216,.25);
        }
        .btn-login:hover { background: #1e40af; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(29,78,216,.3); }
        .btn-login:active { transform: translateY(0); }
        .alert-error {
            background: #fee2e2; border: 1px solid #fecaca;
            border-radius: 10px; padding: 10px 14px;
            font-size: 13px; color: #991b1b;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }

        /* ── Kolom kanan: Preview Grafik ── */
        .preview-col {
            flex: 1;
            background:
                radial-gradient(circle at 20% 20%, rgba(96,165,250,.35), transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(129,140,248,.3), transparent 50%),
                linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #1e40af 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }
        .pv-circle1 {
            position: absolute; top: -80px; right: 30px;
            width: 280px; height: 280px; border-radius: 50%;
            background: rgba(255,255,255,.05);
            filter: blur(2px);
        }
        .pv-circle2 {
            position: absolute; bottom: -100px; left: -60px;
            width: 320px; height: 320px; border-radius: 50%;
            background: rgba(255,255,255,.04);
        }
        .pv-circle3 {
            position: absolute; top: 45%; left: 6%;
            width: 90px; height: 90px; border-radius: 50%;
            background: rgba(255,255,255,.03);
        }
        .pv-grid-overlay {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 42px 42px;
            pointer-events: none;
        }

        .pv-content {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 480px;
            animation: fadeSlideRight .6s ease .1s both;
        }
        .pv-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 11px; font-weight: 500;
            letter-spacing: .06em; text-transform: uppercase;
            margin-bottom: 16px;
            color: #fff;
        }
        .pv-title {
            font-size: 28px; font-weight: 700;
            color: #fff; margin-bottom: 10px;
            letter-spacing: -.01em;
            line-height: 1.25;
        }
        .pv-sub {
            font-size: 14px; color: rgba(255,255,255,.65);
            margin-bottom: 36px;
            max-width: 380px;
            line-height: 1.6;
        }

        /* ── Ilustrasi kustom ── */
        .pv-illustration {
            position: relative;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        .pv-illustration svg { width: 100%; height: auto; display: block; }

        @keyframes floatY {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-10px); }
        }
        @keyframes floatY2 {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-7px); }
        }
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        .pv-slide .ilus-cap      { animation: floatY 3.4s ease-in-out infinite; transform-origin: center; transform-box: fill-box; }
        .pv-slide .ilus-book     { animation: floatY2 3.8s ease-in-out .3s infinite; transform-origin: center; transform-box: fill-box; }
        .pv-slide .ilus-badge    { animation: floatY2 3s ease-in-out .5s infinite; transform-origin: center; transform-box: fill-box; }
        .pv-slide .ilus-orbit    { animation: spinSlow 14s linear infinite; transform-origin: center; transform-box: fill-box; }
        .pv-slide .ilus-sparkles circle { animation: floatY 2.6s ease-in-out infinite; transform-origin: center; transform-box: fill-box; }

        /* Floating stat chips (di atas ilustrasi) */
        .pv-chip {
            position: absolute;
            display: flex; align-items: center; gap: 9px;
            background: rgba(255,255,255,.95);
            border-radius: 14px;
            padding: 9px 14px 9px 10px;
            box-shadow: 0 12px 28px rgba(15,23,42,.22);
            animation: floatY2 3.6s ease-in-out infinite;
        }
        .pv-chip-icon {
            width: 30px; height: 30px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
        }
        .pv-chip-val { font-size: 14px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .pv-chip-lbl { font-size: 9.5px; color: #94a3b8; text-transform: uppercase; letter-spacing: .04em; font-weight: 600; }
        .chip-1 { top: -6px; left: -18px; animation-delay: 0s; }
        .chip-2 { bottom: 30px; right: -24px; animation-delay: .5s; }
        .chip-3 { bottom: -14px; left: 30px; animation-delay: .9s; }

        .pv-features {
            display: flex; justify-content: center; flex-wrap: wrap; gap: 10px;
            margin-top: 44px;
        }
        .pv-feature {
            display: flex; align-items: center; gap: 8px;
            color: rgba(255,255,255,.8);
            font-size: 12.5px;
        }

        /* ── Slider 2 tampilan ── */
        .pv-slider {
            position: relative;
            min-height: 620px;
        }
        .pv-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .8s ease;
        }
        .pv-slide.active {
            position: relative;
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .pv-dots {
            display: flex; justify-content: center; gap: 8px;
            margin-top: 26px;
        }
        .pv-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,.3);
            cursor: pointer;
            transition: background .25s, width .25s;
        }
        .pv-dot.active {
            background: #fff;
            width: 22px;
            border-radius: 5px;
        }
        .pv-feature i {
            width: 26px; height: 26px;
            background: rgba(255,255,255,.1);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
        }

        /* ── Mobile banner (default: disembunyikan, hanya tampil di layar sempit lewat media query) ── */
        .mobile-banner {
            display: none;
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #1e40af 100%);
            position: relative;
            overflow: hidden;
            padding: 28px 24px 40px;
            text-align: center;
        }
        .mobile-banner .mb-circle1 {
            position: absolute; top: -50px; right: -30px;
            width: 160px; height: 160px; border-radius: 50%;
            background: rgba(255,255,255,.08);
        }
        .mobile-banner .mb-circle2 {
            position: absolute; bottom: -60px; left: -30px;
            width: 150px; height: 150px; border-radius: 50%;
            background: rgba(255,255,255,.06);
        }
        .mb-icon {
            width: 44px; height: 44px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
            position: relative; z-index: 1;
        }
        .mb-icon i { font-size: 20px; color: #fff; }
        .mobile-banner .pv-tag {
            position: relative; z-index: 1;
            margin-bottom: 10px;
        }
        .mobile-banner .mb-title {
            position: relative; z-index: 1;
            font-size: 19px; font-weight: 700;
            color: #fff; margin-bottom: 6px;
        }
        .mobile-banner .mb-sub {
            position: relative; z-index: 1;
            font-size: 12.5px; color: rgba(255,255,255,.8);
            max-width: 320px; margin: 0 auto;
        }

        /* ── Responsive breakpoints ── */
        @media (max-width: 991px) {
            .preview-col { display: none; }
            .login-wrapper { flex-direction: column; }
            .login-col { flex: 1; padding: 0; }
            .mobile-banner { display: block; }
            .login-card {
                border-radius: 0;
                box-shadow: none;
                border: none;
                max-width: 460px;
                margin-top: -24px;
                position: relative;
                z-index: 2;
            }
            .icon-wrap { display: none; }
        }

        @media (max-width: 480px) {
            .login-card { padding: 28px 22px; }
            .mobile-banner { padding: 24px 18px 34px; }
            .mb-title { font-size: 17px; }
            .login-title { font-size: 19px; }
            .btn-login { padding: 13px; font-size: 15px; }
            .form-control { height: 46px; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- ══ MOBILE BANNER (hanya tampil di layar sempit) ══ --}}
    <div class="mobile-banner">
        <div class="mb-circle1"></div>
        <div class="mb-circle2"></div>
        <div class="mb-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <div class="pv-tag">
            <i class="bi bi-shield-check"></i> Sistem Informasi Akademik
        </div>
        <div class="mb-title">Pantau Perkuliahanmu, Tanpa Ribet</div>
        <p class="mb-sub">Cek nilai dan jadwal kuliah kapan saja, di mana saja, hanya dalam beberapa klik.</p>
    </div>

    {{-- ══ KOLOM KIRI: FORM LOGIN ══ --}}
    <div class="login-col">
        <div class="login-card">

            <div class="icon-wrap">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <div class="login-title">Selamat Datang</div>
            <div class="login-sub">Masuk untuk mengakses sistem data mahasiswa</div>

            {{-- Error message --}}
            @if ($errors->any())
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius:10px 0 0 10px; border-color:#dee2e6; background:#f8fafc">
                            <i class="bi bi-envelope" style="color:#6c757d; font-size:14px"></i>
                        </span>
                        <input type="email" name="email" class="form-control"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}" required>
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius:10px 0 0 10px; border-color:#dee2e6; background:#f8fafc">
                            <i class="bi bi-lock" style="color:#6c757d; font-size:14px"></i>
                        </span>
                        <input type="password" name="password" id="passwordInput"
                            class="form-control" placeholder="••••••••" required>
                        <button type="button" class="btn-toggle-pass"
                            onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon" style="font-size:14px"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>

            </form>

            <div class="login-footer">
                &copy; {{ now()->year }} Sistem Informasi Akademik
            </div>
        </div>
    </div>

    {{-- ══ KOLOM KANAN: PREVIEW DASHBOARD ══ --}}
    <div class="preview-col">
        <div class="pv-grid-overlay"></div>
        <div class="pv-circle1"></div>
        <div class="pv-circle2"></div>
        <div class="pv-circle3"></div>

        <div class="pv-content">
            <div class="pv-slider">

                {{-- ═══ SLIDE 1: Manajemen Data Akademik ═══ --}}
                <div class="pv-slide active" data-slide="0">
                    <div class="pv-tag">
                        <i class="bi bi-mortarboard-fill"></i> Sistem Informasi Akademik
                    </div>
                    <div class="pv-title">Pantau Perkuliahanmu,<br>Tanpa Ribet</div>
                    <p class="pv-sub">Cek nilai dan jadwal kuliah kapan saja, di mana saja, hanya dalam beberapa klik.</p>

                    <div class="pv-illustration">
                        <svg viewBox="0 0 400 340" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <filter id="softShadow1" x="-50%" y="-50%" width="200%" height="200%">
                                    <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="#0b1e63" flood-opacity="0.28"/>
                                </filter>
                            </defs>

                            <path d="M60,150 C40,80 120,20 210,25 C300,30 360,80 355,160 C350,235 290,300 200,305 C105,310 82,225 60,150 Z"
                                fill="rgba(255,255,255,.05)"/>

                            <g class="ilus-sparkles">
                                <circle cx="45" cy="70" r="3.5" fill="#fbbf24" opacity=".8"/>
                                <circle cx="360" cy="200" r="3" fill="#4ade80" opacity=".7"/>
                                <circle cx="30" cy="230" r="2.5" fill="#60a5fa" opacity=".7"/>
                                <circle cx="330" cy="40" r="2.5" fill="#fbbf24" opacity=".6"/>
                            </g>

                            <path d="M120,255 L280,255 L262,278 L138,278 Z" fill="rgba(0,0,0,.15)"/>
                            <rect x="150" y="278" width="100" height="8" rx="4" fill="rgba(255,255,255,.2)"/>

                            <g filter="url(#softShadow1)">
                                <rect x="95" y="95" width="210" height="150" rx="14" fill="#ffffff"/>
                                <rect x="109" y="109" width="182" height="106" rx="8" fill="#eef2ff"/>
                                <rect x="128" y="170" width="20" height="35" rx="4" fill="#93c5fd"/>
                                <rect x="158" y="150" width="20" height="55" rx="4" fill="#3b82f6"/>
                                <rect x="188" y="130" width="20" height="75" rx="4" fill="#1d4ed8"/>
                                <rect x="218" y="158" width="20" height="47" rx="4" fill="#60a5fa"/>
                                <polyline points="128,145 158,120 188,100 218,112 248,90"
                                    fill="none" stroke="#22c55e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="248" cy="90" r="4.5" fill="#22c55e"/>
                                <rect x="128" y="222" width="70" height="6" rx="3" fill="#c7d2fe"/>
                                <rect x="204" y="222" width="40" height="6" rx="3" fill="#e0e7ff"/>
                            </g>

                            <g class="ilus-book" filter="url(#softShadow1)">
                                <rect x="35" y="222" width="70" height="16" rx="4" fill="#fbbf24" transform="rotate(-4 70 230)"/>
                                <rect x="38" y="206" width="70" height="16" rx="4" fill="#f472b6" transform="rotate(3 73 214)"/>
                                <rect x="40" y="190" width="70" height="16" rx="4" fill="#34d399" transform="rotate(-2 75 198)"/>
                            </g>

                            <circle class="ilus-orbit" cx="336" cy="96" r="34" fill="none" stroke="rgba(255,255,255,.25)" stroke-width="1.5" stroke-dasharray="4 6"/>
                            <g class="ilus-cap" filter="url(#softShadow1)">
                                <ellipse cx="322" cy="118" rx="19" ry="5" fill="rgba(0,0,0,.12)"/>
                                <path d="M322,88 L354,101 L322,114 L290,101 Z" fill="#1e293b"/>
                                <rect x="313" y="101" width="18" height="12" rx="2" fill="#334155"/>
                                <circle cx="322" cy="101" r="4" fill="#fbbf24"/>
                                <line x1="354" y1="101" x2="354" y2="118" stroke="#fbbf24" stroke-width="2"/>
                                <circle cx="354" cy="121" r="3" fill="#fbbf24"/>
                            </g>

                            <g class="ilus-badge" filter="url(#softShadow1)">
                                <circle cx="90" cy="118" r="17" fill="#22c55e"/>
                                <path d="M82,118 L88,124 L99,111" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                        </svg>

                        <div class="pv-chip chip-1">
                            <div class="pv-chip-icon" style="background:#eff6ff;color:#2563eb">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <div class="pv-chip-val">28</div>
                                <div class="pv-chip-lbl">Mahasiswa</div>
                            </div>
                        </div>
                        <div class="pv-chip chip-2">
                            <div class="pv-chip-icon" style="background:#f0fdf4;color:#16a34a">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div>
                                <div class="pv-chip-val">100%</div>
                                <div class="pv-chip-lbl">Aktif</div>
                            </div>
                        </div>
                        <div class="pv-chip chip-3">
                            <div class="pv-chip-icon" style="background:#fef3c7;color:#b45309">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <div>
                                <div class="pv-chip-val">Live</div>
                                <div class="pv-chip-lbl">Real-time</div>
                            </div>
                        </div>
                    </div>

                    <div class="pv-features">
                        <div class="pv-feature"><i class="bi bi-shield-check"></i> Data aman</div>
                        <div class="pv-feature"><i class="bi bi-lightning-charge"></i> Real-time</div>
                        <div class="pv-feature"><i class="bi bi-graph-up"></i> Laporan lengkap</div>
                    </div>
                </div>

                {{-- ═══ SLIDE 2: Keamanan Data ═══ --}}
                <div class="pv-slide" data-slide="1">
                    <div class="pv-tag">
                        <i class="bi bi-shield-lock-fill"></i> Keamanan Terjamin
                    </div>
                    <div class="pv-title">Data akademik<br>tersimpan aman</div>
                    <p class="pv-sub">Setiap data dienkripsi dan dicadangkan otomatis, sehingga informasi kampus selalu terlindungi.</p>

                    <div class="pv-illustration">
                        <svg viewBox="0 0 400 340" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <filter id="softShadow2" x="-50%" y="-50%" width="200%" height="200%">
                                    <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="#0b1e63" flood-opacity="0.28"/>
                                </filter>
                                <linearGradient id="shieldGrad" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#ffffff"/>
                                    <stop offset="100%" stop-color="#dbeafe"/>
                                </linearGradient>
                            </defs>

                            <path d="M60,150 C40,80 120,20 210,25 C300,30 360,80 355,160 C350,235 290,300 200,305 C105,310 82,225 60,150 Z"
                                fill="rgba(255,255,255,.05)"/>

                            <g class="ilus-sparkles">
                                <circle cx="55" cy="60" r="3.5" fill="#fbbf24" opacity=".8"/>
                                <circle cx="350" cy="230" r="3" fill="#4ade80" opacity=".7"/>
                                <circle cx="40" cy="250" r="2.5" fill="#60a5fa" opacity=".7"/>
                                <circle cx="320" cy="55" r="2.5" fill="#fbbf24" opacity=".6"/>
                            </g>

                            {{-- orbit dashed di sekeliling shield --}}
                            <circle class="ilus-orbit" cx="200" cy="165" r="108" fill="none" stroke="rgba(255,255,255,.2)" stroke-width="1.5" stroke-dasharray="5 8"/>

                            {{-- shield utama --}}
                            <g filter="url(#softShadow2)">
                                <path d="M200,55 L268,82 L268,168 C268,224 240,262 200,282 C160,262 132,224 132,168 L132,82 Z"
                                    fill="url(#shieldGrad)"/>
                                {{-- gembok --}}
                                <path d="M186,158 a14,14 0 0 1 28,0 v14 h-28 z" fill="none" stroke="#1d4ed8" stroke-width="7" stroke-linejoin="round"/>
                                <rect x="178" y="172" width="44" height="36" rx="7" fill="#1d4ed8"/>
                                <circle cx="200" cy="188" r="4.5" fill="#dbeafe"/>
                                <rect x="197.5" y="188" width="5" height="10" fill="#dbeafe"/>
                            </g>

                            {{-- awan backup melayang --}}
                            <g class="ilus-cap" filter="url(#softShadow2)">
                                <ellipse cx="320" cy="128" rx="21" ry="5" fill="rgba(0,0,0,.1)"/>
                                <path d="M300,108 a11,11 0 0 1 8,-18 a14,14 0 0 1 27,-2 a10,10 0 0 1 1,20 z" fill="#ffffff"/>
                                <path d="M312,100 l0,10 M317,100 l0,10" stroke="#60a5fa" stroke-width="2.5" stroke-linecap="round"/>
                                <path d="M311,106 l3,-5 l3,5" fill="none" stroke="#60a5fa" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>

                            {{-- kunci melayang --}}
                            <g class="ilus-book" filter="url(#softShadow2)">
                                <ellipse cx="76" cy="230" rx="19" ry="5" fill="rgba(0,0,0,.1)"/>
                                <circle cx="70" cy="208" r="11" fill="none" stroke="#fbbf24" stroke-width="5"/>
                                <rect x="78" y="212" width="26" height="6" rx="2" fill="#fbbf24" transform="rotate(28 78 212)"/>
                            </g>

                            {{-- badge verifikasi --}}
                            <g class="ilus-badge" filter="url(#softShadow2)">
                                <circle cx="92" cy="110" r="17" fill="#22c55e"/>
                                <path d="M84,110 L90,116 L101,103" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                        </svg>

                        <div class="pv-chip chip-1">
                            <div class="pv-chip-icon" style="background:#eff6ff;color:#2563eb">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <div>
                                <div class="pv-chip-val">SSL</div>
                                <div class="pv-chip-lbl">Terenkripsi</div>
                            </div>
                        </div>
                        <div class="pv-chip chip-2">
                            <div class="pv-chip-icon" style="background:#f0fdf4;color:#16a34a">
                                <i class="bi bi-cloud-arrow-up-fill"></i>
                            </div>
                            <div>
                                <div class="pv-chip-val">Auto</div>
                                <div class="pv-chip-lbl">Backup</div>
                            </div>
                        </div>
                        <div class="pv-chip chip-3">
                            <div class="pv-chip-icon" style="background:#fef3c7;color:#b45309">
                                <i class="bi bi-eye-fill"></i>
                            </div>
                            <div>
                                <div class="pv-chip-val">24/7</div>
                                <div class="pv-chip-lbl">Monitoring</div>
                            </div>
                        </div>
                    </div>

                    <div class="pv-features">
                        <div class="pv-feature"><i class="bi bi-hdd-network"></i> Server terpercaya</div>
                        <div class="pv-feature"><i class="bi bi-arrow-repeat"></i> Backup rutin</div>
                        <div class="pv-feature"><i class="bi bi-person-check"></i> Akses terkontrol</div>
                    </div>
                </div>

            </div>

            {{-- indikator titik --}}
            <div class="pv-dots">
                <span class="pv-dot active" data-index="0"></span>
                <span class="pv-dot" data-index="1"></span>
            </div>
        </div>
    </div>

</div>

<script>
(function () {
    const slides = document.querySelectorAll('.pv-slide');
    const dots   = document.querySelectorAll('.pv-dot');
    let current  = 0;
    let timer;

    function showSlide(index) {
        slides.forEach((s, i) => s.classList.toggle('active', i === index));
        dots.forEach((d, i) => d.classList.toggle('active', i === index));
        current = index;
    }

    function nextSlide() {
        showSlide((current + 1) % slides.length);
    }

    function startAutoplay() {
        timer = setInterval(nextSlide, 5000);
    }

    function resetAutoplay() {
        clearInterval(timer);
        startAutoplay();
    }

    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            showSlide(parseInt(dot.dataset.index, 10));
            resetAutoplay();
        });
    });

    if (slides.length > 1) startAutoplay();
})();

function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>

</body>
</html>