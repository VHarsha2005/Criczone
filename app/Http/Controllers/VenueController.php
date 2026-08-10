<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function index(Request $request)
    {
        $venues = Venue::when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->ground_type, fn ($q) => $q->where('ground_type', $request->ground_type))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('venues.index', compact('venues'));
    }

    public function create()
    {
        return view('venues.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);
        Venue::create($validated);

        return redirect()->route('venues.index')->with('success', 'Venue created successfully.');
    }

    public function show(Venue $venue)
    {
        $venue->load('matches.teamA', 'matches.teamB');

        return view('venues.show', compact('venue'));
    }

    public function edit(Venue $venue)
    {
        return view('venues.edit', compact('venue'));
    }

    public function update(Request $request, Venue $venue)
    {
        $validated = $this->validatedData($request);
        $venue->update($validated);

        return redirect()->route('venues.index')->with('success', 'Venue updated successfully.');
    }

    public function destroy(Venue $venue)
    {
        $venue->delete();

        return redirect()->route('venues.index')->with('success', 'Venue deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'ground_type' => 'required|in:cricket_ground,box_cricket',
            'arena_name' => 'nullable|required_if:ground_type,box_cricket|string|max:255',
            'indoor_outdoor' => 'nullable|required_if:ground_type,box_cricket|in:indoor,outdoor',
            'turf_type' => 'nullable|string|max:255',
            'max_players' => 'nullable|required_if:ground_type,box_cricket|integer|min:2|max:30',
            'capacity' => 'nullable|integer|min:0',
        ]);
    }
}
