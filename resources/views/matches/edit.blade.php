@extends('layouts.app')
@section('title', 'Edit Match')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Edit Match</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('matches.update', $match) }}">
        @csrf @method('PUT')
        @include('matches._form')
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Update Match</button>
        <a href="{{ route('matches.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
