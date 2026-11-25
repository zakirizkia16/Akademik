<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreMahasiswaRequest;
use Illuminate\Validation\Rule;
use App\Http\Requests\UpdateMahasiswaRequest;

class MahasiswaController extends Controller
{
    public function create()
    {
        $prodis = DB::table('prodis')->orderBy('prodi')->pluck('prodi');
        $mahasiswa = new Mahasiswa();
        return view('mahasiswa.create', compact('mahasiswa', 'prodis'));
    }

    public function store(StoreMahasiswaRequest $request)
    {
        $mahasiswa = Mahasiswa::create($request->validated());
        return redirect('/mahasiswa/' . $mahasiswa->nim)
            ->with('sukses', "Mahasiswa {$mahasiswa->nama} berhasil ditambahkan.");
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }
    public function cekNim(Request $request)
    {
        $data = $request->validate([
            'nim'  => ['nullable', 'string', 'max:12'],
            'urut' => ['nullable', Rule::in(['nim', 'nama', 'angkatan'])],
        ], [
            'urut.in' => 'Urutan harus salah satu dari: nim, nama, angkatan.',
            'nim.max' => 'NIM maksimal 12 karakter.',
        ]);

        $nim = $data['nim'] ?? '';
        $urut = $data['urut'] ?? 'nim';

        $hasil = $nim === '' ? collect() : Mahasiswa::select('nim', 'nama', 'status')
            ->where('nim', 'like', $nim . '%')
            ->orderBy($urut)
            ->get();

        return view('cek-nim', compact('nim', 'urut', 'hasil'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $prodis = DB::table('prodis')->orderBy('prodi')->get();
        return view('mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    public function update(UpdateMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->update($request->validated());

        return redirect('/mahasiswa/' . $mahasiswa->nim)
            ->with('sukses', "Data {$mahasiswa->nama} berhasil diperbarui.");
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect('/mahasiswa')
            ->with('sukses', "Mahasiswa {$mahasiswa->nama} berhasil dihapus.");
    }
}
