@extends('layouts.siakad')

@section('title', 'Detail Pengguna')

@push('styles')
<style>
    .profile-card { background:#fff;border:1px solid #e9ecef;border-radius:16px;padding:28px;text-align:center; }
    .profile-avatar { width:72px;height:72px;border-radius:50%;background:#dbeafe;color:#1e40af;font-size:24px;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto 16px; }
    .profile-name { font-size:18px;font-weight:700;color:#212529;margin-bottom:4px; }
    .profile-email { font-size:13px;color:#6c757d;margin-bottom:12px; }
    .badge-green  { background:#dcfce7;color:#166534; }
    .badge-red    { background:#fee2e2;color:#991b1b; }
    .badge-blue   { background:#dbeafe;color:#1e40af; }
    .badge-yellow { background:#fef9c3;color:#854d0e; }
    .badge-purple { background:#ede9fe;color:#5b21b6; }
    .badge-gray   { background:#f1f5f9;color:#64748b; }
    .info-divider { border:none;border-top:1px solid #f0f0f0;margin:20px 0; }
    .info-item { margin-bottom:14px; }
    .info-item:last-child { margin-bottom:0; }
    .info-item-label { font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:4px; }
    .info-item-value { font-size:13px;font-weight:600;color:#212529; }
    .detail-card-title { font-weight:600;font-size:14px;color:#212529; }
    .btn-edit { background:#1d4ed8;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:13px;font-weight:500;text-decoration:none;display:inline-flex;align-items:center;gap:6px; }
    .btn-edit:hover { background:#1e40af;color:#fff; }
    .btn-toggle { width:100%;border-radius:8px;padding:10px;font-size:13px;font-weight:500;cursor:pointer;transition:all .15s;display:flex;align-items:center;justify-content:center;gap:6px; }
    .btn-toggle.active { border:1px solid #dee2e6;background:#fff;color:#6c757d; }
    .btn-toggle.active:hover { background:#f8fafc; }
    .btn-toggle.inactive { background:#1d4ed8;color:#fff;border:none; }
    .btn-toggle.inactive:hover { background:#1e40af; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-semibold mb-0">Detail Pengguna</h5>
        <p class="text-muted mb-0" style="font-size:13px">Informasi lengkap akun pengguna</p>
    </div>
    <div class="d-flex gap-2">
            @if(strtolower(auth()->user()->role) === 'admin')
        <a href="{{ route('users.edit', $user) }}" class="btn-edit">
            <i class="bi bi-pencil"></i> Edit
        </a>
        @endif
        <a href="{{ route('users.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4 align-items-start">

    {{-- Profil --}}
    <div class="col-12 col-md-4">
        <div class="profile-card">

            <div class="profile-avatar">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>

            <div class="profile-name">{{ $user->name }}</div>
            <div class="profile-email">{{ $user->email }}</div>

            @php
                $roleClass = match(strtolower($user->role)) {
                    'admin'     => 'badge-blue',
                    'operator'  => 'badge-purple',
                    'dosen'     => 'badge-yellow',
                    'mahasiswa' => 'badge-gray',
                    default     => 'badge-gray',
                };
            @endphp
            <span class="badge-pill {{ $roleClass }} mb-2">{{ $user->role }}</span>
            <br>

            @if($user->status === 'Active')
                <span class="badge-pill badge-green">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i> Aktif
                </span>
            @else
                <span class="badge-pill badge-red">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i> Non-Aktif
                </span>
            @endif

            <hr class="info-divider">

            <div class="info-item">
                <div class="info-item-label">Terdaftar</div>
                <div class="info-item-value">
                    {{ $user->created_at->format('d M Y') }}
                </div>
            </div>

        @if(strtolower(auth()->user()->role) === 'admin')
            <hr class="info-divider">

            <form method="POST" action="{{ route('users.toggle', $user) }}">
                @csrf @method('PATCH')
                @if($user->status === 'Active')
                    <button type="submit" class="btn-toggle active">
                        <i class="bi bi-lock"></i> Nonaktifkan
                    </button>
                @else
                    <button type="submit" class="btn-toggle inactive">
                        <i class="bi bi-unlock"></i> Aktifkan
                    </button>
                @endif
            </form>
            @endif

        </div>
    </div>

    {{-- Info Detail --}}
    <div class="col-12 col-md-8">
        <div class="detail-card">

            <div class="detail-card-header">
                <div class="detail-card-title">
                    <i class="bi bi-person me-1"></i> Informasi Akun
                </div>
            </div>

            <div class="detail-card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Nama Lengkap</div>
                            <div class="info-item-value">{{ $user->name }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Email</div>
                            <div class="info-item-value">{{ $user->email }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Role</div>
                            <div class="info-item-value">
                                <span class="badge-pill {{ $roleClass }}">{{ $user->role }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Status</div>
                            <div class="info-item-value">
                                @if($user->status === 'Active')
                                    <span class="badge-pill badge-green">
                                        <i class="bi bi-circle-fill" style="font-size:7px"></i> Aktif
                                    </span>
                                @else
                                    <span class="badge-pill badge-red">
                                        <i class="bi bi-circle-fill" style="font-size:7px"></i> Non-Aktif
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Relasi ke Dosen jika ada --}}
                    @if($user->dosen)
                    <div class="col-12">
                        <hr class="info-divider">
                        <div class="detail-card-title mb-3">
                            <i class="bi bi-person-badge me-1"></i> Data Dosen Terkait
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Nama Dosen</div>
                            <div class="info-item-value">{{ $user->dosen->nama }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">NIDN</div>
                            <div class="info-item-value" style="font-family:monospace">
                                {{ $user->dosen->nidn }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Program Studi</div>
                            <div class="info-item-value">
                                {{ $user->dosen->programStudi->nama_prodi ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-item-label">Jabatan</div>
                            <div class="info-item-value">{{ $user->dosen->jabatan ?? '—' }}</div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
