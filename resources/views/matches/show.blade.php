@extends('layouts.app')
@section('title', $match->teamA->name.' vs '.$match->teamB->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-controller"></i> {{ $match->teamA->name }} vs {{ $match->teamB->name }}</h3>
    <div>
        <span class="badge badge-status-{{ $match->status }} fs-6">{{ ucfirst(str_replace('_',' ',$match->status)) }}</span>
        @if(in_array($match->status, ['live','innings_break']) && in_array(auth()->user()->role, ['admin','team_manager']))
            <a href="{{ route('matches.live', $match) }}" class="btn btn-danger"><i class="bi bi-broadcast"></i> Live Scoring</a>
        @endif
        <a href="{{ route('matches.scorecard.pdf', $match) }}" class="btn btn-outline-secondary"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="{{ route('matches.report', $match) }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Print Report</a>
        <a href="{{ route('matches.edit', $match) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
</div>

@if($match->isSevereWeather())
    <div class="weather-warning mb-4">
        <i class="bi bi-exclamation-triangle-fill"></i>
        Weather Warning: Conditions are currently <strong>{{ ucfirst(str_replace('_',' ',$match->weather_condition)) }}</strong>. Match may be delayed or abandoned.
    </div>
@endif

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-header cz-card-header">Match Info</div><div class="card-body small">
            <p><i class="bi bi-calendar-event"></i> {{ $match->match_date->format('d M Y') }} at {{ \Carbon\Carbon::parse($match->match_time)->format('h:i A') }}</p>
            <p><i class="bi bi-geo-alt"></i> {{ $match->venue->name }} ({{ $match->venue->isBoxCricket() ? 'Box Cricket' : 'Cricket Ground' }})</p>
            <p><i class="bi bi-stopwatch"></i> {{ $match->overs }} overs @if($match->is_custom_overs)<span class="badge bg-info">Custom</span>@endif</p>
            @if($match->tournament)<p><i class="bi bi-trophy"></i> {{ $match->tournament->name }} @if($match->round_name) · {{ $match->round_name }} @endif</p>@endif
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-header cz-card-header">Weather</div><div class="card-body small">
            @if($match->weather_condition)
                <p><i class="bi bi-cloud"></i> {{ ucfirst(str_replace('_',' ',$match->weather_condition)) }}</p>
                <p><i class="bi bi-thermometer-half"></i> {{ $match->temperature ?? '-' }}°C</p>
                <p><i class="bi bi-droplet"></i> Humidity: {{ $match->humidity ?? '-' }}%</p>
                <p><i class="bi bi-wind"></i> Wind: {{ $match->wind_speed ?? '-' }} km/h</p>
            @else
                <p class="text-muted">No weather data recorded.</p>
            @endif
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-header cz-card-header">Toss</div><div class="card-body small">
            @if($match->toss_winner_team_id)
                <p><i class="bi bi-coin"></i> {{ $match->tossWinner->name }} won the toss and chose to {{ $match->toss_decision }}.</p>
            @elseif($match->status === 'scheduled' && in_array(auth()->user()->role, ['admin','team_manager']))
                <form method="POST" action="{{ route('matches.toss', $match) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Toss Winner</label>
                        <select name="toss_winner_team_id" class="form-select form-select-sm" required>
                            <option value="{{ $match->team_a_id }}">{{ $match->teamA->name }}</option>
                            <option value="{{ $match->team_b_id }}">{{ $match->teamB->name }}</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Decision</label>
                        <select name="toss_decision" class="form-select form-select-sm" required>
                            <option value="bat">Bat</option>
                            <option value="bowl">Bowl</option>
                        </select>
                    </div>
                    <button class="btn btn-sm btn-cz-primary w-100">Record Toss</button>
                </form>
            @else
                <p class="text-muted">Toss not recorded.</p>
            @endif
        </div></div>
    </div>
</div>

@if($match->status !== 'completed' && $match->status !== 'scheduled' && in_array(auth()->user()->role, ['admin','team_manager']))
<div class="card mb-4"><div class="card-body">
    <form method="POST" action="{{ route('matches.status', $match) }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-4">
            <label class="form-label small">Update Match Status</label>
            <select name="status" class="form-select form-select-sm">
                @foreach(['scheduled','toss_completed','live','innings_break','completed','abandoned','postponed'] as $st)
                    <option value="{{ $st }}" @selected($match->status==$st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Result Summary</label>
            <input type="text" name="result_summary" class="form-control form-control-sm" value="{{ $match->result_summary }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-sm btn-cz-primary w-100">Update</button>
        </div>
    </form>
</div></div>
@endif

@if($match->status === 'completed')
<div class="alert alert-success"><i class="bi bi-trophy-fill"></i> <strong>{{ $match->result_summary }}</strong></div>
@endif

@foreach($match->innings as $inning)
<div class="card mb-4">
    <div class="card-header cz-card-header d-flex justify-content-between">
        <span>Innings {{ $inning->innings_number }}: {{ $inning->battingTeam->name }}</span>
        <span class="fw-bold">{{ $inning->total_runs }}/{{ $inning->total_wickets }} ({{ $inning->overs_completed }} ov)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Batsman</th><th>How Out</th><th>R</th><th>B</th><th>4s</th><th>6s</th><th>SR</th></tr></thead>
            <tbody>
            @foreach($inning->battingScores as $bs)
                <tr>
                    <td>{{ $bs->player->name }}</td>
                    <td class="small text-muted">{{ str_replace('_',' ',$bs->how_out) }}</td>
                    <td>{{ $bs->runs }}</td><td>{{ $bs->balls_faced }}</td>
                    <td>{{ $bs->fours }}</td><td>{{ $bs->sixes }}</td>
                    <td>{{ $bs->strikeRate() }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="table-responsive border-top">
        <table class="table table-sm mb-0">
            <thead><tr><th>Bowler</th><th>O</th><th>M</th><th>R</th><th>W</th><th>Econ</th></tr></thead>
            <tbody>
            @foreach($inning->bowlingScores as $bw)
                <tr>
                    <td>{{ $bw->player->name }}</td>
                    <td>{{ $bw->overs_bowled }}</td><td>{{ $bw->maidens }}</td>
                    <td>{{ $bw->runs_conceded }}</td><td>{{ $bw->wickets }}</td>
                    <td>{{ $bw->economy() }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endforeach
@endsection
