@extends('layouts.app')
@section('title', 'Add Venue')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-plus-circle"></i> Add Venue</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('venues.store') }}">
        @csrf
        @include('venues._form')
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Save Venue</button>
        <a href="{{ route('venues.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
