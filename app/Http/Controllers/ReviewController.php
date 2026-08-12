<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\Vendor;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'reviewable_type' => 'required|in:venue,vendor',
            'reviewable_id'   => 'required|integer',
            'rating'          => 'required|integer|min:1|max:5',
            'comment'         => 'nullable|string|max:1000',
        ]);

        $modelClass = $request->reviewable_type === 'venue' ? Venue::class : Vendor::class;
        $model = $modelClass::findOrFail($request->reviewable_id);

        $existing = Review::where('user_id', auth()->id())
                          ->where('reviewable_id', $model->id)
                          ->where('reviewable_type', $modelClass)
                          ->first();

        if ($existing) {
            $existing->update([
                'rating'  => $request->rating,
                'comment' => $request->comment,
            ]);
            $message = 'Your review has been updated!';
        } else {
            Review::create([
                'user_id'         => auth()->id(),
                'reviewable_id'   => $model->id,
                'reviewable_type' => $modelClass,
                'rating'          => $request->rating,
                'comment'         => $request->comment,
            ]);
            $message = 'Thanks for your review!';
        }

        // Keep the static rating column in sync (used on card listings)
        $avg = $model->reviews()->avg('rating');
        $model->update(['rating' => round($avg, 1)]);

        return back()->with('success', $message);
    }

    public function destroy(Review $review)
    {
        if ($review->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $model = $review->reviewable;
        $review->delete();

        if ($model) {
            $avg = $model->reviews()->avg('rating');
            $model->update(['rating' => round($avg ?? 0, 1)]);
        }

        return back()->with('success', 'Review deleted.');
    }
}
