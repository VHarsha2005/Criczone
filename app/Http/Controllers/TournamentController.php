<?php

namespace App\Http\Controllers;

use App\Models\CricketMatch;
use App\Models\PointsTable;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\Venue;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index(Request $request)
    {
        $tournaments = Tournament::withCount('teams', 'matches')
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->format, fn ($q) => $q->where('format', $request->format))
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('tournaments.index', compact('tournaments'));
    }

    public function create()
    {
        $teams = Team::orderBy('name')->get();

        return view('tournaments.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'format' => 'required|in:league,knockout,round_robin',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'overs_per_match' => 'required|integer|min:1|max:100',
            'venue' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'team_ids' => 'required|array|min:2',
            'team_ids.*' => 'exists:teams,id',
        ]);

        $tournament = Tournament::create([
            'name' => $validated['name'],
            'format' => $validated['format'],
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'overs_per_match' => $validated['overs_per_match'],
            'venue' => $validated['venue'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => 'upcoming',
        ]);

        $tournament->teams()->sync($validated['team_ids']);

        foreach ($validated['team_ids'] as $teamId) {
            PointsTable::firstOrCreate(['tournament_id' => $tournament->id, 'team_id' => $teamId]);
        }

        return redirect()->route('tournaments.show', $tournament)->with('success', 'Tournament created. Now generate fixtures.');
    }

    public function show(Tournament $tournament)
    {
        $tournament->load(['teams', 'matches.teamA', 'matches.teamB', 'matches.venue', 'pointsTable.team', 'winner']);

        return view('tournaments.show', compact('tournament'));
    }

    public function edit(Tournament $tournament)
    {
        $teams = Team::orderBy('name')->get();
        $tournament->load('teams');

        return view('tournaments.edit', compact('tournament', 'teams'));
    }

    public function update(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'format' => 'required|in:league,knockout,round_robin',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'overs_per_match' => 'required|integer|min:1|max:100',
            'venue' => 'nullable|string|max:255',
            'status' => 'required|in:upcoming,ongoing,completed',
            'winner_team_id' => 'nullable|exists:teams,id',
            'description' => 'nullable|string',
        ]);

        $tournament->update($validated);

        return redirect()->route('tournaments.show', $tournament)->with('success', 'Tournament updated successfully.');
    }

    public function destroy(Tournament $tournament)
    {
        $tournament->delete();

        return redirect()->route('tournaments.index')->with('success', 'Tournament deleted successfully.');
    }

    /**
     * Auto-generate fixtures for the tournament based on its format.
     * - round_robin / league: every team plays every other team once
     * - knockout: single-elimination bracket seeded from team order
     */
    public function generateFixtures(Request $request, Tournament $tournament)
    {
        $request->validate([
            'venue_id' => 'required|exists:venues,id',
            'start_date' => 'required|date',
        ]);

        $venue = Venue::findOrFail($request->venue_id);
        $teams = $tournament->teams()->get();

        if ($teams->count() < 2) {
            return back()->with('error', 'Add at least 2 teams before generating fixtures.');
        }

        $date = \Carbon\Carbon::parse($request->start_date);
        $time = '14:00:00';

        if (in_array($tournament->format, ['league', 'round_robin'])) {
            $teamList = $teams->values();
            for ($i = 0; $i < $teamList->count(); $i++) {
                for ($j = $i + 1; $j < $teamList->count(); $j++) {
                    CricketMatch::create([
                        'tournament_id' => $tournament->id,
                        'round_name' => 'League',
                        'team_a_id' => $teamList[$i]->id,
                        'team_b_id' => $teamList[$j]->id,
                        'match_date' => $date->toDateString(),
                        'match_time' => $time,
                        'venue_id' => $venue->id,
                        'overs' => $tournament->overs_per_match,
                        'status' => 'scheduled',
                    ]);
                    $date->addDay();
                }
            }
        } else { // knockout
            $shuffled = $teams->shuffle()->values();
            $roundName = $shuffled->count() > 4 ? 'Quarter Final' : ($shuffled->count() > 2 ? 'Semi Final' : 'Final');

            for ($i = 0; $i < $shuffled->count() - 1; $i += 2) {
                CricketMatch::create([
                    'tournament_id' => $tournament->id,
                    'round_name' => $roundName,
                    'team_a_id' => $shuffled[$i]->id,
                    'team_b_id' => $shuffled[$i + 1]->id,
                    'match_date' => $date->toDateString(),
                    'match_time' => $time,
                    'venue_id' => $venue->id,
                    'overs' => $tournament->overs_per_match,
                    'status' => 'scheduled',
                ]);
                $date->addDay();
            }
        }

        $tournament->update(['status' => 'ongoing']);

        return redirect()->route('tournaments.show', $tournament)->with('success', 'Fixtures generated successfully.');
    }
}
