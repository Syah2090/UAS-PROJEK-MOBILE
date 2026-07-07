@extends('layouts.app')
@section('title', 'Pelanggan')
@section('content')

<style>
    /* ── Page Header ── */
    .page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text);
        line-height: 1;
        margin: 0 0 0.3rem;
    }

    .page-subtitle {
        font-size: 0.78rem;
        color: var(--text-faint);
        font-weight: 500;
        letter-spacing: 0.04em;
    }

    .btn-tambah {
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        color: #fff;
        border: none;
        padding: 0.6rem 1.3rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: opacity 0.2s, transform 0.15s;
        box-shadow: 0 4px 15px rgba(20,184,166,0.25);
    }

    .btn-tambah:hover {
        opacity: 0.9;
        color: #fff;
        transform: translateY(-2px);
    }

    /* ── Stat Cards ── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 700px) { .stat-grid { grid-template-columns: 1fr; } }

    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.4rem 1.2rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
        animation: fadeUp 0.5s both;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(20,184,166,0.3);
        box-shadow: 0 8px 32px rgba(0,0,0,0.25);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 3px; height: 100%;
        border-radius: 12px 0 0 12px;
    }

    .stat-card:nth-child(1)::before { background: var(--accent); }
    .stat-card:nth-child(2)::before { background: #10b981; }
    .stat-card:nth-child(3)::before { background: var(--accent2); }

    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.10s; }
    .stat-card:nth-child(3) { animation-delay: 0.15s; }

    .stat-icon {
        font-size: 1.3rem;
        margin-bottom: 0.75rem;
        color: var(--text-dim);
    }

    .stat-label {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--text-faint);
        font-weight: 600;
        margin-bottom: 0.35rem;
    }

    .stat-value {
        font-family: 'Playfair Display', serif;
        font-size: 1.9rem;
        font-weight: 700;
        line-height: 1;
    }

    .stat-card:nth-child(1) .stat-value { color: var(--accent); }
    .stat-card:nth-child(2) .stat-value { color: #10b981; }
    .stat-card:nth-child(3) .stat-value { color: var(--accent2); }

    /* ── Table Card ── */
    .table-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        animation: fadeUp 0.6s 0.2s both;
    }

    .table-card-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--surface2);
    }

    .table-card-title {
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-dim);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-card-title .dot {
        width: 7px; height: 7px;
        border-radius: 50%;
        background: var(--accent);
        box-shadow: 0 0 6px var(--accent);
    }

    .table-card-date {
        font-size: 0.7rem;
        color: var(--text-faint);
    }

    .tx-table {
        width: 100%;
        border-collapse: collapse;
    }

    .tx-table thead th {
        background: var(--surface2);
        color: var(--text-faint);
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-weight: 600;
        padding: 0.8rem 1rem;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .tx-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background 0.15s;
    }

    .tx-table tbody tr:last-child { border-bottom: none; }
    .tx-table tbody tr:hover { background: var(--surface2); }

    .tx-table tbody td {
        padding: 0.9rem 1rem;
        font-size: 0.875rem;
        color: var(--text);
        vertical-align: middle;
    }

    .tx-id {
        font-weight: 700;
        font-size: 0.75rem;
        color: var(--text-faint);
    }

    /* Avatar */
    .avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 11px;
        flex-shrink: 0;
        letter-spacing: 0.05em;
    }

    .pelanggan-nama { font-weight: 600; font-size: 0.875rem; color: var(--text); }

    .pelanggan-email {
        font-size: 0.875rem;
        color: var(--accent);
    }

    .pelanggan-telepon { font-size: 0.875rem; color: var(--text-dim); }

    .pelanggan-alamat {
        font-size: 0.8rem;
        color: var(--text-faint);
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .transaksi-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        background: rgba(20,184,166,0.1);
        border: 1px solid rgba(20,184,166,0.2);
        border-radius: 20px;
        padding: 0.2rem 0.7rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--accent);
    }

    /* Action buttons */
    .btn-aksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px; height: 30px;
        border-radius: 7px;
        border: 1px solid var(--border);
        background: var(--surface2);
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        color: var(--text-dim);
    }

    .btn-edit:hover {
        border-color: var(--accent2);
        color: var(--accent2);
        background: rgba(14,165,233,0.1);
    }

    .btn-hapus:hover {
        border-color: #ef4444;
        color: #ef4444;
        background: rgba(239,68,68,0.1);
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-faint);
    }

    .empty-state i {
        font-size: 2.5rem;
        display: block;
        margin-bottom: 1rem;
        opacity: 0.25;
    }

    .empty-state p { font-size: 0.875rem; margin: 0; }

    /* Animations */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .table-responsive { overflow-x: auto; }
</style>

{{-- Page Header --}}
<div class="page-header">
    <div>
        <div class="page-title">Pelanggan</div>
        <div class="page-subtitle">{{ $pelanggan->count() }} pelanggan terdaftar &nbsp;·&nbsp; manajemen pelanggan</div>
    </div>
    <a href="{{ route('pelanggan.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Pelanggan
    </a>
</div>

{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-people"></i></div>
        <div class="stat-label">Total Pelanggan</div>
        <div class="stat-value">{{ $pelanggan->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-receipt"></i></div>
        <div class="stat-label">Total Transaksi</div>
        <div class="stat-value">{{ $pelanggan->sum(fn($p) => $p->transaksi->count()) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-person-check"></i></div>
        <div class="stat-label">Pelanggan Aktif</div>
        <div class="stat-value">{{ $pelanggan->filter(fn($p) => $p->transaksi->count() > 0)->count() }}</div>
    </div>
</div>

{{-- Table --}}
<div class="table-card">
    <div class="table-card-header">
        <div class="table-card-title">
            <span class="dot"></span>
            Daftar Pelanggan
        </div>
        <span class="table-card-date">{{ now()->format('d M Y') }}</span>
    </div>
    <div class="table-responsive">
        <table class="tx-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th style="text-align:center">Transaksi</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggan as $p)
                <tr>
                    <td><span class="tx-id">{{ $loop->iteration }}</span></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.6rem;">
                            <div class="avatar">{{ strtoupper(substr($p->nama, 0, 2)) }}</div>
                            <span class="pelanggan-nama">{{ $p->nama }}</span>
                        </div>
                    </td>
                    <td><span class="pelanggan-email">{{ $p->email }}</span></td>
                    <td><span class="pelanggan-telepon">{{ $p->telepon ?? '-' }}</span></td>
                    <td><span class="pelanggan-alamat">{{ $p->alamat ?? '-' }}</span></td>
                    <td style="text-align:center">
                        <span class="transaksi-badge">
                            <i class="bi bi-receipt"></i>
                            {{ $p->transaksi->count() }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;justify-content:center;gap:0.4rem;">
                            <a href="{{ route('pelanggan.edit', $p->id_pelanggan) }}" class="btn-aksi btn-edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('pelanggan.destroy', $p->id_pelanggan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-aksi btn-hapus" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <p>Belum ada data pelanggan</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection