<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'donor_id', 'recipient_id', 'blood_request_id', 'donor_confirmed_at', 'recipient_confirmed_at', 'status',
    ];



    public function donor()
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function request()
    {
        return $this->belongsTo(BloodRequest::class, 'request_id');
    }
    public function donations()
    {
        return $this->hasMany(Donation::class, 'donor_id');
    }

}
