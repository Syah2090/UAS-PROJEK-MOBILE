<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Api\ApiRequest;

class StoreRoleRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin');
    }

    public function rules(): array
    {
        return [
            'nama_role' => 'required|string|max:255|unique:roles,nama_role',
            'deskripsi' => 'nullable|string',
        ];
    }
}
