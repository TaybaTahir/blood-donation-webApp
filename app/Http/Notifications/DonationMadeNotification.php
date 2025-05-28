<?php

namespace App\Http\Notifications;
use App\Models\Donation;
use Illuminate\Notifications\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Str;
class DonationMadeNotification
{
    protected $donation;

    public function __construct($donation)
    {
        $this->donation = $donation;
    }

    public function via($notifiable)
    {
        return ['mail']; // Send notification via email
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Donation Alert')
            ->line('A new donation has been made.')
            ->line('Donor: ' . $this->donation->user->name)
            ->line('Donation Date: ' . $this->donation->donation_date)
            ->line('Blood Group: ' . $this->donation->blood_group)
            ->line('Location: ' . $this->donation->location);
    }

}
