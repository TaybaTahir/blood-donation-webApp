<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Donation;
use Carbon\Carbon;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'address',
        'contact_no',
        'dob',
        'weight',
        'gender',
        'blood_group',
        'role',
        'profile_pic',
        'location_id',
        'status',
        'last_donation_date',
        'reason',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
//            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
//location
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

//Request
    public function requestsReceived(){
        return $this->belongsToMany(bloodRequest::class,'blood_request_donor','donor_id','blood_request_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function bloodRequests(){
        return $this->hasMany(BloodRequest::class, 'recipient_id');
    }

//Donation eligibility
    public function getIsEligibleAttribute()
    {
        if (!$this->last_donation_date) {
            return true; // No donations yet = eligible
        }

        $days = Carbon::parse($this->last_donation_date)->diffInDays(now());
        return $days >= 90;
    }
    
//Donation
    public function donations()
    {
        return $this->hasMany(Donation::class, 'donor_id');
    }
    
    public function receivedDonations()
    {
        return $this->hasMany(Donation::class, 'recipient_id');
    }


}
