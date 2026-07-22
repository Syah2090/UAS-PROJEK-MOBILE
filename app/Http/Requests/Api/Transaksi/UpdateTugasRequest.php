<?php

namespace App\Http\Requests\Api\Transaksi;

use App\Http\Requests\Api\ApiRequest;

class UpdateTugasRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'dosen');
    }

    public function rules(): array
    {
        return [
            'kelas_id' => 'required|exists:kelas,id',
            'judul_tugas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tgl_diberikan' => 'required|date',
            'tgl_deadline' => 'required|date|after_or_equal:tgl_diberikan',
            'bobot_nilai' => 'required|integer|min:0|max:100',
        ];
    }
}
