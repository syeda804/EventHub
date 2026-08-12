<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'user_id','business_name','category','description',
        'phone','location','city','area','price_from','portfolio_image',
        'rating','events_completed','status'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function bookings() { return $this->hasMany(VendorBooking::class); }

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

    public function getBadgesAttribute()
    {
        $badges = [];

        if ($this->status === 'approved') {
            $badges[] = ['label' => 'Verified Vendor', 'icon' => 'bi-patch-check-fill', 'color' => '#0d6efd'];
        }
        if ($this->reviews_count >= 3 && $this->average_rating >= 4.5) {
            $badges[] = ['label' => 'Top Rated', 'icon' => 'bi-star-fill', 'color' => '#f5a623'];
        }
        if ($this->events_completed >= 20) {
            $badges[] = ['label' => 'Premium', 'icon' => 'bi-gem', 'color' => '#e94560'];
        }

        return $badges;
    }
}