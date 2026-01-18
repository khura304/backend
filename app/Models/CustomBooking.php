<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomBooking extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'destination',
        'travel_date',
        'num_travelers',
        'duration_days',
        'budget',
        'special_requirements',
        'status',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'num_travelers' => 'integer',
        'duration_days' => 'integer',
        'budget' => 'decimal:2',
    ];
}
