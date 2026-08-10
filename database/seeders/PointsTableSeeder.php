<?php

namespace Database\Seeders;

use App\Models\PointsTable;
use App\Models\Tournament;
use Illuminate\Database\Seeder;

class PointsTableSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Tournament::all() as $tournament) {
            foreach ($tournament->teams as $team) {
                $completedMatches = $tournament->matches()
                    ->where('status', 'completed')
                    ->where(function ($q) use ($team) {
                        $q->where('team_a_id', $team->id)->orWhere('team_b_id', $team->id);
                    })->get();

                $played = $completedMatches->count();
                $won = $completedMatches->where('winner_team_id', $team->id)->count();
                $lost = $played - $won;

                $runsScored = 0; $oversFaced = 0; $runsConceded = 0; $oversBowled = 0;

                foreach ($completedMatches as $m) {
                    foreach ($m->innings as $inning) {
                        if ($inning->batting_team_id === $team->id) {
                            $runsScored += $inning->total_runs;
                            $oversFaced += $inning->overs_completed;
                        } else {
                            $runsConceded += $inning->total_runs;
                            $oversBowled += $inning->overs_completed;
                        }
                    }
                }

                $points = ($won * 2);

                $pt = PointsTable::create([
                    'tournament_id' => $tournament->id,
                    'team_id' => $team->id,
                    'played' => $played,
                    'won' => $won,
                    'lost' => $lost,
                    'tied' => 0,
                    'points' => $points,
                    'runs_scored' => $runsScored,
                    'overs_faced' => $oversFaced,
                    'runs_conceded' => $runsConceded,
                    'overs_bowled' => $oversBowled,
                ]);

                $pt->recalculateNetRunRate();
            }
        }
    }
}
