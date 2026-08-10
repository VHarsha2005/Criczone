@extends('layouts.app')
@section('title', 'Edit Tournament')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Edit Tournament</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('tournaments.update', $tournament) }}">
        @csrf @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Tournament Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $tournament->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Format *</label>
                <select name="format" class="form-select" required>
                    <option value="league" @selected($tournament->format=='league')>League</option>
                    <option value="round_robin" @selected($tournament->format=='round_robin')>Round Robin</option>
                    <option value="knockout" @selected($tournament->format=='knockout')>Knockout</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($tournament->start_date)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional($tournament->end_date)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Overs per Match *</label>
                <input type="number" name="overs_per_match" class="form-control" min="1" max="100" value="{{ old('overs_per_match', $tournament->overs_per_match) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="upcoming" @selected($tournament->status=='upcoming')>Upcoming</option>
                    <option value="ongoing" @selected($tournament->status=='ongoing')>Ongoing</option>
                    <option value="completed" @selected($tournament->status=='completed')>Completed</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Winner</label>
                <select name="winner_team_id" class="form-select">
                    <option value="">-- TBD --</option>
                    @foreach($tournament->teams as $team)
                        <option value="{{ $team->id }}" @selected($tournament->winner_team_id==$team->id)>{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Venue Description</label>
                <input type="text" name="venue" class="form-control" value="{{ old('venue', $tournament->venue) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $tournament->description) }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Update Tournament</button>
        <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
