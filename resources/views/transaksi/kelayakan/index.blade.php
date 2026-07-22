@extends('layouts.siakad')

@section('title', 'Kelayakan Semester Depan')

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="icon-wrap"><i class="bi bi-check2-circle"></i></div>
        <div>
            <h5>Kelayakan Semester Depan</h5>
            <p>Tentukan keputusan Lulus / Konsultasi / Tidak Lulus untuk setiap mahasiswa</p>
        </div>
    </div>
</div>

<form method="GET">
    <div class="toolbar">
        <select name="kelas_id" class="filter-select" onchange="this.form.submit()">
            <option value="">— Semua Kelas —</option>
            @foreach($kelasList as $kelas)
            <option value="{{ $kelas->id }}" {{ (string)$selectedKelasId === (string)$kelas->id ? 'selected' : '' }}>
                {{ $kelas->kode_kelas }} — {{ $kelas->mataKuliah->nama_mk ?? '' }} ({{ $kelas->dosen->nama ?? '' }})
            </option>
            @endforeach
        </select>
    </div>
</form>

@if($mahasiswaKrs->isEmpty())
<div class="empty-state">
    <i class="bi bi-people"></i>
    <p>Tidak ada mahasiswa di kelas ini.</p>
</div>
@else
<div class="sia-grid">
    @foreach($mahasiswaKrs as $mhs)
    @php
        $fuzzyLabel = $mhs['fuzzy_rekomendasi'] === 'Lulus' ? 'Lulus' : ($mhs['fuzzy_rekomendasi'] === 'Konsultasi' ? 'Konsultasi' : 'Tidak Lulus');
        $keputusanLabel = $mhs['keputusan'] === 'Lulus' ? 'Lulus' : ($mhs['keputusan'] === 'Konsultasi' ? 'Konsultasi' : ($mhs['keputusan'] === 'Tidak_Lulus' ? 'Tidak Lulus' : null));
    @endphp
    <div class="sia-card">
        <div class="sia-card-top">
            <div class="sia-avatar av-teal">{{ strtoupper(substr($mhs['nama'], 0, 2)) }}</div>
            <div style="flex:1;min-width:0">
                <div class="sia-card-name">{{ $mhs['nama'] }}</div>
                <div class="sia-card-sub">{{ $mhs['nim'] }} &middot; {{ $mhs['prodi'] }}</div>
                <div class="sia-card-badges">
                    <span class="badge-pill badge-info">Sem {{ $mhs['semester'] }}</span>
                    @if($mhs['keputusan'])
                        <span class="badge-pill badge-{{ $mhs['keputusan'] === 'Tidak_Lulus' ? 'danger' : ($mhs['keputusan'] === 'Lulus' ? 'success' : 'warning') }}">
                            ● {{ $keputusanLabel }}
                        </span>
                    @else
                        <span class="badge-pill badge-secondary">● Pending</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="sia-card-section">Akademik</div>
        <div class="sia-card-info">
            <div>
                <div class="sia-info-label">IPK</div>
                <div class="sia-info-val">{{ number_format($mhs['ipk'], 2) }}</div>
            </div>
            <div>
                <div class="sia-info-label">SKS Total</div>
                <div class="sia-info-val">{{ $mhs['total_sks'] }}</div>
            </div>
            <div>
                <div class="sia-info-label">SKS Lulus</div>
                <div class="sia-info-val">{{ $mhs['sks_lulus'] }}</div>
            </div>
            <div>
                <div class="sia-info-label">% Lulus</div>
                <div class="sia-info-val">{{ $mhs['sks_pct'] }}%</div>
            </div>
            <div>
                <div class="sia-info-label">Tidak Lulus</div>
                <div class="sia-info-val">{{ $mhs['tidak_lulus'] }} mk</div>
            </div>
            <div>
                <div class="sia-info-label">Rekomendasi Fuzzy</div>
                <div class="sia-info-val">
                    <span class="badge-pill badge-{{ $mhs['fuzzy_rekomendasi'] === 'Tidak_Lulus' ? 'danger' : ($mhs['fuzzy_rekomendasi'] === 'Lulus' ? 'success' : 'warning') }}">
                        ● {{ $fuzzyLabel }}
                    </span>
                    <span class="text-xs text-muted" style="margin-left:4px">Skor: {{ $mhs['fuzzy_score'] }}</span>
                </div>
            </div>
            @if($mhs['decided_at'])
            <div style="grid-column:1/-1">
                <div class="sia-info-label">Keputusan Pada</div>
                <div class="sia-info-val">{{ \Carbon\Carbon::parse($mhs['decided_at'])->format('d M Y H:i') }}</div>
            </div>
            @endif
        </div>

        <div class="sia-card-section">Keputusan Dosen</div>
        <div style="padding:8px 16px 12px;display:flex;gap:6px;flex-wrap:wrap">
            <form action="{{ route('kelayakan.keputusan', $mhs['nim']) }}" method="POST">
                @csrf
                <input type="hidden" name="keputusan" value="Lulus">
                <button type="submit" class="btn-action {{ $mhs['keputusan'] === 'Lulus' ? 'primary' : '' }}"
                    style="height:34px;padding:0 12px;font-size:11px;{{ $mhs['keputusan'] === 'Lulus' ? 'background:#dcfce7;border-color:#16a34a;color:#166534;cursor:default;' : 'color:#166534;' }}"
                    {{ $mhs['keputusan'] === 'Lulus' ? 'disabled' : '' }}>
                    <i class="bi bi-check-lg"></i> Lulus
                </button>
            </form>
            <form action="{{ route('kelayakan.keputusan', $mhs['nim']) }}" method="POST">
                @csrf
                <input type="hidden" name="keputusan" value="Konsultasi">
                <button type="submit" class="btn-action"
                    style="height:34px;padding:0 12px;font-size:11px;{{ $mhs['keputusan'] === 'Konsultasi' ? 'background:#fff7ed;border-color:#9a3412;color:#9a3412;cursor:default;' : 'color:#9a3412;' }}"
                    {{ $mhs['keputusan'] === 'Konsultasi' ? 'disabled' : '' }}>
                    <i class="bi bi-chat-dots"></i> Konsultasi
                </button>
            </form>
            <form action="{{ route('kelayakan.keputusan', $mhs['nim']) }}" method="POST">
                @csrf
                <input type="hidden" name="keputusan" value="Tidak_Lulus">
                <button type="submit" class="btn-action"
                    style="height:34px;padding:0 12px;font-size:11px;{{ $mhs['keputusan'] === 'Tidak_Lulus' ? 'background:#fee2e2;border-color:#991b1b;color:#991b1b;cursor:default;' : 'color:#dc3545;' }}"
                    {{ $mhs['keputusan'] === 'Tidak_Lulus' ? 'disabled' : '' }}>
                    <i class="bi bi-x-lg"></i> Tidak Lulus
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
