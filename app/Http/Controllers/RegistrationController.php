<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class RegistrationController extends Controller
{
    // Show registration form for a specific event
    public function create(Event $event)
    {
        return view('registrations.create', compact('event'));
    }

    // Handle registration submit
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        // Reuse participant if email already exists, else create new
        $participant = Participant::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name, 'phone' => $request->phone]
        );

        // Generate a unique code for QR (later)
        $uniqueCode = strtoupper(Str::random(10));

        $registration = Registration::create([
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'unique_code' => $uniqueCode,
            'status' => 'confirmed', // payment na thakle abhi direct confirmed rakhchi
            'registered_at' => now(),
        ]);

        return redirect()->route('registrations.success', $registration->id)
            ->with('success', 'Registration successful!');
    }

    // Success page after registration
    public function success(Registration $registration)
    {
        $registration->load('event', 'participant');
        return view('registrations.success', compact('registration'));
    }
    public function export(Request $request)
{
    $eventId = $request->query('event_id');
    $status = $request->query('status');

    $query = Registration::with(['event', 'participant']);

    if ($eventId) {
        $query->where('event_id', $eventId);
    }

    if ($status) {
        $query->where('status', $status);
    }

    $registrations = $query->get();

    $pdf = Pdf::loadView('registrations.export-pdf', compact('registrations'));

    return $pdf->download('registrations.pdf');
}
}