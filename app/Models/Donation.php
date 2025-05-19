<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $table = 'donations';  // Make sure it matches your table name.

    protected $fillable = ['user_id', 'donation_date', 'blood_group', 'location', 'status'];
}
