<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        fake()->seed(2026); // hasil acak sama setiap dijalankan

        $this->call([
            ProdiSeeder::class,
            UserSeeder::class, // sesudah ProdiSeeder karena user operator merujuk kode prodi
            MahasiswaSeeder::class,
            MataKuliahSeeder::class,
            KrsSeeder::class,
            AlatSeeder::class,
            UkmSeeder::class,
        ]);

    }
}
