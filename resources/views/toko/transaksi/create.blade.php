@extends('layouts.app')
@section('title', 'Tambah Transaksi')
@section('content')

<style>
    .form-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px; height: 34px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--surface2);
        color: var(--text-dim);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.15s;
        flex-shrink: 0;
    }

    .form-back:hover {
        border-color: var(--accent);
        color: var(--accent);
        background: rgba(20,184,166,0.08);
    }

    .form-page-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text);
        margin: 0;
    }

    .form-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 2rem;
        max-width: 600px;
        margin-top: 1.5rem;
        animation: fadeUp 0.4s ease both;
    }

    .form-group { margin-bottom: 1.25rem; }

    .form-group label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-dim);
        margin-bottom: 0.5rem;
    }

    .form-group label span { color: #ef4444; margin-left: 2px; }

    .form-control,
    .form-select {
        width: 100%;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 0.65rem 0.9rem;
        font-size: 0.875rem;
        color: var(--text);
        outline: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        box-sizing: border-box;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(20,184,166,0.12);
    }

    .form-control.is-invalid,
    .form-select.is-invalid { border-color: #ef4444; }

    .form-control[readonly] {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .invalid-msg {
        font-size: 0.75rem;
        color: #ef4444;
        margin-top: 0.35rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .form-divider {
        height: 1px;
        background: var(--border);
        margin: 1.5rem 0;
    }

    .btn-simpan {
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        color: #fff;
        border: none;
        padding: 0.65rem 1.4rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .btn-batal {
        background: var(--surface2);
        color: var(--text-dim);
        border: 1px solid var(--border);
        padding: 0.65rem 1.4rem;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

{{-- Header --}}
<div style="display:flex;align-items:center;gap:0.75rem;">
    <a href="{{ route('transaksi.index') }}" class="form-back">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="form-page-title">Tambah Transaksi</h1>
</div>

{{-- Form --}}
<div class="form-card">
    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        {{-- Pelanggan --}}
        <div class="form-group">
            <label>Pelanggan <span>*</span></label>
            <select name="id_pelanggan" class="form-select @error('id_pelanggan') is-invalid @enderror">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggan as $p)
                    <option value="{{ $p->id_pelanggan }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
            @error('id_pelanggan')
                <div class="invalid-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Produk - ✅ pakai id_produk, harga otomatis --}}
        <div class="form-group">
            <label>Produk <span>*</span></label>
            <select name="id_produk" class="form-select @error('id_produk') is-invalid @enderror"
                    onchange="isiHarga(this)">
                <option value="">-- Pilih Produk --</option>
                @foreach($produk as $prd)
                    <option value="{{ $prd->id_produk }}"
                        data-harga="{{ $prd->harga }}"
                        {{ old('id_produk') == $prd->id_produk ? 'selected' : '' }}>
                        {{ $prd->nama_produk }} — Rp {{ number_format($prd->harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
            @error('id_produk')
                <div class="invalid-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Harga Satuan - ✅ otomatis dari produk, readonly --}}
        <div class="form-group">
            <label>Harga Satuan</label>
            <input type="number" name="harga_satuan" id="harga_satuan"
                   class="form-control" readonly
                   value="{{ old('harga_satuan') }}"
                   placeholder="Otomatis terisi setelah pilih produk">
        </div>

        {{-- Jumlah --}}
        <div class="form-group">
            <label>Jumlah <span>*</span></label>
            <input type="number" name="jumlah"
                   class="form-control @error('jumlah') is-invalid @enderror"
                   value="{{ old('jumlah', 1) }}" min="1">
            @error('jumlah')
                <div class="invalid-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label>Status <span>*</span></label>
            <select name="status" class="form-select">
                <option value="pending"    {{ old('status') == 'pending'    ? 'selected' : '' }}>Pending</option>
                <option value="selesai"    {{ old('status') == 'selesai'    ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div class="form-divider"></div>

        <button type="submit" class="btn-simpan">
            <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('transaksi.index') }}" class="btn-batal">Batal</a>

    </form>
</div>

<script>
    // Otomatis isi harga satuan saat produk dipilih
    function isiHarga(select) {
        const option = select.options[select.selectedIndex];
        const harga  = option.getAttribute('data-harga') || '';
        document.getElementById('harga_satuan').value = harga;
    }

    // Jika ada old value (validasi gagal), isi harga otomatis
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.querySelector('select[name="id_produk"]');
        if (select && select.value) isiHarga(select);
    });
</script>

@endsection