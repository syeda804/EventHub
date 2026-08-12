<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = ['title','description','price','features','type','is_active'];
    protected $casts = ['features' => 'array'];

    public function wishlists() { return $this->morphMany(Wishlist::class, 'wishlistable'); }

    public function isWishlistedBy($userId)
    {
        return $this->wishlists()->where('user_id', $userId)->exists();
    }
}