<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'album_name' => fake()->words(3, true).' Album',
            'description' => fake()->sentence(12),
        ];
    }
}
