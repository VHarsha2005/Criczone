@extends('layouts.app')
@section('title', 'Matches')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-controller"></i> Matches</h3>
    <a href="{{ route('matches.create') }}" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Schedule Match</a>
</div>

<div class="card mb-4"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                @foreach(['scheduled','toss_completed','live','innings_break','completed','abandoned','postponed'] as $st)
                    <option value="{{ $st }}" @selected(request('status')==$st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="ground_type" class="form-select">
                <option value="">All Grounds</option>
                <option value="cricket_ground" @selected(request('ground_type')=='cricket_ground')>Cricket Ground</option>
                <option value="box_cricket" @selected(request('ground_type')=='box_cricket')>Box Cricket</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="tournament_id" class="form-select">
                <option value="">All Tournaments</option>
                @foreach($tournaments as $t)
                    <option value="{{ $t->id }}" @selected(request('tournament_id')==$t->id)>{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
        <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-funnel"></i> Filter</button></div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Date</th><th>Match</th><th>Venue</th><th>Overs</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($matches as $m)
                <tr>
                    <td>{{ $m->match_date->format('d M Y') }}<br><span class="small text-muted">{{ \Carbon\Carbon::parse($m->match_time)->format('h:i A') }}</span></td>
                    <td>{{ $m->teamA->name }} <span class="text-muted">vs</span> {{ $m->teamB->name }} @if($m->tournament)<br><span class="small text-muted">{{ $m->tournament->name }}</span>@endif</td>
                    <td>{{ $m->venue->name }}</td>
                    <td>{{ $m->overs }} ov</td>
                    <td><span class="badge badge-status-{{ $m->status }}">{{ ucfirst(str_replace('_',' ',$m->status)) }}</span></td>
                    <td>
                        <a href="{{ route('matches.show', $m) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        @if(in_array($m->status, ['live','innings_break']) && in_array(auth()->user()->role, ['admin','team_manager']))
                            <a href="{{ route('matches.live', $m) }}" class="btn btn-sm btn-danger"><i class="bi bi-broadcast"></i> Live</a>
                        @endif
                        <form action="{{ route('matches.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this match?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No matches found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $matches->links() }}</div>
@endsection
