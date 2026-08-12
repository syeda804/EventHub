<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\Vendor;
use App\Models\Package;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    private function resolveModelClass($type)
    {
        return match ($type) {
            'venue'   => Venue::class,
            'vendor'  => Vendor::class,
            'package' => Package::class,
            default   => null,
        };
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'type' => 'required|in:venue,vendor,package',
            'id'   => 'required|integer',
        ]);

        $modelClass = $this->resolveModelClass($request->type);
        $model = $modelClass::findOrFail($request->id);

        $existing = Wishlist::where('user_id', auth()->id())
                            ->where('wishlistable_id', $model->id)
                            ->where('wishlistable_type', $modelClass)
                            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
        } else {
            Wishlist::create([
                'user_id'           => auth()->id(),
                'wishlistable_id'   => $model->id,
                'wishlistable_type' => $modelClass,
            ]);
            $status = 'added';
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => $status]);
        }

        return back()->with('success', $status === 'added' ? 'Added to wishlist!' : 'Removed from wishlist.');
    }

    public function index()
    {
        $wishlists = Wishlist::where('user_id', auth()->id())
                             ->with('wishlistable')
                             ->latest()
                             ->get()
                             ->filter(fn ($w) => $w->wishlistable !== null);

        $venues   = $wishlists->filter(fn ($w) => $w->wishlistable_type === Venue::class)->pluck('wishlistable');
        $vendors  = $wishlists->filter(fn ($w) => $w->wishlistable_type === Vendor::class)->pluck('wishlistable');
        $packages = $wishlists->filter(fn ($w) => $w->wishlistable_type === Package::class)->pluck('wishlistable');

        return view('wishlist.index', compact('venues', 'vendors', 'packages'));
    }
}
