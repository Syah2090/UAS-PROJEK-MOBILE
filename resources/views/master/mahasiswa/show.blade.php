@extends('layouts.siakad')

@section('title', 'Detail Mahasiswa')

@section('header-nav')
    <a href="{{ route('dashboard') }}"
       class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('data-mahasiswa') }}"
       class="nav-link-item {{ request()->routeIs('data-mahasiswa') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Mahasiswa
    </a>

    <a href="{{ route('dosen.index') }}"
       class="nav-link-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i> Dosen
    </a>

    <a href="{{ route('program-studi.index') }}"
       class="nav-link-item {{ request()->routeIs('program-studi.*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard"></i> Program Studi
    </a>

    <a href="{{ route('mata-kuliah.index') }}"
       class="nav-link-item {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Mata Kuliah
    </a>

    <a href="{{ route('ruang.index') }}"
       class="nav-link-item {{ request()->routeIs('ruang.*') ? 'active' : '' }}">
        <i class="bi bi-door-open"></i> Ruang
    </a>

    <a href="{{ route('users.index') }}"
       class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
@endsection

@push('styles')
<style>
    .detail-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        width: 100%;
        max-width: 640px;
        overflow: hidden;
        margin: 0 auto;
    }
    .detail-hero {
        background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
        padding: 32px;
        display: flex; align-items: center; gap: 20px;
    }
    .hero-avatar {
        width: 64px; height: 64px; border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; font-weight: 700; color: #fff;
        flex-shrink: 0;
        border: 2px solid rgba(255,255,255,0.4);
    }
    .hero-name  { font-size: 18px; font-weight: 700; color: #fff; line-height: 1.3; }
    .hero-nim   { font-size: 13px; color: rgba(255,255,255,0.75); margin-top: 2px; }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 5px;
        margin-top: 8px;
        font-size: 11px; font-weight: 600;
        padding: 3px 10px; border-radius: 100px;
        background: rgba(255,255,255,0.2); color: #fff;
        border: 1px solid rgba(255,255,255,0.3);
    }
    .detail-section {
        padding: 20px 28px 4px;
        border-top: 1px solid #f0f0f0;
    }
    .detail-section:first-of-type { border-top: none; }
    .section-label {
        font-size: 9px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .1em;
        color: #94a3b8; margin-bottom: 14px;
        display: flex; align-items: center; gap: 6px;
    }
    .section-label i { font-size: 13px; }
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px 24px;
        padding-bottom: 20px;
    }
    .info-key {
        font-size: 10px; text-transform: uppercase;
        letter-spacing: .05em; color: #9ca3af;
        margin-bottom: 3px;
    }
    .info-val {
        font-size: 13px; font-weight: 500; color: #1f2937;
        line-height: 1.4;
    }
    .chip-prodi {
        font-size: 12px;
        background: #f1f5f9; color: #475569;
        padding: 3px 10px; border-radius: 100px;
        display: inline-block;
    }
    .chip-fakultas {
        font-size: 12px;
        background: #ede9fe; color: #5b21b6;
        padding: 3px 10px; border-radius: 100px;
        display: inline-block;
    }
    .chip-status-Aktif { background: #dcfce7; color: #166534; }
    .chip-status-Cuti  { background: #fef3c7; color: #92400e; }
    .chip-status-Lulus { background: #dbeafe; color: #1e40af; }
    .chip-status {
        font-size: 12px; font-weight: 600;
        padding: 3px 10px; border-radius: 100px;
        display: inline-block;
    }
    .detail-footer {
        padding: 16px 28px;
        border-top: 1px solid #f0f0f0;
        display: flex; gap: 8px;
    }
    .btn-back {
        border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px;
        padding: 9px 18px; font-size: 13px;
        display: inline-flex; align-items: center; gap: 5px;
        text-decoration: none;
        transition: background .15s;
    }
    .btn-back:hover { background: #f8fafc; color: #374151; }
    .btn-edit {
        flex: 1;
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 9px 18px; font-size: 13px; font-weight: 500;
        display: inline-flex; align-items: center; justify-content: center; gap: 5px;
        text-decoration: none;
        transition: background .15s;
    }
    .btn-edit:hover { background: #1e40af; color: #fff; }
    .btn-del {
        border: 1px solid #dee2e6; background: #fff;
        color: #dc3545; border-radius: 8px;
        padding: 9px 14px; font-size: 13px;
        display: inline-flex; align-items: center; gap: 5px;
        cursor: pointer;
        transition: background .15s, border-color .15s;
    }
    .btn-del:hover { background: #fee2e2; border-color: #dc3545; }
    .back-link {
        font-size: 12px; color: #6c757d; text-decoration: none;
        display: inline-flex; align-items: center; gap: 4px;
        padding: 16px 28px 0;
    }
    .back-link:hover { color: #212529; }
</style>
@endpush

@section('content')

<div class="detail-card">

    <a href="{{ route('data-mahasiswa') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali ke daftar
    </a>

    <div class="detail-hero">
        <div class="hero-avatar">
            {{ strtoupper(substr($mahasiswa->nama, 0, 2)) }}
        </div>
        <div>
            <div class="hero-name">{{ $mahasiswa->nama }}</div>
            <div class="hero-nim">{{ $mahasiswa->nim }}</div>
            <div class="hero-badge">● {{ $mahasiswa->status }}</div>
        </div>
    </div>

    <div class="detail-section">
        <div class="section-label">
            <i class="bi bi-mortarboard"></i> Data Akademik
        </div>
        <div class="info-grid">

            <div class="info-item" style="grid-column:1/-1">
                <div class="info-key">Program Studi</div>
                <div class="info-val">
                    <span class="chip-prodi">{{ $mahasiswa->programStudi->nama_prodi ?? '—' }}</span>
                </div>
            </div>

            <div class="info-item" style="grid-column:1/-1">
                <div class="info-key">Fakultas</div>
                <div class="info-val">
                    <span class="chip-fakultas">{{ $mahasiswa->programStudi->fakultas ?? '—' }}</span>
                </div>
            </div>

            <div class="info-item">
                <div class="info-key">Angkatan</div>
                <div class="info-val">{{ $mahasiswa->angkatan }}</div>
            </div>

            <div class="info-item">
                <div class="info-key">Semester</div>
                <div class="info-val">Semester {{ $mahasiswa->semester }}</div>
            </div>

            <div class="info-item">
                <div class="info-key">Status</div>
                <div class="info-val">
                    <span class="chip-status chip-status-{{ $mahasiswa->status }}">
                        {{ $mahasiswa->status }}
                    </span>
                </div>
            </div>

        </div>
    </div>

    @if($mahasiswa->user)
    <div class="detail-section">
        <div class="section-label">
            <i class="bi bi-person-circle"></i> Akun Pengguna
        </div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-key">Nama Akun</div>
                <div class="info-val">{{ $mahasiswa->user->name }}</div>
            </div>
            <div class="info-item">
                <div class="info-key">Email</div>
                <div class="info-val">{{ $mahasiswa->user->email }}</div>
            </div>
        </div>
    </div>
    @endif

    <div class="detail-footer">
        <a href="{{ route('data-mahasiswa') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        {{-- Edit: admin & operator | Hapus: admin only --}}
        @if(in_array(strtolower(trim(auth()->user()->role)), ['admin', 'operator']))
        <a href="{{ route('edit-mahasiswa', $mahasiswa->nim) }}" class="btn-edit">
            <i class="bi bi-pencil"></i> Edit Data
        </a>
        @endif

        @if(strtolower(trim(auth()->user()->role)) === 'admin')
        <form action="{{ route('hapus-mahasiswa', $mahasiswa->nim) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-del"
                onclick="return confirm('Yakin ingin menghapus data {{ $mahasiswa->nama }}?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
        @endif
    </div>

</div>

@endsection