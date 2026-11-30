<?php

namespace App\Http\Resources;

use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TranskripResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'kode'  => $this->kode_mk,
            'nama'  => $this->nama_mk,
            'sks'   => $this->sks,
            // whenPivotLoaded: kolom pivot ikut bila datang lewat relasi many-to-many
            'nilai' => $this->whenPivotLoaded(Nilai::class, fn () => $this->pivot->nilai),
            'huruf' => $this->whenPivotLoaded(Nilai::class, fn () => $this->pivot->huruf),
        ];
    }
}
