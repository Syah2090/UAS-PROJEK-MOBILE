<?php

namespace App\Http\Resources\Transaksi;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TugasResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kelas_id' => $this->kelas_id,
            'judul_tugas' => $this->judul_tugas,
            'deskripsi' => $this->deskripsi,
            'tgl_diberikan' => $this->tgl_diberikan,
            'tgl_deadline' => $this->tgl_deadline,
            'bobot_nilai' => $this->bobot_nilai,
            'kelas' => new KelasResource($this->whenLoaded('kelas')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
