@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-blue d-flex justify-content-between align-items-center">
            <div><div class="stat-value">{{ $stats['total_teams'] }}</div><div class="stat-label">Teams</div></div>
            <i class="bi bi-people-fill stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-green d-flex justify-content-between align-items-center">
            <div><div class="stat-value">{{ $stats['total_players'] }}</div><div class="stat-label">Players</div></div>
            <i class="bi bi-person-vcard stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-teal d-flex justify-content-between align-items-center">
            <div><div class="stat-value">{{ $stats['total_tournaments'] }}</div><div class="stat-label">Tournaments</div></div>
            <i class="bi bi-trophy stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-purple d-flex justify-content-between align-items-center">
            <div><div class="stat-value">{{ $stats['upcoming_matches'] }}</div><div class="stat-label">Upcoming</div></div>
            <i class="bi bi-calendar-event stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-red d-flex justify-content-between align-items-center">
            <div><div class="stat-value">{{ $stats['live_matches'] }}</div><div class="stat-label">Live Now</div></div>
            <i class="bi bi-broadcast stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-orange d-flex justify-content-between align-items-center">
            <div><div class="stat-value">{{ $stats['completed_matches'] }}</div><div class="stat-label">Completed</div></div>
            <i class="bi bi-check-circle stat-icon"></i>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header cz-card-header">Top Run Scorers</div>
            <div class="card-body"><canvas id="runsChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header cz-card-header">Top Wicket Takers</div>
            <div class="card-body"><canvas id="wicketsChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header cz-card-header">Tournament Statistics</div>
            <div class="card-body"><canvas id="tournamentChart" height="220"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header cz-card-header d-flex justify-content-between">
                <span><i class="bi bi-broadcast text-danger"></i> Live Matches</span>
                <a href="{{ route('matches.index', ['status' => 'live']) }}" class="small">View all</a>
            </div>
            <div class="card-body">
                @forelse($liveMatches as $m)
                    <a href="{{ in_array(auth()->user()->role, ['admin','team_manager']) ? route('matches.live', $m) : route('matches.show', $m) }}" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none text-dark">
                        <span>{{ $m->teamA->name }} vs {{ $m->teamB->name }}</span>
                        <span class="badge badge-status-{{ $m->status }}">{{ ucfirst(str_replace('_',' ',$m->status)) }}</span>
                    </a>
                @empty
                    <p class="text-muted mb-0">No live matches right now.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header cz-card-header d-flex justify-content-between">
                <span><i class="bi bi-calendar-event"></i> Upcoming Matches</span>
                <a href="{{ route('matches.index') }}" class="small">View all</a>
            </div>
            <div class="card-body">
                @forelse($upcomingMatches as $m)
                    <a href="{{ route('matches.show', $m) }}" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none text-dark">
                        <span>{{ $m->teamA->name }} vs {{ $m->teamB->name }}</span>
                        <span class="text-muted small">{{ $m->match_date->format('d M Y') }}</span>
                    </a>
                @empty
                    <p class="text-muted mb-0">No upcoming matches scheduled.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('runsChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($topRunScorers->pluck('name')) !!},
        datasets: [{ label: 'Runs', data: {!! json_encode($topRunScorers->pluck('total_runs')) !!}, backgroundColor: '#0b3d91' }]
    },
    options: { plugins: { legend: { display: false } } }
});
new Chart(document.getElementById('wicketsChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($topWicketTakers->pluck('name')) !!},
        datasets: [{ label: 'Wickets', data: {!! json_encode($topWicketTakers->pluck('total_wickets')) !!}, backgroundColor: '#1fa855' }]
    },
    options: { plugins: { legend: { display: false } } }
});
new Chart(document.getElementById('tournamentChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($tournamentStats->keys()) !!},
        datasets: [{ data: {!! json_encode($tournamentStats->values()) !!}, backgroundColor: ['#0b3d91', '#1fa855', '#e07b16'] }]
    }
});
</script>
@endpush
