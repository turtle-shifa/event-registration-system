<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    // List all events (for public browsing + admin)
    public function index()
    {
        $events = Event::orderBy('event_date')->get();
        return view('events.index', compact('events'));
    }

    // Show create form (admin only)
    public function create()
    {
        return view('events.create');
    }

    // Store new event
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'venue' => 'nullable|string|max:255',
            'event_date' => 'required|date',
            'fee' => 'nullable|numeric|min:0',
            'capacity' => 'nullable|integer|min:1',
        ]);

        Event::create([
            'name' => $request->name,
            'description' => $request->description,
            'venue' => $request->venue,
            'event_date' => $request->event_date,
            'fee' => $request->fee ?? 0,
            'capacity' => $request->capacity,
            'status' => 'upcoming',
        ]);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }
}