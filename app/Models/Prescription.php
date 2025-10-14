<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'booking_id',
        'patient_name',
        'birthdate',
        'medication',
        'strength',
        'route',
        'amount',
        'frequency',
        'why',
        'start_date',
        'end_date',
        'signature',
        'status',
        ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
}