<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Api\ApiRequest;

class UpdatePermissionRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin');
    }

    public function rules(): array
    {
        return [
            'nama_permission' => 'required|string|max:255|unique:permissions,nama_permission,' . $this->route('permission'),
            'deskripsi' => 'nullable|string',
        ];
    }
}
