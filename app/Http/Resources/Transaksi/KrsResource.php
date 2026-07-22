<?php

namespace App\Http\Resources\Transaksi;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KrsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa_nim' => $this->mahasiswa_nim,
            'kelas_id' => $this->kelas_id,
            'tgl_daftar' => $this->tgl_daftar,
            'status' => $this->status,
            'mahasiswa' => new \App\Http\Resources\Master\MahasiswaResource($this->whenLoaded('mahasiswa')),
            'kelas' => new KelasResource($this->whenLoaded('kelas')),
            'nilai' => new NilaiResource($this->whenLoaded('nilai')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
