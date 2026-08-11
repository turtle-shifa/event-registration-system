@extends('layouts.app')
@section('title', 'Login')
@section('content')
<h3>Login</h3>
<form method="POST" action="{{ route('login.post') }}">
    @csrf
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Login</button>
    <a href="{{ route('register') }}">Don't have an account? Register</a>
</form>
@endsection