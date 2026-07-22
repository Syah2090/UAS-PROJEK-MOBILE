<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiAkad — @yield('title')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/sia-design.css') }}" rel="stylesheet">
    <script>
        (function(){
            var t = localStorage.getItem('sia_theme');
            if(t === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
    <style>
        * { box-sizing: border-box; }
        body { background: var(--sia-bg, #f8fafc); margin: 0; font-family: 'Segoe UI', sans-serif; transition: background .3s, color .3s; }

        .app-layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 210px; flex-shrink: 0;
            background: #fff; border-right: 1px solid #e9ecef;
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0;
            height: 100vh; z-index: 200;
            overflow-y: auto; scrollbar-width: none;
            transition: background .3s, border-color .3s;
        }
        .sidebar::-webkit-scrollbar { display: none; }

        .sidebar-logo {
            display: flex; align-items: center; gap: 10px;
            padding: 16px 16px 14px;
            border-bottom: 1px solid #f0f0f0;
            background: linear-gradient(135deg, #f0f7ff, #faf5ff);
            transition: background .3s, border-color .3s;
        }
        .sidebar-logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 10px; display: flex; align-items: center;
            justify-content: center; color: #fff; font-size: 17px; flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(59,130,246,.25);
            transition: transform .2s;
        }
        .sidebar-logo-icon:hover { transform: rotate(-8deg) scale(1.08); }
        .sidebar-logo-text {
            font-size: 16px; font-weight: 700;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar-nav { padding: 10px 10px; flex: 1; }
        .sidebar-group { margin-bottom: 4px; }
        .sidebar-group-label {
            font-size: 10px; font-weight: 600; color: #9ca3af;
            letter-spacing: .07em; text-transform: uppercase;
            padding: 8px 8px 4px;
        }

        .sidebar-item {
            display: flex; align-items: center; gap: 9px;
            padding: 8px 10px; border-radius: 8px;
            font-size: 13px; color: #6b7280;
            text-decoration: none;
            transition: all .2s cubic-bezier(.22,1,.36,1);
            white-space: nowrap;
            position: relative;
        }
        .sidebar-item i { font-size: 16px; flex-shrink: 0; transition: transform .2s; }
        .sidebar-item:hover { background: #f8fafc; color: #111827; }
        .sidebar-item:hover i { transform: scale(1.15); }
        .sidebar-item.active {
            background: linear-gradient(135deg, #eff6ff, #eef2ff);
            color: #1d4ed8; font-weight: 500;
            box-shadow: 0 1px 4px rgba(29,78,216,.08);
        }
        .sidebar-item.active i { color: #2563eb; transform: scale(1.1); }
        .sidebar-item.active::after {
            content: '';
            position: absolute; right: -10px; top: 50%; transform: translateY(-50%);
            width: 3px; height: 20px;
            background: linear-gradient(180deg, #3b82f6, #8b5cf6);
            border-radius: 4px 0 0 4px;
        }

        .topbar {
            height: 52px;
            background: rgba(255,255,255,.85);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(233,236,239,.8);
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 0 20px; position: sticky; top: 0; z-index: 100;
            transition: background .3s, border-color .3s;
        }
        .topbar-title { font-size: 14px; font-weight: 600; color: #111827; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .topbar-user {
            display: flex; align-items: center; gap: 8px;
            padding: 5px 10px 5px 5px;
            border: 1px solid #e9ecef; border-radius: 10px;
            background: #fff; cursor: pointer;
            transition: all .2s;
        }
        .topbar-user:hover {
            border-color: #c7d2fe;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            transform: translateY(-1px);
        }
        .topbar-avatar {
            width: 30px; height: 30px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 600;
            box-shadow: 0 1px 4px rgba(59,130,246,.25);
            transition: transform .2s;
        }
        .topbar-user:hover .topbar-avatar { transform: scale(1.08); }
        .topbar-name { font-size: 12px; font-weight: 500; color: #111827; line-height: 1.2; }
        .topbar-role { font-size: 10px; }
        .role-admin    { color: #1d4ed8; }
        .role-operator { color: #5b21b6; }
        .role-dosen    { color: #065f46; }
        .role-mahasiswa{ color: #92400e; }

        .nav-dropdown {
            border: 1px solid #e9ecef !important; border-radius: 12px !important;
            padding: 6px !important; min-width: 190px;
            box-shadow: 0 8px 24px rgba(0,0,0,.1) !important;
            animation: dropIn .2s ease;
        }
        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .nav-dropdown-header {
            padding: 8px 12px; border-bottom: 1px solid #f0f0f0; margin-bottom: 4px;
        }
        .nav-dropdown-name  { font-size: 12px; font-weight: 600; color: #111827; }
        .nav-dropdown-email { font-size: 11px; color: #6b7280; }
        .btn-logout {
            width: 100%; background: none; border: none;
            padding: 8px 12px; font-size: 13px; color: #dc3545;
            border-radius: 8px; cursor: pointer;
            display: flex; align-items: center; gap: 8px;
            transition: all .15s;
        }
        .btn-logout:hover { background: #fee2e2; transform: translateX(2px); }

        .main-wrapper { margin-left: 210px; display: flex; flex-direction: column; min-height: 100vh; flex: 1; }
        .main-content { padding: 24px; flex: 1; }

        .flash-success {
            display: flex; align-items: center; gap: 10px;
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
            border: 1px solid #bbf7d0;
            border-radius: 10px; padding: 12px 16px;
            margin-bottom: 20px; font-size: 13px; color: #166534;
            animation: flashIn .4s ease both;
        }
        .flash-error {
            display: flex; align-items: center; gap: 10px;
            background: linear-gradient(135deg, #fef2f2, #fef2f2);
            border: 1px solid #fecaca;
            border-radius: 10px; padding: 12px 16px;
            margin-bottom: 20px; font-size: 13px; color: #991b1b;
            animation: flashIn .4s ease both;
        }
        @keyframes flashIn {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .flash-close {
            margin-left: auto; background: none; border: none;
            color: inherit; opacity: .5; cursor: pointer; font-size: 12px;
            transition: opacity .15s, transform .15s;
        }
        .flash-close:hover { opacity: 1; transform: scale(1.2); }

        #darkToggle {
            width: 36px; height: 36px;
            border: 1px solid #e9ecef; border-radius: 8px;
            background: #fff; color: #6c757d;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all .2s;
        }
        #darkToggle:hover {
            background: #f8fafc;
            border-color: #c7d2fe;
            transform: rotate(15deg);
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .25s; }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.3); z-index: 199; }
            .sidebar-overlay.show { display: block; }
        }

        @yield('extra-styles')
    </style>
    @stack('styles')
</head>
<body>

@php $role = strtolower(auth()->user()->role); @endphp

<div class="app-layout">

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-logo">
            <div class="sidebar-logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <span class="sidebar-logo-text">SiAkad</span>
        </div>

        <nav class="sidebar-nav">

            {{-- ── Utama (semua role) ── --}}
            <div class="sidebar-group">
                <div class="sidebar-group-label">Utama</div>
                <a href="{{ route('dashboard') }}"
                   class="sidebar-item {{ request()->routeIs('dashboard') && !request()->routeIs('dashboard.settings') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                @if(in_array($role, ['admin', 'operator']))
                <a href="{{ route('dashboard.settings') }}"
                   class="sidebar-item {{ request()->routeIs('dashboard.settings') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Pengaturan Dashboard
                </a>
                @endif
            </div>

            {{-- ── Akademik (admin, operator & dosen) ── --}}
            @if(in_array($role, ['admin', 'operator', 'dosen']))
            <div class="sidebar-group">
                <div class="sidebar-group-label">Akademik</div>
                <a href="{{ route('data-mahasiswa') }}"
                   class="sidebar-item {{ request()->routeIs('data-mahasiswa') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Mahasiswa
                </a>
                <a href="{{ route('dosen.index') }}"
                   class="sidebar-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Dosen
                </a>
                <a href="{{ route('program-studi.index') }}"
                   class="sidebar-item {{ request()->routeIs('program-studi.*') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard"></i> Program Studi
                </a>
                <a href="{{ route('mata-kuliah.index') }}"
                   class="sidebar-item {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Mata Kuliah
                </a>
                <a href="{{ route('ruang.index') }}"
                   class="sidebar-item {{ request()->routeIs('ruang.*') ? 'active' : '' }}">
                    <i class="bi bi-door-open"></i> Ruang
                </a>
                <a href="{{ route('kelas.index') }}"
                   class="sidebar-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                    <i class="bi bi-easel2"></i> Kelas
                </a>
            </div>
            @endif

            {{-- ── Perkuliahan (admin, operator & dosen) ── --}}
            @if(in_array($role, ['admin', 'operator', 'dosen']))
            <div class="sidebar-group">
                <div class="sidebar-group-label">Perkuliahan</div>
                <a href="{{ route('krs.index') }}"
                   class="sidebar-item {{ request()->routeIs('krs.*') ? 'active' : '' }}">
                    <i class="bi bi-card-checklist"></i> KRS
                </a>
                <a href="{{ route('kehadiran.index') }}"
                   class="sidebar-item {{ request()->routeIs('kehadiran.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Kehadiran
                </a>
                <a href="{{ route('tugas.index') }}"
                   class="sidebar-item {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Tugas
                </a>
                <a href="{{ route('pengumpulan-tugas.index') }}"
                   class="sidebar-item {{ request()->routeIs('pengumpulan-tugas.*') ? 'active' : '' }}">
                    <i class="bi bi-upload"></i> Pengumpulan Tugas
                </a>
                <a href="{{ route('nilai.index') }}"
                   class="sidebar-item {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Nilai
                </a>
                <a href="{{ route('kelayakan.index') }}"
                   class="sidebar-item {{ request()->routeIs('kelayakan.*') ? 'active' : '' }}">
                    <i class="bi bi-check2-circle"></i> Kelayakan
                </a>
                <a href="{{ route('manajemen-belajar.index') }}"
                   class="sidebar-item {{ request()->routeIs('manajemen-belajar.*') ? 'active' : '' }}">
                    <i class="bi bi-lightbulb"></i> Manajemen Belajar
                </a>
            </div>
            @endif

            {{-- ── Perkuliahan Mahasiswa ── --}}
            @if($role === 'mahasiswa')
            <div class="sidebar-group">
                <div class="sidebar-group-label">Perkuliahan Saya</div>
                <a href="{{ route('mata-kuliah.index') }}"
                   class="sidebar-item {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Mata Kuliah
                </a>
                <a href="{{ route('kelas.saya') }}"
                   class="sidebar-item {{ request()->routeIs('kelas.saya') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> Kelas Saya
                </a>
                <a href="{{ route('krs.mahasiswa') }}"
                   class="sidebar-item {{ request()->routeIs('krs.mahasiswa') ? 'active' : '' }}">
                    <i class="bi bi-card-checklist"></i> KRS Saya
                </a>
                <a href="{{ route('kehadiran.mahasiswa') }}"
                   class="sidebar-item {{ request()->routeIs('kehadiran.mahasiswa') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Kehadiran Saya
                </a>
                <a href="{{ route('tugas.mahasiswa') }}"
                   class="sidebar-item {{ request()->routeIs('tugas.mahasiswa') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Tugas Saya
                </a>
                <a href="{{ route('pengumpulan-tugas.mahasiswa') }}"
                   class="sidebar-item {{ request()->routeIs('pengumpulan-tugas.mahasiswa') ? 'active' : '' }}">
                    <i class="bi bi-upload"></i> Pengumpulan Tugas
                </a>
                <a href="{{ route('nilai.mahasiswa') }}"
                   class="sidebar-item {{ request()->routeIs('nilai.mahasiswa') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Nilai Saya
                </a>
            </div>
            @endif

            {{-- ── Sistem (admin only) ── --}}
            @if($role === 'admin')
            <div class="sidebar-group">
                <div class="sidebar-group-label">Sistem</div>
                <a href="{{ route('users.index') }}"
                   class="sidebar-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Pengguna
                </a>
            </div>
            @endif

        </nav>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <div class="main-wrapper">

        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="d-md-none btn btn-sm btn-light"
                        style="border:1px solid #e9ecef;border-radius:8px;padding:4px 8px;"
                        onclick="openSidebar()">
                    <i class="bi bi-list" style="font-size:18px;"></i>
                </button>
                <span class="topbar-title">@yield('title')</span>
            </div>

            <div class="topbar-right">
                <button id="darkToggle" title="Toggle tema gelap/terang">
                    <i class="bi bi-moon" id="darkIcon"></i>
                </button>
                <div class="dropdown">
                    <button class="topbar-user dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="topbar-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="topbar-name">{{ auth()->user()->name }}</div>
                            <div class="topbar-role">
                                @if($role === 'admin')
                                    <span class="role-admin">● Admin</span>
                                @elseif($role === 'operator')
                                    <span class="role-operator">● Operator</span>
                                @elseif($role === 'dosen')
                                    <span class="role-dosen">● Dosen</span>
                                @else
                                    <span class="role-mahasiswa">● Mahasiswa</span>
                                @endif
                            </div>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end nav-dropdown">
                        <li>
                            <div class="nav-dropdown-header">
                                <div class="nav-dropdown-name">{{ auth()->user()->name }}</div>
                                <div class="nav-dropdown-email">{{ auth()->user()->email }}</div>
                            </div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-logout">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="main-content">

            @if(session('success'))
            <div class="flash-success" id="flash-msg">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button class="flash-close" onclick="document.getElementById('flash-msg').remove()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div class="flash-error" id="flash-err">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ session('error') }}</span>
                <button class="flash-close" onclick="document.getElementById('flash-err').remove()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
    // ── Dark Mode Toggle ──
    (function(){
        var html = document.documentElement;
        var icon = document.getElementById('darkIcon');
        var btn  = document.getElementById('darkToggle');
        var saved = localStorage.getItem('sia_theme');

        function applyTheme(isDark) {
            html.classList.toggle('dark', isDark);
            icon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon';
            btn.style.background = isDark ? '#1e293b' : '#fff';
            btn.style.color = isDark ? '#fbbf24' : '#6c757d';
            btn.style.borderColor = isDark ? '#334155' : '#e9ecef';
            var dash = document.getElementById('appDash');
            if (dash) dash.classList.toggle('dark', isDark);
        }

        applyTheme(saved === 'dark');

        btn.addEventListener('click', function() {
            var isDark = html.classList.toggle('dark');
            localStorage.setItem('sia_theme', isDark ? 'dark' : 'light');
            applyTheme(isDark);
        });
    })();

    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
    setTimeout(() => {
        ['flash-msg','flash-err'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.style.transition = 'opacity .5s, transform .5s';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-6px)';
                setTimeout(() => el.remove(), 500);
            }
        });
    }, 4000);
</script>
@stack('scripts')
</body>
</html>