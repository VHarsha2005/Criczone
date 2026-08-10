<?php

namespace Database\Factories;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    public function definition(): array
    {
        $city = fake()->unique()->city();

        return [
            'name' => $city.' '.fake()->randomElement(['Strikers', 'Warriors', 'Titans', 'Kings', 'Riders', 'Panthers', 'Challengers']),
            'short_name' => strtoupper(substr($city, 0, 3)),
            'captain' => fake()->name('male'),
            'coach' => fake()->name('male'),
            'home_ground_id' => Venue::inRandomOrder()->value('id'),
            'contact_email' => fake()->unique()->companyEmail(),
            'contact_phone' => fake()->phoneNumber(),
            'description' => fake()->sentence(15),
        ];
    }
}
