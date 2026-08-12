<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    // Browse all vendors
    public function index(Request $request)
    {
        $query = Vendor::where('status', 'approved');

        if ($request->category) {
            $query->where('category', $request->category);
        }
        if ($request->city) {
            $query->where(function ($q) use ($request) {
                $q->where('city', 'like', '%' . $request->city . '%')
                  ->orWhere('location', 'like', '%' . $request->city . '%');
            });
        }
        if ($request->area) {
            $query->where('area', 'like', '%' . $request->area . '%');
        }
        if ($request->price_max) {
            $query->where('price_from', '<=', $request->price_max);
        }
        if ($request->min_rating) {
            $query->where('rating', '>=', $request->min_rating);
        }

        $vendors = $query->latest()->get();
        return view('vendors.index', compact('vendors'));
    }

    // Register as vendor
    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'category'      => 'required',
            'description'   => 'required',
            'phone'         => 'required',
            'location'      => 'required',
            'city'          => 'required|string',
            'area'          => 'nullable|string',
            'price_from'    => 'required|numeric|min:0',
            'portfolio_image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('portfolio_image')) {
            $imagePath = $request->file('portfolio_image')->store('vendors', 'public');
        }

        Vendor::create([
            'user_id'         => auth()->id(),
            'business_name'   => $request->business_name,
            'category'        => $request->category,
            'description'     => $request->description,
            'phone'           => $request->phone,
            'location'        => $request->location,
            'city'            => $request->city,
            'area'            => $request->area,
            'price_from'      => $request->price_from,
            'portfolio_image' => $imagePath,
            'status'          => 'pending',
        ]);

        return redirect()->route('vendors.my')
                         ->with('success', 'Vendor profile submitted for approval!');
    }

    public function show(Vendor $vendor)
    {
        return view('vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'business_name' => 'required',
            'description'   => 'required',
            'phone'         => 'required',
            'location'      => 'required',
            'price_from'    => 'required|numeric',
        ]);

        $imagePath = $vendor->portfolio_image;
        if ($request->hasFile('portfolio_image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('portfolio_image')->store('vendors', 'public');
        }

        $vendor->update([
            'business_name'   => $request->business_name,
            'description'     => $request->description,
            'phone'           => $request->phone,
            'location'        => $request->location,
            'city'            => $request->city,
            'area'            => $request->area,
            'price_from'      => $request->price_from,
            'portfolio_image' => $imagePath,
        ]);

        return redirect()->route('vendors.my')->with('success', 'Vendor updated!');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();
        return redirect()->route('vendors.my')->with('success', 'Vendor deleted!');
    }

    // My vendors
    public function myVendors()
    {
        $vendors = Vendor::where('user_id', auth()->id())->latest()->get();
        return view('vendors.my', compact('vendors'));
    }

    // Hire vendor
    public function hire(Request $request, Vendor $vendor)
    {
        $request->validate([
            'price'        => 'required|numeric',
            'booking_date' => 'required|date|after:today',
        ]);

        $alreadyBooked = VendorBooking::where('vendor_id', $vendor->id)
                                       ->where('booking_date', $request->booking_date)
                                       ->where('status', '!=', 'cancelled')
                                       ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'This vendor is already booked on the selected date!');
        }

        VendorBooking::create([
            'vendor_id'    => $vendor->id,
            'user_id'      => auth()->id(),
            'event_id'     => $request->event_id,
            'booking_date' => $request->booking_date,
            'price'        => $request->price,
            'status'       => 'pending',
        ]);

        // Notify the vendor owner
        \App\Models\AppNotification::send(
            $vendor->user_id,
            'New Hire Request',
            $vendor->business_name . ' has a new hire request for ' . \Carbon\Carbon::parse($request->booking_date)->format('d M Y'),
            'bi-briefcase-fill',
            route('vendors.show', $vendor)
        );

        return back()->with('success', 'Vendor hired successfully!');
    }

    // Compare 2-3 vendors side by side
    public function compare(Request $request)
    {
        $ids = array_filter(explode(',', $request->ids ?? ''));
        $vendors = Vendor::whereIn('id', $ids)->get();
        return view('vendors.compare', compact('vendors'));
    }

    // Check vendor availability for a given date (AJAX)
    public function checkAvailability(Request $request, Vendor $vendor)
    {
        $request->validate(['date' => 'required|date']);

        $booked = VendorBooking::where('vendor_id', $vendor->id)
                                ->where('booking_date', $request->date)
                                ->where('status', '!=', 'cancelled')
                                ->exists();

        return response()->json(['available' => !$booked]);
    }
}