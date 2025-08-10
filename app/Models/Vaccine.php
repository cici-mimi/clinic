<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vaccine extends Model
{
    protected $fillable = [
        'name',
        'manufacturer',
        'disease_targeted',
        'dose_count',
        'interval_days',
        'age_group',
        'route',
        'form',
        'storage_temp',
        'expiry_date',
        'batch_number',
        'price',
        'stock_quantity',
        'description',
        'side_effects',
        'notes',
        'image',
        'status',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'price' => 'decimal:2',
        'dose_count' => 'integer',
        'interval_days' => 'integer',
        'stock_quantity' => 'integer',
    ];

}
