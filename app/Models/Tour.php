<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $fillable = [
        'destination_id',
        'title',
        'slug',
        'price',
        'duration_days',
        'start_date',
        'max_travelers',
        'description',
        'itinerary',
        'inclusions',
        'exclusions',
        'features',
        'image_url',
        'is_featured'
    ];

    protected $casts = [
        'itinerary' => 'json',
        'inclusions' => 'json',
        'exclusions' => 'json',
        'features' => 'json',
        'price' => 'decimal:2',
        'is_featured' => 'boolean'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
