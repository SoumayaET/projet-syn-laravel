<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rooms extends Model
{
    protected $table = 'rooms';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'hotel_id',
        'room_type',
        'capacity',
        'price_per_night',
        'availability_status',
    ];

    // علاقة: الغرفة تنتمي إلى فندق
    public function hotel()
    {
        return $this->belongsTo(Hotels::class, 'hotel_id');
    }

}
