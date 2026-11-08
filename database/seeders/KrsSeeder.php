<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $nims = DB::table('mahasiswas')->orderBy('nim')->pluck('nim')->all();
        $kodes = DB::table('mata_kuliahs')->orderBy('kode_mk')->pluck('kode_mk')->all();

        foreach ($nims as $nim) {
            // setiap mahasiswa mengambil 4 mata kuliah berbeda
            foreach (fake()->randomElements($kodes, 4, false) as $kode) {
                DB::table('krs')->insert([
                    'nim' => $nim,
                    'kode_mk' => $kode,
                    'nilai' => fake()->numberBetween(55, 100),
                ]);
            }
        }
    }
}