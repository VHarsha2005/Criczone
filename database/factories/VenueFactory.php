<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VenueFactory extends Factory
{
    public function definition(): array
    {
        $isBox = fake()->boolean(30);

        return [
            'name' => $isBox ? fake()->company().' Box Arena' : fake()->city().' Cricket Stadium',
            'city' => fake()->city(),
            'address' => fake()->address(),
            'ground_type' => $isBox ? 'box_cricket' : 'cricket_ground',
            'arena_name' => $isBox ? fake()->words(2, true) : null,
            'indoor_outdoor' => $isBox ? fake()->randomElement(['indoor', 'outdoor']) : null,
            'turf_type' => $isBox ? fake()->randomElement(['Artificial Turf', 'Synthetic Grass', 'Matting']) : null,
            'max_players' => $isBox ? fake()->randomElement([6, 7, 8]) : null,
            'capacity' => $isBox ? fake()->numberBetween(50, 500) : fake()->numberBetween(5000, 50000),
        ];
    }
}
