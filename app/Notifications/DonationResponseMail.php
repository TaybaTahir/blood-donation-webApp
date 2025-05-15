<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\BloodRequest;
use App\Models\User;

class DonationResponseMail extends Mailable
{
    use Queueable, SerializesModels;

    protected BloodRequest $bloodRequest;
    protected User         $donor;
    protected string       $response;

    /**
     * @param  BloodRequest  $bloodRequest
     * @param  User          $donor
     * @param  string        $response
     */
    public function __construct(BloodRequest $bloodRequest, User $donor, string $response)
    {
        $this->bloodRequest = $bloodRequest;
        $this->donor        = $donor;
        $this->response     = $response;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $actionText = $this->response === 'accepted'
            ? 'View Donor Details'
            : 'See Other Donors';

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject("Your blood request was {$this->response}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your request (ID: {$this->bloodRequest->id}) was **{$this->response}** by {$this->donor->name}.")
            ->action($actionText, url("/blood-requests/{$this->bloodRequest->id}"))
            ->line('Thank you for using our service.');
    }

    public function toArray($notifiable)
    {
        return [
            'request_id'    => $this->request->id,       // ← add this line
            'donor_id'   => $this->donor->id,
            'donor_name' => $this->donor->name,
            'response'   => $this->response,
            'message'    => "Donor {$this->donor->name} has {$this->response} your request (ID: {$this->bloodRequest->id}).",
        ];
    }
}
