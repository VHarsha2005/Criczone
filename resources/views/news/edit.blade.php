@extends('layouts.app')
@section('title', 'Edit Article')
@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Edit Article</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('news.update', $news) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('news._form')
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Update</button>
        <form action="{{ route('news.destroy', $news) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this article?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
        </form>
    </form>
</div></div>
@endsection
