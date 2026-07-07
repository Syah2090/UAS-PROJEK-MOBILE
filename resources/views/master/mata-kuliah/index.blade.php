<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Hover effect lebih smooth
    const cards = document.querySelectorAll('.mhs-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-6px)';
            card.style.boxShadow = '0 15px 25px rgba(29,78,216,0.12)';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
            card.style.boxShadow = '';
        });
    });

    // Search real-time (live search)
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            const cards = document.querySelectorAll('.mhs-card');
            
            cards.forEach(card => {
                const name = card.querySelector('.card-name') ? 
                            card.querySelector('.card-name').textContent.toLowerCase() : '';
                const code = card.querySelector('.card-code') ? 
                            card.querySelector('.card-code').textContent.toLowerCase() : '';
                
                if (name.includes(term) || code.includes(term)) {
                    card.style.display = 'block';
                    card.style.opacity = '1';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // Fade in animation saat load
    const grid = document.querySelector('.mhs-grid');
    if (grid) {
        grid.style.opacity = '0';
        setTimeout(() => {
            grid.style.transition = 'opacity 0.6s ease';
            grid.style.opacity = '1';
        }, 100);
    }

    // Konfirmasi hapus dengan animasi
    const deleteButtons = document.querySelectorAll('.btn-del-card, .text-danger');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

});
</script>

@extends('layouts.siakad')

@section('title', 'Data Mata Kuliah')

@section('header-nav')
    <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('data-mahasiswa') }}" class="nav-link-item {{ request()->routeIs('data-mahasiswa') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Mahasiswa
    </a>
    <a href="{{ route('dosen.index') }}" class="nav-link-item {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i> Dosen
    </a>
    <a href="{{ route('program-studi.index') }}" class="nav-link-item {{ request()->routeIs('program-studi.*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard"></i> Program Studi
    </a>
    <a href="{{ route('mata-kuliah.index') }}" class="nav-link-item {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Mata Kuliah
    </a>
    <a href="{{ route('kelas.index') }}" class="nav-link-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
        <i class="bi bi-door-open"></i> Kelas
    </a>
    <a href="{{ route('ruang.index') }}" class="nav-link-item {{ request()->routeIs('ruang.*') ? 'active' : '' }}">
        <i class="bi bi-door-open"></i> Ruang
    </a>
    <a href="{{ route('users.index') }}" class="nav-link-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengguna
    </a>
@endsection

@push('styles')
<style>
    .icon-wrap {
        width: 42px; height: 42px;
        background: #dbeafe;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .icon-wrap i { font-size: 20px; color: #1d4ed8; }

    .stat-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 18px 20px;
    }
    .stat-label {
        font-size: 11px; font-weight: 500;
        text-transform: uppercase; letter-spacing: .06em;
        color: #6c757d; margin-bottom: 6px;
    }
    .stat-value { font-size: 24px; font-weight: 600; color: #212529; }
    .stat-sub   { font-size: 11px; margin-top: 4px; color: #6c757d; }

    .search-wrap { position: relative; flex: 1; }
    .search-wrap .bi-search {
        position: absolute; left: 12px; top: 50%;
        transform: translateY(-50%);
        color: #6c757d; font-size: 14px;
    }
    .search-box {
        width: 100%;
        border: 1px solid #dee2e6; border-radius: 8px;
        padding: 7px 12px 7px 36px;
        font-size: 14px; height: 42px;
        background: #fff;
        transition: border-color .15s, box-shadow .15s;
    }
    .search-box:focus {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29,78,216,.1);
        outline: none;
    }
    .btn-toolbar {
        border: 1px solid #dee2e6; background: #fff;
        color: #6c757d; border-radius: 8px;
        padding: 0 16px; font-size: 13px; height: 42px;
        display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s; cursor: pointer;
    }
    .btn-toolbar:hover { background: #f8fafc; }
    .btn-tambah {
        background: #1d4ed8; color: #fff;
        border: none; border-radius: 8px;
        padding: 0 20px; font-size: 14px; font-weight: 500;
        height: 42px; display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s; text-decoration: none;
    }
    .btn-tambah:hover { background: #1e40af; color: #fff; }

    .mhs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 14px;
    }
    .mhs-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        overflow: hidden;
        transition: border-color .15s, box-shadow .15s;
    }
    .mhs-card:hover {
        border-color: #c7d7f8;
        box-shadow: 0 2px 12px rgba(29,78,216,.06);
    }
    .card-top {
        padding: 14px 16px 12px;
        display: flex; align-items: flex-start; gap: 12px;
        border-bottom: 1px solid #f0f0f0;
    }
    .avatar {
        width: 40px; height: 40px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 600; flex-shrink: 0;
    }
    .av-blue   { background: #dbeafe; color: #1e40af; }
    .av-teal   { background: #ccfbf1; color: #065f46; }
    .av-coral  { background: #fee2e2; color: #991b1b; }
    .av-purple { background: #ede9fe; color: #5b21b6; }
    .av-amber  { background: #fef3c7; color: #92400e; }
    .card-name { font-size: 14px; font-weight: 600; color: #212529; line-height: 1.3; }
    .card-code { font-size: 13px; color: #6c757d; margin-top: 2px; font-family: monospace; }
    .card-badges { display: flex; align-items: center; gap: 6px; margin-top: 7px; flex-wrap: wrap; }
    .badge-pill {
        font-size: 11px; font-weight: 500;
        padding: 2px 9px; border-radius: 100px;
        display: inline-flex; align-items: center; gap: 3px;
    }
    .badge-blue  { background: #dbeafe; color: #1e40af; }
    .badge-green { background: #dcfce7; color: #166534; }
    .card-section-label {
        font-size: 9px; font-weight: 600;
        text-transform: uppercase; letter-spacing: .08em;
        color: #94a3b8;
        padding: 10px 16px 4px;
        border-top: 1px solid #f0f0f0;
    }
    .card-body-info {
        padding: 8px 16px 12px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 14px;
    }
    .info-label {
        font-size: 10px; text-transform: uppercase;
        letter-spacing: .05em; color: #9ca3af;
        margin-bottom: 3px;
        display: flex; align-items: center; gap: 4px;
    }
    .info-val { font-size: 12px; font-weight: 500; color: #374151; }
    .card-footer-act {
        padding: 10px 16px;
        border-top: 1px solid #f0f0f0;
        display: flex; gap: 6px;
    }
    .btn-edit-card {
        flex: 1;
        display: inline-flex; align-items: center;
        justify-content: center; gap: 5px;
        padding: 6px 10px;
        border: 1px solid #dee2e6; border-radius: 8px;
        background: #fff; color: #495057;
        font-size: 12px; cursor: pointer;
        text-decoration: none;
        transition: background .15s, border-color .15s, color .15s;
    }
    .btn-edit-card:hover { background: #dbeafe; border-color: #1d4ed8; color: #1d4ed8; }
    .btn-del-card {
        display: inline-flex; align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border: 1px solid #dee2e6; border-radius: 8px;
        background: #fff; color: #dc3545;
        font-size: 12px; cursor: pointer;
        transition: background .15s, border-color .15s;
    }
    .btn-del-card:hover { background: #fee2e2; border-color: #dc3545; }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-book-fill"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Data Mata Kuliah</h5>
            <p class="text-muted mb-0" style="font-size:13px">Kelola seluruh data mata kuliah</p>
        </div>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'operator']))
    <a href="{{ route('mata-kuliah.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Mata Kuliah
    </a>
    @endif
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Mata Kuliah</div>
            <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total SKS</div>
            <div class="stat-value text-primary">{{ $stats['total_sks'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-label">Semester Aktif</div>
            <div class="stat-value text-success">{{ $stats['semester'] ?? 0 }}</div>
        </div>
    </div>
</div>

<!-- Toolbar -->
<div class="d-flex gap-2 mb-4 flex-wrap">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" class="search-box" 
               value="{{ request('search') }}"
               placeholder="Cari kode atau nama mata kuliah..."
               onchange="document.getElementById('filterForm').submit()">
    </div>
    <button class="btn-toolbar">
        <i class="bi bi-funnel"></i> Filter
    </button>
    <button class="btn-toolbar">
        <i class="bi bi-download"></i> Export
    </button>
</div>

<!-- Cards -->
<div class="mhs-grid">
    @forelse($mataKuliah as $mk)
    @php 
        $inisial = strtoupper(substr($mk->kode_mk, 0, 2)); 
        $colors = ['av-blue','av-teal','av-coral','av-purple','av-amber'];
        $color = $colors[rand(0, count($colors)-1)];
    @endphp
    <div class="mhs-card">
        <div class="card-top">
            <div class="avatar {{ $color }}">{{ $inisial }}</div>
            <div style="flex:1; min-width:0">
                <div class="card-name">{{ $mk->nama_mk }}</div>
                <div class="card-code">{{ $mk->kode_mk }}</div>
                <div class="card-badges">
                    @if($mk->status === 'Active')
                        <span class="badge-pill badge-green">● Aktif</span>
                    @else
                        <span class="badge-pill bg-secondary text-white">● Non-Aktif</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-section-label">
            <i class="bi bi-mortarboard"></i> Informasi
        </div>
        <div class="card-body-info">
            <div>
                <div class="info-label">SKS</div>
                <div class="info-val">{{ $mk->sks }} SKS</div>
            </div>
            <div>
                <div class="info-label">Semester</div>
                <div class="info-val">Semester {{ $mk->semester }}</div>
            </div>
            <div>
                <div class="info-label">Tipe</div>
                <div class="info-val">{{ $mk->tipe }}</div>
            </div>
            <div>
                <div class="info-label">Program Studi</div>
                <div class="info-val">{{ $mk->programStudi->nama_prodi ?? '—' }}</div>
            </div>
        </div>

        <div class="card-footer-act">
            <a href="{{ route('mata-kuliah.show', $mk->id) }}" class="btn-edit-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            @if(in_array(auth()->user()->role, ['admin', 'operator']))
            <a href="{{ route('mata-kuliah.edit', $mk->id) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endif
            @if(auth()->user()->role === 'admin')
            <form action="{{ route('mata-kuliah.destroy', $mk->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-del-card"
                    onclick="return confirm('Yakin ingin menghapus {{ $mk->nama_mk }}?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="bi bi-book"></i>
        <p>Belum ada data mata kuliah</p>
    </div>
    @endforelse
</div>

{{ $mataKuliah->links() }}

@endsection