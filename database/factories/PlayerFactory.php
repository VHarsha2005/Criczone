<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerFactory extends Factory
{
    public function definition(): array
    {
        $role = fake()->randomElement(['batsman', 'bowler', 'all_rounder', 'wicket_keeper']);
        $matches = fake()->numberBetween(5, 60);
        $balls = $role === 'bowler' ? fake()->numberBetween(5, 20) : fake()->numberBetween(50, 800);
        $runs = (int) ($balls * fake()->randomFloat(2, 0.6, 1.6));
        $oversBowled = in_array($role, ['bowler', 'all_rounder']) ? fake()->randomFloat(1, 5, 120) : 0;
        $runsConceded = (int) ($oversBowled * fake()->randomFloat(2, 5, 9));
        $wickets = in_array($role, ['bowler', 'all_rounder']) ? fake()->numberBetween(0, (int) ($oversBowled / 4) + 1) : 0;

        return [
            'team_id' => Team::inRandomOrder()->value('id'),
            'name' => fake()->name('male'),
            'age' => fake()->numberBetween(17, 40),
            'jersey_number' => fake()->unique()->numberBetween(1, 99),
            'role' => $role,
            'batting_style' => fake()->randomElement(['right_handed', 'left_handed']),
            'bowling_style' => fake()->randomElement([
                'right_arm_fast', 'right_arm_medium', 'right_arm_off_spin', 'right_arm_leg_spin',
                'left_arm_fast', 'left_arm_medium', 'left_arm_orthodox', 'none',
            ]),
            'total_matches' => $matches,
            'total_runs' => $runs,
            'total_balls_faced' => $balls,
            'total_fours' => (int) ($runs * 0.12 / 4),
            'total_sixes' => (int) ($runs * 0.08 / 6),
            'total_wickets' => $wickets,
            'total_overs_bowled' => $oversBowled,
            'total_runs_conceded' => $runsConceded,
        ];
    }
}
