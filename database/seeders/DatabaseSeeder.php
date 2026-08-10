<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\News;
use App\Models\Player;
use App\Models\PointsTable;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Core admin / demo users -------------------------------------------------
        User::factory()->admin()->create([
            'name' => 'CricZone Admin',
            'email' => 'admin@criczone.test',
        ]);

        User::factory()->teamManager()->create([
            'name' => 'Team Manager Demo',
            'email' => 'manager@criczone.test',
        ]);

        User::factory()->create([
            'name' => 'Viewer Demo',
            'email' => 'viewer@criczone.test',
            'role' => 'viewer',
        ]);

        // --- Venues --------------------------------------------------------------
        $venues = Venue::factory(10)->create();

        // --- Teams -----------------------------------------------------------------
        $teams = Team::factory(8)->create();

        // --- Players (12-15 per team) ------------------------------------------------
        $teams->each(function (Team $team) {
            Player::factory(rand(12, 15))->create(['team_id' => $team->id]);
        });

        // --- Tournaments + fixtures + points table -----------------------------------
        $tournaments = Tournament::factory(3)->create();

        $tournaments->each(function (Tournament $tournament) use ($teams, $venues) {
            $tournamentTeams = $teams->random(6);
            $tournament->teams()->sync($tournamentTeams->pluck('id'));

            foreach ($tournamentTeams as $team) {
                $played = rand(2, 5);
                $won = rand(0, $played);
                $lost = $played - $won;
                PointsTable::create([
                    'tournament_id' => $tournament->id,
                    'team_id' => $team->id,
                    'played' => $played,
                    'won' => $won,
                    'lost' => $lost,
                    'tied' => 0,
                    'points' => $won * 2,
                    'net_run_rate' => round(rand(-200, 200) / 100, 3),
                    'runs_scored' => $played * rand(120, 180),
                    'overs_faced' => $played * 20,
                    'runs_conceded' => $played * rand(110, 175),
                    'overs_bowled' => $played * 20,
                ]);
            }

            // Sample matches for this tournament
            $teamList = $tournamentTeams->values();
            for ($i = 0; $i < min(5, $teamList->count() - 1); $i++) {
                \App\Models\CricketMatch::factory()->create([
                    'tournament_id' => $tournament->id,
                    'team_a_id' => $teamList[$i]->id,
                    'team_b_id' => $teamList[$i + 1]->id,
                    'venue_id' => $venues->random()->id,
                ]);
            }
        });

        // A few standalone (non-tournament) matches too
        for ($i = 0; $i < 6; $i++) {
            $pair = $teams->random(2)->values();
            \App\Models\CricketMatch::factory()->create([
                'team_a_id' => $pair[0]->id,
                'team_b_id' => $pair[1]->id,
                'venue_id' => $venues->random()->id,
            ]);
        }

        // --- News --------------------------------------------------------------------
        News::factory(10)->create(['user_id' => 1]);

        // --- Gallery -------------------------------------------------------------------
        Gallery::factory(4)->create()->each(function (Gallery $gallery) {
            for ($i = 0; $i < rand(4, 8); $i++) {
                GalleryPhoto::create([
                    'gallery_id' => $gallery->id,
                    'photo_path' => 'gallery/placeholder.jpg',
                    'caption' => fake()->sentence(4),
                ]);
            }
        });

        $this->command->info('CricZone sample data seeded successfully!');
        $this->command->info('Admin login: admin@criczone.test / password');
    }
}
