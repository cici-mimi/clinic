<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoapNote extends Model
{
    protected $fillable = [
        'patient_id',
        'subjective',
        'objective',
        'assessment',
        'plan',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}