<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Carbon\Carbon;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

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
        'required_units',
        'needs_regular',
        'medical_report',
        'hospital',
        'approval_status',
        'need_frequency',
        'needed_date'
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
    protected $casts = [
        'password' => 'hashed',
        'needed_date' => 'datetime',
        'last_donation_date' => 'datetime',
        'dob' => 'date',
    ];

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

    public static function findDonors($bloodGroup, $latitude, $longitude, $radius = 20)
    {
        $dateThreshold = Carbon::now()->subDays(90)->toDateString();

        $query = self::where('role', 1)
            ->where('status', 'pending')
            ->where(function ($q) use ($dateThreshold) {
                $q->whereDate('last_donation_date', '<=', $dateThreshold)
                    ->orWhereNull('last_donation_date');
            });

        if ($bloodGroup) {
            $query->where('blood_group', $bloodGroup);
        }

        if ($latitude && $longitude) {
            $haversine = "(6371 * acos(
            cos(radians(?)) *
            cos(radians(latitude)) *
            cos(radians(longitude) - radians(?)) +
            sin(radians(?)) *
            sin(radians(latitude))
        ))";

            $query->select('*')
                ->selectRaw("$haversine AS distance", [$latitude, $longitude, $latitude])
                ->having('distance', '<=', $radius)
                ->orderBy('distance');
        }

        return $query->get();
    }



}
