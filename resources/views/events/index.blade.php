@extends('layouts.app')
@section('title', 'Events')
@section('content')
<h3>Upcoming Events</h3>

@auth
    <a href="{{ route('events.create') }}" class="btn btn-sm btn-outline-primary mb-3">+ New Event</a>
    <a href="{{ route('registrations.export') }}" class="btn btn-sm btn-outline-success mb-3">Export All Registrations</a>
@endauth

@forelse($events as $event)
    <div class="card mb-2">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">{{ $event->name }}</h5>
                <small class="text-muted">
                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                    @if($event->venue) &middot; {{ $event->venue }} @endif
                    &middot; Fee: {{ $event->fee > 0 ? $event->fee : 'Free' }}
                </small>
            </div>
            <a href="{{ route('registrations.create', $event->id) }}" class="btn btn-primary btn-sm">Register</a>
        </div>
    </div>
@empty
    <p>No events found.</p>
@endforelse
@endsection