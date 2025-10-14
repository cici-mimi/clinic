<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AvailableSlot;
use App\Models\User;

class Booking extends Model
{
    // Allow mass assignment for these fields (add all patient and admin-only fields)
    protected $fillable = [
        'user_id',
        'prescription_id',
        'available_slot_id',
        'status',
        'first_name',
        'last_name',
        'sex',
        'birthday',
        'age',
        'contact_number',
        'address',
        'height',
        'weight',
        'findings',
        'chief_complaint',
    ];

    // Casts for date/time fields
    protected $casts = [
        'birthday' => 'date',
    ];

    // Each booking belongs to one available slot
    public function availableSlot()
    {
        return $this->belongsTo(AvailableSlot::class);
    }

    // // Each booking belongs to one user (nullable)
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    // Helper method: Check if the slot is full by counting existing bookings for the slot
    public function slotIsFull()
    {
        if (!$this->availableSlot) {
            return false; // No slot assigned
        }

        // Count current bookings for the slot
        $currentBookingsCount = Booking::where('available_slot_id', $this->availableSlot->id)
            ->where('status', 'approved') // or count all statuses except canceled? Adjust as needed
            ->count();

        return $currentBookingsCount >= $this->availableSlot->max_bookings;
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

        public function user()
    {
        return $this->belongsTo(User::class);
    }

}
