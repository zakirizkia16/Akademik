<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BanyakMahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $prodi = DB::table('prodis')->orderBy('prodi')->pluck('prodi')->all();

        // 100.000 baris tambahan, dimasukkan per 1.000 baris agar cepat
        for ($batch = 0; $batch < 100; $batch++) {
            $baris = [];
            for ($i = 0; $i < 1000; $i++) {
                $no = $batch * 1000 + $i;
                $baris[] = [
                    'nim' => '99' . str_pad($no, 6, '0', STR_PAD_LEFT),
                    'nama' => fake()->name(),
                    'prodi' => fake()->randomElement($prodi),
                    'angkatan' => fake()->numberBetween(2018, 2025),
                ];
            }
            DB::table('mahasiswas')->insert($baris);
        }

        // satu baris di posisi paling akhir, bahan percobaan pencarian
        DB::table('mahasiswas')->insert([
            'nim' => '99999999',
            'nama' => 'Zulkifli Paling Akhir',
            'prodi' => $prodi[0],
            'angkatan' => 2025,
        ]);
    }
}