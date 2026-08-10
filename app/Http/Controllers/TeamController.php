<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Venue;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $teams = Team::withCount('players')
            ->with('homeGround')
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('captain', 'like', "%{$request->search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        $venues = Venue::orderBy('name')->get();

        return view('teams.create', compact('venues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:teams,name',
            'short_name' => 'nullable|string|max:10',
            'logo' => 'nullable|image|max:2048',
            'captain' => 'nullable|string|max:255',
            'coach' => 'nullable|string|max:255',
            'home_ground_id' => 'nullable|exists:venues,id',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('teams/logos', 'public');
        }

        Team::create($validated);

        return redirect()->route('teams.index')->with('success', 'Team created successfully.');
    }

    public function show(Team $team)
    {
        $team->load(['players', 'homeGround']);

        return view('teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        $venues = Venue::orderBy('name')->get();

        return view('teams.edit', compact('team', 'venues'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:teams,name,'.$team->id,
            'short_name' => 'nullable|string|max:10',
            'logo' => 'nullable|image|max:2048',
            'captain' => 'nullable|string|max:255',
            'coach' => 'nullable|string|max:255',
            'home_ground_id' => 'nullable|exists:venues,id',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('teams/logos', 'public');
        }

        $team->update($validated);

        return redirect()->route('teams.index')->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team)
    {
        $team->delete();

        return redirect()->route('teams.index')->with('success', 'Team deleted successfully.');
    }
}
