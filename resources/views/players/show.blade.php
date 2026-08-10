@extends('layouts.app')
@section('title', $player->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-person-badge"></i> {{ $player->name }}</h3>
    <div>
        <a href="{{ route('players.edit', $player) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
        <a href="{{ route('players.index') }}" class="btn btn-outline-primary">Back</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                @if($player->photo)
                    <img src="{{ asset('storage/'.$player->photo) }}" class="rounded-circle mb-3" width="120" height="120" style="object-fit:cover">
                @else
                    <i class="bi bi-person-circle display-1 text-primary"></i>
                @endif
                <h5>{{ $player->name }}</h5>
                <p class="text-muted mb-1">{{ $player->team->name ?? 'Free Agent' }}</p>
                <span class="badge bg-secondary mb-2">{{ ucwords(str_replace('_',' ',$player->role)) }}</span>
                <p class="small text-muted mb-1">Batting: {{ ucwords(str_replace('_',' ',$player->batting_style ?? '-')) }}</p>
                <p class="small text-muted mb-0">Bowling: {{ ucwords(str_replace('_',' ',$player->bowling_style ?? 'None')) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3"><div class="card text-center p-2"><div class="fw-bold fs-4">{{ $player->total_matches }}</div><div class="small text-muted">Matches</div></div></div>
            <div class="col-6 col-md-3"><div class="card text-center p-2"><div class="fw-bold fs-4">{{ $player->total_runs }}</div><div class="small text-muted">Runs</div></div></div>
            <div class="col-6 col-md-3"><div class="card text-center p-2"><div class="fw-bold fs-4">{{ $player->total_wickets }}</div><div class="small text-muted">Wickets</div></div></div>
            <div class="col-6 col-md-3"><div class="card text-center p-2"><div class="fw-bold fs-4">{{ $player->battingStrikeRate() }}</div><div class="small text-muted">Strike Rate</div></div></div>
        </div>
        <div class="card">
            <div class="card-header cz-card-header">Recent Batting Performances</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Match</th><th>Runs</th><th>Balls</th><th>4s</th><th>6s</th><th>SR</th></tr></thead>
                    <tbody>
                    @forelse($player->battingScores as $bs)
                        <tr>
                            <td>{{ optional($bs->inning->match)->id ? '#'.$bs->inning->match->id : '-' }}</td>
                            <td>{{ $bs->runs }}</td><td>{{ $bs->balls_faced }}</td>
                            <td>{{ $bs->fours }}</td><td>{{ $bs->sixes }}</td>
                            <td>{{ $bs->strikeRate() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No batting record yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
