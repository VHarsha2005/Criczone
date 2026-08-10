<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

class MatchFactory extends Factory
{
    protected $model = \App\Models\CricketMatch::class;

    public function definition(): array
    {
        $overs = fake()->randomElement([5, 6, 8, 10, 12, 15, 20, 25, 50]);

        return [
            'round_name' => fake()->randomElement(['League Match', 'Quarter Final', 'Semi Final', 'Final']),
            'match_date' => fake()->dateTimeBetween('-1 month', '+1 month'),
            'match_time' => fake()->time('H:i:s'),
            'venue_id' => Venue::inRandomOrder()->value('id'),
            'overs' => $overs,
            'is_custom_overs' => false,
            'weather_condition' => fake()->randomElement([
                'sunny', 'cloudy', 'rainy', 'thunderstorm', 'windy', 'foggy', 'partly_cloudy',
            ]),
            'temperature' => fake()->randomFloat(1, 15, 40),
            'humidity' => fake()->numberBetween(20, 95),
            'wind_speed' => fake()->randomFloat(1, 0, 30),
            'status' => fake()->randomElement(['scheduled', 'toss_completed', 'live', 'completed']),
        ];
    }
}
