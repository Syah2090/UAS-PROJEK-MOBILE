<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'nidn' => $this->nidn,
            'nama' => $this->nama,
            'program_studi_id' => $this->program_studi_id,
            'jabatan' => $this->jabatan,
            'status' => $this->status,
            'user' => new \App\Http\Resources\UserResource($this->whenLoaded('user')),
            'program_studi' => new ProgramStudiResource($this->whenLoaded('programStudi')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
