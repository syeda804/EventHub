<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'user_id', 'title', 'description', 'category',
        'venue', 'event_date', 'event_time', 'ticket_price',
        'capacity', 'booked_seats', 'banner_image', 'status', 'ticket_type'
    ];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function bookings()
   {
    return $this->hasMany(Booking::class);
   }

   public function isFullyBooked()
   {  
    return $this->booked_seats >= $this->capacity;
   }
}