<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Match Report - {{ $match->teamA->name }} vs {{ $match->teamB->name }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    @media print { .no-print { display: none; } }
    body { padding: 30px; }
</style>
</head>
<body>
<div class="no-print mb-3">
    <button class="btn btn-cz-primary" onclick="window.print()">🖨️ Print This Report</button>
</div>
<h2 class="fw-bold" style="color:#0b3d91;">{{ $match->teamA->name }} vs {{ $match->teamB->name }}</h2>
<p class="text-muted">
    {{ $match->venue->name }} &middot; {{ $match->match_date->format('d M Y') }} &middot; {{ $match->overs }} overs
    @if($match->tournament) &middot; {{ $match->tournament->name }} @if($match->round_name) ({{ $match->round_name }}) @endif @endif
</p>
<p><strong>Toss:</strong> {{ $match->tossWinner->name ?? '-' }} won and chose to {{ $match->toss_decision ?? '-' }}</p>
<p><strong>Result:</strong> {{ $match->result_summary ?? 'In progress' }}</p>

@foreach($match->innings as $inning)
    <h5 class="mt-4">Innings {{ $inning->innings_number }}: {{ $inning->battingTeam->name }} — {{ $inning->total_runs }}/{{ $inning->total_wickets }} ({{ $inning->overs_completed }} ov)</h5>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Batsman</th><th>How Out</th><th>R</th><th>B</th><th>4s</th><th>6s</th><th>SR</th></tr></thead>
        <tbody>
        @foreach($inning->battingScores as $bs)
            <tr><td>{{ $bs->player->name }}</td><td>{{ str_replace('_',' ',$bs->how_out) }}</td><td>{{ $bs->runs }}</td><td>{{ $bs->balls_faced }}</td><td>{{ $bs->fours }}</td><td>{{ $bs->sixes }}</td><td>{{ $bs->strikeRate() }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Bowler</th><th>O</th><th>M</th><th>R</th><th>W</th><th>Econ</th></tr></thead>
        <tbody>
        @foreach($inning->bowlingScores as $bw)
            <tr><td>{{ $bw->player->name }}</td><td>{{ $bw->overs_bowled }}</td><td>{{ $bw->maidens }}</td><td>{{ $bw->runs_conceded }}</td><td>{{ $bw->wickets }}</td><td>{{ $bw->economy() }}</td></tr>
        @endforeach
        </tbody>
    </table>
@endforeach
</body>
</html>
