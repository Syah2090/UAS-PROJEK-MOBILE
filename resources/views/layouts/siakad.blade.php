<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiAkad — @yield('title')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { background: #f8fafc; margin: 0; font-family: 'Segoe UI', sans-serif; }

        .app-layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 210px; flex-shrink: 0;
            background: #fff; border-right: 1px solid #e9ecef;
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0;
            height: 100vh; z-index: 200;
            overflow-y: auto; scrollbar-width: none;
        }
        .sidebar::-webkit-scrollbar { display: none; }

        .sidebar-logo {
            display: flex; align-items: center; gap: 10px;
            padding: 16px 16px 14px;
            border-bottom: 1px solid #f0f0f0;
        }
        .sidebar-logo-icon {
            width: 34px; height: 34px; background: #dbeafe;
            border-radius: 10px; display: flex; align-items: center;
            justify-content: center; color: #1d4ed8; font-size: 17px; flex-shrink: 0;
        }
        .sidebar-logo-text { font-size: 15px; font-weight: 600; color: #111827; }

        .sidebar-nav { padding: 10px 10px; flex: 1; }
        .sidebar-group { margin-bottom: 4px; }
        .sidebar-group-label {
            font-size: 10px; font-weight: 600; color: #9ca3af;
            letter-spacing: .07em; text-transform: uppercase;
            padding: 8px 8px 4px;
        }

        .sidebar-item {
            display: flex; align-items: center; gap: 9px;
            padding: 7px 10px; border-radius: 8px;
            font-size: 13px; color: #6b7280;
            text-decoration: none;
            transition: background .15s, color .15s;
            white-space: nowrap;
        }
        .sidebar-item i { font-size: 16px; flex-shrink: 0; }
        .sidebar-item:hover { background: #f8fafc; color: #111827; }
        .sidebar-item.active { background: #eff6ff; color: #1d4ed8; font-weight: 500; }
        .sidebar-item.active i { color: #2563eb; }

        .topbar {
            height: 52px; background: #fff;
            border-bottom: 1px solid #e9ecef;
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 0 20px; position: sticky; top: 0; z-index: 100;
        }
        .topbar-title { font-size: 14px; font-weight: 600; color: #111827; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .topbar-user {
            display: flex; align-items: center; gap: 8px;
            padding: 5px 10px 5px 5px;
            border: 1px solid #e9ecef; border-radius: 10px;
            background: #fff; cursor: pointer;
        }
        .topbar-avatar {
            width: 28px; height: 28px;
            background: #dbeafe; color: #1d4ed8;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 600;
        }
        .topbar-name { font-size: 12px; font-weight: 500; color: #111827; line-height: 1.2; }
        .topbar-role { font-size: 10px; }
        .role-admin    { color: #1d4ed8; }
        .role-operator { color: #5b21b6; }
        .role-dosen    { color: #065f46; }
        .role-mahasiswa{ color: #92400e; }

        .nav-dropdown {
            border: 1px solid #e9ecef !important; border-radius: 12px !important;
            padding: 6px !important; min-width: 190px;
            box-shadow: 0 4px 16px rgba(0,0,0,.08) !important;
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
            transition: background .15s;
        }
        .btn-logout:hover { background: #fee2e2; }

        .main-wrapper { margin-left: 210px; display: flex; flex-direction: column; min-height: 100vh; flex: 1; }
        .main-content { padding: 24px; flex: 1; }

        .flash-success {
            display: flex; align-items: center; gap: 10px;
            background: #f0fdf4; border: 1px solid #bbf7d0;
            border-radius: 10px; padding: 12px 16px;
            margin-bottom: 20px; font-size: 13px; color: #166534;
        }
        .flash-error {
            display: flex; align-items: center; gap: 10px;
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 10px; padding: 12px 16px;
            margin-bottom: 20px; font-size: 13px; color: #991b1b;
        }
        .flash-close {
            margin-left: auto; background: none; border: none;
            color: inherit; opacity: .5; cursor: pointer; font-size: 12px;
        }
        .flash-close:hover { opacity: 1; }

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
                   class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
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