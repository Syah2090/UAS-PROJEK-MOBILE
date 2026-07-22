<?php

namespace App\Http\Resources\Transaksi;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PengumpulanTugasResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tugas_id' => $this->tugas_id,
            'mahasiswa_nim' => $this->mahasiswa_nim,
            'file_tugas' => $this->file_tugas,
            'tgl_kumpul' => $this->tgl_kumpul,
            'nilai' => $this->nilai,
            'status' => $this->status,
            'tugas' => new TugasResource($this->whenLoaded('tugas')),
            'mahasiswa' => new \App\Http\Resources\Master\MahasiswaResource($this->whenLoaded('mahasiswa')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
