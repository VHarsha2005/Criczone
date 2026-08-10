@extends('layouts.app')
@section('title', 'Add Player')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-person-plus"></i> Add New Player</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('players.store') }}" enctype="multipart/form-data">
        @csrf
        @include('players._form')
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Save Player</button>
        <a href="{{ route('players.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
