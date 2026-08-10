@extends('layouts.app')
@section('title', 'Live Scoring')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-broadcast text-danger"></i> Live Scoring</h3>
    <a href="{{ route('matches.show', $match) }}" class="btn btn-outline-primary">Back to Match</a>
</div>

@if($match->isSevereWeather())
<div class="weather-warning mb-3"><i class="bi bi-exclamation-triangle-fill"></i> Severe weather ({{ ucfirst($match->weather_condition) }}) — consider pausing play.</div>
@endif

<div class="cz-scoreboard mb-4">
    <div class="row align-items-center">
        <div class="col-md-5">
            <div class="small opacity-75">{{ $inning->battingTeam->name }} batting</div>
            <div class="big-score">{{ $inning->total_runs }}/{{ $inning->total_wickets }}</div>
            <div class="small">Overs: {{ $inning->overs_completed }} / {{ $match->overs }}</div>
        </div>
        <div class="col-md-4 small">
            <div>CRR: <strong>{{ $inning->currentRunRate() }}</strong></div>
            @if($target)
                <div>Target: <strong>{{ $target }}</strong></div>
                <div>RRR: <strong>{{ $inning->requiredRunRate($target) ?? '-' }}</strong></div>
            @endif
            <div>Partnership: <strong>{{ $inning->current_partnership_runs }} ({{ $inning->current_partnership_balls }})</strong></div>
        </div>
        <div class="col-md-3">
            <div class="small opacity-75 mb-1">Last 6 balls</div>
            <div class="d-flex gap-1 flex-wrap">
                @forelse($lastSixBalls as $ball)
                    <span class="ball-chip {{ $ball->is_wicket ? 'wicket' : '' }} {{ $ball->runs==4 ? 'boundary4' : '' }} {{ $ball->runs==6 ? 'boundary6' : '' }} {{ $ball->extra_type!=='none' ? 'extra' : '' }}">{{ $ball->displayLabel() }}</span>
                @empty
                    <span class="small opacity-75">No balls yet</span>
                @endforelse
            </div>
        </div>
    </div>
</div>

@if(!$inning->striker_id || !$inning->non_striker_id || !$inning->current_bowler_id)
<div class="card mb-4">
    <div class="card-header cz-card-header">Set Opening Players</div>
    <div class="card-body">
        <form method="POST" action="{{ route('innings.set-players', $inning) }}" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Striker</label>
                <select name="striker_id" class="form-select" required>
                    @foreach($battingSquad as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Non-Striker</label>
                <select name="non_striker_id" class="form-select" required>
                    @foreach($battingSquad as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Opening Bowler</label>
                <select name="current_bowler_id" class="form-select" required>
                    @foreach($bowlingSquad as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-12"><button class="btn btn-cz-success">Start Innings</button></div>
        </form>
    </div>
</div>
@else
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card"><div class="card-header cz-card-header">Current Batsmen</div><div class="card-body">
            <p><i class="bi bi-star-fill text-warning"></i> <strong>{{ $inning->striker->name }}</strong> * (on strike)</p>
            <p>{{ $inning->nonStriker->name }}</p>
            <form method="POST" action="{{ route('innings.swap-batsman', $inning) }}">
                @csrf
                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left-right"></i> Swap Strike</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-header cz-card-header">Current Bowler</div><div class="card-body">
            <p><strong>{{ $inning->currentBowler->name }}</strong></p>
            <form method="POST" action="{{ route('innings.change-bowler', $inning) }}" class="d-flex gap-2">
                @csrf
                <select name="current_bowler_id" class="form-select form-select-sm">
                    @foreach($bowlingSquad as $p)<option value="{{ $p->id }}" @selected($p->id==$inning->current_bowler_id)>{{ $p->name }}</option>@endforeach
                </select>
                <button class="btn btn-sm btn-cz-primary">Change</button>
            </form>
        </div></div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header cz-card-header">Record Ball</div>
    <div class="card-body">
        <form method="POST" action="{{ route('innings.ball', $inning) }}" id="ballForm">
            @csrf
            <div class="mb-3">
                <label class="form-label">Runs off bat</label>
                <div class="btn-group flex-wrap" role="group">
                    @foreach([0,1,2,3,4,5,6] as $r)
                        <input type="radio" class="btn-check" name="runs" id="runs{{ $r }}" value="{{ $r }}" {{ $r==0?'checked':'' }}>
                        <label class="btn btn-outline-primary" for="runs{{ $r }}">{{ $r }}</label>
                    @endforeach
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Extra Type</label>
                    <select name="extra_type" class="form-select">
                        <option value="none">None (legal ball)</option>
                        <option value="wide">Wide</option>
                        <option value="no_ball">No Ball</option>
                        <option value="bye">Bye</option>
                        <option value="leg_bye">Leg Bye</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Wicket?</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_wicket" value="1" id="isWicket" onchange="document.getElementById('wicketFields').style.display=this.checked?'block':'none'">
                        <label class="form-check-label" for="isWicket">Wicket fell on this ball</label>
                    </div>
                </div>
            </div>
            <div id="wicketFields" style="display:none" class="row g-3 mb-3 border rounded p-3 bg-light">
                <div class="col-md-6">
                    <label class="form-label">Wicket Type</label>
                    <select name="wicket_type" class="form-select">
                        <option value="bowled">Bowled</option>
                        <option value="caught">Caught</option>
                        <option value="lbw">LBW</option>
                        <option value="run_out">Run Out</option>
                        <option value="stumped">Stumped</option>
                        <option value="hit_wicket">Hit Wicket</option>
                        <option value="retired">Retired</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Batsman</label>
                    <select name="new_batsman_id" class="form-select">
                        <option value="">-- Select --</option>
                        @foreach($battingSquad as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Record Ball</button>
        </form>
    </div>
</div>
@endif

<div class="text-end mb-4">
    <form method="POST" action="{{ route('matches.end-innings', $match) }}" onsubmit="return confirm('End this innings?')">
        @csrf
        <button class="btn btn-outline-danger"><i class="bi bi-flag-fill"></i> End Innings</button>
    </form>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card"><div class="card-header cz-card-header">Batting</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Batsman</th><th>R</th><th>B</th><th>4s</th><th>6s</th><th>SR</th></tr></thead>
                <tbody>
                @foreach($battingScores as $bs)
                    <tr><td>{{ $bs->player->name }}</td><td>{{ $bs->runs }}</td><td>{{ $bs->balls_faced }}</td><td>{{ $bs->fours }}</td><td>{{ $bs->sixes }}</td><td>{{ $bs->strikeRate() }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-header cz-card-header">Bowling</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Bowler</th><th>O</th><th>M</th><th>R</th><th>W</th><th>Econ</th></tr></thead>
                <tbody>
                @foreach($bowlingScores as $bw)
                    <tr><td>{{ $bw->player->name }}</td><td>{{ $bw->overs_bowled }}</td><td>{{ $bw->maidens }}</td><td>{{ $bw->runs_conceded }}</td><td>{{ $bw->wickets }}</td><td>{{ $bw->economy() }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
