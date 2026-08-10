@extends('layouts.app')
@section('title', 'Tournaments')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-trophy"></i> Tournaments</h3>
    <a href="{{ route('tournaments.create') }}" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Create Tournament</a>
</div>
<div class="card mb-4"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search tournament..."></div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="upcoming" @selected(request('status')=='upcoming')>Upcoming</option>
                <option value="ongoing" @selected(request('status')=='ongoing')>Ongoing</option>
                <option value="completed" @selected(request('status')=='completed')>Completed</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="format" class="form-select">
                <option value="">All Formats</option>
                <option value="league" @selected(request('format')=='league')>League</option>
                <option value="knockout" @selected(request('format')=='knockout')>Knockout</option>
                <option value="round_robin" @selected(request('format')=='round_robin')>Round Robin</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-funnel"></i> Filter</button></div>
    </form>
</div></div>

<div class="row g-3">
@forelse($tournaments as $t)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5><a href="{{ route('tournaments.show', $t) }}" class="text-decoration-none">{{ $t->name }}</a></h5>
                <p class="small text-muted mb-1"><i class="bi bi-diagram-3"></i> {{ ucwords(str_replace('_',' ',$t->format)) }}</p>
                <p class="small text-muted mb-1"><i class="bi bi-people"></i> {{ $t->teams_count }} teams &middot; {{ $t->matches_count }} matches</p>
                <span class="badge badge-status-{{ $t->status=='ongoing'?'live':($t->status=='completed'?'completed':'scheduled') }}">{{ ucfirst($t->status) }}</span>
            </div>
        </div>
    </div>
@empty
    <p class="text-muted">No tournaments found.</p>
@endforelse
</div>
<div class="mt-3">{{ $tournaments->links() }}</div>
@endsection
