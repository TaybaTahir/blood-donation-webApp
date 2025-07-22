<?php

namespace App\Console\Commands;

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
        $recipients = User::where('needs_regular', true)
            ->where('approval_status', 'approved')
            ->whereDate('needed_date', now()->addDays(2)->toDateString())
            ->get();

        foreach ($recipients as $recipient) {
            if (strtolower($recipient->status) !== 'pending') {
                $recipient->status = 'pending';
                $recipient->save();
            }

            $this->notifyNearbyDonors($recipient);

            if ($recipient->needs_frequency) {
                $recipient->needed_date = Carbon::parse($recipient->needed_date)->addDays($recipient->needs_frequency);
                $recipient->save();
            }
        }
    }

    private function notifyNearbyDonors(User $recipient)
    {

        $bloodRequest = BloodRequest::create([
            'recipient_id' => $recipient->id,
            'name'         => $recipient->name,
            'blood_group'  => $recipient->blood_group,
            'needed_by'    => $recipient->needed_date,
            'urgency'      => 'High',
            'contact_no'   => $recipient->contact_no,
            'reason'       => $recipient->reason ?? 'Regular transfusion',
            'location'     => $recipient->location->city ?? 'Unknown',
            'hospital'     => $recipient->hospital ?? 'Not Provided',
        ]);

        $donors = User::where('role', 1)
            ->where('blood_group', $recipient->blood_group)
            ->where(function ($query) {
                $query->whereNull('last_donated_at') // never donated
                ->orWhere('last_donated_at', '<=', now()->subDays(90)); // eligible again
            })
            ->whereRaw("ST_Distance_Sphere(POINT(longitude, latitude), POINT(?, ?)) <= ?", [
                $recipient->longitude,
                $recipient->latitude,
                30000
            ])->get();


        if ($donors->isEmpty()) {
            $donors = User::where('role', 1)
                ->where('blood_group', $recipient->blood_group)
                ->where(function ($query) {
                    $query->whereNull('last_donated_at')
                        ->orWhere('last_donated_at', '<=', now()->subDays(90));
                })
                ->whereRaw("ST_Distance_Sphere(POINT(longitude, latitude), POINT(?, ?)) <= ?", [
                    $recipient->longitude,
                    $recipient->latitude,
                    50000
                ])->get();
        }
        if ($donors->isEmpty()) {
            $recipient->notify(new NoDonorFoundNotification($bloodRequest));
        }
        foreach ($donors as $donor) {
            $bloodRequest->donors()->attach($donor->id, ['status' => 'pending']);
            $donor->notify(new RegularBloodRequestMail($bloodRequest));
        }
        \Log::info("Recipient {$recipient->name} scheduled for {$recipient->needed_date}");

        if ($donors->isEmpty()) {
            \Log::warning("No donors found for recipient {$recipient->name}");
        } else {
            foreach ($donors as $donor) {
                \Log::info("Notifying donor {$donor->name} for recipient {$recipient->name}");
            }
        }
    }
}
