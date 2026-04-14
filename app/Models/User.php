<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Cafe;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Models\Place;
use App\Models\Trip;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // علاقة مع الكافيهات
    public function cafes()
    {
        return $this->hasMany(Cafe::class);
    }

    // علاقة مع الفنادق
    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    // علاقة مع المطاعم
    public function restaurants()
    {
        return $this->hasMany(Restaurant::class);
    }

    // علاقة مع الأماكن
    public function places()
    {
        return $this->hasMany(Place::class);
    }

    // علاقة مع الرحلات
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}