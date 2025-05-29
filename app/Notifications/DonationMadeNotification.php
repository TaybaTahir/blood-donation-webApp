<?php
namespace App\Notifications;

use App\Models\Donation;
use Illuminate\Notifications\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Str;


class DonationMadeNotification extends Notification
{
    use Queueable;

    public $id;

    protected $donation;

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
            'type' => 'donation_made',
            'donation_id' => $this->donation->id,
            'name' => $this->donation->donor->name ?? 'Unknown',
            'blood_group' => $this->donation->donor->blood_group ?? 'Unknown',
        ];
    }

}
