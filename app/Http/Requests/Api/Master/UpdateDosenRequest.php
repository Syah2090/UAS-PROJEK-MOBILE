<?php

namespace App\Http\Requests\Api\Master;

use App\Http\Requests\Api\ApiRequest;

class UpdateDosenRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'operator');
    }

    public function rules(): array
    {
        return [
            'user_id' => 'nullable|exists:users,id',
            'nidn' => 'required|string|max:20|unique:dosen,nidn,' . $this->route('dosen'),
            'nama' => 'required|string|max:255',
            'program_studi_id' => 'required|exists:program_studi,id',
            'jabatan' => 'nullable|string|max:100',
            'status' => 'required|in:Active,Inactive',
        ];
    }
}
