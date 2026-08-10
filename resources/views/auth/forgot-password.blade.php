@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('content')
<p class="text-muted small">Enter your email and we'll send you a password reset link.</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>
    <button type="submit" class="btn btn-cz-primary w-100 mb-2">Email Password Reset Link</button>
    <p class="text-center small mb-0"><a href="{{ route('login') }}">Back to login</a></p>
</form>
@endsection
