<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MahasiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'nim'         => $this->nim,
            'nama'        => $this->nama,
            'angkatan'    => $this->angkatan,
            'status'      => $this->status,
            'foto_url'      => $this->foto ? Storage::disk('public')->url($this->foto) : null,
            'punya_dokumen' => $this->dokumen !== null,
            'prodi'       => $this->whenLoaded('programStudi', fn() => [
                'kode'  => $this->programStudi->prodi,
                'ketua' => $this->programStudi->ketua ?? null,
            ]),
            'krs_pertama' => $this->whenLoaded('krsPertama', fn() => $this->krsPertama?->kode_mk),
            'mata_kuliah' => $this->whenLoaded('matkuls', fn() => $this->matkuls->map(fn($mk) => [
                'kode'  => $mk->kode_mk,
                'nama'  => $mk->nama_mk,
                'sks'   => $mk->sks,
                'nilai' => $mk->pivot->nilai,
            ])),
            'ipk'         => $this->whenLoaded('matkuls', fn() => $this->ipk),
        ];
    }
}
