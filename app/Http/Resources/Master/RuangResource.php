<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RuangResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_ruangan' => $this->kode_ruangan,
            'nama_ruangan' => $this->nama_ruangan,
            'kapasitas' => $this->kapasitas,
            'gedung' => $this->gedung,
            'fasilitas' => $this->fasilitas,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
