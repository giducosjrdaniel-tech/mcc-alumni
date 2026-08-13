<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventParticipation;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of events
     */
    public function index()
    {
        $events = Event::latest('event_date')->paginate(15);
        return view('events.index', compact('events'));
    }

    /**
     * Show event details
     */
    public function show(Event $event)
    {
        $participations = $event->participations()->count();
        return view('events.show', compact('event', 'participations'));
    }

    /**
     * Show form for creating event
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store event in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:Active,Inactive',
        ]);

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    /**
     * Show form for editing event
     */
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    /**
     * Update event in database
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:Active,Inactive',
        ]);

        $event->update($validated);

        return redirect()->route('events.show', $event)->with('success', 'Event updated successfully.');
    }

    /**
     * Delete event
     */
    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

    /**
     * Register alumni for event
     */
    public function register(Request $request, Event $event)
    {
        $request->validate([
            'alumni_id' => 'required|exists:alumni,id',
        ]);

        EventParticipation::firstOrCreate([
            'event_id' => $event->id,
            'alumni_id' => $request->alumni_id,
        ]);

        return response()->json(['message' => 'Registered successfully']);
    }

    /**
     * Get upcoming events
     */
    public function upcoming()
    {
        $events = Event::upcoming()->paginate(15);
        return view('events.index', compact('events'));
    }

    /**
     * Get past events
     */
    public function past()
    {
        $events = Event::past()->paginate(15);
        return view('events.index', compact('events'));
    }
}
