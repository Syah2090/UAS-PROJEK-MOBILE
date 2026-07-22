@extends('layouts.siakad')

@section('title', 'Pengumpulan Tugas')

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap"><i class="bi bi-upload"></i></div>
        <div>
            <h5>Pengumpulan Tugas</h5>
            <p>Kelola pengumpulan & penilaian tugas mahasiswa</p>
        </div>
    </div>
    @if(strtolower(auth()->user()->role) === 'mahasiswa')
    <a href="{{ route('pengumpulan-tugas.create.mahasiswa') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Pengumpulan
    </a>
    @elseif(in_array(strtolower(auth()->user()->role), ['admin', 'operator', 'dosen']) && Route::has('pengumpulan-tugas.create'))
    <a href="{{ route('pengumpulan-tugas.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Pengumpulan
    </a>
    @endif
</div>

<div class="stat-row">
    <div class="stat-card">
        <div class="stat-label">Total</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tepat Waktu</div>
        <div class="stat-value text-success">{{ $stats['tepat_waktu'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Terlambat</div>
        <div class="stat-value text-danger">{{ $stats['terlambat'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sudah Dinilai</div>
        <div class="stat-value text-warning">{{ $stats['sudah_nilai'] }}</div>
    </div>
</div>

<form method="GET">
    <div class="toolbar">
        <select name="mahasiswa_nim" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua Mahasiswa —</option>
            @foreach($mahasiswaList as $mhs)
            <option value="{{ $mhs->nim }}" {{ request('mahasiswa_nim') == $mhs->nim ? 'selected' : '' }}>
                {{ $mhs->nama }} ({{ $mhs->nim }})
            </option>
            @endforeach
        </select>
        <select name="semester" onchange="this.form.submit()" class="filter-select">
            <option value="">— Semua Semester —</option>
            @foreach($semesters as $s)
            <option value="{{ $s }}" {{ ($semester ?? '') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
            @endforeach
        </select>
        <select name="tugas_id" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua Tugas —</option>
            @foreach($tugasList as $t)
            <option value="{{ $t->id }}" {{ request('tugas_id') == $t->id ? 'selected' : '' }}>
                {{ $t->judul_tugas }} ({{ $t->kelas->kode_kelas ?? '—' }})
            </option>
            @endforeach
        </select>
        @if(request('mahasiswa_nim') || request('tugas_id') || request('semester'))
        <a href="{{ strtolower(auth()->user()->role) === 'mahasiswa' ? route('pengumpulan-tugas.mahasiswa') : route('pengumpulan-tugas.index') }}" class="btn-reset">
            <i class="bi bi-x"></i> Reset
        </a>
        @endif
    </div>
</form>

@if($pengumpulan->isEmpty())
<div class="empty-state">
    <i class="bi bi-inbox"></i>
    <p>Belum ada data pengumpulan tugas</p>
</div>
@else
<div class="sia-grid">
    @foreach($pengumpulan as $p)
    <div class="sia-card">
        <div class="sia-card-top">
            <div class="sia-avatar av-blue">{{ strtoupper(substr($p->mahasiswa->nama ?? 'MH', 0, 2)) }}</div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $p->mahasiswa->nama ?? '—' }}</div>
                <div class="sia-card-sub">{{ $p->mahasiswa->nim ?? '—' }}</div>
                <div class="sia-card-badges">
                    <span class="badge-pill {{ $p->status === 'Tepat_waktu' ? 'badge-success' : 'badge-danger' }}">
                        ● {{ $p->status === 'Tepat_waktu' ? 'Tepat Waktu' : 'Terlambat' }}
                    </span>
                    @if($p->nilai !== null)
                    <span class="badge-pill badge-info">Nilai: {{ number_format($p->nilai, 1) }}</span>
                    @else
                    <span class="badge-pill badge-secondary">Belum dinilai</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="sia-card-section">Detail Tugas</div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label">Tugas</div>
                <div class="sia-info-val">{{ Str::limit($p->tugas->judul_tugas ?? '—', 40) }}</div>
            </div>
            <div>
                <div class="sia-info-label">Kelas</div>
                <div class="sia-info-val">{{ $p->tugas->kelas->kode_kelas ?? '—' }}</div>
            </div>
            <div>
                <div class="sia-info-label">Tgl Kumpul</div>
                <div class="sia-info-val">{{ $p->tgl_kumpul->format('d M Y, H:i') }}</div>
            </div>
            <div>
                <div class="sia-info-label">File</div>
                @if($p->file_tugas)
                <div class="sia-info-val">
                    <a href="{{ route(strtolower(auth()->user()->role) === 'mahasiswa' ? 'pengumpulan-tugas.download.mahasiswa' : 'pengumpulan-tugas.download', $p->id) }}" style="color:#1d4ed8;text-decoration:none">
                        <i class="bi bi-download"></i> Download
                    </a>
                </div>
                @else
                <div class="sia-info-val empty">—</div>
                @endif
            </div>
        </div>

        @if(strtolower(auth()->user()->role) === 'dosen')
        <div class="sia-card-section">Penilaian</div>
        <div class="sia-card-info">
            <div style="grid-column:1/-1">
                <form action="{{ route('pengumpulan-tugas.input-nilai', $p->id) }}" method="POST" style="display:flex;gap:8px;align-items:center">
                    @csrf
                    <input type="number" name="nilai" min="0" max="100"
                           value="{{ $p->nilai }}"
                           placeholder="0-100"
                           style="width:80px;height:36px;padding:4px 10px;border:1px solid #dee2e6;border-radius:8px;font-size:12px">
                    <button type="submit" class="btn-tambah" style="height:36px;padding:0 14px;font-size:12px">
                        <i class="bi bi-check-lg"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
        @endif

        <div class="sia-card-footer">
            @if(strtolower(auth()->user()->role) === 'dosen')
            <a href="{{ route('pengumpulan-tugas.show', $p->id) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            @elseif(in_array(strtolower(auth()->user()->role), ['admin', 'operator']))
            <a href="{{ route('pengumpulan-tugas.show', $p->id) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="{{ route('pengumpulan-tugas.edit', $p->id) }}" class="btn-edit-card">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form action="{{ route('pengumpulan-tugas.destroy', $p->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del-card" onclick="return confirm('Yakin hapus data ini?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
            @elseif(strtolower(auth()->user()->role) === 'mahasiswa')
            <a href="{{ route('pengumpulan-tugas.show.mahasiswa', $p->id) }}" class="btn-detail-card">
                <i class="bi bi-eye"></i> Detail
            </a>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
