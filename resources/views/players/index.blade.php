@extends('layouts.app')
@section('title', 'Players')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-person-vcard"></i> Players</h3>
    <a href="{{ route('players.create') }}" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Add Player</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search player name...">
            </div>
            <div class="col-md-3">
                <select name="team_id" class="form-select">
                    <option value="">All Teams</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" @selected(request('team_id') == $team->id)>{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    @foreach(['batsman'=>'Batsman','bowler'=>'Bowler','all_rounder'=>'All Rounder','wicket_keeper'=>'Wicket Keeper'] as $val=>$label)
                        <option value="{{ $val }}" @selected(request('role') == $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-search"></i> Filter</button></div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($players as $player)
        <div class="col-md-4 col-lg-3">
            <div class="card h-100 text-center">
                <div class="card-body">
                    @if($player->photo)
                        <img src="{{ asset('storage/'.$player->photo) }}" class="rounded-circle mb-2" width="80" height="80" style="object-fit:cover">
                    @else
                        <i class="bi bi-person-circle display-4 text-primary"></i>
                    @endif
                    <h6 class="mb-0 mt-2"><a href="{{ route('players.show', $player) }}" class="text-decoration-none">{{ $player->name }}</a></h6>
                    <p class="text-muted small mb-1">{{ $player->team->name ?? 'No Team' }} @if($player->jersey_number) · #{{ $player->jersey_number }} @endif</p>
                    <span class="badge bg-secondary">{{ ucwords(str_replace('_',' ',$player->role)) }}</span>
                    <div class="d-flex justify-content-around mt-2 small text-muted">
                        <span><strong>{{ $player->total_runs }}</strong><br>Runs</span>
                        <span><strong>{{ $player->total_wickets }}</strong><br>Wkts</span>
                        <span><strong>{{ $player->total_matches }}</strong><br>Mat</span>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-center gap-2">
                    <a href="{{ route('players.edit', $player) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('players.destroy', $player) }}" method="POST" onsubmit="return confirm('Delete this player?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">No players found.</p>
    @endforelse
</div>
<div class="mt-3">{{ $players->links() }}</div>
@endsection
