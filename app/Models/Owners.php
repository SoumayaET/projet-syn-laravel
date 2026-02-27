<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Owners extends Model
{
    use HasFactory;

    // اسم الجدول
    protected $table = 'owners';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role'
    ];

    
}