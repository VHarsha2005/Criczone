@extends('layouts.app')
@section('title', 'Edit Team')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Edit Team</h3>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('teams.update', $team) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('teams._form')
            <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Update Team</button>
            <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
