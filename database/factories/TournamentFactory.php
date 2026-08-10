<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TournamentFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-2 months', '+1 month');

        return [
            'name' => fake()->city().' Premier League '.fake()->year(),
            'format' => fake()->randomElement(['league', 'knockout', 'round_robin']),
            'start_date' => $start,
            'end_date' => (clone $start)->modify('+20 days'),
            'overs_per_match' => fake()->randomElement([10, 15, 20]),
            'venue' => fake()->city().' Stadium',
            'status' => fake()->randomElement(['upcoming', 'ongoing', 'completed']),
            'description' => fake()->paragraph(),
        ];
    }
}
