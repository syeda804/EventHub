<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    // Organizer: apne events dekhna
    public function index()
    {
        $events = Event::where('user_id', auth()->id())->latest()->get();
        return view('events.index', compact('events'));
    }

    // Create form
    public function create()
    {
        return view('events.create');
    }

    // Store event
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required',
            'category'     => 'required',
            'venue'        => 'required',
            'event_date'   => 'required|date|after:today',
            'event_time'   => 'required',
            'ticket_price' => 'required|numeric|min:0',
            'capacity'     => 'required|integer|min:1',
            'ticket_type'  => 'required',
            'banner_image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('banner_image')) {
            $imagePath = $request->file('banner_image')->store('events', 'public');
        }

        Event::create([
            'user_id'      => auth()->id(),
            'title'        => $request->title,
            'description'  => $request->description,
            'category'     => $request->category,
            'venue'        => $request->venue,
            'event_date'   => $request->event_date,
            'event_time'   => $request->event_time,
            'ticket_price' => $request->ticket_price,
            'capacity'     => $request->capacity,
            'ticket_type'  => $request->ticket_type,
            'banner_image' => $imagePath,
            'status'       => 'pending',
        ]);

        return redirect()->route('events.index')
                         ->with('success', 'Event created! Waiting for admin approval.');
    }

    // Show single event
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    // Edit form
    public function edit(Event $event)
    {
        // Sirf apna event edit kar sakta hai
        if ($event->user_id !== auth()->id()) {
            abort(403);
        }
        return view('events.edit', compact('event'));
    }

    // Update event
    public function update(Request $request, Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required',
            'category'     => 'required',
            'venue'        => 'required',
            'event_date'   => 'required|date',
            'event_time'   => 'required',
            'ticket_price' => 'required|numeric|min:0',
            'capacity'     => 'required|integer|min:1',
            'ticket_type'  => 'required',
            'banner_image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $event->banner_image;
        if ($request->hasFile('banner_image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('banner_image')->store('events', 'public');
        }

        $event->update([
            'title'        => $request->title,
            'description'  => $request->description,
            'category'     => $request->category,
            'venue'        => $request->venue,
            'event_date'   => $request->event_date,
            'event_time'   => $request->event_time,
            'ticket_price' => $request->ticket_price,
            'capacity'     => $request->capacity,
            'ticket_type'  => $request->ticket_type,
            'banner_image' => $imagePath,
        ]);

        return redirect()->route('events.index')
                         ->with('success', 'Event updated successfully!');
    }

    // Delete event
    public function destroy(Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403);
        }

        if ($event->banner_image) {
            Storage::disk('public')->delete($event->banner_image);
        }

        $event->delete();

        return redirect()->route('events.index')
                         ->with('success', 'Event deleted successfully!');
    }
}