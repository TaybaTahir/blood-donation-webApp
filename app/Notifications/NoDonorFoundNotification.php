<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NoDonorFoundNotification extends Notification
{
    use Queueable;

    protected ?BloodRequest $bloodRequest;
    protected int $foundCount;

    /**
     * Create a new notification instance.
     */
    public function __construct(?BloodRequest $bloodRequest = null, int $foundCount = 0)
    {
        $this->bloodRequest = $bloodRequest;
        $this->foundCount = $foundCount;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $date = $this->bloodRequest?->needed_by->format('F j, Y') ?? 'your scheduled date';

        $message = new MailMessage();
        $message->subject('Blood Donor Availability Update')
            ->greeting('Hello ' . $notifiable->name . ',');

        if ($this->foundCount === 0) {
            $message->line("Unfortunately, we couldn't find any matching donors near your location for your regular blood request scheduled on $date.");
        } else {
            $message->line("We found only {$this->foundCount} donor(s) out of {$this->bloodRequest->required_units} required for your blood request on $date.");
        }

        return $message->line('Thank you for trusting our Blood Donation Service.');
    }

    /**
     * Get the array representation of the notification (for database).
     */
    public function toArray($notifiable): array
    {
        $date = $this->bloodRequest?->needed_by->format('F j, Y') ?? 'your scheduled date';

        return [
            'type' => 'no_donors_found',
            'message' => $this->foundCount === 0
                ? "No matching donors found for your request on $date."
                : "Only {$this->foundCount} donor(s) found out of {$this->bloodRequest->required_units} for your request on $date.",
        ];
    }
}
