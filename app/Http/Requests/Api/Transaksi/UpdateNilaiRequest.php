<?php

namespace App\Http\Requests\Api\Transaksi;

use App\Http\Requests\Api\ApiRequest;

class UpdateNilaiRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'dosen');
    }

    public function rules(): array
    {
        return [
            'krs_id' => 'required|exists:krs,id',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
            'grade' => 'nullable|string|max:2',
            'status' => 'required|in:Active,Inactive',
        ];
    }
}
