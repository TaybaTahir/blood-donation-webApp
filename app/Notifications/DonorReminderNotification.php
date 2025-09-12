<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonorReminderNotification extends Notification
{
    use Queueable;

    public $request;

    public function __construct(BloodRequest $request)
    {
        $this->request = $request;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Reminder: Blood Request Still Active')
            ->line('This is a reminder for the blood request:')
            ->line('Patient: ' . $this->request->name)
            ->line('Blood Group: ' . $this->request->blood_group)
            ->line('Needed by: ' . $this->request->needed_by)
            ->action('View Request', url('/donor/requests/' . $this->request->id));
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'donor_reminder',
            'message' => 'Reminder: Blood request for '. $this->request->name . ' still needs attention.',
            'request_id' => $this->request->id,
            'blood_group'   => $this->request->blood_group,
            'location'      => $this->request->location,
            'hospital'      => $this->request->hospital,
            'urgency'       => $this->request->urgency,
            'needed_by'     => $this->request->needed_by,
            'request_status' => $this->request->status,
            'confirmation' => $this->request->confirmation,
        ];
    }
}
