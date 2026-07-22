<?php

namespace App\Http\Requests\Api\Master;

use App\Http\Requests\Api\ApiRequest;

class UpdateRuangRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->authorizeRole('admin', 'operator');
    }

    public function rules(): array
    {
        return [
            'kode_ruangan' => 'required|string|max:20|unique:ruang,kode_ruangan,' . $this->route('ruang'),
            'nama_ruangan' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'gedung' => 'required|string|max:255',
            'fasilitas' => 'nullable|string',
        ];
    }
}
