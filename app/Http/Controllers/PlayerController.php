<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $players = Player::with('team')
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->team_id, fn ($q) => $q->where('team_id', $request->team_id))
            ->when($request->role, fn ($q) => $q->where('role', $request->role))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $teams = Team::orderBy('name')->get();

        return view('players.index', compact('players', 'teams'));
    }

    public function create()
    {
        $teams = Team::orderBy('name')->get();

        return view('players.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_id' => 'nullable|exists:teams,id',
            'photo' => 'nullable|image|max:2048',
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:10|max:60',
            'jersey_number' => 'nullable|integer|min:0|max:999',
            'role' => 'required|in:batsman,bowler,all_rounder,wicket_keeper',
            'batting_style' => 'nullable|in:right_handed,left_handed',
            'bowling_style' => 'nullable|in:right_arm_fast,right_arm_medium,right_arm_off_spin,right_arm_leg_spin,left_arm_fast,left_arm_medium,left_arm_orthodox,left_arm_chinaman,none',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('players/photos', 'public');
        }

        Player::create($validated);

        return redirect()->route('players.index')->with('success', 'Player added successfully.');
    }

    public function show(Player $player)
    {
        $player->load(['team', 'battingScores.inning.match', 'bowlingScores.inning.match']);

        return view('players.show', compact('player'));
    }

    public function edit(Player $player)
    {
        $teams = Team::orderBy('name')->get();

        return view('players.edit', compact('player', 'teams'));
    }

    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'team_id' => 'nullable|exists:teams,id',
            'photo' => 'nullable|image|max:2048',
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:10|max:60',
            'jersey_number' => 'nullable|integer|min:0|max:999',
            'role' => 'required|in:batsman,bowler,all_rounder,wicket_keeper',
            'batting_style' => 'nullable|in:right_handed,left_handed',
            'bowling_style' => 'nullable|in:right_arm_fast,right_arm_medium,right_arm_off_spin,right_arm_leg_spin,left_arm_fast,left_arm_medium,left_arm_orthodox,left_arm_chinaman,none',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('players/photos', 'public');
        }

        $player->update($validated);

        return redirect()->route('players.index')->with('success', 'Player updated successfully.');
    }

    public function destroy(Player $player)
    {
        $player->delete();

        return redirect()->route('players.index')->with('success', 'Player deleted successfully.');
    }
}
