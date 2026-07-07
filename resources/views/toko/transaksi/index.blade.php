@extends('layouts.app')
@section('title', 'Transaksi')
@section('content')

<style>
    /* ── Stat Cards ── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 900px) { .stat-grid { grid-template-columns: repeat(2,1fr); } }
    @media (max-width: 500px) { .stat-grid { grid-template-columns: 1fr; } }

    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.4rem 1.2rem;
        position: relative;
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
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
        background: var(--accent);
        border-radius: 12px 0 0 12px;
    }

    .stat-card:nth-child(2)::before { background: #10b981; }
    .stat-card:nth-child(3)::before { background: var(--gold); }
    .stat-card:nth-child(4)::before { background: var(--accent2); }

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
        color: var(--text);
        line-height: 1;
    }

    .stat-card:nth-child(1) .stat-value { color: var(--accent); }
    .stat-card:nth-child(2) .stat-value { color: #10b981; }
    .stat-card:nth-child(3) .stat-value { color: var(--gold); }
    .stat-card:nth-child(4) .stat-value { color: var(--accent2); font-size: 1.35rem; }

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
        font-weight: 500;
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
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        font-size: 0.75rem;
        color: var(--text-faint);
        letter-spacing: 0.05em;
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

    .pelanggan-nama { font-weight: 600; font-size: 0.85rem; color: var(--text); }
    .pelanggan-email { font-size: 0.72rem; color: var(--text-faint); }

    .produk-name { font-weight: 500; font-size: 0.85rem; color: var(--text-dim); }

    .jumlah-badge {
        display: inline-block;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 0.15rem 0.65rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text);
    }

    .harga { font-size: 0.85rem; color: var(--text-faint); }
    .total { font-weight: 700; color: #10b981; font-size: 0.9rem; }

    /* Status badges */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .status-pill::before {
        content: '';
        width: 5px; height: 5px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-selesai {
        background: rgba(16,185,129,0.12);
        color: #10b981;
        border: 1px solid rgba(16,185,129,0.25);
    }

    .status-pending {
        background: rgba(245,158,11,0.12);
        color: var(--gold);
        border: 1px solid rgba(245,158,11,0.25);
    }

    .status-batal {
        background: rgba(239,68,68,0.12);
        color: #ef4444;
        border: 1px solid rgba(239,68,68,0.25);
    }

    .tanggal { font-size: 0.78rem; color: var(--text-faint); }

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

    .empty-state p {
        font-size: 0.875rem;
        margin: 0;
    }

    /* Animations */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.10s; }
    .stat-card:nth-child(3) { animation-delay: 0.15s; }
    .stat-card:nth-child(4) { animation-delay: 0.20s; }

    .table-responsive { overflow-x: auto; }
</style>

{{-- Page Header --}}
<div class="page-header">
    <div>
        <div class="page-title">Transaksi</div>
        <div class="page-subtitle">{{ $transaksi->count() }} transaksi tercatat &nbsp;·&nbsp; sistem keuangan</div>
    </div>
    <a href="{{ route('transaksi.create') }}" class="btn-tambah">
        <i class="bi bi-plus-lg"></i> Tambah Transaksi
    </a>
</div>

{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-receipt"></i></div>
        <div class="stat-label">Total Transaksi</div>
        <div class="stat-value">{{ $transaksi->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
        <div class="stat-label">Selesai</div>
        <div class="stat-value">{{ $transaksi->where('status','selesai')->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
        <div class="stat-label">Pending</div>
        <div class="stat-value">{{ $transaksi->where('status','pending')->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value">Rp {{ number_format($transaksi->sum('total_harga'),0,',','.') }}</div>
    </div>
</div>

{{-- Table --}}
<div class="table-card">
    <div class="table-card-header">
        <div class="table-card-title">
            <span class="dot"></span>
            Riwayat Transaksi
        </div>
        <span class="table-card-date">{{ now()->format('d M Y') }}</span>
    </div>
    <div class="table-responsive">
        <table class="tx-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th style="text-align:center">Qty</th>
                    <th>Harga Satuan</th>
                    <th>Total</th>
                    <th style="text-align:center">Status</th>
                    <th>Tanggal</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td><span class="tx-id">#{{ $t->id_transaksi }}</span></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.6rem;">
                            <div class="avatar">{{ strtoupper(substr($t->pelanggan->nama, 0, 2)) }}</div>
                            <div>
                                <div class="pelanggan-nama">{{ $t->pelanggan->nama }}</div>
                                <div class="pelanggan-email">{{ $t->pelanggan->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="produk-name">{{ $t->nama_produk }}</span></td>
                    <td style="text-align:center"><span class="jumlah-badge">{{ $t->jumlah }}</span></td>
                    <td><span class="harga">Rp {{ number_format($t->harga_satuan,0,',','.') }}</span></td>
                    <td><span class="total">Rp {{ number_format($t->total_harga,0,',','.') }}</span></td>
                    <td style="text-align:center">
                        @if($t->status == 'selesai')
                            <span class="status-pill status-selesai">Selesai</span>
                        @elseif($t->status == 'pending')
                            <span class="status-pill status-pending">Pending</span>
                        @else
                            <span class="status-pill status-batal">Dibatalkan</span>
                        @endif
                    </td>
                    <td><span class="tanggal">{{ $t->created_at->format('d M Y') }}</span></td>
                    <td>
                        <div style="display:flex;align-items:center;justify-content:center;gap:0.4rem;">
                            <a href="{{ route('transaksi.edit', $t->id_transaksi) }}" class="btn-aksi btn-edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('transaksi.destroy', $t->id_transaksi) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus transaksi ini?')">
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
                    <td colspan="9">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada data transaksi</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection