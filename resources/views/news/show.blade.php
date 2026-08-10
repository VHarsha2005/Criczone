@extends('layouts.app')
@section('title', $news->title)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">{{ $news->title }}</h3>
    <div>
        @if(auth()->check() && in_array(auth()->user()->role, ['admin','team_manager']))
            <a href="{{ route('news.edit', $news) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
        @endif
        <a href="{{ route('news.index') }}" class="btn btn-outline-primary">Back</a>
    </div>
</div>
@if($news->cover_image)
    <img src="{{ asset('storage/'.$news->cover_image) }}" class="img-fluid rounded mb-4" style="max-height:400px;object-fit:cover;width:100%;">
@endif
<p class="text-muted"><i class="bi bi-calendar"></i> {{ optional($news->published_at)->format('d M Y') }} @if($news->author) &middot; by {{ $news->author->name }} @endif</p>
<div class="lh-lg">{!! nl2br(e($news->content)) !!}</div>
@endsection
