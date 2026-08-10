@extends('layouts.app')
@section('title', $gallery->album_name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-images"></i> {{ $gallery->album_name }}</h3>
    <div>
        @if(auth()->check() && in_array(auth()->user()->role, ['admin','team_manager']))
            <form action="{{ route('gallery.destroy', $gallery) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete album?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete Album</button>
            </form>
        @endif
        <a href="{{ route('gallery.index') }}" class="btn btn-outline-primary">Back</a>
    </div>
</div>
<p class="text-muted">{{ $gallery->description }}</p>
<div class="row g-3">
    @foreach($gallery->photos as $photo)
        <div class="col-md-3 col-6">
            <img src="{{ asset('storage/'.$photo->photo_path) }}" class="img-fluid rounded" style="height:180px;width:100%;object-fit:cover;">
            @if($photo->caption)<p class="small text-muted mt-1">{{ $photo->caption }}</p>@endif
        </div>
    @endforeach
</div>
@endsection
