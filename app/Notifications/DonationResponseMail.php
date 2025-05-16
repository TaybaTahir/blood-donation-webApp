<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\BloodRequest;
use App\Models\User;

class DonationResponseMail extends Notification
{
    use Queueable;

    public $id; // <-- Needed by Laravel Notification system

    protected BloodRequest $bloodRequest;
    protected User $donor;
    protected string $response;

    public function __construct(BloodRequest $bloodRequest, User $donor, string $response)
    {
        $this->bloodRequest = $bloodRequest;
        $this->donor = $donor;
        $this->response = $response;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $actionText = $this->response === 'accepted' ? 'View Donor Details' : 'See Other Donors';

        return (new MailMessage)
            ->subject("Blood Request Response")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your request  was **{$this->response}** by {$this->donor->name}.")
            ->line('Thank you for using our service.');
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'recipient_update',
            'request_id' => $this->bloodRequest->id,
            'donor_id' => $this->donor->id,
            'donor_name' => $this->donor->name,
            'response' => $this->response,
            'message' => "{$this->donor->name} has {$this->response} your request.",
        ];
    }
}
