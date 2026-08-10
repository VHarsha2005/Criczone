@extends('layouts.guest')
@section('title', 'Register')
@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Register as</label>
        <select name="role" class="form-select" required>
            <option value="viewer" selected>Viewer</option>
            <option value="team_manager">Team Manager</option>
            <option value="player">Player</option>
        </select>
        <div class="form-text">Admin accounts are created by existing administrators.</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-cz-success w-100 mb-2">Create Account</button>
    <p class="text-center small mb-0">Already have an account? <a href="{{ route('login') }}">Login</a></p>
</form>
@endsection
