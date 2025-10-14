<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'birthday',
        'age',
        'sex',
        'contact_number',
        'address',
    ];

    public function soapNotes()
    {
        return $this->hasMany(SoapNote::class);
    }
}

