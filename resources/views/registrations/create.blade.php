@extends('layouts.app')
@section('title', 'Register')
@section('content')
<h3>Register for {{ $event->name }}</h3>
<p class="text-muted">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }} &middot; {{ $event->venue }}</p>

<form method="POST" action="{{ route('registrations.store', $event->id) }}">
    @csrf
    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
    </div>
    <button type="submit" class="btn btn-primary">Register</button>
</form>
@endsection