@extends('layouts.app')
@section('title', 'New Album')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-plus-circle"></i> Create Photo Album</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('gallery.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Album Name *</label>
            <input type="text" name="album_name" class="form-control" value="{{ old('album_name') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Related Tournament</label>
            <select name="tournament_id" class="form-select">
                <option value="">-- None --</option>
                @foreach($tournaments as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Photos * (multiple)</label>
            <input type="file" name="photos[]" class="form-control" accept="image/*" multiple required>
        </div>
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Create Album</button>
        <a href="{{ route('gallery.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
@endsection
