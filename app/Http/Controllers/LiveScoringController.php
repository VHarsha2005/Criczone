<?php

namespace App\Http\Controllers;

use App\Models\Ball;
use App\Models\BattingScore;
use App\Models\BowlingScore;
use App\Models\CricketMatch;
use App\Models\Inning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LiveScoringController extends Controller
{
    /**
     * Show the live scoring console for the match's current innings.
     */
    public function show(CricketMatch $match)
    {
        $inning = $match->currentInning();
        abort_if(! $inning, 404, 'No active innings for this match. Record the toss first.');

        $inning->load(['striker', 'nonStriker', 'currentBowler', 'battingTeam', 'bowlingTeam']);
        $battingScores = $inning->battingScores()->with('player')->get();
        $bowlingScores = $inning->bowlingScores()->with('player')->get();
        $lastSixBalls = $inning->lastSixBalls();
        $battingSquad = $inning->battingTeam->players;
        $bowlingSquad = $inning->bowlingTeam->players;

        $target = null;
        if ($inning->innings_number == 2) {
            $firstInning = $match->innings()->where('innings_number', 1)->first();
            $target = $firstInning ? $firstInning->total_runs + 1 : null;
        }

        return view('matches.live-scoring', compact(
            'match', 'inning', 'battingScores', 'bowlingScores', 'lastSixBalls',
            'battingSquad', 'bowlingSquad', 'target'
        ));
    }

    /**
     * Set opening batsmen and bowler for the innings.
     */
    public function setPlayers(Request $request, Inning $inning)
    {
        $validated = $request->validate([
            'striker_id' => 'required|exists:players,id|different:non_striker_id',
            'non_striker_id' => 'required|exists:players,id|different:striker_id',
            'current_bowler_id' => 'required|exists:players,id',
        ]);

        $inning->update($validated);
        $inning->match->update(['status' => 'live']);

        return back()->with('success', 'Players set. Innings is live!');
    }

    /**
     * Record one ball of live scoring.
     */
    public function recordBall(Request $request, Inning $inning)
    {
        $validated = $request->validate([
            'runs' => 'required|integer|min:0|max:6',
            'extra_type' => 'required|in:none,wide,no_ball,bye,leg_bye',
            'is_wicket' => 'boolean',
            'wicket_type' => 'nullable|in:bowled,caught,lbw,run_out,stumped,hit_wicket,retired',
            'new_batsman_id' => 'nullable|exists:players,id',
        ]);

        // Unchecked checkboxes aren't submitted at all by browsers, so the key
        // may be entirely absent from $validated — normalize it to a real bool.
        $validated['is_wicket'] = $request->boolean('is_wicket');

        // Form fields always arrive as strings; cast explicitly so strict
        // comparisons later (=== 4, === 6, etc.) actually match.
        $validated['runs'] = (int) $validated['runs'];

        DB::transaction(function () use ($validated, $inning) {
            $isLegal = ! in_array($validated['extra_type'], ['wide', 'no_ball']);
            $extraRuns = in_array($validated['extra_type'], ['wide', 'no_ball']) ? 1 : 0;
            $runsOffBat = in_array($validated['extra_type'], ['bye', 'leg_bye', 'wide']) ? 0 : $validated['runs'];
            $extraTypeRuns = in_array($validated['extra_type'], ['bye', 'leg_bye']) ? $validated['runs'] : 0;

            $totalBallRuns = $runsOffBat + $extraRuns + $extraTypeRuns;

            // Determine over/ball number
            $ballsThisOver = $this->legalBallsInCurrentOver($inning);
            $overNumber = (int) floor($inning->overs_completed);
            $ballNumber = $isLegal ? $ballsThisOver + 1 : $ballsThisOver;

            Ball::create([
                'inning_id' => $inning->id,
                'over_number' => $overNumber,
                'ball_number' => max($ballNumber, 1),
                'batsman_id' => $inning->striker_id,
                'bowler_id' => $inning->current_bowler_id,
                'runs' => $runsOffBat,
                'extra_type' => $validated['extra_type'],
                'extra_runs' => $extraRuns + $extraTypeRuns,
                'is_wicket' => $validated['is_wicket'] ?? false,
                'wicket_type' => $validated['wicket_type'] ?? null,
            ]);

            // Update inning totals
            $inning->total_runs += $totalBallRuns;
            $inning->extras += ($extraRuns + $extraTypeRuns);
            if ($validated['extra_type'] === 'wide') $inning->wide_runs += $extraRuns;
            if ($validated['extra_type'] === 'no_ball') $inning->no_ball_runs += $extraRuns;
            if ($validated['extra_type'] === 'bye') $inning->bye_runs += $extraTypeRuns;
            if ($validated['extra_type'] === 'leg_bye') $inning->leg_bye_runs += $extraTypeRuns;

            // Update batting score (runs off bat only credited to batsman)
            $battingScore = BattingScore::firstOrCreate(
                ['inning_id' => $inning->id, 'player_id' => $inning->striker_id],
                ['batting_position' => BattingScore::where('inning_id', $inning->id)->count() + 1]
            );
            $battingScore->runs += $runsOffBat;
            if ($isLegal || $validated['extra_type'] === 'no_ball') {
                if ($validated['extra_type'] !== 'wide') {
                    $battingScore->balls_faced += 1;
                }
            }
            if ($runsOffBat === 4) $battingScore->fours += 1;
            if ($runsOffBat === 6) $battingScore->sixes += 1;

            // Update bowling score
            $bowlingScore = BowlingScore::firstOrCreate(
                ['inning_id' => $inning->id, 'player_id' => $inning->current_bowler_id]
            );
            $bowlingScore->runs_conceded += $totalBallRuns;
            if ($validated['extra_type'] === 'wide') $bowlingScore->wides += 1;
            if ($validated['extra_type'] === 'no_ball') $bowlingScore->no_balls += 1;

            // Handle wicket
            if ($validated['is_wicket']) {
                $inning->total_wickets += 1;
                $battingScore->how_out = $validated['wicket_type'] ?? 'bowled';
                if (! in_array($validated['wicket_type'], ['run_out'])) {
                    $bowlingScore->wickets += 1;
                }
                $inning->current_partnership_runs = 0;
                $inning->current_partnership_balls = 0;

                if (! empty($validated['new_batsman_id'])) {
                    $inning->striker_id = $validated['new_batsman_id'];
                }
            } else {
                $inning->current_partnership_runs += $totalBallRuns;
                if ($isLegal) $inning->current_partnership_balls += 1;
            }

            $battingScore->save();

            // Advance over/ball counters and handle strike rotation
            if ($isLegal) {
                $ballsThisOver += 1;
                if ($ballsThisOver >= 6) {
                    $inning->overs_completed = $overNumber + 1;

                    // Maiden over: this bowler's 6 legal balls in this over conceded 0 runs total
                    $runsThisOver = Ball::where('inning_id', $inning->id)
                        ->where('bowler_id', $inning->current_bowler_id)
                        ->where('over_number', $overNumber)
                        ->sum(DB::raw('runs + extra_runs'));
                    if ($runsThisOver == 0) {
                        $bowlingScore->maidens += 1;
                    }

                    // swap strike at end of over
                    $this->swapStrike($inning);
                } else {
                    $inning->overs_completed = $overNumber + ($ballsThisOver / 10);
                }
                $bowlingScore->overs_bowled = $this->recalculateBowlerOvers($inning, $inning->current_bowler_id);
            }

            // Odd runs off the bat (not on extras) swap the strike
            if (! $validated['is_wicket'] && $isLegal && $runsOffBat % 2 === 1) {
                $this->swapStrike($inning);
            }

            $bowlingScore->save();
            $inning->save();
        });

        return back()->with('success', 'Ball recorded.');
    }

    public function swapBatsman(Inning $inning)
    {
        $this->swapStrike($inning);
        $inning->save();

        return back()->with('success', 'Strike changed.');
    }

    public function changeBowler(Request $request, Inning $inning)
    {
        $validated = $request->validate([
            'current_bowler_id' => 'required|exists:players,id|different:current_bowler_id_previous',
        ]);

        $inning->update(['current_bowler_id' => $validated['current_bowler_id']]);

        return back()->with('success', 'Bowler changed.');
    }

    /**
     * End current innings; if innings 1, create innings 2; if innings 2, complete match.
     */
    public function endInnings(CricketMatch $match)
    {
        $inning = $match->currentInning();
        if (! $inning) {
            return back()->with('error', 'No active innings.');
        }

        $inning->update(['is_completed' => true]);

        if ($inning->innings_number == 1) {
            Inning::firstOrCreate(
                ['match_id' => $match->id, 'innings_number' => 2],
                [
                    'batting_team_id' => $inning->bowling_team_id,
                    'bowling_team_id' => $inning->batting_team_id,
                ]
            );
            $match->update(['status' => 'innings_break', 'current_innings' => 2]);

            return redirect()->route('matches.show', $match)->with('success', 'Innings 1 complete. Ready for innings 2.');
        }

        // Innings 2 complete -> determine winner
        $inning1 = $match->innings()->where('innings_number', 1)->first();
        $inning2 = $inning;

        $winnerTeamId = null;
        $summary = 'Match tied';

        if ($inning2->total_runs > $inning1->total_runs) {
            $winnerTeamId = $inning2->batting_team_id;
            $wicketsLeft = 10 - $inning2->total_wickets;
            $summary = optional($match->teamA->id == $winnerTeamId ? $match->teamA : $match->teamB)->name
                ." won by {$wicketsLeft} wicket(s)";
        } elseif ($inning1->total_runs > $inning2->total_runs) {
            $winnerTeamId = $inning1->batting_team_id;
            $margin = $inning1->total_runs - $inning2->total_runs;
            $summary = optional($match->teamA->id == $winnerTeamId ? $match->teamA : $match->teamB)->name
                ." won by {$margin} run(s)";
        }

        $match->update([
            'status' => 'completed',
            'winner_team_id' => $winnerTeamId,
            'result_summary' => $summary,
        ]);

        app(\App\Services\PlayerStatsService::class)->syncCareerStats($match);
        app(\App\Services\PointsTableService::class)->updateAfterMatch($match);

        return redirect()->route('matches.show', $match)->with('success', 'Match completed: '.$summary);
    }

    private function swapStrike(Inning $inning): void
    {
        [$inning->striker_id, $inning->non_striker_id] = [$inning->non_striker_id, $inning->striker_id];
    }

    private function legalBallsInCurrentOver(Inning $inning): int
    {
        $wholeOvers = floor($inning->overs_completed);
        $partial = round(($inning->overs_completed - $wholeOvers) * 10);

        return (int) $partial;
    }

    private function recalculateBowlerOvers(Inning $inning, int $bowlerId): float
    {
        $legalBalls = Ball::where('inning_id', $inning->id)
            ->where('bowler_id', $bowlerId)
            ->whereNotIn('extra_type', ['wide', 'no_ball'])
            ->count();

        $overs = floor($legalBalls / 6);
        $balls = $legalBalls % 6;

        return (float) ($overs + ($balls / 10));
    }
}
