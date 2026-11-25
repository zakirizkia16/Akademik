<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'nim'      => $this->nim,
            'nama'     => $this->nama,
            'angkatan' => $this->angkatan,
            'status'   => $this->status,
            // whenLoaded: tampil hanya bila controller sudah memuat relasinya (with)
            'prodi'    => $this->whenLoaded('programStudi', fn() => [
                'kode' => $this->programStudi->prodi,
                'nama' => $this->programStudi->nama ?? $this->programStudi->prodi,

            'mata_kuliah' => $this->whenLoaded('matkuls', fn() => $this->matkuls->map(fn($mk) => [
                'kode'  => $mk->kode_mk,
                'nama'  => $mk->nama_mk,
                'sks'   => $mk->sks,
                'nilai' => $mk->pivot->nilai,
                ])),
                'ipk'   => $this->whenLoaded('matkuls', fn() => $this->ipk),

            ]),
        ];
    }
}
