<?php

namespace App\Http\Controllers;

use App\Models\CricketMatch;
use App\Models\Inning;
use App\Models\Player;

class StatisticsController extends Controller
{
    public function index()
    {
        // Orange Cap - highest run scorer
        $orangeCap = Player::orderByDesc('total_runs')->take(10)->get();

        // Purple Cap - highest wicket taker
        $purpleCap = Player::orderByDesc('total_wickets')->take(10)->get();

        // Highest strike rate (min 20 balls faced)
        $highestStrikeRate = Player::where('total_balls_faced', '>=', 20)
            ->get()
            ->sortByDesc(fn ($p) => $p->battingStrikeRate())
            ->take(10);

        // Best economy (min 2 overs bowled)
        $bestEconomy = Player::where('total_overs_bowled', '>=', 2)
            ->get()
            ->sortBy(fn ($p) => $p->bowlingEconomy())
            ->take(10);

        // Highest team score in a single innings
        $highestTeamScore = Inning::with('battingTeam', 'match')
            ->orderByDesc('total_runs')
            ->take(10)
            ->get();

        // Highest successful chase (innings 2 that won batting second)
        $highestChase = Inning::with('battingTeam', 'match')
            ->where('innings_number', 2)
            ->whereHas('match', fn ($q) => $q->where('status', 'completed'))
            ->orderByDesc('total_runs')
            ->get()
            ->filter(fn ($inning) => $inning->match && $inning->match->winner_team_id == $inning->batting_team_id)
            ->take(10)
            ->values();

        return view('statistics.index', compact(
            'orangeCap', 'purpleCap', 'highestStrikeRate', 'bestEconomy', 'highestTeamScore', 'highestChase'
        ));
    }
}
