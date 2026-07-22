@extends('layouts.siakad')

@section('title', 'Edit Program Studi')

@push('styles')
<style>
    .profile-card { background:#fff;border:1px solid #e9ecef;border-radius:16px;padding:28px;text-align:center; }
    .profile-avatar { width:72px;height:72px;border-radius:50%;background:#dbeafe;color:#1e40af;font-size:28px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px; }
    .profile-name { font-size:18px;font-weight:700;color:#212529;margin-bottom:4px; }
    .profile-sub { font-size:13px;color:#6c757d;margin-bottom:12px; }
    .badge-blue   { background:#dbeafe;color:#1e40af; }
    .badge-green  { background:#dcfce7;color:#166534; }
    .badge-yellow { background:#fef9c3;color:#854d0e; }
    .badge-purple { background:#ede9fe;color:#5b21b6; }
    .badge-gray   { background:#f1f5f9;color:#64748b; }
    .info-divider { border:none;border-top:1px solid #f0f0f0;margin:20px 0; }
    .info-item { margin-bottom:14px; }
    .info-item-label { font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:4px; }
    .info-item-value { font-size:13px;font-weight:600;color:#212529; }
    .detail-card-title { font-weight:600;font-size:14px;color:#212529; }
    .form-label-custom { font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:6px;display:block; }
    .form-control-custom { width:100%;border:1px solid #dee2e6;border-radius:8px;padding:9px 12px;font-size:13px;font-weight:500;color:#212529;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;appearance:none;-webkit-appearance:none; }
    .form-control-custom:focus { border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.08); }
    .form-control-custom.is-invalid { border-color:#ef4444; }
    .invalid-feedback-custom { font-size:12px;color:#ef4444;margin-top:4px; }
    .kode-mono { font-family:monospace;font-size:14px;font-weight:700;background:#f1f5f9;color:#374151;padding:4px 10px;border-radius:6px;display:inline-block; }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-semibold mb-0">Edit Program Studi</h5>
        <p class="text-muted mb-0" style="font-size:13px">Perbarui data program studi</p>
    </div>
    <a href="{{ route('program-studi.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

{{-- ✅ Action ke update, method PUT --}}
<form method="POST" action="{{ route('program-studi.update', $programStudi->id) }}">
    @csrf
    @method('PUT')

    <div class="row g-4 align-items-start">

        {{-- Sidebar Preview --}}
        <div class="col-12 col-md-4">
            <div class="profile-card">
                <div class="profile-avatar">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div class="profile-name" id="nama-preview">{{ $programStudi->nama_prodi }}</div>
                <div class="profile-sub" id="fakultas-preview">{{ $programStudi->fakultas }}</div>
                <span class="badge-pill badge-gray" id="jenjang-preview">{{ $programStudi->jenjang }}</span>
                <hr class="info-divider">
                <div class="info-item">
                    <div class="info-item-label">Kode Prodi</div>
                    <div class="info-item-value" id="kode-preview">
                        <span class="kode-mono">{{ $programStudi->kode_prodi }}</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Terdaftar</div>
                    <div class="info-item-value">{{ $programStudi->created_at?->format('d M Y') ?? '—' }}</div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="col-12 col-md-8">
            <div class="detail-card">
                <div class="detail-card-header">
                    <div class="detail-card-title">
                        <i class="bi bi-pencil me-1"></i> Edit Informasi Program Studi
                    </div>
                </div>
                <div class="detail-card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="kode_prodi" class="form-label-custom">Kode Prodi</label>
                            <input type="text" id="kode_prodi" name="kode_prodi"
                                class="form-control-custom {{ $errors->has('kode_prodi') ? 'is-invalid' : '' }}"
                                value="{{ old('kode_prodi', $programStudi->kode_prodi) }}"
                                placeholder="Contoh: TI-001" required>
                            @error('kode_prodi')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nama_prodi" class="form-label-custom">Nama Program Studi</label>
                            <input type="text" id="nama_prodi" name="nama_prodi"
                                class="form-control-custom {{ $errors->has('nama_prodi') ? 'is-invalid' : '' }}"
                                value="{{ old('nama_prodi', $programStudi->nama_prodi) }}"
                                placeholder="Contoh: Teknik Informatika" required>
                            @error('nama_prodi')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jenjang" class="form-label-custom">Jenjang</label>
                            <select id="jenjang" name="jenjang"
                                class="form-control-custom {{ $errors->has('jenjang') ? 'is-invalid' : '' }}"
                                required>
                                <option value="">-- Pilih Jenjang --</option>
                                @foreach(['D3','D4','S1','S2','S3'] as $j)
                                <option value="{{ $j }}"
                                    {{ old('jenjang', $programStudi->jenjang) === $j ? 'selected' : '' }}>
                                    {{ $j }}
                                </option>
                                @endforeach
                            </select>
                            @error('jenjang')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="fakultas" class="form-label-custom">Fakultas</label>
                            <input type="text" id="fakultas" name="fakultas"
                                class="form-control-custom {{ $errors->has('fakultas') ? 'is-invalid' : '' }}"
                                value="{{ old('fakultas', $programStudi->fakultas) }}"
                                placeholder="Contoh: Fakultas Teknik" required>
                            @error('fakultas')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                            <a href="{{ route('program-studi.index') }}" class="btn-back">
                                <i class="bi bi-x"></i> Batal
                            </a>
                            <button type="submit" class="btn-save">
                                <i class="bi bi-check-lg"></i> Simpan Perubahan
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</form>

@endsection

@push('scripts')
<script>
    const jenjangBadgeMap = {
        'D3':'badge-gray','D4':'badge-blue','S1':'badge-green',
        'S2':'badge-yellow','S3':'badge-purple','':'badge-gray'
    };

    document.getElementById('kode_prodi').addEventListener('input', function () {
        const val = this.value.trim();
        document.getElementById('kode-preview').innerHTML = val
            ? `<span class="kode-mono">${val}</span>` : '—';
    });

    document.getElementById('nama_prodi').addEventListener('input', function () {
        document.getElementById('nama-preview').textContent = this.value.trim() || 'Nama Program Studi';
    });

    document.getElementById('fakultas').addEventListener('input', function () {
        document.getElementById('fakultas-preview').textContent = this.value.trim() || 'Fakultas';
    });

    document.getElementById('jenjang').addEventListener('change', function () {
        const el = document.getElementById('jenjang-preview');
        el.className = 'badge-pill ' + (jenjangBadgeMap[this.value] ?? 'badge-gray');
        el.textContent = this.value || 'Jenjang';
    });
</script>
@endpush
