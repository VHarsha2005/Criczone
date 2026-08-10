@extends('layouts.app')
@section('title', 'Write Article')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Write News Article</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('news.store') }}" enctype="multipart/form-data">
        @csrf
        @include('news._form')
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Publish</button>
        <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
