<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class requestCancelNotification extends Notification
{
    use Queueable;

    public $bloodRequest;
    public $cancel_reason;    /**
     * Create a new notification instance.
     */
    public function __construct($bloodRequest, $cancel_reason = null)
    {
        $this->bloodRequest = $bloodRequest;
        $this->cancel_reason = $cancel_reason;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Blood Donation Request Cancelled')
            ->line('A blood request you were linked to has been cancelled.')
            ->line('Reason: '.($this->bloodRequest->cancel_reason ?: 'No reason given'))
            ->line('Thank you for supporting blood donation!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'request_cancel',
            'message' => 'The blood request you were notified about has been cancelled',
            'cancel_reason' => $this->bloodRequest->cancel_reason,
            'request_id'  => $this->bloodRequest->id,
        ];
    }
}
