<?php

namespace App\Http\Controllers;

use App\Models\CricketMatch;
use App\Models\Player;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_teams' => Team::count(),
            'total_players' => Player::count(),
            'total_tournaments' => Tournament::count(),
            'upcoming_matches' => CricketMatch::upcoming()->count(),
            'live_matches' => CricketMatch::live()->count(),
            'completed_matches' => CricketMatch::completed()->count(),
        ];

        $upcomingMatches = CricketMatch::with(['teamA', 'teamB', 'venue'])
            ->upcoming()->orderBy('match_date')->take(5)->get();

        $liveMatches = CricketMatch::with(['teamA', 'teamB', 'venue'])
            ->live()->take(5)->get();

        // Top run scorers for chart
        $topRunScorers = Player::orderByDesc('total_runs')->take(6)->get(['name', 'total_runs']);

        // Top wicket takers for chart
        $topWicketTakers = Player::orderByDesc('total_wickets')->take(6)->get(['name', 'total_wickets']);

        // Tournament status breakdown for chart
        $tournamentStats = Tournament::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        return view('dashboard.index', compact(
            'stats', 'upcomingMatches', 'liveMatches', 'topRunScorers', 'topWicketTakers', 'tournamentStats'
        ));
    }
}
