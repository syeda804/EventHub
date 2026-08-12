<?php

namespace App\Http\Controllers;
use App\Mail\EventApproved;
use Illuminate\Support\Facades\Mail;
use App\Models\Event;
use App\Models\User;
use App\Models\Booking;
use App\Models\Vendor;
use App\Models\Venue;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
    }

    public function dashboard()
    {
        $this->checkAdmin();

        $stats = [
            'total_events'   => Event::count(),
            'pending_events' => Event::where('status', 'pending')->count(),
            'total_users'    => User::count(),
            'total_bookings' => Booking::count(),
            'total_revenue'  => Booking::where('status', '!=', 'cancelled')->sum('total_amount'),
            'attended'       => Booking::where('status', 'attended')->count(),
            'pending_vendors' => Vendor::where('status', 'pending')->count(),
            'pending_venues'  => Venue::where('status', 'pending')->count(),
        ];

        $pendingEvents = Event::where('status', 'pending')
                              ->with('organizer')->latest()->take(5)->get();

        $pendingVendors = Vendor::where('status', 'pending')
                                ->with('user')->latest()->take(5)->get();

        $pendingVenues = Venue::where('status', 'pending')
                              ->with('user')->latest()->take(5)->get();

        $monthlyBookings = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
                                  ->whereYear('created_at', date('Y'))
                                  ->groupBy('month')->orderBy('month')->get()->keyBy('month');

        $monthlyRevenue = Booking::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
                                 ->whereYear('created_at', date('Y'))
                                 ->where('status', '!=', 'cancelled')
                                 ->groupBy('month')->orderBy('month')->get()->keyBy('month');

        $eventsByCategory = Event::selectRaw('category, COUNT(*) as total')
                                 ->groupBy('category')->get();

        $bookingsByStatus = Booking::selectRaw('status, COUNT(*) as total')
                                   ->groupBy('status')->get();

        $eventsByCity = Event::selectRaw('venue, COUNT(*) as total')
                             ->groupBy('venue')->orderBy('total', 'desc')->take(5)->get();

        $topVendors = Vendor::withCount('bookings')
                            ->where('status', 'approved')
                            ->orderByDesc('bookings_count')
                            ->orderByDesc('rating')
                            ->take(5)->get();

        $mostBookedVenues = Venue::withCount('bookings')
                                 ->where('status', 'approved')
                                 ->orderByDesc('bookings_count')
                                 ->take(5)->get();

        $months = [];
        $bookingsData = [];
        $revenueData = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[]       = date('M', mktime(0, 0, 0, $i, 1));
            $bookingsData[] = $monthlyBookings[$i]->total ?? 0;
            $revenueData[]  = $monthlyRevenue[$i]->total ?? 0;
        }

        return view('admin.dashboard', compact(
            'stats', 'pendingEvents', 'pendingVendors', 'pendingVenues',
            'months', 'bookingsData', 'revenueData',
            'eventsByCategory', 'bookingsByStatus', 'eventsByCity',
            'topVendors', 'mostBookedVenues'
        ));
    }

    public function events()
    {
        $this->checkAdmin();
        $events = Event::with('organizer')->latest()->get();
        return view('admin.events', compact('events'));
    }

    public function approveEvent(Event $event)
    {
        $this->checkAdmin();
        $event->update(['status' => 'approved']);
        Mail::to($event->organizer->email)
            ->send(new EventApproved($event->load('organizer')));
        \App\Models\AppNotification::send(
            $event->user_id,
            'Event Approved ✅',
            'Your event "' . $event->title . '" has been approved and is now live.',
            'bi-check-circle-fill',
            route('events.show', $event)
        );
        return back()->with('success', 'Event approved and organizer notified!');
    }

    public function rejectEvent(Event $event)
    {
        $this->checkAdmin();
        $event->update(['status' => 'rejected']);
        return back()->with('success', 'Event rejected.');
    }

    // ===== Vendors approval =====
    public function vendors()
    {
        $this->checkAdmin();
        $vendors = Vendor::with('user')->latest()->get();
        return view('admin.vendors', compact('vendors'));
    }

    public function approveVendor(Vendor $vendor)
    {
        $this->checkAdmin();
        $vendor->update(['status' => 'approved']);
        \App\Models\AppNotification::send(
            $vendor->user_id,
            'Vendor Profile Approved ✅',
            'Your vendor profile "' . $vendor->business_name . '" is now live and visible to customers.',
            'bi-check-circle-fill',
            route('vendors.show', $vendor)
        );
        return back()->with('success', 'Vendor approved!');
    }

    public function rejectVendor(Vendor $vendor)
    {
        $this->checkAdmin();
        $vendor->update(['status' => 'rejected']);
        return back()->with('success', 'Vendor rejected.');
    }

    // ===== Venues approval =====
    public function venues()
    {
        $this->checkAdmin();
        $venues = Venue::with('user')->latest()->get();
        return view('admin.venues', compact('venues'));
    }

    public function approveVenue(Venue $venue)
    {
        $this->checkAdmin();
        $venue->update(['status' => 'approved']);
        \App\Models\AppNotification::send(
            $venue->user_id,
            'Venue Listing Approved ✅',
            'Your venue "' . $venue->name . '" is now live and visible to customers.',
            'bi-check-circle-fill',
            route('venues.show', $venue)
        );
        return back()->with('success', 'Venue approved!');
    }

    public function rejectVenue(Venue $venue)
    {
        $this->checkAdmin();
        $venue->update(['status' => 'rejected']);
        return back()->with('success', 'Venue rejected.');
    }

    public function users()
    {
        $this->checkAdmin();
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $this->checkAdmin();
        $request->validate(['role' => 'required|in:admin,organizer,attendee']);
        $user->update(['role' => $request->role]);
        return back()->with('success', 'User role updated!');
    }
}