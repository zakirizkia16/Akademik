<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['TIF301', 'Pemrograman Web 2', 3, 'Dosen A'],
            ['TIF302', 'Basis Data Lanjut', 3, 'Dosen A'],
            ['TIF303', 'Pemrograman Berorientasi Objek', 3, 'Dosen B'],
            ['TIF304', 'Jaringan Komputer', 3, 'Dosen C'],
            ['TIF305', 'Struktur Data', 3, 'Dosen B'],
            ['TIF306', 'Matematika Diskrit', 2, 'Dosen D'],
        ];

        foreach ($daftar as [$kode, $nama, $sks, $dosen]) {
            DB::table('mata_kuliahs')->insert([
                'kode_mk' => $kode,
                'nama_mk' => $nama,
                'sks' => $sks,
                'dosen' => $dosen,
            ]);
        }
    }
}