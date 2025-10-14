<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;

class AvailableSlot extends Model
{
    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'max_bookings',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];


    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
