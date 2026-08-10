@extends('layouts.app')
@section('title', 'Schedule Match')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-calendar-plus"></i> Schedule New Match</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('matches.store') }}">
        @csrf
        @include('matches._form')
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Schedule Match</button>
        <a href="{{ route('matches.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
