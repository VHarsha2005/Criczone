@extends('layouts.app')
@section('title', $venue->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill"></i> {{ $venue->name }}</h3>
    <a href="{{ route('venues.index') }}" class="btn btn-outline-primary">Back</a>
</div>
<div class="card mb-4"><div class="card-body">
    <p><strong>City:</strong> {{ $venue->city ?? '-' }}</p>
    <p><strong>Address:</strong> {{ $venue->address ?? '-' }}</p>
    <p><strong>Type:</strong> {{ $venue->isBoxCricket() ? 'Box Cricket' : 'Cricket Ground' }}</p>
    @if($venue->isBoxCricket())
        <p><strong>Arena:</strong> {{ $venue->arena_name }} ({{ ucfirst($venue->indoor_outdoor) }}) · {{ $venue->turf_type }} · Max {{ $venue->max_players }} players</p>
    @else
        <p><strong>Capacity:</strong> {{ number_format($venue->capacity ?? 0) }}</p>
    @endif
</div></div>
<div class="card">
    <div class="card-header cz-card-header">Matches at this venue</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Date</th><th>Match</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($venue->matches as $m)
                <tr>
                    <td>{{ $m->match_date->format('d M Y') }}</td>
                    <td><a href="{{ route('matches.show', $m) }}">{{ $m->teamA->name }} vs {{ $m->teamB->name }}</a></td>
                    <td><span class="badge badge-status-{{ $m->status }}">{{ ucfirst(str_replace('_',' ',$m->status)) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-3">No matches yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
