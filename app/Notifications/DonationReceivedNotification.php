<?php

namespace App\Notifications;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class DonationReceivedNotification extends Notification
{
    use Queueable;

    public $id;

    protected $donation;

    /**
     * @param $donation
     */
    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
        $this->id = Str::uuid()->toString(); // ✅ Generate a unique ID for the notification
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'donation_received',
            'donation_id' => $this->donation->id,
            'name' => $this->donation->recipient->name ?? 'Unknown',
            'blood_group' => $this->donation->recipient->blood_group ?? 'Unknown',
        ];
    }
}
