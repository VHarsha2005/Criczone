@extends('layouts.app')
@section('title', $tournament->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-trophy-fill"></i> {{ $tournament->name }}</h3>
    <div>
        <span class="badge bg-secondary">{{ ucwords(str_replace('_',' ',$tournament->format)) }}</span>
        <a href="{{ route('points.show', $tournament) }}" class="btn btn-outline-primary"><i class="bi bi-table"></i> Points Table</a>
        <a href="{{ route('tournaments.edit', $tournament) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
</div>

@if($tournament->winner)
    <div class="alert alert-success"><i class="bi bi-trophy-fill"></i> Champion: <strong>{{ $tournament->winner->name }}</strong></div>
@endif

<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header cz-card-header d-flex justify-content-between">
                <span>Fixtures</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Round</th><th>Match</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($tournament->matches as $m)
                        <tr>
                            <td>{{ $m->round_name ?? 'League' }}</td>
                            <td><a href="{{ route('matches.show', $m) }}">{{ $m->teamA->name }} vs {{ $m->teamB->name }}</a></td>
                            <td>{{ $m->match_date->format('d M Y') }}</td>
                            <td><span class="badge badge-status-{{ $m->status }}">{{ ucfirst(str_replace('_',' ',$m->status)) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No fixtures yet. Generate them below.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header cz-card-header">Generate Fixtures</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tournaments.generate-fixtures', $tournament) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Venue</label>
                        <select name="venue_id" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Venue::orderBy('name')->get() as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Start Date</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" required>
                    </div>
                    <button class="btn btn-sm btn-cz-success w-100"><i class="bi bi-shuffle"></i> Generate Fixtures</button>
                </form>
                <p class="small text-muted mt-2 mb-0">
                    League/Round Robin: round-robin schedule. Knockout: single-elimination bracket.
                </p>
            </div>
        </div>
        <div class="card">
            <div class="card-header cz-card-header">Teams ({{ $tournament->teams->count() }})</div>
            <div class="card-body">
                @foreach($tournament->teams as $team)
                    <span class="badge bg-light text-dark border mb-1">{{ $team->name }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
