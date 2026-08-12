<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VendorBooking extends Model
{
    protected $fillable = ['vendor_id','user_id','event_id','booking_date','price','status'];
    public function vendor() { return $this->belongsTo(Vendor::class); }
    public function user() { return $this->belongsTo(User::class); }
}