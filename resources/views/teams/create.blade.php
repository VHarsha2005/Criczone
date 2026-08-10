@extends('layouts.app')
@section('title', 'Add Team')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-plus-circle"></i> Add New Team</h3>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('teams.store') }}" enctype="multipart/form-data">
            @csrf
            @include('teams._form')
            <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Save Team</button>
            <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
