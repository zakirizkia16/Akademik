<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreMahasiswaRequest;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function create()
    {
        $prodis = DB::table('prodis')->orderBy('prodi')->pluck('prodi');
        return view('mahasiswa.create', compact('prodis'));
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
}
