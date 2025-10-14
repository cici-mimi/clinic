<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'age',
        'phone_number',
        'address',
        'logbook_date_id',
        'date',
    ];

    // Relationship: this logbook entry belongs to a specific date
    public function logbookDate()
    {
        return $this->belongsTo(LogbookDate::class, 'logbook_date_id');
    }

    // SOAP notes tied to this visit
    public function visitNotes()
    {
        return $this->hasMany(SoapNote::class, 'logbook_id');
    }

    // SOAP notes tied to this person across visits
    public function soapNotes()
    {
        return $this->hasMany(SoapNote::class, 'patient_id');
    }
}
