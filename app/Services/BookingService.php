<?php

namespace App\Services;

use App\Models\Booking;

class BookingService
{
    public function fetchBookingWithSlot($id)
    {
        return Booking::with('availableSlot')->findOrFail($id);
    }
}