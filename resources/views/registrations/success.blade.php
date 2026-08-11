@extends('layouts.app')
@section('title', 'Registration Success')
@section('content')
<div class="alert alert-success">
    <h4>Registration Confirmed!</h4>
    <p>Name: {{ $registration->participant->name }}</p>
    <p>Event: {{ $registration->event->name }}</p>
    <p>Registration Code: <strong>{{ $registration->unique_code }}</strong></p>
</div>
<a href="{{ route('events.index') }}" class="btn btn-secondary">Back to Events</a>
@endsection