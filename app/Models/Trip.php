<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $table = 'trips';

    protected $fillable = [
        'name',
        'departure',
        'duration',
        'price',
        'description',
        'image',
        'activities',
        'services',
        'map_url'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}