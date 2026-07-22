<?php

namespace App\Http\Requests\Api\Transaksi;

use App\Http\Requests\Api\ApiRequest;

class UpdateKehadiranRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'dosen');
    }

    public function rules(): array
    {
        return [
            'krs_id' => 'required|exists:krs,id',
            'mahasiswa_nim' => 'required|exists:mahasiswa,nim',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan' => 'nullable|string',
        ];
    }
}
