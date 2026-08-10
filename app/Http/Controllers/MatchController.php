<?php

namespace App\Http\Controllers;

use App\Models\CricketMatch;
use App\Models\Inning;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatchController extends Controller
{
    const OVER_OPTIONS = [5, 6, 8, 10, 12, 15, 20, 25, 50];

    public function index(Request $request)
    {
        $matches = CricketMatch::with(['teamA', 'teamB', 'venue', 'tournament'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->ground_type, fn ($q) => $q->whereHas('venue', fn ($v) => $v->where('ground_type', $request->ground_type)))
            ->when($request->tournament_id, fn ($q) => $q->where('tournament_id', $request->tournament_id))
            ->when($request->date, fn ($q) => $q->whereDate('match_date', $request->date))
            ->orderByDesc('match_date')
            ->orderByDesc('match_time')
            ->paginate(10)
            ->withQueryString();

        $tournaments = Tournament::orderBy('name')->get();

        return view('matches.index', compact('matches', 'tournaments'));
    }

    public function create()
    {
        $teams = Team::orderBy('name')->get();
        $venues = Venue::orderBy('name')->get();
        $tournaments = Tournament::orderBy('name')->get();

        return view('matches.create', [
            'teams' => $teams,
            'venues' => $venues,
            'tournaments' => $tournaments,
            'overOptions' => self::OVER_OPTIONS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateMatch($request);

        $overs = $validated['overs_select'] === 'custom' ? $validated['custom_overs'] : (int) $validated['overs_select'];

        $match = CricketMatch::create([
            'tournament_id' => $validated['tournament_id'] ?? null,
            'round_name' => $validated['round_name'] ?? null,
            'team_a_id' => $validated['team_a_id'],
            'team_b_id' => $validated['team_b_id'],
            'match_date' => $validated['match_date'],
            'match_time' => $validated['match_time'],
            'venue_id' => $validated['venue_id'],
            'overs' => $overs,
            'is_custom_overs' => $validated['overs_select'] === 'custom',
            'weather_condition' => $validated['weather_condition'] ?? null,
            'temperature' => $validated['temperature'] ?? null,
            'humidity' => $validated['humidity'] ?? null,
            'wind_speed' => $validated['wind_speed'] ?? null,
            'status' => 'scheduled',
        ]);

        return redirect()->route('matches.show', $match)->with('success', 'Match scheduled successfully.');
    }

    public function show(CricketMatch $match)
    {
        $match->load([
            'teamA', 'teamB', 'venue', 'tournament', 'tossWinner', 'winner',
            'innings.battingTeam', 'innings.bowlingTeam',
            'innings.battingScores.player', 'innings.bowlingScores.player',
        ]);

        return view('matches.show', compact('match'));
    }

    public function edit(CricketMatch $match)
    {
        $teams = Team::orderBy('name')->get();
        $venues = Venue::orderBy('name')->get();
        $tournaments = Tournament::orderBy('name')->get();

        return view('matches.edit', [
            'match' => $match,
            'teams' => $teams,
            'venues' => $venues,
            'tournaments' => $tournaments,
            'overOptions' => self::OVER_OPTIONS,
        ]);
    }

    public function update(Request $request, CricketMatch $match)
    {
        $validated = $this->validateMatch($request, $match->id);
        $overs = $validated['overs_select'] === 'custom' ? $validated['custom_overs'] : (int) $validated['overs_select'];

        $match->update([
            'tournament_id' => $validated['tournament_id'] ?? null,
            'round_name' => $validated['round_name'] ?? null,
            'team_a_id' => $validated['team_a_id'],
            'team_b_id' => $validated['team_b_id'],
            'match_date' => $validated['match_date'],
            'match_time' => $validated['match_time'],
            'venue_id' => $validated['venue_id'],
            'overs' => $overs,
            'is_custom_overs' => $validated['overs_select'] === 'custom',
            'weather_condition' => $validated['weather_condition'] ?? null,
            'temperature' => $validated['temperature'] ?? null,
            'humidity' => $validated['humidity'] ?? null,
            'wind_speed' => $validated['wind_speed'] ?? null,
        ]);

        return redirect()->route('matches.show', $match)->with('success', 'Match updated successfully.');
    }

    public function destroy(CricketMatch $match)
    {
        $match->delete();

        return redirect()->route('matches.index')->with('success', 'Match deleted successfully.');
    }

    /**
     * Record the toss and move match to toss_completed / start first innings.
     */
    public function recordToss(Request $request, CricketMatch $match)
    {
        $validated = $request->validate([
            'toss_winner_team_id' => ['required', Rule::in([$match->team_a_id, $match->team_b_id])],
            'toss_decision' => 'required|in:bat,bowl',
        ]);

        $match->update([
            'toss_winner_team_id' => $validated['toss_winner_team_id'],
            'toss_decision' => $validated['toss_decision'],
            'status' => 'toss_completed',
        ]);

        // Determine batting/bowling team for innings 1
        $battingTeamId = $validated['toss_decision'] === 'bat'
            ? $validated['toss_winner_team_id']
            : ($validated['toss_winner_team_id'] == $match->team_a_id ? $match->team_b_id : $match->team_a_id);

        $bowlingTeamId = $battingTeamId == $match->team_a_id ? $match->team_b_id : $match->team_a_id;

        Inning::firstOrCreate(
            ['match_id' => $match->id, 'innings_number' => 1],
            ['batting_team_id' => $battingTeamId, 'bowling_team_id' => $bowlingTeamId]
        );

        return redirect()->route('matches.show', $match)->with('success', 'Toss recorded. Match ready to start.');
    }

    public function updateStatus(Request $request, CricketMatch $match)
    {
        $validated = $request->validate([
            'status' => 'required|in:scheduled,toss_completed,live,innings_break,completed,abandoned,postponed',
            'result_summary' => 'nullable|string|max:255',
            'winner_team_id' => 'nullable|exists:teams,id',
        ]);

        $match->update($validated);

        return redirect()->route('matches.show', $match)->with('success', 'Match status updated.');
    }

    private function validateMatch(Request $request, $ignoreId = null): array
    {
        return $request->validate([
            'tournament_id' => 'nullable|exists:tournaments,id',
            'round_name' => 'nullable|string|max:255',
            'team_a_id' => 'required|exists:teams,id|different:team_b_id',
            'team_b_id' => 'required|exists:teams,id|different:team_a_id',
            'match_date' => 'required|date',
            'match_time' => 'required',
            'venue_id' => 'required|exists:venues,id',
            'overs_select' => 'required|in:5,6,8,10,12,15,20,25,50,custom',
            'custom_overs' => 'nullable|required_if:overs_select,custom|integer|min:1|max:100',
            'weather_condition' => 'nullable|in:sunny,cloudy,rainy,thunderstorm,windy,foggy,partly_cloudy',
            'temperature' => 'nullable|numeric|min:-30|max:60',
            'humidity' => 'nullable|integer|min:0|max:100',
            'wind_speed' => 'nullable|numeric|min:0|max:200',
        ]);
    }
}
