<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramStudiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_prodi' => $this->kode_prodi,
            'nama_prodi' => $this->nama_prodi,
            'jenjang' => $this->jenjang,
            'fakultas' => $this->fakultas,
            'mahasiswa' => MahasiswaResource::collection($this->whenLoaded('mahasiswa')),
            'dosen' => DosenResource::collection($this->whenLoaded('dosen')),
            'mata_kuliah' => MataKuliahResource::collection($this->whenLoaded('mataKuliah')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
