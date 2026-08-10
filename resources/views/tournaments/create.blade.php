@extends('layouts.app')
@section('title', 'Create Tournament')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-plus-circle"></i> Create Tournament</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('tournaments.store') }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Tournament Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Format *</label>
                <select name="format" class="form-select" required>
                    <option value="league">League</option>
                    <option value="round_robin">Round Robin</option>
                    <option value="knockout">Knockout</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Overs per Match *</label>
                <input type="number" name="overs_per_match" class="form-control" min="1" max="100" value="{{ old('overs_per_match', 20) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Venue Description</label>
                <input type="text" name="venue" class="form-control" value="{{ old('venue') }}">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Participating Teams * (select at least 2)</label>
                <div class="row">
                @foreach($teams as $team)
                    <div class="col-md-3 col-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="team_ids[]" value="{{ $team->id }}" id="team{{ $team->id }}">
                            <label class="form-check-label" for="team{{ $team->id }}">{{ $team->name }}</label>
                        </div>
                    </div>
                @endforeach
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Create Tournament</button>
        <a href="{{ route('tournaments.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
