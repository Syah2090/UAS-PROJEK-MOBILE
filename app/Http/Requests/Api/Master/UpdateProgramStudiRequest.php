<?php

namespace App\Http\Requests\Api\Master;

use App\Http\Requests\Api\ApiRequest;

class UpdateProgramStudiRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'operator');
    }

    public function rules(): array
    {
        return [
            'kode_prodi' => 'required|string|max:20|unique:program_studi,kode_prodi,' . $this->route('program_studi'),
            'nama_prodi' => 'required|string|max:255',
            'jenjang' => 'required|in:D3,D4,S1,S2,S3',
            'fakultas' => 'required|string|max:255',
        ];
    }
}
