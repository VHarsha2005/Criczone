<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        Team::all()->each(function (Team $team) {
            // Ensure every team has a balanced 11-15 man squad
            Player::factory(rand(12, 15))->create(['team_id' => $team->id]);
        });
    }
}
