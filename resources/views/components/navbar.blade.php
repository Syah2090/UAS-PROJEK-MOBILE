<nav style="
    background: #fff;
    border-bottom: 1px solid #e9ecef;
    padding: 0 24px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
">
    {{-- Brand --}}
    <div class="d-flex align-items-center gap-2">
        <div style="
            width: 32px; height: 32px;
            background: #dbeafe;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        ">
            <i class="bi bi-mortarboard-fill" style="color:#1d4ed8; font-size:16px"></i>
        </div>
        <span style="font-size:14px; font-weight:600; color:#212529">SiAkad</span>
    </div>

    {{-- Menu & User --}}
    <div class="d-flex align-items-center gap-3">

        {{-- Navigasi --}}
        <a href="{{ route('data-mahasiswa') }}" style="
            font-size:13px; color:#6c757d; text-decoration:none;
            display:flex; align-items:center; gap:5px;
            padding: 6px 10px; border-radius:8px;
            transition: background .15s, color .15s;
            {{ request()->routeIs('data-mahasiswa') ? 'background:#dbeafe; color:#1d4ed8;' : '' }}
        ">
            <i class="bi bi-people"></i> Mahasiswa
        </a>

        {{-- Divider --}}
        <div style="width:1px; height:24px; background:#e9ecef;"></div>

        {{-- User dropdown --}}
        <div class="dropdown">
            <button class="dropdown-toggle d-flex align-items-center gap-2"
                style="
                    border: 1px solid #dee2e6;
                    background: #fff;
                    border-radius: 10px;
                    padding: 5px 12px 5px 6px;
                    font-size: 13px;
                    cursor: pointer;
                "
                data-bs-toggle="dropdown">

                {{-- Avatar inisial --}}
                <div style="
                    width: 28px; height: 28px;
                    background: #dbeafe; color: #1d4ed8;
                    border-radius: 50%;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 11px; font-weight: 600;
                ">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>

                <div style="text-align:left; line-height:1.2">
                    <div style="font-weight:500; color:#212529; font-size:12px">
                        {{ auth()->user()->name }}
                    </div>
                    <div style="font-size:10px; color:#6c757d; text-transform:capitalize">
                        @if(auth()->user()->role === 'admin')
                            <span style="color:#1d4ed8">● Admin</span>
                        @elseif(auth()->user()->role === 'dosen')
                            <span style="color:#065f46">● Dosen</span>
                        @else
                            <span style="color:#92400e">● Mahasiswa</span>
                        @endif
                    </div>
                </div>
            </button>

            <ul class="dropdown-menu dropdown-menu-end" style="
                border: 1px solid #e9ecef;
                border-radius: 12px;
                padding: 6px;
                min-width: 180px;
                box-shadow: 0 4px 16px rgba(0,0,0,.08);
            ">
                <li>
                    <div style="padding: 8px 12px; border-bottom: 1px solid #f0f0f0; margin-bottom:4px">
                        <div style="font-size:12px; font-weight:600; color:#212529">
                            {{ auth()->user()->name }}
                        </div>
                        <div style="font-size:11px; color:#6c757d">
                            {{ auth()->user()->email }}
                        </div>
                    </div>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="
                            width: 100%;
                            background: none; border: none;
                            padding: 8px 12px;
                            font-size: 13px; color: #dc3545;
                            border-radius: 8px; cursor: pointer;
                            display: flex; align-items: center; gap: 8px;
                            transition: background .15s;
                        "
                        onmouseover="this.style.background='#fee2e2'"
                        onmouseout="this.style.background='none'">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</nav>