<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Database\Seeder;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        $t1 = Tournament::create([
            'name' => 'CricZone Premier League 2026',
            'format' => 'league',
            'start_date' => now()->subDays(10),
            'end_date' => now()->addDays(20),
            'overs_per_match' => 20,
            'venue' => 'Multiple Venues',
            'status' => 'ongoing',
            'description' => 'The flagship T20 tournament featuring all eight franchise teams.',
        ]);

        $t2 = Tournament::create([
            'name' => 'Box Cricket Championship 2026',
            'format' => 'knockout',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(12),
            'overs_per_match' => 8,
            'venue' => 'Box Cricket Arenas',
            'status' => 'upcoming',
            'description' => 'Fast-paced indoor box cricket knockout tournament.',
        ]);

        $t3 = Tournament::create([
            'name' => 'CricZone Cup 2025',
            'format' => 'round_robin',
            'start_date' => now()->subMonths(3),
            'end_date' => now()->subMonths(2),
            'overs_per_match' => 15,
            'venue' => 'Multiple Venues',
            'status' => 'completed',
            'description' => 'Last season concluded round robin tournament.',
        ]);

        $teams = Team::all();
        $t1->teams()->attach($teams->pluck('id'));
        $t2->teams()->attach($teams->random(4)->pluck('id'));
        $t3->teams()->attach($teams->pluck('id'));

        $t3->update(['winner_team_id' => $teams->random()->id]);
    }
}
