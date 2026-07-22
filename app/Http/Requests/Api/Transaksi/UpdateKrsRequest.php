<?php

namespace App\Http\Requests\Api\Transaksi;

use App\Http\Requests\Api\ApiRequest;

class UpdateKrsRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'operator', 'dosen');
    }

    public function rules(): array
    {
        return [
            'mahasiswa_nim' => 'required|exists:mahasiswa,nim',
            'kelas_id' => 'required|exists:kelas,id',
            'tgl_daftar' => 'required|date',
            'status' => 'required|in:Pending,Active,Inactive,Rejected',
        ];
    }
}
