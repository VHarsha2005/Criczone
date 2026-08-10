@extends('layouts.app')
@section('title', 'Teams')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-people-fill"></i> Teams</h3>
    <a href="{{ route('teams.create') }}" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Add Team</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by team name or captain...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-cz-primary w-100"><i class="bi bi-search"></i> Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Logo</th><th>Team</th><th>Captain</th><th>Coach</th><th>Home Ground</th><th>Players</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($teams as $team)
                <tr>
                    <td>
                        @if($team->logo)
                            <img src="{{ asset('storage/'.$team->logo) }}" class="rounded" width="40" height="40" style="object-fit:cover">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="bi bi-shield"></i></div>
                        @endif
                    </td>
                    <td><a href="{{ route('teams.show', $team) }}" class="fw-semibold text-decoration-none">{{ $team->name }}</a></td>
                    <td>{{ $team->captain ?? '-' }}</td>
                    <td>{{ $team->coach ?? '-' }}</td>
                    <td>{{ $team->homeGround->name ?? '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $team->players_count }}</span></td>
                    <td>
                        <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('teams.edit', $team) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('teams.destroy', $team) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this team?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No teams found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $teams->links() }}</div>
@endsection
