@extends('layouts.app')
@section('title', 'Create Event')
@section('content')
<h3>Create Event</h3>
<form method="POST" action="{{ route('events.store') }}">
    @csrf
    <div class="mb-3">
        <label>Event Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
        <label>Venue</label>
        <input type="text" name="venue" class="form-control" value="{{ old('venue') }}">
    </div>
    <div class="mb-3">
        <label>Event Date</label>
        <input type="date" name="event_date" class="form-control" value="{{ old('event_date') }}">
    </div>
    <div class="mb-3">
        <label>Fee</label>
        <input type="number" step="0.01" name="fee" class="form-control" value="{{ old('fee') }}">
    </div>
    <div class="mb-3">
        <label>Capacity</label>
        <input type="number" name="capacity" class="form-control" value="{{ old('capacity') }}">
    </div>
    <button type="submit" class="btn btn-primary">Create Event</button>
</form>
@endsection