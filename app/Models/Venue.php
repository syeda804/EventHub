<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $fillable = [
        'user_id','name','category','venue_type','description','address',
        'city','area','min_capacity','max_capacity','price_per_day',
        'price_per_hour','amenities','image','rating','status'
    ];
    protected $casts = ['amenities' => 'array'];
    public function user() { return $this->belongsTo(User::class); }
    public function bookings() { return $this->hasMany(VenueBooking::class); }

    public function reviews() { return $this->morphMany(Review::class, 'reviewable'); }
    public function wishlists() { return $this->morphMany(Wishlist::class, 'wishlistable'); }

    public function getAverageRatingAttribute()
    {
        return round($this->reviews->avg('rating'), 1) ?: 0;
    }

    public function getReviewsCountAttribute()
    {
        return $this->reviews->count();
    }

    public function isWishlistedBy($userId)
    {
        return $this->wishlists()->where('user_id', $userId)->exists();
    }
}