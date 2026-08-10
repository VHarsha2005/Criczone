@extends('layouts.app')
@section('title', 'Edit Player')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Edit Player</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('players.update', $player) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('players._form')
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Update Player</button>
        <a href="{{ route('players.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
