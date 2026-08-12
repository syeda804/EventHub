<?php

namespace App\Http\Controllers;
use App\Mail\BookingConfirmation;
use Illuminate\Support\Facades\Mail;
use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // Browse all approved events (upcoming first, then past/ended events)
    public function browse()
    {
        $events = Event::where('status', 'approved')
                       ->orderByRaw('CASE WHEN event_date >= ? THEN 0 ELSE 1 END', [today()->toDateString()])
                       ->orderBy('event_date', 'asc')
                       ->get();
        return view('bookings.browse', compact('events'));
    }

    // Single event detail
    public function detail(Event $event)
    {
        $alreadyBooked = Booking::where('user_id', auth()->id())
                                ->where('event_id', $event->id)
                                ->where('status', 'confirmed')
                                ->exists();
        return view('bookings.detail', compact('event', 'alreadyBooked'));
    }

    // Book ticket
    public function store(Request $request, Event $event)
    {
        // Event ended check
        if (\Carbon\Carbon::parse($event->event_date)->isPast() && !\Carbon\Carbon::parse($event->event_date)->isToday()) {
            return back()->with('error', 'This event has already ended.');
        }

        // Already booked check
        $alreadyBooked = Booking::where('user_id', auth()->id())
                                ->where('event_id', $event->id)
                                ->where('status', 'confirmed')
                                ->exists();
        if ($alreadyBooked) {
            return back()->with('error', 'You have already booked this event!');
        }

        // Full capacity check
        if ($event->isFullyBooked()) {
            return back()->with('error', 'Sorry! This event is fully booked.');
        }

        $request->validate([
            'tickets_count' => 'required|integer|min:1|max:10',
        ]);

        $ticketsCount = $request->tickets_count;
        $totalAmount  = $event->ticket_price * $ticketsCount;

        // Create booking
       $booking = Booking::create([
            'user_id'           => auth()->id(),
            'event_id'          => $event->id,
            'tickets_count'     => $ticketsCount,
            'total_amount'      => $totalAmount,
            'status'            => 'confirmed',
            'booking_reference' => 'EH-' . strtoupper(Str::random(8)),
        ]);

        // Update booked seats
        $event->increment('booked_seats', $ticketsCount);
        Mail::to($request->user()->email)
    ->send(new BookingConfirmation($booking->load('event', 'user')));

        return redirect()->route('booking.index')
                         ->with('success', 'Ticket booked successfully! 🎉');
    }

    // My bookings
    public function myBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
                           ->with('event')
                           ->latest()
                           ->get();
        return view('bookings.index', compact('bookings'));
    }

    // Cancel booking
    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);

        // Seats wapas karo
        $booking->event->decrement('booked_seats', $booking->tickets_count);

        return back()->with('success', 'Booking cancelled successfully.');
    }
}