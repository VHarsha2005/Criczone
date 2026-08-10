@extends('layouts.app')
@section('title', 'News')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-newspaper"></i> News</h3>
    @if(auth()->check() && in_array(auth()->user()->role, ['admin','team_manager']))
        <a href="{{ route('news.create') }}" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Write Article</a>
    @endif
</div>
<div class="card mb-4"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-6"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search news..."></div>
        <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-search"></i></button></div>
    </form>
</div></div>
<div class="row g-4">
    @forelse($news as $article)
        <div class="col-md-4">
            <div class="card h-100">
                @if($article->cover_image)
                    <img src="{{ asset('storage/'.$article->cover_image) }}" class="card-img-top" style="height:180px;object-fit:cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:180px;"><i class="bi bi-newspaper display-4 text-muted"></i></div>
                @endif
                <div class="card-body">
                    <h5><a href="{{ route('news.show', $article) }}" class="text-decoration-none">{{ $article->title }}</a></h5>
                    <p class="small text-muted">{{ $article->excerpt }}</p>
                    <p class="small text-muted mb-0"><i class="bi bi-calendar"></i> {{ optional($article->published_at)->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">No news articles yet.</p>
    @endforelse
</div>
<div class="mt-3">{{ $news->links() }}</div>
@endsection
