@extends('layouts.app')
@section('title', 'Gallery')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-images"></i> Photo Gallery</h3>
    @if(auth()->check() && in_array(auth()->user()->role, ['admin','team_manager']))
        <a href="{{ route('gallery.create') }}" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> New Album</a>
    @endif
</div>
<div class="card mb-4"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-6"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search albums..."></div>
        <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-search"></i></button></div>
    </form>
</div></div>
<div class="row g-4">
    @forelse($albums as $album)
        <div class="col-md-4">
            <div class="card h-100">
                @if($album->cover_image)
                    <img src="{{ asset('storage/'.$album->cover_image) }}" class="card-img-top" style="height:180px;object-fit:cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:180px;"><i class="bi bi-images display-4 text-muted"></i></div>
                @endif
                <div class="card-body">
                    <h5><a href="{{ route('gallery.show', $album) }}" class="text-decoration-none">{{ $album->album_name }}</a></h5>
                    <p class="small text-muted mb-0">{{ $album->photos_count }} photos</p>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">No albums yet.</p>
    @endforelse
</div>
<div class="mt-3">{{ $albums->links() }}</div>
@endsection
