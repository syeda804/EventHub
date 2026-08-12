<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
 public function ticket(Booking $booking)
{
    // Auth check remove karo - sirf apna ticket check karo agar logged in hai
    if (auth()->check() && $booking->user_id !== auth()->id()) {
        abort(403);
    }
    return view('attendance.ticket', compact('booking'));
}

    // Organizer scan page
    public function scanPage()
    {
        // Sirf organizer access kar sakta hai
        if (auth()->user()->role !== 'organizer') {
            abort(403);
        }
        return view('attendance.scan');
    }

    // QR Verify karo
    public function verify(Request $request)
    {
        if (auth()->user()->role !== 'organizer') {
            abort(403);
        }

        $request->validate([
            'booking_reference' => 'required|string',
        ]);

        $booking = Booking::where('booking_reference', $request->booking_reference)
                          ->with(['user', 'event'])
                          ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid QR Code! Booking not found.'
            ]);
        }

        if ($booking->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'This booking has been cancelled!'
            ]);
        }

        if ($booking->status === 'attended') {
            return response()->json([
                'success' => false,
                'message' => '⚠️ Already scanned! Duplicate entry attempt.'
            ]);
        }

        // Mark as attended
        $booking->update(['status' => 'attended']);

        return response()->json([
            'success' => true,
            'message' => '✅ Attendance marked successfully!',
            'data' => [
                'name'      => $booking->user->name,
                'event'     => $booking->event->title,
                'reference' => $booking->booking_reference,
                'tickets'   => $booking->tickets_count,
            ]
        ]);
    }
}