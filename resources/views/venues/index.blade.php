@extends('layouts.app')
@section('title', 'Venues')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill"></i> Venues</h3>
    <a href="{{ route('venues.create') }}" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Add Venue</a>
</div>
<div class="card mb-4"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-5"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search venue..."></div>
        <div class="col-md-4">
            <select name="ground_type" class="form-select">
                <option value="">All Ground Types</option>
                <option value="cricket_ground" @selected(request('ground_type')=='cricket_ground')>Cricket Ground</option>
                <option value="box_cricket" @selected(request('ground_type')=='box_cricket')>Box Cricket</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-search"></i> Filter</button></div>
    </form>
</div></div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Name</th><th>City</th><th>Type</th><th>Details</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($venues as $venue)
                <tr>
                    <td><a href="{{ route('venues.show', $venue) }}">{{ $venue->name }}</a></td>
                    <td>{{ $venue->city ?? '-' }}</td>
                    <td>
                        @if($venue->isBoxCricket())
                            <span class="badge bg-cz-orange">Box Cricket</span>
                        @else
                            <span class="badge bg-cz-blue">Cricket Ground</span>
                        @endif
                    </td>
                    <td class="small text-muted">
                        @if($venue->isBoxCricket())
                            {{ $venue->arena_name }} · {{ ucfirst($venue->indoor_outdoor) }} · {{ $venue->turf_type }} · Max {{ $venue->max_players }} players
                        @else
                            Capacity: {{ $venue->capacity ? number_format($venue->capacity) : '-' }}
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('venues.edit', $venue) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('venues.destroy', $venue) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete venue?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No venues found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $venues->links() }}</div>
@endsection
