<?php

namespace App\Http\Resources\Transaksi;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KelayakanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'mahasiswa_nim' => $this->mahasiswa_nim,
            'semester'      => $this->semester,
            'ipk'           => $this->ipk,
            'total_sks'     => $this->total_sks,
            'sks_lulus'     => $this->sks_lulus,
            'sks_pct'       => $this->sks_pct,
            'tidak_lulus'   => $this->tidak_lulus,
            'keputusan'     => $this->keputusan,
            'decided_at'    => $this->decided_at,
            'mahasiswa'     => new \App\Http\Resources\Master\MahasiswaResource($this->whenLoaded('mahasiswa')),
            'dosen'         => new \App\Http\Resources\Master\DosenResource($this->whenLoaded('dosen')),
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,
        ];
    }
}
