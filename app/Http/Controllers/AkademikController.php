<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Prodi;
use Illuminate\Http\Request;

class AkademikController extends Controller
{
    public function beranda()
    {
        $jumlah = [
            'Program Studi' => Prodi::count(),
            'Dosen' => MataKuliah::distinct()->count('dosen'),
            'Mahasiswa' => Mahasiswa::count(),
            'Mata Kuliah' => MataKuliah::count(),
        ];

        return view('beranda', compact('jumlah'));
    }

    public function prodi()
    {
        $prodis = Prodi::withCount('mahasiswas')->orderBy('prodi')->get();

        return view('prodi.index', compact('prodis'));
    }

    public function dosen()
    {
        $dosens = MataKuliah::selectRaw(
            "dosen, count(*) as jumlah_mk, sum(sks) as total_sks, group_concat(nama_mk SEPARATOR ', ') as daftar_mk"
        )
            ->groupBy('dosen')
            ->orderBy('dosen')
            ->get();

        return view('dosen.index', compact('dosens'));
    }

    public function mahasiswa(Request $request)
    {
        $q = $request->query('q');
        $prodi = $request->query('prodi');

        $mahasiswas = Mahasiswa::with('programStudi')
            ->denganNilai()
            ->cari($q)
            ->diProdi($prodi)
            ->orderBy('nim')
            ->paginate(10)
            ->withQueryString();

        $prodis = Prodi::orderBy('prodi')->get();

        return view('mahasiswa.index', compact('mahasiswas', 'prodis', 'q', 'prodi'));
    }
    public function mahasiswaShow(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['programStudi', 'matkuls']);
        $mahasiswa->load(['ukm']);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function matkul()
    {
        $matkuls = MataKuliah::orderBy('kode_mk')->get();

        $ringkasan = [
            'Mata Kuliah' => $matkuls->count(),
            'Total SKS' => $matkuls->sum('sks'),
            'Rata-rata SKS' => number_format($matkuls->avg('sks'), 1),
        ];

        $perDosen = $matkuls
            ->groupBy('dosen')
            ->map(fn($kelompok) => [
                'jumlah' => $kelompok->count(),
                'sks' => $kelompok->sum('sks'),
            ]);

        return view('matkul.index', compact('matkuls', 'ringkasan', 'perDosen'));
    }
}
