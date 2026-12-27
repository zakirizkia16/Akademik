<?php

namespace Database\Factories;

use App\Models\Prodi;
use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nim' => fake()->unique()->numerify('2024####'),
            'nama' => fake()->name(),
            'angkatan' => 2024,
            'status' => 'aktif',
            'prodi' => fn () => Prodi::factory()->create()->prodi,
        ];
    }
}