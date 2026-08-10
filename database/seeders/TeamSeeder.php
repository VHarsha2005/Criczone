<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\Venue;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            ['Mumbai Warriors', 'MW'], ['Kolkata Titans', 'KT'], ['Bengaluru Strikers', 'BS'],
            ['Chennai Kings', 'CK'], ['Hyderabad Riders', 'HR'], ['Delhi Giants', 'DG'],
            ['Punjab Panthers', 'PP'], ['Rajasthan Royals Jr', 'RRJ'],
        ];

        $venueIds = Venue::pluck('id')->all();

        foreach ($names as $i => [$name, $short]) {
            Team::create([
                'name' => $name,
                'short_name' => $short,
                'captain' => fake()->name('male'),
                'coach' => fake()->name('male'),
                'home_ground_id' => $venueIds[$i % count($venueIds)],
                'contact_email' => strtolower($short).'@criczone.test',
                'contact_phone' => fake()->phoneNumber(),
                'description' => "$name is a competitive squad known for aggressive batting and disciplined bowling.",
            ]);
        }
    }
}
