@extends('layouts.app')
@section('title', 'Edit Pelanggan')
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

    /* Identity strip */
    .identity-strip {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.85rem 1rem;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .identity-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 12px;
        flex-shrink: 0;
    }

    .identity-name {
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--text);
    }

    .identity-sub {
        font-size: 0.72rem;
        color: var(--text-faint);
        margin-top: 1px;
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

    .form-group label span {
        color: #ef4444;
        margin-left: 2px;
    }

    .form-control {
        width: 100%;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 0.65rem 0.9rem;
        font-size: 0.875rem;
        color: var(--text);
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .form-control::placeholder { color: var(--text-faint); }

    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(20,184,166,0.12);
    }

    .form-control.is-invalid { border-color: #ef4444; }

    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(239,68,68,0.12);
    }

    textarea.form-control { resize: vertical; min-height: 90px; }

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

    .btn-update {
        background: linear-gradient(135deg, var(--gold), #f97316);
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
        transition: opacity 0.2s, transform 0.15s;
        box-shadow: 0 4px 15px rgba(245,158,11,0.25);
    }

    .btn-update:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .btn-batal {
        background: var(--surface2);
        color: var(--text-dim);
        border: 1px solid var(--border);
        padding: 0.65rem 1.4rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: border-color 0.2s, color 0.2s;
    }

    .btn-batal:hover {
        border-color: var(--text-faint);
        color: var(--text);
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

{{-- Header --}}
<div style="display:flex;align-items:center;gap:0.75rem;">
    <a href="{{ route('pelanggan.index') }}" class="form-back">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="form-page-title">Edit Pelanggan</h1>
</div>

{{-- Form Card --}}
<div class="form-card">

    {{-- Identity strip --}}
    <div class="identity-strip">
        <div class="identity-avatar">{{ strtoupper(substr($pelanggan->nama, 0, 2)) }}</div>
        <div>
            <div class="identity-name">{{ $pelanggan->nama }}</div>
            <div class="identity-sub">ID #{{ $pelanggan->id_pelanggan }} &nbsp;·&nbsp; {{ $pelanggan->transaksi->count() }} transaksi</div>
        </div>
    </div>

    <form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Nama Lengkap <span>*</span></label>
            <input type="text" name="nama"
                   class="form-control @error('nama') is-invalid @enderror"
                   value="{{ old('nama', $pelanggan->nama) }}">
            @error('nama')
                <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Email <span>*</span></label>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $pelanggan->email) }}">
            @error('email')
                <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Telepon</label>
            <input type="text" name="telepon"
                   class="form-control"
                   value="{{ old('telepon', $pelanggan->telepon) }}">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>

        <div class="form-divider"></div>

        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
            <button type="submit" class="btn-update">
                <i class="bi bi-save"></i> Update
            </button>
            <a href="{{ route('pelanggan.index') }}" class="btn-batal">
                <i class="bi bi-x"></i> Batal
            </a>
        </div>

    </form>
</div>

@endsection