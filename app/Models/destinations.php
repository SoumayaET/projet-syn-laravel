<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destinations extends Model
{
    use HasFactory;

    // اسم الجدول
    protected $table = 'profs';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'name',
        'location',
        'description',
        'image_url',
        'category',

    ];

    
}