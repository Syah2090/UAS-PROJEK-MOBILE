@extends('layouts.siakad')

@section('title', 'Detail KRS')

@push('styles')
<style>
    .detail-card-icon {
        width: 34px; height: 34px; border-radius: 10px;
        background: #dbeafe; display: flex; align-items: center; justify-content:center;
    }
    .detail-card-icon i { color: #1d4ed8; font-size: 15px; }

    .detail-row {
        display: flex; padding: 12px 20px;
        border-bottom: 1px solid #f8f8f8; font-size: 13px;
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { width: 140px; flex-shrink: 0; color: #6c757d; font-weight: 500; }
    .detail-val { color: #212529; flex: 1; }

    .badge-fuzzy-Lulus       { background: #e0f2fe; color: #075985; }
    .badge-fuzzy-Konsultasi  { background: #fff7ed; color: #9a3412; }
    .badge-fuzzy-Tidak_Lulus { background: #fef2f2; color: #991b1b; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-journal-check"></i>
        </div>
        <div>
            <h5 class="fw-semibold mb-0">Detail KRS #{{ $krs->id }}</h5>
            <p class="text-muted mb-0" style="font-size:13px">
                Terdaftar {{ $krs->tgl_daftar ? \Carbon\Carbon::parse($krs->tgl_daftar)->format('d M Y') : '—' }}
            </p>
        </div>
    </div>
    <a href="{{ strtolower(trim(auth()->user()->role ?? '')) === 'mahasiswa' ? route('krs.mahasiswa') : route('krs.index') }}" class="btn-action">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-6">

        {{-- Info Mahasiswa --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon"><i class="bi bi-person"></i></div>
                <div class="detail-card-title">Data Mahasiswa</div>
            </div>
            <div class="detail-row">
                <span class="detail-label">Nama</span>
                <span class="detail-val fw-500">{{ $krs->mahasiswa->nama ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">NIM</span>
                <span class="detail-val">{{ $krs->mahasiswa->nim ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Program Studi</span>
                <span class="detail-val">{{ $krs->mahasiswa->programStudi->nama_prodi ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Angkatan</span>
                <span class="detail-val">{{ $krs->mahasiswa->angkatan ?? '—' }}</span>
            </div>
        </div>

        {{-- Info KRS --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon"><i class="bi bi-journal-check"></i></div>
                <div class="detail-card-title">Info KRS</div>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tanggal Daftar</span>
                <span class="detail-val">
                    {{
                        $krs->tgl_daftar
                            ? \Carbon\Carbon::parse($krs->tgl_daftar)->format('d M Y')
                            : ($krs->created_at ? \Carbon\Carbon::parse($krs->created_at)->format('d M Y') : '—')
                    }}
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-val">
                    <span class="badge-pill badge-{{ $krs->status }}">
                        ● {{ $krs->status === 'Active' ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </span>
            </div>
        </div>

    </div>
    <div class="col-lg-6">

        {{-- Info Kelas --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon"><i class="bi bi-easel2"></i></div>
                <div class="detail-card-title">Data Kelas</div>
            </div>
            <div class="detail-row">
                <span class="detail-label">Kode Kelas</span>
                <span class="detail-val fw-600" style="color:#1d4ed8">{{ $krs->kelas->kode_kelas ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Mata Kuliah</span>
                <span class="detail-val">{{ $krs->kelas->mataKuliah->nama_mk ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">SKS</span>
                <span class="detail-val">{{ $krs->kelas->mataKuliah->sks ?? '—' }} SKS</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Dosen</span>
                <span class="detail-val">{{ $krs->kelas->dosen->nama ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Hari</span>
                <span class="detail-val">{{ $krs->kelas->hari ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Jam</span>
                <span class="detail-val">
                    {{ $krs->kelas->jam_mulai ? \Carbon\Carbon::parse($krs->kelas->jam_mulai)->format('H:i') : '—' }}
                    –
                    {{ $krs->kelas->jam_selesai ? \Carbon\Carbon::parse($krs->kelas->jam_selesai)->format('H:i') : '—' }}
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Ruangan</span>
                <span class="detail-val">{{ $krs->kelas->ruangan->nama_ruangan ?? '—' }}</span>
            </div>
        </div>

        @if(isset($semesterStats))
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon"><i class="bi bi-check2-circle"></i></div>
                <div class="detail-card-title">Kelayakan Semester Depan</div>
            </div>
            <div class="px-3 pt-2 pb-1">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:11px;font-weight:500;color:#6c757d">Lihat Kelayakan untuk Semester</label>
                        <select name="semester" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($semesterOptions as $sem)
                            <option value="{{ $sem }}" {{ (int)$semesterDipilih === (int)$sem ? 'selected' : '' }}>
                                Semester {{ $sem }} {{ $sem === $krs->mahasiswa->semester + 1 ? '(Mendatang)' : '' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="detail-row">
                <span class="detail-label">IPK</span>
                <span class="detail-val">{{ number_format($semesterStats['ipk'], 2) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total SKS</span>
                <span class="detail-val">{{ $semesterStats['total_sks'] }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">SKS Lulus</span>
                <span class="detail-val">{{ $semesterStats['sks_lulus'] }} ({{ $semesterStats['sks_pct'] }}%)</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Rekomendasi Fuzzy</span>
                <span class="detail-val">
                    <span class="badge-pill badge-fuzzy-{{ $semesterStats['fuzzy_rekomendasi'] }}">
                        ● {{ $semesterStats['fuzzy_rekomendasi'] === 'Lulus' ? 'Lulus' : ($semesterStats['fuzzy_rekomendasi'] === 'Konsultasi' ? 'Konsultasi' : 'Tidak Lulus') }}
                    </span>
                    <div style="font-size:10px;color:#6c757d;margin-top:2px">Skor: {{ $semesterStats['fuzzy_score'] }}</div>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Syarat Sistem</span>
                <span class="detail-val">
                    <span class="badge-pill badge-{{ $semesterStats['eligible'] ? 'Active' : 'Inactive' }}">
                        ● {{ $semesterStats['eligible'] ? 'Memenuhi syarat' : 'Belum memenuhi syarat' }}
                    </span>
                </span>
            </div>
            @if(isset($kelayakan) && $kelayakan && $kelayakan->keputusan)
            <div class="detail-row">
                <span class="detail-label">Keputusan Dosen</span>
                <span class="detail-val">
                    <span class="badge-pill badge-{{ $kelayakan->keputusan }}">
                        ● {{ $kelayakan->keputusan === 'Lulus' ? 'Lulus' : ($kelayakan->keputusan === 'Konsultasi' ? 'Konsultasi' : 'Tidak Lulus') }}
                    </span>
                    @if($kelayakan->decided_at)
                    <div style="font-size:10px;color:#6c757d;margin-top:2px">
                        {{ \Carbon\Carbon::parse($kelayakan->decided_at)->format('d M Y H:i') }}
                    </div>
                    @endif
                </span>
            </div>
            @endif
        </div>
        @endif

        {{-- Actions --}}
        @if(strtolower(auth()->user()->role) === 'admin')
        <div class="d-flex gap-2">
            <a href="{{ route('krs.edit', $krs->id) }}" class="btn-action primary flex-grow-1 justify-content-center">
                <i class="bi bi-pencil"></i> Edit KRS
            </a>
            <form action="{{ route('krs.destroy', $krs->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-action danger"
                    onclick="return confirm('Yakin hapus KRS ini?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
        @endif
        @if(in_array(strtolower(auth()->user()->role), ['admin', 'dosen']) && $krs->status === 'Inactive')
        <form action="{{ route('krs.validate', $krs->id) }}" method="POST" class="mt-2">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="Active">
            <button type="submit" class="btn-action primary flex-grow-1 justify-content-center">
                <i class="bi bi-check-lg"></i> Validasi KRS
            </button>
        </form>
        @endif

    </div>
</div>

@endsection
