<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cafe extends Model
{
    protected $table = 'cafes';

    protected $fillable = [
        'name',
        'address',
        'type',
        'phone',
        'image',
        'description',
        'ambiance',
        'services',
        'nearby_activities',
        'map_url'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}