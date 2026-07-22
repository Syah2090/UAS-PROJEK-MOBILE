<?php

namespace App\Http\Resources\Transaksi;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KehadiranResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'krs_id' => $this->krs_id,
            'mahasiswa_nim' => $this->mahasiswa_nim,
            'kelas_id' => $this->kelas_id,
            'tanggal' => $this->tanggal,
            'status' => $this->status,
            'keterangan' => $this->keterangan,
            'mahasiswa' => new \App\Http\Resources\Master\MahasiswaResource($this->whenLoaded('mahasiswa')),
            'krs' => new KrsResource($this->whenLoaded('krs')),
            'kelas' => new KelasResource($this->whenLoaded('kelas')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
