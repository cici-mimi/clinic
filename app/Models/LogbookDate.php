<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogbookDate extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',     // the logbook date
        'weekday',  // the day of the week
    ];

    // Relationship: a date has many logbook entries
    public function logEntries()
    {
        return $this->hasMany(Logbook::class, 'logbook_date_id', 'id'); 
        // logbook_date_id in Logbook points to id in this table
    }
}
