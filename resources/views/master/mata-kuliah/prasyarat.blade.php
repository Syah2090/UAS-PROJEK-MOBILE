@extends('layouts.siakad')

@section('title', 'Prasyarat - ' . $mataKuliah->nama_mk)

@push('styles')
<style>
    .breadcrumb-wrap { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #6c757d; margin-bottom: 4px; }
    .breadcrumb-wrap a { color: #6c757d; text-decoration: none; }
    .breadcrumb-wrap a:hover { color: #1d4ed8; }
    .breadcrumb-wrap .sep { font-size: 10px; }
    .page-desc { font-size: 13px; color: #6c757d; margin: 0; }

    .form-card-header-icon { width: 32px; height: 32px; background: #dbeafe; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .form-card-header-icon i { font-size: 15px; color: #1d4ed8; }
    .form-card-header-title { font-size: 13px; font-weight: 600; color: #212529; }
    .form-card-header-sub { font-size: 11px; color: #6c757d; margin-top: 1px; }

    .mk-item { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
    .mk-item:last-child { border-bottom: none; }
    .mk-check { width: 18px; height: 18px; accent-color: #1d4ed8; flex-shrink: 0; }
    .mk-info { flex: 1; }
    .mk-nama { font-size: 13px; font-weight: 500; color: #212529; }
    .mk-detail { font-size: 11px; color: #9ca3af; }
    .mk-badge { font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 100px; background: #dbeafe; color: #1e40af; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="icon-wrap">
            <i class="bi bi-link-45deg"></i>
        </div>
        <div>
            <div class="breadcrumb-wrap">
                <a href="{{ route('mata-kuliah.index') }}">Mata Kuliah</a>
                <span class="sep"><i class="bi bi-chevron-right"></i></span>
                <a href="{{ route('mata-kuliah.show', $mataKuliah->id) }}">{{ $mataKuliah->kode_mk }}</a>
                <span class="sep"><i class="bi bi-chevron-right"></i></span>
                <span>Prasyarat</span>
            </div>
            <h5 class="fw-semibold mb-0">Prasyarat: {{ $mataKuliah->nama_mk }}</h5>
            <p class="page-desc">Atur mata kuliah yang harus lulus sebelum mengambil MK ini</p>
        </div>
    </div>
    <a href="{{ route('mata-kuliah.show', $mataKuliah->id) }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form action="{{ route('mata-kuliah.prasyarat.update', $mataKuliah->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-header-icon"><i class="bi bi-list-check"></i></div>
                    <div>
                        <div class="form-card-header-title">Pilih Prasyarat</div>
                        <div class="form-card-header-sub">MK semester sebelumnya yang wajib lulus</div>
                    </div>
                </div>
                <div class="form-card-body">
                    @if($calonPrasyarat->count() > 0)
                        @foreach($calonPrasyarat as $mk)
                        <div class="mk-item">
                            <input type="checkbox"
                                   name="prasyarat_ids[]"
                                   value="{{ $mk->id }}"
                                   class="mk-check"
                                   id="mk_{{ $mk->id }}"
                                   {{ $mataKuliah->prasyarat->contains($mk->id) ? 'checked' : '' }}>
                            <div class="mk-info">
                                <div class="mk-nama">
                                    <label for="mk_{{ $mk->id }}" style="cursor:pointer">{{ $mk->nama_mk }}</label>
                                </div>
                                <div class="mk-detail">{{ $mk->kode_mk }} &middot; {{ $mk->sks }} SKS</div>
                            </div>
                            <span class="mk-badge">Semester {{ $mk->semester }}</span>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted mb-0" style="font-size:13px">
                            Tidak ada mata kuliah dari semester sebelumnya yang tersedia.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="form-card" style="position:sticky;top:20px">
                <div class="form-card-header">
                    <div class="form-card-header-icon"><i class="bi bi-info-circle"></i></div>
                    <div>
                        <div class="form-card-header-title">Informasi</div>
                    </div>
                </div>
                <div class="form-card-body" style="font-size:13px;color:#374151">
                    <p>
                        <strong>Mata kuliah prasyarat</strong> adalah MK yang harus <span class="badge bg-success" style="font-size:10px">Lulus</span>
                        sebelum mahasiswa dapat mengambil MK ini.
                    </p>
                    <p class="mb-0">Hanya MK aktif dari semester sebelumnya di prodi yang sama yang ditampilkan.</p>
                    <hr>
                    <div class="d-flex flex-column gap-2 mt-3">
                        <button type="submit" class="btn-submit w-100 justify-content-center">
                            <i class="bi bi-check-lg"></i> Simpan Prasyarat
                        </button>
                        <a href="{{ route('mata-kuliah.show', $mataKuliah->id) }}" class="btn-cancel w-100 justify-content-center">
                            <i class="bi bi-x"></i> Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
