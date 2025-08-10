<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'photo',
        'first_name',
        'last_name',
        'profile',
    ];
}
