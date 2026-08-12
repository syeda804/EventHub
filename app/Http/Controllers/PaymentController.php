<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }

    // Checkout page
    public function checkout(Event $event, Request $request)
    {
        $tickets = $request->tickets_count ?? 1;
        return view('payment.checkout', compact('event', 'tickets'));
    }

    // Create Stripe Session
    public function createSession(Request $request, Event $event)
    {
        $request->validate([
            'tickets_count' => 'required|integer|min:1|max:10',
        ]);

        $tickets     = $request->tickets_count;
        $totalAmount = $event->ticket_price * $tickets;

        // Free event — seedha book karo
        if ($totalAmount == 0) {
            return $this->createFreeBooking($event, $tickets);
        }

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items'           => [[
                'price_data' => [
                    'currency'     => 'usd',
                    'product_data' => [
                        'name'        => $event->title,
                        'description' => 'Venue: ' . $event->venue . ' | Date: ' . $event->event_date,
                    ],
                    'unit_amount'  => (int)($event->ticket_price * 100),
                ],
                'quantity' => $tickets,
            ]],
            'mode'        => 'payment',
            'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}&event_id=' . $event->id . '&tickets=' . $tickets,
            'cancel_url'  => route('payment.cancel', $event),
        ]);

        return redirect($session->url);
    }

    // Payment Success
    public function success(Request $request)
    {
        $sessionId = $request->session_id;
        $eventId   = $request->event_id;
        $tickets   = $request->tickets;

        $stripeSession = Session::retrieve($sessionId);

        if ($stripeSession->payment_status === 'paid') {
            $event = Event::findOrFail($eventId);

            // Check already booked
            $alreadyBooked = Booking::where('user_id', auth()->id())
                                    ->where('event_id', $eventId)
                                    ->where('status', 'confirmed')
                                    ->exists();

            if (!$alreadyBooked) {
                $booking = Booking::create([
                    'user_id'           => auth()->id(),
                    'event_id'          => $eventId,
                    'tickets_count'     => $tickets,
                    'total_amount'      => $event->ticket_price * $tickets,
                    'status'            => 'confirmed',
                    'booking_reference' => 'EH-' . strtoupper(Str::random(8)),
                ]);

                $event->increment('booked_seats', $tickets);

                \App\Models\AppNotification::send(
                    auth()->id(),
                    'Payment Successful 💳',
                    'Your payment for "' . $event->title . '" was successful. Ticket confirmed!',
                    'bi-credit-card-fill',
                    route('ticket.show', $booking)
                );

                // Email bhejo
                try {
                    \Mail::to(auth()->user()->email)
                         ->send(new \App\Mail\BookingConfirmation($booking->load('event', 'user')));
                } catch (\Exception $e) {}
            }

            return view('payment.success');
        }

        return redirect()->route('events.browse')
                         ->with('error', 'Payment failed!');
    }

    // Payment Cancel
    public function cancel(Event $event)
    {
        return view('payment.cancel', compact('event'));
    }

    // Free booking
    private function createFreeBooking(Event $event, $tickets)
    {
        $alreadyBooked = Booking::where('user_id', auth()->id())
                                ->where('event_id', $event->id)
                                ->where('status', 'confirmed')
                                ->exists();

        if ($alreadyBooked) {
            return redirect()->route('booking.index')
                             ->with('error', 'Already booked!');
        }

        $booking = Booking::create([
            'user_id'           => auth()->id(),
            'event_id'          => $event->id,
            'tickets_count'     => $tickets,
            'total_amount'      => 0,
            'status'            => 'confirmed',
            'booking_reference' => 'EH-' . strtoupper(Str::random(8)),
        ]);

        $event->increment('booked_seats', $tickets);

        return redirect()->route('booking.index')
                         ->with('success', 'Free ticket booked! 🎉');
    }
}