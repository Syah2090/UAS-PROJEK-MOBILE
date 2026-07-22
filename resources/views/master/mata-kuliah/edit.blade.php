@extends('layouts.siakad')

@section('title', 'Edit Mata Kuliah')

@section('content')

@if($errors->any())
<div class="alert-error">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <span>Terdapat {{ $errors->count() }} kesalahan. Periksa kembali form di bawah.</span>
</div>
@endif

<div class="form-card">

    <div class="form-card-header">
        <div class="page-header-left">
            <div class="icon-wrap">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <div class="form-card-title">Edit Mata Kuliah</div>
                <div class="form-card-subtitle">
                    {{ $mataKuliah->nama_mk }} — Kode: {{ $mataKuliah->kode_mk }}
                </div>
            </div>
        </div>
        <a href="{{ route('mata-kuliah.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-card-body">

        <form method="POST" action="{{ route('mata-kuliah.update', $mataKuliah->id) }}">
            @csrf
            @method('PUT')

            <p class="form-section-title">
                <i class="bi bi-book"></i> Data Mata Kuliah
            </p>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">Kode MK <span class="req">*</span></label>
                    <input type="text"
                           name="kode_mk"
                           value="{{ old('kode_mk', $mataKuliah->kode_mk) }}"
                           class="form-control {{ $errors->has('kode_mk') ? 'is-invalid' : '' }}"
                           placeholder="Contoh: TI101" maxlength="20">
                    @error('kode_mk')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Mata Kuliah <span class="req">*</span></label>
                    <input type="text"
                           name="nama_mk"
                           value="{{ old('nama_mk', $mataKuliah->nama_mk) }}"
                           class="form-control {{ $errors->has('nama_mk') ? 'is-invalid' : '' }}"
                           placeholder="Nama mata kuliah">
                    @error('nama_mk')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Program Studi <span class="req">*</span></label>
                    <select name="program_studi_id"
                            class="form-select {{ $errors->has('program_studi_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach($programStudi as $ps)
                            <option value="{{ $ps->id }}"
                                {{ old('program_studi_id', $mataKuliah->program_studi_id) == $ps->id ? 'selected' : '' }}>
                                {{ $ps->nama_prodi }} ({{ $ps->jenjang }})
                            </option>
                        @endforeach
                    </select>
                    @error('program_studi_id')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                 <div class="col-12">
                    <label class="form-label">Dosen Pengampu</label>
                    <select name="dosen_id"
                            class="form-select {{ $errors->has('dosen_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosen as $d)
                            <option value="{{ $d->id }}"
                                {{ old('dosen_id', $mataKuliah->dosen_id) == $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">SKS <span class="req">*</span></label>
                    <select name="sks"
                            class="form-select {{ $errors->has('sks') ? 'is-invalid' : '' }}">
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}"
                                {{ old('sks', $mataKuliah->sks) == $i ? 'selected' : '' }}>
                                {{ $i }} SKS
                            </option>
                        @endfor
                    </select>
                    @error('sks')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Semester <span class="req">*</span></label>
                    <select name="semester"
                            class="form-select {{ $errors->has('semester') ? 'is-invalid' : '' }}">
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}"
                                {{ old('semester', $mataKuliah->semester) == $i ? 'selected' : '' }}>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('semester')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tipe <span class="req">*</span></label>
                    <select name="tipe"
                            class="form-select {{ $errors->has('tipe') ? 'is-invalid' : '' }}">
                        <option value="Wajib"   {{ old('tipe', $mataKuliah->tipe) === 'Wajib'   ? 'selected' : '' }}>Wajib</option>
                        <option value="Pilihan" {{ old('tipe', $mataKuliah->tipe) === 'Pilihan' ? 'selected' : '' }}>Pilihan</option>
                    </select>
                    @error('tipe')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="req">*</span></label>
                    <select name="status"
                            class="form-select {{ $errors->has('status') ? 'is-invalid' : '' }}">
                        <option value="Active"   {{ old('status', $mataKuliah->status) === 'Active'   ? 'selected' : '' }}>Aktif</option>
                        <option value="Inactive" {{ old('status', $mataKuliah->status) === 'Inactive' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                    @error('status')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi"
                              rows="3"
                              class="form-control {{ $errors->has('deskripsi') ? 'is-invalid' : '' }}"
                              placeholder="Deskripsi singkat mata kuliah (opsional)">{{ old('deskripsi', $mataKuliah->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-3">

            <div class="d-flex gap-2">
                <a href="{{ route('mata-kuliah.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-simpan">
                    <i class="bi bi-floppy"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
