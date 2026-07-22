<?php

namespace App\Http\Requests\Api\Master;

use App\Http\Requests\Api\ApiRequest;

class UpdateMahasiswaRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'operator');
    }

    public function rules(): array
    {
        return [
            'nim' => 'required|string|unique:mahasiswa,nim,' . $this->route('nim') . ',nim',
            'nama' => 'required|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'program_studi_id' => 'required|exists:program_studi,id',
            'angkatan' => 'required|digits:4',
            'semester' => 'required|integer|min:1|max:8',
            'status' => 'required|in:Aktif,Cuti,Lulus',
        ];
    }
}
