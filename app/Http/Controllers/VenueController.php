<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\VenueBooking;
use App\Models\VendorBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VenueController extends Controller
{
    public function index(Request $request)
    {
        $query = Venue::where('status', 'approved');

        if ($request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->area) {
            $query->where('area', 'like', '%' . $request->area . '%');
        }
        if ($request->category) {
            $query->where('category', $request->category);
        }
        if ($request->venue_type) {
            $query->where('venue_type', $request->venue_type);
        }
        if ($request->guests) {
            $query->where('max_capacity', '>=', $request->guests);
        }
        if ($request->price_min) {
            $query->where('price_per_day', '>=', $request->price_min);
        }
        if ($request->price_max) {
            $query->where('price_per_day', '<=', $request->price_max);
        }
        if ($request->ac) {
            $query->whereJsonContains('amenities', 'Air Conditioning');
        }
        if ($request->parking) {
            $query->whereJsonContains('amenities', 'Parking');
        }

        $venues = $query->latest()->get();
        return view('venues.index', compact('venues'));
    }

    public function create()
    {
        return view('venues.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'category'      => 'required',
            'venue_type'    => 'required|in:Indoor,Outdoor',
            'description'   => 'required',
            'address'       => 'required',
            'city'          => 'required',
            'area'          => 'nullable|string',
            'min_capacity'  => 'required|integer',
            'max_capacity'  => 'required|integer',
            'price_per_day' => 'required|numeric',
            'image'         => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('venues', 'public');
        }

        Venue::create([
            'user_id'       => auth()->id(),
            'name'          => $request->name,
            'category'      => $request->category,
            'venue_type'    => $request->venue_type,
            'description'   => $request->description,
            'address'       => $request->address,
            'city'          => $request->city,
            'area'          => $request->area,
            'min_capacity'  => $request->min_capacity,
            'max_capacity'  => $request->max_capacity,
            'price_per_day' => $request->price_per_day,
            'price_per_hour'=> $request->price_per_hour,
            'amenities'     => $request->amenities ?? [],
            'image'         => $imagePath,
            'status'        => 'pending',
        ]);

        return redirect()->route('venues.my')
                         ->with('success', 'Venue submitted for approval!');
    }

    public function show(Venue $venue)
    {
        $bookedDates = VenueBooking::where('venue_id', $venue->id)
                                   ->where('status', '!=', 'cancelled')
                                   ->pluck('booking_date')
                                   ->toArray();
        return view('venues.show', compact('venue', 'bookedDates'));
    }

    public function edit(Venue $venue)
    {
        return view('venues.edit', compact('venue'));
    }

    public function update(Request $request, Venue $venue)
    {
        $imagePath = $venue->image;
        if ($request->hasFile('image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('image')->store('venues', 'public');
        }

        $venue->update([
            'name'          => $request->name,
            'venue_type'    => $request->venue_type ?? $venue->venue_type,
            'description'   => $request->description,
            'address'       => $request->address,
            'city'          => $request->city,
            'area'          => $request->area,
            'min_capacity'  => $request->min_capacity,
            'max_capacity'  => $request->max_capacity,
            'price_per_day' => $request->price_per_day,
            'amenities'     => $request->amenities ?? [],
            'image'         => $imagePath,
        ]);

        return redirect()->route('venues.my')->with('success', 'Venue updated!');
    }

    public function destroy(Venue $venue)
    {
        $venue->delete();
        return redirect()->route('venues.my')->with('success', 'Venue deleted!');
    }

    public function myVenues()
    {
        $venues = Venue::where('user_id', auth()->id())->latest()->get();
        return view('venues.my', compact('venues'));
    }

    public function book(Request $request, Venue $venue)
    {
        $request->validate([
            'booking_date' => 'required|date|after:today',
        ]);

        $alreadyBooked = VenueBooking::where('venue_id', $venue->id)
                                     ->where('booking_date', $request->booking_date)
                                     ->where('status', '!=', 'cancelled')
                                     ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'This date is already booked!');
        }

        $booking = VenueBooking::create([
            'venue_id'     => $venue->id,
            'user_id'      => auth()->id(),
            'event_id'     => $request->event_id,
            'booking_date' => $request->booking_date,
            'total_price'  => $venue->price_per_day,
            'status'       => 'pending',
        ]);

        // Notify the venue owner
        \App\Models\AppNotification::send(
            $venue->user_id,
            'New Booking Request',
            $venue->name . ' has a new booking request for ' . \Carbon\Carbon::parse($request->booking_date)->format('d M Y'),
            'bi-calendar-check',
            route('venues.show', $venue)
        );

        return back()->with('success', 'Venue booked successfully!');
    }

    // Compare 2-3 venues side by side
    public function compare(Request $request)
    {
        $ids = array_filter(explode(',', $request->ids ?? ''));
        $venues = Venue::whereIn('id', $ids)->get();
        return view('venues.compare', compact('venues'));
    }

    // My event bookings — countdown + progress tracker
    public function myEventBookings()
    {
        $bookings = VenueBooking::where('user_id', auth()->id())
                                ->with('venue')
                                ->orderBy('booking_date')
                                ->get();

        $hasVendorHired = VendorBooking::where('user_id', auth()->id())->exists();

        return view('event-bookings.my', compact('bookings', 'hasVendorHired'));
    }

    public function markInvitationsSent(VenueBooking $venueBooking)
    {
        if ($venueBooking->user_id !== auth()->id()) {
            abort(403);
        }

        $venueBooking->update(['invitations_sent' => true]);

        return back()->with('success', 'Marked invitations as sent! 💌');
    }
}