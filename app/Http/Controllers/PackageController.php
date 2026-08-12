<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\PackageBooking;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->get();

        if ($packages->isEmpty()) {
            // Default packages seed karo
            $this->seedPackages();
            $packages = Package::where('is_active', true)->get();
        }

        return view('packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        return view('packages.show', compact('package'));
    }

    private function seedPackages()
    {
        $packages = [
            [
                'title'       => 'Basic Package',
                'description' => 'Perfect for small events and gatherings',
                'price'       => 25000,
                'type'        => 'basic',
                'features'    => ['Venue', 'Basic Decoration', 'Photography', 'Sound System'],
                'is_active'   => true,
            ],
            [
                'title'       => 'Premium Package',
                'description' => 'Great for weddings and corporate events',
                'price'       => 75000,
                'type'        => 'premium',
                'features'    => ['Venue', 'Premium Decoration', 'Photography', 'Videography', 'Catering', 'Sound System'],
                'is_active'   => true,
            ],
            [
                'title'       => 'VIP Package',
                'description' => 'The ultimate luxury event experience',
                'price'       => 150000,
                'type'        => 'vip',
                'features'    => ['Luxury Venue', 'Premium Decoration', 'Photography', 'Videography', 'Catering', 'Security', 'DJ', 'Flower Decoration'],
                'is_active'   => true,
            ],
        ];

        foreach ($packages as $p) {
            Package::create($p);
        }
    }
    public function checkout(Package $package)
{
    return view('packages.checkout', compact('package'));
}

public function book(Request $request, Package $package)
{
    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

    $bookingRef = 'PKG-' . strtoupper(uniqid());

    // Pehle pending record banao
    $booking = PackageBooking::create([
        'user_id'    => auth()->id(),
        'package_id' => $package->id,
        'booking_reference' => $bookingRef,
        'amount'     => $package->price,
        'status'     => 'pending',
    ]);

    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => 'usd',
                'product_data' => [
                    'name' => $package->title,
                    'description' => implode(', ', $package->features),
                ],
                'unit_amount' => $package->price * 100,
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => route('packages.success', $package) . '?session_id={CHECKOUT_SESSION_ID}&booking=' . $bookingRef,
        'cancel_url'  => route('packages.index'),
    ]);

    $booking->update(['stripe_session_id' => $session->id]);

    return redirect($session->url);
}

public function success(Request $request, Package $package)
{
    $bookingRef = $request->query('booking');
    $sessionId  = $request->query('session_id');

    $booking = PackageBooking::where('booking_reference', $bookingRef)->first();

    if ($booking && $sessionId) {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $session = \Stripe\Checkout\Session::retrieve($sessionId);

            // Sirf tab paid maro jab Stripe khud confirm kare
            if ($session->payment_status === 'paid'
                && $session->id === $booking->stripe_session_id) {
                $booking->update(['status' => 'paid']);

                \App\Models\AppNotification::send(
                    $booking->user_id,
                    'Payment Successful 💳',
                    'Your payment for the "' . $package->title . '" package was successful.',
                    'bi-credit-card-fill',
                    route('packages.mine')
                );
            }
        } catch (\Exception $e) {
            // Session invalid ya expire ho gaya - status pending hi rahega
        }
    }

    // Refresh karo taake latest status view mein jaye
    $booking = $booking?->fresh();

    return view('packages.success', compact('package', 'booking'));
}
public function myPackages()
{
    $bookings = PackageBooking::where('user_id', auth()->id())
        ->where('status', 'paid')
        ->with('package')
        ->latest()
        ->get();

    return view('packages.mine', compact('bookings'));
}
}