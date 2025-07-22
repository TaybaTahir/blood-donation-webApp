<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\Cache;
use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\NoDonorFoundNotification;
use App\Notifications\RegularBloodRequestMail;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CheckRegularBlood extends Command
{
    protected $signature = 'app:check-regular-blood';
    protected $description = 'Notify donors about regular blood needs';

    public function handle()
    {
        $now = now();

        $recipients = User::where('needs_regular', true)
            ->where('approval_status', 'approved')
            ->whereDate('needed_date', $now->copy()->addDays(2)->toDateString())
            ->get();

        foreach ($recipients as $recipient) {
            if (strtolower($recipient->status) !== 'pending') {
                $recipient->status = 'pending';
                $recipient->save();
            }

            [$donorsCount, $bloodRequest] = $this->notifyNearbyDonors($recipient);

//            if ($now->hour >= 23 && $donorsCount < $recipient->required_units) {
            if ($now->EqualTo($now->copy()->setTime(14, 35)) && $donorsCount < $recipient->required_units) {
                $cacheKey = 'no_donor_notification_sent_' . $recipient->id . '_' . $now->toDateString();

                if (!Cache::has($cacheKey)) {
                    $recipient->notify(new NoDonorFoundNotification($bloodRequest, $donorsCount));

                    if ($recipient->need_frequency) {
                        $recipient->needed_date = Carbon::parse($recipient->needed_date)
                            ->addDays($recipient->need_frequency);
                        $recipient->save();
                    }

                    Cache::put($cacheKey, true, now()->endOfDay());
                }
            }
        }
    }

    /**
     * Notify nearby eligible donors for a recipient.
     * Returns an array: [number_of_donors_notified, BloodRequest|null]
     */
    private function notifyNearbyDonors(User $recipient): array
    {
        // Try donors within 30 km radius
        $donors = User::where('role', 1)
            ->where('blood_group', $recipient->blood_group)
            ->where(function ($query) {
                $query->whereNull('last_donation_date')
                    ->orWhere('last_donation_date', '<=', now()->subDays(90));
            })
            ->whereRaw("ST_Distance_Sphere(POINT(longitude, latitude), POINT(?, ?)) <= ?", [
                $recipient->longitude,
                $recipient->latitude,
                30000
            ])
            ->limit($recipient->required_units * 3) // extra donors to cover skips
            ->get();

        // If none found, try 100 km radius
        if ($donors->isEmpty()) {
            $donors = User::where('role', 1)
                ->where('blood_group', $recipient->blood_group)
                ->where(function ($query) {
                    $query->whereNull('last_donation_date')
                        ->orWhere('last_donation_date', '<=', now()->subDays(90));
                })
                ->whereRaw("ST_Distance_Sphere(POINT(longitude, latitude), POINT(?, ?)) <= ?", [
                    $recipient->longitude,
                    $recipient->latitude,
                    100000
                ])
                ->limit($recipient->required_units * 3)
                ->get();
        }

        if ($donors->isEmpty()) {
            \Log::warning("No donors found for recipient {$recipient->name}");
            return [0, null];
        }

        $neededDate = $recipient->needed_date->toDateString();

        // Filter out donors already requested for this needed_date with pending status
        $availableDonors = $donors->filter(function ($donor) use ($neededDate) {
            return !$donor->requestsReceived()
                ->where('blood_request_donor.status', 'pending')
                ->whereDate('blood_requests.needed_by', $neededDate)
                ->exists();
        })->take($recipient->required_units);

        if ($availableDonors->isEmpty()) {
            \Log::warning("No available donors for recipient {$recipient->name}");
            return [0, null];
        }

        // Create the blood request
        $bloodRequest = BloodRequest::create([
            'recipient_id'   => $recipient->id,
            'name'           => $recipient->name,
            'blood_group'    => $recipient->blood_group,
            'needed_by'      => $recipient->needed_date,
            'urgency'        => 'High',
            'contact_no'     => $recipient->contact_no,
            'reason'         => $recipient->reason ?? 'Regular transfusion',
            'location'       => $recipient->location->city ?? 'Unknown',
            'required_units' => $recipient->required_units,
            'hospital'       => $recipient->hospital ?? 'Not Provided',
        ]);

        // Attach donors and send notifications
        foreach ($availableDonors as $donor) {
            $bloodRequest->donors()->attach($donor->id, ['status' => 'pending']);
            $donor->notify(new RegularBloodRequestMail($bloodRequest));
        }

        \Log::info("Found {$availableDonors->count()} donors for recipient {$recipient->name}");

        return [$availableDonors->count(), $bloodRequest];
    }
}
