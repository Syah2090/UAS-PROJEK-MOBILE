<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'user_id' => $this->user_id,
            'program_studi_id' => $this->program_studi_id,
            'angkatan' => $this->angkatan,
            'semester' => $this->semester,
            'status' => $this->status,
            'program_studi' => new ProgramStudiResource($this->whenLoaded('programStudi')),
            'user' => new \App\Http\Resources\UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
