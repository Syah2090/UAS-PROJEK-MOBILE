<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MataKuliahResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_mk' => $this->kode_mk,
            'nama_mk' => $this->nama_mk,
            'sks' => $this->sks,
            'semester' => $this->semester,
            'program_studi_id' => $this->program_studi_id,
            'dosen_id' => $this->dosen_id,
            'tipe' => $this->tipe,
            'status' => $this->status,
            'deskripsi' => $this->deskripsi,
            'program_studi' => new ProgramStudiResource($this->whenLoaded('programStudi')),
            'dosen' => new DosenResource($this->whenLoaded('dosen')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
