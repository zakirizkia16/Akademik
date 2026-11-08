<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $prodi = DB::table('prodis')->orderBy('prodi')->pluck('prodi')->all();

        // mahasiswa pertama: data tetap
        DB::table('mahasiswas')->insert([
            'nim' => 'D112411116',
            'nama' => 'Zaki Rizkia',
            'prodi' => 'TI',
            'angkatan' => 2024,
        ]);

        // 29 mahasiswa lain: data acak
        for ($i = 2; $i <= 30; $i++) {
            DB::table('mahasiswas')->insert([
                'nim' => '2024' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama' => fake()->name(),
                'prodi' => fake()->randomElement($prodi),
                'angkatan' => 2024,
            ]);
        }
    }
}