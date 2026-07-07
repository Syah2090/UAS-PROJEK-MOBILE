<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoApp — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 260px;
            --topbar-h: 60px;
            --sidebar-from: #0a1628;
            --sidebar-to:   #0d2d3a;
            --bg:      #111827;
            --surface: #1a2535;
            --surface2:#1f2d3f;
            --border:  rgba(255,255,255,0.07);
            --accent:   #14b8a6;
            --accent2:  #0ea5e9;
            --gold:     #f59e0b;
            --text:    #e2e8f0;
            --text-dim:#94a3b8;
            --text-faint:#475569;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: linear-gradient(160deg, var(--sidebar-from) 0%, var(--sidebar-to) 100%);
            border-right: 1px solid rgba(20,184,166,0.12);
            display: flex;
            flex-direction: column;
            z-index: 200;
            overflow: hidden;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: -80px; left: -80px;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(14,165,233,0.18) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar::after {
            content: '';
            position: absolute;
            bottom: 60px; right: -60px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(20,184,166,0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 1.4rem 1.5rem 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            text-decoration: none;
            position: relative;
        }

        .brand-logo {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            border-radius: 10px;
            font-size: 1.1rem;
            color: #fff;
            box-shadow: 0 4px 15px rgba(20,184,166,0.4);
            flex-shrink: 0;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.15rem;
            color: #fff;
            line-height: 1;
        }

        .brand-sub {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--accent);
            font-weight: 600;
            margin-top: 3px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1.2rem 0;
            overflow-y: auto;
        }

        .sidebar-nav::-webkit-scrollbar { width: 3px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); }

        .nav-section-label {
            font-size: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: rgba(255,255,255,0.25);
            font-weight: 700;
            padding: 0.9rem 1.5rem 0.4rem;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1.5rem;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            position: relative;
            transition: all 0.2s ease;
            margin: 1px 0.75rem;
            border-radius: 8px;
        }

        .nav-item-link:hover {
            color: rgba(255,255,255,0.9);
            background: rgba(255,255,255,0.07);
        }

        .nav-item-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(20,184,166,0.25), rgba(14,165,233,0.12));
            border: 1px solid rgba(20,184,166,0.25);
        }

        .nav-item-link.active .nav-icon { color: var(--accent); }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .nav-pip {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 6px var(--accent);
            margin-left: auto;
        }

        .sidebar-profile {
            margin: 0.75rem;
            padding: 0.9rem 1rem;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .profile-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), #f97316);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 13px;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(245,158,11,0.35);
        }

        .profile-info { flex: 1; min-width: 0; }

        .profile-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .profile-role {
            font-size: 0.65rem;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 600;
        }

        .profile-logout {
            width: 28px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            color: rgba(255,255,255,0.35);
            cursor: pointer;
            transition: all 0.2s;
            background: none;
            font-size: 0.85rem;
        }

        .profile-logout:hover {
            border-color: #ef4444;
            color: #ef4444;
            background: rgba(239,68,68,0.1);
        }

        /* ── TOPBAR ── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 100;
        }

        .breadcrumb-root { font-size: 0.78rem; color: var(--text-faint); font-weight: 500; }
        .breadcrumb-sep  { color: var(--text-faint); font-size: 0.75rem; margin: 0 0.4rem; }
        .breadcrumb-current {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .topbar-date { font-size: 0.75rem; color: var(--text-faint); font-weight: 500; }

        .topbar-divider { width: 1px; height: 24px; background: var(--border); }

        .topbar-btn {
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-dim);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            font-size: 0.95rem;
            position: relative;
        }

        .topbar-btn:hover { border-color: var(--accent); color: var(--accent); }

        .notif-dot {
            position: absolute;
            top: 7px; right: 7px;
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--gold);
            border: 1.5px solid var(--surface);
        }

        /* ── MAIN ── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            margin-top: var(--topbar-h);
            min-height: calc(100vh - var(--topbar-h));
            padding: 2rem 2.5rem;
        }

        /* ── FLASH ALERT ── */
        .flash-alert {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 1.1rem;
            background: linear-gradient(90deg, rgba(20,184,166,0.12), rgba(14,165,233,0.06));
            border: 1px solid rgba(20,184,166,0.3);
            border-radius: 8px;
            margin-bottom: 1.75rem;
            font-size: 0.875rem;
            color: var(--accent);
            animation: alertIn 0.35s ease;
        }

        .flash-alert span { color: var(--text); flex: 1; }

        .flash-close {
            background: none; border: none;
            color: var(--text-faint);
            cursor: pointer; padding: 0;
            font-size: 0.8rem;
            transition: color 0.15s;
        }

        .flash-close:hover { color: #ef4444; }

        @keyframes alertIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 3px; }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <a href="#" class="sidebar-brand">
        <div class="brand-logo"><i class="bi bi-bag-fill"></i></div>
        <div>
            <div class="brand-name">TokoApp</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Manajemen</div>

        <a href="{{ route('transaksi.index') }}"
           class="nav-item-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i class="bi bi-receipt nav-icon"></i>
            <span>Transaksi</span>
            @if(request()->routeIs('transaksi.*'))<span class="nav-pip"></span>@endif
        </a>

        <a href="{{ route('pelanggan.index') }}"
           class="nav-item-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
            <i class="bi bi-people nav-icon"></i>
            <span>Pelanggan</span>
            @if(request()->routeIs('pelanggan.*'))<span class="nav-pip"></span>@endif
        </a>

        <a href="{{ route('produk.index') }}"
           class="nav-item-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam nav-icon"></i>
            <span>Produk</span>
            @if(request()->routeIs('produk.*'))<span class="nav-pip"></span>@endif
        </a>

        <div class="nav-section-label" style="margin-top:0.5rem;">Sistem</div>

        <a href="#" class="nav-item-link">
            <i class="bi bi-sliders nav-icon"></i>
            <span>Pengaturan</span>
        </a>
    </nav>

    <div class="sidebar-profile">
        <div class="profile-avatar">AD</div>
        <div class="profile-info">
            <div class="profile-name">Administrator</div>
            <div class="profile-role">Super Admin</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="profile-logout" title="Keluar">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</aside>

{{-- TOPBAR --}}
<header class="topbar">
    <div style="display:flex;align-items:center;">
        <span class="breadcrumb-root">TokoApp</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">@yield('title', 'Dashboard')</span>
    </div>
    <div class="topbar-right">
        <span class="topbar-date">{{ now()->translatedFormat('d M Y') }}</span>
        <div class="topbar-divider"></div>
        <a href="#" class="topbar-btn">
            <i class="bi bi-bell"></i>
            <span class="notif-dot"></span>
        </a>
        <a href="#" class="topbar-btn"><i class="bi bi-search"></i></a>
    </div>
</header>

{{-- MAIN --}}
<main class="main-wrap">
    @if(session('success'))
    <div class="flash-alert" id="flash-msg">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
        <button class="flash-close" onclick="document.getElementById('flash-msg').remove()">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        const el = document.getElementById('flash-msg');
        if (el) {
            el.style.transition = 'opacity 0.5s, transform 0.5s';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(() => el.remove(), 500);
        }
    }, 4000);
</script>
</body>
</html>