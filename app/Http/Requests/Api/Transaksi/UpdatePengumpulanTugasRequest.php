<?php

namespace App\Http\Requests\Api\Transaksi;

use App\Http\Requests\Api\ApiRequest;

class UpdatePengumpulanTugasRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'dosen', 'mahasiswa');
    }

    public function rules(): array
    {
        return [
            'tugas_id' => 'required|exists:tugas,id',
            'mahasiswa_nim' => 'required|exists:mahasiswa,nim',
            'file_tugas' => 'nullable|string|max:255',
            'tgl_kumpul' => 'required|date',
            'nilai' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|in:Dikumpulkan,Dinilai,Terlambat',
        ];
    }
}
