<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMataKuliahRequest;
use App\Http\Resources\MataKuliahResource;
use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $matkuls = MataKuliah::withCount('mahasiswas')
            ->orderBy('kode_mk')
            ->get();

        return MataKuliahResource::collection($matkuls);
    }

    public function show(MataKuliah $matkul)
    {
        $matkul->loadCount('mahasiswas');

        return new MataKuliahResource($matkul);
    }

    public function store(StoreMataKuliahRequest $request)
    {
        $matkul = MataKuliah::create($request->validated());
        $matkul->loadCount('mahasiswas');

        return (new MataKuliahResource($matkul))
            ->response()
            ->setStatusCode(201)
            ->header('Location', url('/api/matkul/' . $matkul->kode_mk));
    }
}
