@extends('layouts.siakad')

@section('title', 'Detail Mahasiswa')

@push('styles')
<style>
    .hero-nim { font-size: 13px; color: rgba(255,255,255,.75); margin-top: 2px; }
    .detail-section { padding: 20px 28px 4px; border-top: 1px solid #f0f0f0; }
    .detail-section:first-of-type { border-top: none; }
    .section-label {
        font-size: 9px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .1em; color: #94a3b8; margin-bottom: 14px;
        display: flex; align-items: center; gap: 6px;
    }
    .section-label i { font-size: 13px; }
    .chip-status-Aktif { background: #dcfce7; color: #166534; }
    .chip-status-Cuti  { background: #fef3c7; color: #92400e; }
    .chip-status-Lulus { background: #dbeafe; color: #1e40af; }
    .chip-status {
        font-size: 12px; font-weight: 600;
        padding: 3px 10px; border-radius: 100px;
        display: inline-block;
    }
    .detail-footer {
        padding: 16px 28px; border-top: 1px solid #f0f0f0;
        display: flex; gap: 8px;
    }
    .btn-edit {
        flex: 1;
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 9px 18px; font-size: 13px; font-weight: 500;
        display: inline-flex; align-items: center; justify-content: center; gap: 5px;
        text-decoration: none; transition: background .15s;
    }
    .btn-edit:hover { background: #1e40af; color: #fff; }
    .btn-del {
        border: 1px solid #dee2e6; background: #fff;
        color: #dc3545; border-radius: 8px;
        padding: 9px 14px; font-size: 13px;
        display: inline-flex; align-items: center; gap: 5px;
        cursor: pointer; transition: background .15s, border-color .15s;
    }
    .btn-del:hover { background: #fee2e2; border-color: #dc3545; }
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
                <div class="info-label">Program Studi</div>
                <div class="info-val">
                    <span class="chip-prodi">{{ $mahasiswa->programStudi->nama_prodi ?? '—' }}</span>
                </div>
            </div>

            <div class="info-item" style="grid-column:1/-1">
                <div class="info-label">Fakultas</div>
                <div class="info-val">
                    <span class="chip-fakultas">{{ $mahasiswa->programStudi->fakultas ?? '—' }}</span>
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">Angkatan</div>
                <div class="info-val">{{ $mahasiswa->angkatan }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Semester</div>
                <div class="info-val">Semester {{ $mahasiswa->semester }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Status</div>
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
                <div class="info-label">Nama Akun</div>
                <div class="info-val">{{ $mahasiswa->user->name }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Email</div>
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
