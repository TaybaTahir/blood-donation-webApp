<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['city'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

}
