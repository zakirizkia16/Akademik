<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProdiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'prodi' => strtoupper(fake()->unique()->lexify('???')),
            'ketua_prodi' => fake()->name(),
        ];
    }
}