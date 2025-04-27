<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodType extends Model
{
    protected $fillable = ['type', 'image', 'info'];

    protected $casts = [
        'info' => 'array',
    ];
}
