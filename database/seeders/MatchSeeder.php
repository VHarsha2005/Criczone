<?php

namespace Database\Seeders;

use App\Models\Ball;
use App\Models\BattingScore;
use App\Models\BowlingScore;
use App\Models\CricketMatch;
use App\Models\Inning;
use App\Models\Player;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\Venue;
use Illuminate\Database\Seeder;

class MatchSeeder extends Seeder
{
    public function run(): void
    {
        $venues = Venue::all();

        foreach (Tournament::all() as $tournament) {
            $teams = $tournament->teams()->inRandomOrder()->get();
            if ($teams->count() < 2) {
                continue;
            }

            $pairs = $teams->take(6)->chunk(2)->filter(fn ($c) => $c->count() === 2);
            $statusPool = $tournament->status === 'completed'
                ? ['completed']
                : ($tournament->status === 'upcoming' ? ['scheduled'] : ['scheduled', 'toss_completed', 'live', 'completed', 'completed']);

            foreach ($pairs as $i => $pair) {
                [$teamA, $teamB] = $pair->values();
                $status = $statusPool[array_rand($statusPool)];
                $overs = $tournament->overs_per_match;

                $match = CricketMatch::create([
                    'tournament_id' => $tournament->id,
                    'round_name' => 'League Match '.($i + 1),
                    'team_a_id' => $teamA->id,
                    'team_b_id' => $teamB->id,
                    'match_date' => $status === 'scheduled'
                        ? now()->addDays(rand(1, 15))
                        : now()->subDays(rand(1, 20)),
                    'match_time' => sprintf('%02d:00:00', rand(9, 19)),
                    'venue_id' => $venues->random()->id,
                    'overs' => $overs,
                    'is_custom_overs' => false,
                    'weather_condition' => fake()->randomElement([
                        'sunny', 'cloudy', 'rainy', 'thunderstorm', 'windy', 'foggy', 'partly_cloudy',
                    ]),
                    'temperature' => fake()->randomFloat(1, 18, 38),
                    'humidity' => fake()->numberBetween(30, 90),
                    'wind_speed' => fake()->randomFloat(1, 2, 25),
                    'status' => $status,
                ]);

                if (in_array($status, ['toss_completed', 'live', 'completed'])) {
                    $tossWinner = fake()->randomElement([$teamA->id, $teamB->id]);
                    $match->update([
                        'toss_winner_team_id' => $tossWinner,
                        'toss_decision' => fake()->randomElement(['bat', 'bowl']),
                    ]);
                }

                if ($status === 'completed') {
                    $this->seedCompletedMatch($match, $teamA, $teamB, $overs);
                } elseif ($status === 'live') {
                    $this->seedLiveMatch($match, $teamA, $teamB);
                }
            }
        }
    }

    private function seedCompletedMatch(CricketMatch $match, Team $teamA, Team $teamB, int $overs): void
    {
        $battingFirst = $match->toss_decision === 'bat' ? $match->toss_winner_team_id : ($match->toss_winner_team_id === $teamA->id ? $teamB->id : $teamA->id);
        $bowlingFirst = $battingFirst === $teamA->id ? $teamB->id : $teamA->id;

        $inning1Score = $this->buildInnings($match, 1, $battingFirst, $bowlingFirst, $overs, null);
        $inning2Score = $this->buildInnings($match, 2, $bowlingFirst, $battingFirst, $overs, $inning1Score + 1);

        $winnerId = $inning2Score > $inning1Score ? $bowlingFirst : $battingFirst;
        $margin = abs($inning2Score - $inning1Score);

        $match->update([
            'winner_team_id' => $winnerId,
            'current_innings' => 2,
            'result_summary' => $inning2Score > $inning1Score
                ? Team::find($winnerId)->name." won by ".(10 - min(9, rand(1, 9)))." wickets"
                : Team::find($winnerId)->name." won by {$margin} runs",
        ]);
    }

    private function seedLiveMatch(CricketMatch $match, Team $teamA, Team $teamB): void
    {
        $battingFirst = $match->toss_decision === 'bat' ? $match->toss_winner_team_id : ($match->toss_winner_team_id === $teamA->id ? $teamB->id : $teamA->id);
        $bowlingFirst = $battingFirst === $teamA->id ? $teamB->id : $teamA->id;
        $this->buildInnings($match, 1, $battingFirst, $bowlingFirst, $match->overs, null, true);
    }

    private function buildInnings(CricketMatch $match, int $inningsNumber, int $battingTeamId, int $bowlingTeamId, int $overs, ?int $target, bool $inProgress = false): int
    {
        $batters = Player::where('team_id', $battingTeamId)->inRandomOrder()->take(11)->get();
        $bowlers = Player::where('team_id', $bowlingTeamId)->inRandomOrder()->take(6)->get();

        if ($batters->count() < 2 || $bowlers->count() < 1) {
            return 0;
        }

        $oversCompleted = $inProgress ? round(rand(3, max(4, $overs - 2)) + (rand(0, 5) / 10), 1) : $overs;
        $totalWickets = $inProgress ? rand(1, 5) : rand(3, 10);
        $totalWickets = min($totalWickets, 10);

        $totalRuns = 0;
        $strikeRatePool = rand(80, 160);

        $inning = Inning::create([
            'match_id' => $match->id,
            'innings_number' => $inningsNumber,
            'batting_team_id' => $battingTeamId,
            'bowling_team_id' => $bowlingTeamId,
            'total_runs' => 0,
            'total_wickets' => $totalWickets,
            'overs_completed' => $oversCompleted,
            'extras' => 0,
            'is_completed' => ! $inProgress,
        ]);

        $battersToShow = min(11, $totalWickets + ($inProgress ? 2 : 1));
        $position = 1;

        foreach ($batters->take($battersToShow) as $idx => $player) {
            $isOut = $idx < $totalWickets;
            $balls = $isOut ? rand(5, 45) : rand(10, 60);
            $runs = (int) round($balls * ($strikeRatePool / 100) * fake()->randomFloat(2, 0.6, 1.3));
            $fours = min((int) ($runs / 8), rand(0, 6));
            $sixes = min((int) ($runs / 20), rand(0, 3));
            $totalRuns += $runs;

            BattingScore::create([
                'inning_id' => $inning->id,
                'player_id' => $player->id,
                'runs' => $runs,
                'balls_faced' => $balls,
                'fours' => $fours,
                'sixes' => $sixes,
                'how_out' => $isOut ? fake()->randomElement(['bowled', 'caught', 'lbw', 'run_out', 'stumped']) : 'not_out',
                'bowler_id' => $isOut ? $bowlers->random()->id : null,
                'batting_position' => $position++,
            ]);

            // sync career aggregate
            $player->increment('total_runs', $runs);
            $player->increment('total_balls_faced', $balls);
            $player->increment('total_fours', $fours);
            $player->increment('total_sixes', $sixes);
            $player->increment('total_matches');
        }

        $extras = rand(2, 15);
        $totalRuns += $extras;

        $remainingOversToBowl = $oversCompleted;
        foreach ($bowlers as $bowler) {
            if ($remainingOversToBowl <= 0) break;
            $oversBowled = min($remainingOversToBowl, round(rand(20, 40) / 10, 1));
            $remainingOversToBowl -= $oversBowled;
            $runsConceded = (int) round($oversBowled * rand(4, 11));
            $wickets = rand(0, 3);

            BowlingScore::create([
                'inning_id' => $inning->id,
                'player_id' => $bowler->id,
                'overs_bowled' => $oversBowled,
                'maidens' => rand(0, 1),
                'runs_conceded' => $runsConceded,
                'wickets' => $wickets,
            ]);

            $bowler->increment('total_wickets', $wickets);
            $bowler->increment('total_runs_conceded', $runsConceded);
            $bowler->increment('total_overs_bowled', $oversBowled);
        }

        // last 6 balls for live-scoring widget demo
        if ($inProgress) {
            $lastOver = (int) floor($oversCompleted);
            for ($b = 1; $b <= 6; $b++) {
                Ball::create([
                    'inning_id' => $inning->id,
                    'over_number' => $lastOver,
                    'ball_number' => $b,
                    'batsman_id' => $batters->first()->id,
                    'bowler_id' => $bowlers->first()->id,
                    'runs' => fake()->randomElement([0, 1, 1, 2, 4, 6]),
                    'extra_type' => 'none',
                    'extra_runs' => 0,
                    'is_wicket' => false,
                ]);
            }

            $inning->update([
                'striker_id' => $batters->first()->id,
                'non_striker_id' => $batters->get(1)?->id,
                'current_bowler_id' => $bowlers->first()->id,
                'current_partnership_runs' => rand(10, 60),
                'current_partnership_balls' => rand(10, 40),
            ]);
        }

        $inning->update(['total_runs' => $totalRuns, 'extras' => $extras]);

        return $totalRuns;
    }
}
