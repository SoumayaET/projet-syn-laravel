<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $table = 'hotels';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'name',
        'address',
        'stars',
        'phone',
        'image',
        'description',
        'room_types',
        'amenities',
        'facilities',
        'nearby_activities',
        'map_url'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة: الفندق ينتمي إلى وجهة (Destination)
    // public function destination()
    // {
    //     return $this->belongsTo(Destinations::class, 'destination_id');
    // }

    // // علاقة: الفندق ينتمي إلى مالك (Owner)
    // public function owner()
    // {
    //     return $this->belongsTo(Owners::class, 'owner_id');
    // }

    // // علاقة: الفندق لديه عدة غرف
    // public function rooms()
    // {
    //     return $this->hasMany(Rooms::class, 'hotel_id');
    // }

}
