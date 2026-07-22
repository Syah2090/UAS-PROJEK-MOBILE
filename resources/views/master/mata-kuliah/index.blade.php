@extends('layouts.siakad')

@section('title', 'Data Mata Kuliah')

@push('styles')
<style>
    .sia-info-label { display: flex; align-items: center; gap: 4px; margin-bottom: 3px; }
    .sia-info-label i { font-size: 12px; }
    .card-code { font-size: 13px; color: #6c757d; margin-top: 2px; font-family: monospace; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            const cards = document.querySelectorAll('.sia-card');

            cards.forEach(card => {
                const name = card.querySelector('.sia-card-name') ?
                            card.querySelector('.sia-card-name').textContent.toLowerCase() : '';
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

    const grid = document.querySelector('.sia-grid');
    if (grid) {
        grid.style.opacity = '0';
        setTimeout(() => {
            grid.style.transition = 'opacity 0.6s ease';
            grid.style.opacity = '1';
        }, 100);
    }
});
</script>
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

<form id="filterForm" method="GET" class="w-100">
    <div class="d-flex gap-2 mb-3 flex-wrap">
        <div class="search-wrap">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="search-box"
                   value="{{ request('search') }}"
                   placeholder="Cari kode atau nama mata kuliah..."
                   onchange="this.form.submit()">
        </div>
        @if(in_array(auth()->user()->role, ['admin', 'operator', 'dosen']))
        <select name="semester" class="form-select form-select-sm" style="height:42px;width:auto;min-width:150px;border-radius:8px;font-size:13px" onchange="this.form.submit()">
            <option value="">Semua Semester</option>
            @for($s = 1; $s <= 8; $s++)
            <option value="{{ $s }}" {{ (string)request('semester') === (string)$s ? 'selected' : '' }}>
                Semester {{ $s }}
            </option>
            @endfor
        </select>
        @endif
    </div>
</form>

<div class="sia-grid">
    @forelse($mataKuliah as $mk)
    @php
        $inisial = strtoupper(substr($mk->kode_mk, 0, 2));
        $colors = ['av-blue','av-teal','av-coral','av-purple','av-amber'];
        $color = $colors[rand(0, count($colors)-1)];
    @endphp
    <div class="sia-card">
        <div class="sia-card-top">
            <div class="sia-avatar {{ $color }}">{{ $inisial }}</div>
            <div style="flex:1; min-width:0">
                <div class="sia-card-name">{{ $mk->nama_mk }}</div>
                <div class="card-code">{{ $mk->kode_mk }}</div>
                <div class="sia-card-badges">
                    @if($mk->status === 'Active')
                        <span class="badge-pill badge-success">● Aktif</span>
                    @else
                        <span class="badge-pill bg-secondary text-white">● Non-Aktif</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="sia-card-section">
            <i class="bi bi-mortarboard"></i> Informasi
        </div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label">SKS</div>
                <div class="sia-info-val">{{ $mk->sks }} SKS</div>
            </div>
            <div>
                <div class="sia-info-label">Semester</div>
                <div class="sia-info-val">Semester {{ $mk->semester }}</div>
            </div>
            <div>
                <div class="sia-info-label">Tipe</div>
                <div class="sia-info-val">{{ $mk->tipe }}</div>
            </div>
            <div>
                <div class="sia-info-label">Program Studi</div>
                <div class="sia-info-val">{{ $mk->programStudi->nama_prodi ?? '—' }}</div>
            </div>
        </div>

        <div class="sia-card-footer">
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
