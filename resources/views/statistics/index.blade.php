@extends('layouts.app')
@section('title', 'Statistics')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-bar-chart-line-fill"></i> Statistics</h3>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header bg-cz-orange text-white" style="background:#e07b16;"><i class="bi bi-award-fill"></i> Orange Cap — Most Runs</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Player</th><th>Team</th><th>Runs</th></tr></thead>
                <tbody>
                @foreach($orangeCap as $i => $p)
                    <tr><td>{{ $i+1 }}</td><td>{{ $p->name }}</td><td>{{ $p->team->name ?? '-' }}</td><td class="fw-bold">{{ $p->total_runs }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header" style="background:#6a2fb0; color:#fff;"><i class="bi bi-award-fill"></i> Purple Cap — Most Wickets</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Player</th><th>Team</th><th>Wickets</th></tr></thead>
                <tbody>
                @foreach($purpleCap as $i => $p)
                    <tr><td>{{ $i+1 }}</td><td>{{ $p->name }}</td><td>{{ $p->team->name ?? '-' }}</td><td class="fw-bold">{{ $p->total_wickets }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header">Highest Strike Rate</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Player</th><th>SR</th></tr></thead>
                <tbody>
                @foreach($highestStrikeRate as $i => $p)
                    <tr><td>{{ $i+1 }}</td><td>{{ $p->name }}</td><td class="fw-bold">{{ $p->battingStrikeRate() }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header">Best Bowling Economy</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Player</th><th>Economy</th></tr></thead>
                <tbody>
                @foreach($bestEconomy as $i => $p)
                    <tr><td>{{ $i+1 }}</td><td>{{ $p->name }}</td><td class="fw-bold">{{ $p->bowlingEconomy() }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header">Highest Team Score</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Team</th><th>Score</th></tr></thead>
                <tbody>
                @foreach($highestTeamScore as $i => $inn)
                    <tr><td>{{ $i+1 }}</td><td>{{ $inn->battingTeam->name }}</td><td class="fw-bold">{{ $inn->total_runs }}/{{ $inn->total_wickets }} ({{ $inn->overs_completed }} ov)</td></tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header">Highest Successful Chase</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Team</th><th>Score</th></tr></thead>
                <tbody>
                @forelse($highestChase as $i => $inn)
                    <tr><td>{{ $i+1 }}</td><td>{{ $inn->battingTeam->name }}</td><td class="fw-bold">{{ $inn->total_runs }}/{{ $inn->total_wickets }} ({{ $inn->overs_completed }} ov)</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">No successful chases recorded yet.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
