<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotels extends Model
{
    protected $table = 'hotels';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'name',
        'address',
        'stars',
        'phone',
        'image',
        // 'destination_id',
        // 'owner_id',
    ];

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
