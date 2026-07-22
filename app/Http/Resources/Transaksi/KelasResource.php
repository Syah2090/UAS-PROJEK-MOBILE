<?php

namespace App\Http\Resources\Transaksi;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KelasResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mata_kuliah_id' => $this->mata_kuliah_id,
            'dosen_id' => $this->dosen_id,
            'ruangan_id' => $this->ruangan_id,
            'kode_kelas' => $this->kode_kelas,
            'hari' => $this->hari,
            'jam_mulai' => $this->jam_mulai,
            'jam_selesai' => $this->jam_selesai,
            'kapasitas' => $this->kapasitas,
            'status' => $this->status,
            'dosen' => new \App\Http\Resources\Master\DosenResource($this->whenLoaded('dosen')),
            'mata_kuliah' => new \App\Http\Resources\Master\MataKuliahResource($this->whenLoaded('mataKuliah')),
            'ruangan' => new \App\Http\Resources\Master\RuangResource($this->whenLoaded('ruangan')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
