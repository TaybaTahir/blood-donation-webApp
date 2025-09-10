<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class BloodRequest extends Model
{
    use Notifiable;
    protected $fillable = [
        'recipient_id',
        'blood_group',
        'needed_by',
        'urgency',
        'reason',
        'contact_no',
        'name',
        'required_units',
        'location',
        'hospital',
        'confirmation',
        'status',
        'cancelled_by',
        'cancel_reason',
    ];

    // Donors attached to the request (many-to-many)
    public function donors()
    {
        return $this->belongsToMany(User::class, 'blood_request_donor', 'blood_request_id', 'donor_id')->withPivot('status')
            ->withTimestamps();
    }

    // Optional: Who created the request
    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

}
