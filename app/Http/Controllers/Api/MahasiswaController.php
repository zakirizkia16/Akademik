<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Http\Requests\IndexMahasiswaRequest;
use App\Http\Resources\MahasiswaResource;
use App\Http\Resources\TranskripResource;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Gate;


class MahasiswaController extends Controller
{
    // Relasi yang boleh diminta klien lewat ?include= (programStudi selalu ikut)
    private const DAPAT_DISERTAKAN = ['krsPertama', 'matkuls'];

    public function index(IndexMahasiswaRequest $request)
    {
        $query = Mahasiswa::query()
            ->with(['programStudi', ...$this->relasiDiminta($request)])
            ->cari($request->q)
            ->when($request->prodi, fn ($q, $kode) => $q->where('prodi', $kode))
            ->when($request->angkatan, fn ($q, $tahun) => $q->where('angkatan', $tahun));

        foreach (explode(',', $request->input('sort', 'nim')) as $kolom) {
            $query->orderBy(
                ltrim($kolom, '-'),
                str_starts_with($kolom, '-') ? 'desc' : 'asc'
            );
        }

        return MahasiswaResource::collection(
            $query->paginate($request->integer('per_page', 10))->withQueryString()
        );
    }

    public function show(IndexMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['programStudi', ...$this->relasiDiminta($request)]);

        return new MahasiswaResource($mahasiswa);
    }

    // Nested resource: /api/v1/mahasiswa/{mahasiswa}/transkrip
    public function transkrip(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('matkuls');

        return TranskripResource::collection($mahasiswa->matkuls)->additional([
            'mahasiswa' => ['nim' => $mahasiswa->nim, 'nama' => $mahasiswa->nama],
            'ipk'       => $mahasiswa->ipk,
        ]);
    }

    public function store(StoreMahasiswaRequest $request)
    {
        // Policy create: periksa apakah user boleh menambah ke prodi tujuan
        Gate::authorize('create', [Mahasiswa::class, (string) $request->validated('prodi')]);

        $mahasiswa = Mahasiswa::create($request->validated())->fresh();

        return (new MahasiswaResource($mahasiswa->load('programStudi')))
            ->response()
            ->setStatusCode(201)
            ->header('Location', url('/api/v1/mahasiswa/' . $mahasiswa->nim));
    }

    public function update(UpdateMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        // Policy update: mahasiswa ini milik prodi user, dan prodi tujuannya juga prodi user
        Gate::authorize('update', [$mahasiswa, (string) $request->validated('prodi')]);

        $mahasiswa->update($request->validated());

        return new MahasiswaResource($mahasiswa->load('programStudi'));
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        Gate::authorize('delete', $mahasiswa); // hanya admin

        $mahasiswa->delete();

        return response()->noContent();
    }

    /** @return list<string> */
    private function relasiDiminta(IndexMahasiswaRequest $request): array
    {
        $diminta = array_filter(explode(',', (string) $request->input('include')));

        return array_values(array_intersect($diminta, self::DAPAT_DISERTAKAN));
    }
}

