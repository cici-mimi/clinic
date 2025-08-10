<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'name',
        'generic_name',
        'description',
        'strength',
        'form',
        'route',
        'manufacturer',
        'price',
        'stock_quantity',
        'status',
    ];

}
