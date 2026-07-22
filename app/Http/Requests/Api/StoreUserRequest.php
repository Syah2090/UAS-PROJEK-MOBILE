<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Api\ApiRequest;

class StoreUserRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin');
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,operator,dosen,mahasiswa',
            'status' => 'required|in:Active,Inactive',
        ];
    }
}
