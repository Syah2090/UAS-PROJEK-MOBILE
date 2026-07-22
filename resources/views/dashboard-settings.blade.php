@extends('layouts.siakad')

@section('title', 'Pengaturan Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-semibold mb-1">Pengaturan Dashboard</h5>
        <p class="text-muted mb-0" style="font-size:13px">Kelola tampilan card dan section di dashboard</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" style="font-size:13px">
    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="POST" action="{{ route('dashboard.settings.update') }}">
    @csrf
    @method('PUT')

    {{-- Staff Section --}}
    <div class="sec-card mb-4">
        <div class="sec-head">
            <div class="sec-title"><i class="bi bi-gear-fill"></i> Admin / Operator / Dosen</div>
        </div>
        <div class="sec-body">
            @foreach($staffSettings as $item)
            <div class="form-check form-switch mb-3">
                <input type="hidden" name="{{ $item['key'] }}" value="0">
                <input class="form-check-input" type="checkbox" 
                       name="{{ $item['key'] }}" value="1"
                       id="{{ $item['key'] }}" {{ $item['enabled'] ? 'checked' : '' }}>
                <label class="form-check-label" for="{{ $item['key'] }}">{{ $item['label'] }}</label>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Mahasiswa Section --}}
    <div class="sec-card mb-4">
        <div class="sec-head">
            <div class="sec-title"><i class="bi bi-mortarboard-fill"></i> Mahasiswa</div>
        </div>
        <div class="sec-body">
            @foreach($mahasiswaSettings as $item)
            <div class="form-check form-switch mb-3">
                <input type="hidden" name="{{ $item['key'] }}" value="0">
                <input class="form-check-input" type="checkbox" 
                       name="{{ $item['key'] }}" value="1"
                       id="{{ $item['key'] }}" {{ $item['enabled'] ? 'checked' : '' }}>
                <label class="form-check-label" for="{{ $item['key'] }}">{{ $item['label'] }}</label>
            </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Batal</a>
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="bi bi-check-lg"></i> Simpan Pengaturan
        </button>
    </div>
</form>

@push('styles')
<style>
    .form-check-input:checked { background-color: #1d4ed8; border-color: #1d4ed8; }
</style>
@endpush

@endsection
