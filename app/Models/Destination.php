<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_url',
        'country',
        'city',
        'best_time_to_visit'
    ];

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }
}
