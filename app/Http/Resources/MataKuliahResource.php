<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MataKuliahResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'kode'           => $this->kode_mk,
            'nama'           => $this->nama_mk,
            'sks'            => $this->sks,
            'dosen'          => $this->dosen,
            'jumlah_peserta' => $this->whenCounted('mahasiswas'),
        ];
    }
}
