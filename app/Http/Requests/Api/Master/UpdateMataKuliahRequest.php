<?php

namespace App\Http\Requests\Api\Master;

use App\Http\Requests\Api\ApiRequest;

class UpdateMataKuliahRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'operator');
    }

    public function rules(): array
    {
        return [
            'kode_mk' => 'required|string|max:20|unique:mata_kuliahs,kode_mk,' . $this->route('mata_kuliah'),
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'program_studi_id' => 'required|exists:program_studi,id',
            'dosen_id' => 'nullable|exists:dosen,id',
            'tipe' => 'required|in:Wajib,Pilihan',
            'status' => 'required|in:Aktif,Nonaktif',
            'deskripsi' => 'nullable|string',
        ];
    }
}
