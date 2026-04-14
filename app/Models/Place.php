<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $table = 'places';

    protected $fillable = [
         'name',
        'address',
        'description',
        'category',
        'image',
        'ambiance',
        'services',
        'nearby_activities',
        'map_url',
        'opening_hours',
        'entry_fee'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}