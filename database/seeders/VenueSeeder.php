<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        Venue::create([
            'name' => 'Wankhede Stadium', 'city' => 'Mumbai', 'ground_type' => 'cricket_ground', 'capacity' => 33000,
        ]);
        Venue::create([
            'name' => 'Eden Gardens', 'city' => 'Kolkata', 'ground_type' => 'cricket_ground', 'capacity' => 68000,
        ]);
        Venue::create([
            'name' => 'M. Chinnaswamy Stadium', 'city' => 'Bengaluru', 'ground_type' => 'cricket_ground', 'capacity' => 40000,
        ]);
        Venue::create([
            'name' => 'Chepauk Box Arena', 'city' => 'Chennai', 'ground_type' => 'box_cricket',
            'arena_name' => 'Chepauk Turf Arena', 'indoor_outdoor' => 'indoor', 'turf_type' => 'Artificial Turf',
            'max_players' => 8, 'capacity' => 150,
        ]);
        Venue::create([
            'name' => 'Hyderabad Box Cricket Arena', 'city' => 'Hyderabad', 'ground_type' => 'box_cricket',
            'arena_name' => 'HBC Arena', 'indoor_outdoor' => 'outdoor', 'turf_type' => 'Synthetic Grass',
            'max_players' => 10, 'capacity' => 200,
        ]);

        Venue::factory(5)->create();
    }
}
