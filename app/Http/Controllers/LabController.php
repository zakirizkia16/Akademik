<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class LabController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $kategori = $request->query('kategori');
        $kondisi = $request->query('kondisi');

        $query = Alat::orderBy('kode');

        if ($q) {
            $query->where('nama', 'like', "%{$q}%");
        }
        if ($kategori) {
            $query->where('kategori', $kategori);
        }
        if ($kondisi) {
            $query->where('kondisi', $kondisi);
        }

        $alats = $query->get();
        $daftarKategori = Alat::distinct()->orderBy('kategori')->pluck('kategori');
        $daftarKondisi = ['baik', 'perbaikan', 'rusak'];

        // ringkasan selalu dihitung dari seluruh data, tidak terpengaruh filter
        $semua = Alat::all();

        $ringkasan = [
            'Jenis alat' => Alat::count(),                       // database
            'Total unit' => Alat::sum('jumlah'),                 // database
            'Nilai aset' => 'Rp ' . number_format(
                $semua->sum(fn($a) => $a->jumlah * $a->harga),
                0,
                ',',
                '.'   // PHP (Collection)
            ),
            'Rata-rata harga' => 'Rp ' . number_format(Alat::avg('harga'), 0, ',', '.'), // database
        ];

        $termahal = Alat::orderByDesc('harga')->first();         // database
        $perKondisi = $semua->groupBy('kondisi')->map->count();  // PHP (Collection)

        return view('lab.index', compact(
            'alats',
            'q',
            'kategori',
            'kondisi',
            'daftarKategori',
            'daftarKondisi',
            'ringkasan',
            'termahal',
            'perKondisi'
        ));
    }
    public function show(Alat $alat)
    {
        return view('lab.show', compact('alat'));
    }
}
