@extends('layouts.app')
@section('title', 'Points Table')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-table"></i> Points Table — {{ $tournament->name }}</h3>
    <div>
        <a href="{{ route('points.export', $tournament) }}" class="btn btn-cz-success"><i class="bi bi-file-earmark-excel"></i> Export to Excel</a>
        <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-outline-primary">Back</a>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Team</th><th>P</th><th>W</th><th>L</th><th>T</th><th>Pts</th><th>NRR</th></tr></thead>
            <tbody>
            @forelse($pointsTable as $i => $row)
                <tr class="{{ $i < 4 ? 'table-success bg-opacity-25' : '' }}">
                    <td>{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $row->team->name }}</td>
                    <td>{{ $row->played }}</td>
                    <td>{{ $row->won }}</td>
                    <td>{{ $row->lost }}</td>
                    <td>{{ $row->tied }}</td>
                    <td class="fw-bold">{{ $row->points }}</td>
                    <td>{{ number_format($row->net_run_rate, 3) }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No standings recorded yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="small text-muted mt-2">Points table auto-updates after each completed match. Top 4 highlighted.</p>
@endsection
