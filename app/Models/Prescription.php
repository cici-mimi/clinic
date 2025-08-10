<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;
    protected $fillable = [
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
        'status'
    ];
}
