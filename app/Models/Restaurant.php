<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $table = 'restaurants';

    protected $fillable = [
         'name',
        'address',
        'cuisine',
        'phone',
        'image',
        'description',
        'ambiance',
        'services',
        'specialties',
        'nearby_activities',
        'map_url'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}