<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('prodis')->insert([
            ['prodi' => 'TI', 'ketua_prodi' => 'Dosen C'],
            ['prodi' => 'TK', 'ketua_prodi' => 'Dosen D'],
        ]);
    }
}