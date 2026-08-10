@extends('layouts.app')
@section('title', $team->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-shield-fill"></i> {{ $team->name }}</h3>
    <div>
        <a href="{{ route('teams.edit', $team) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
        <a href="{{ route('teams.index') }}" class="btn btn-outline-primary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                @if($team->logo)
                    <img src="{{ asset('storage/'.$team->logo) }}" class="rounded mb-3" width="120" height="120" style="object-fit:cover">
                @else
                    <i class="bi bi-shield display-1 text-primary"></i>
                @endif
                <h5>{{ $team->name }} @if($team->short_name) <span class="badge bg-secondary">{{ $team->short_name }}</span> @endif</h5>
                <p class="text-muted mb-1"><i class="bi bi-person-badge"></i> Captain: {{ $team->captain ?? '-' }}</p>
                <p class="text-muted mb-1"><i class="bi bi-person-workspace"></i> Coach: {{ $team->coach ?? '-' }}</p>
                <p class="text-muted mb-1"><i class="bi bi-geo-alt"></i> {{ $team->homeGround->name ?? '-' }}</p>
                <p class="text-muted mb-0"><i class="bi bi-envelope"></i> {{ $team->contact_email ?? '-' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header cz-card-header">Squad ({{ $team->players->count() }})</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>#</th><th>Name</th><th>Role</th><th>Runs</th><th>Wickets</th></tr></thead>
                    <tbody>
                    @forelse($team->players as $p)
                        <tr>
                            <td>{{ $p->jersey_number ?? '-' }}</td>
                            <td><a href="{{ route('players.show', $p) }}">{{ $p->name }}</a></td>
                            <td>{{ ucwords(str_replace('_',' ',$p->role)) }}</td>
                            <td>{{ $p->total_runs }}</td>
                            <td>{{ $p->total_wickets }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No players yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
