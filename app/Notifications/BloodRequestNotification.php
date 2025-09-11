<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BloodRequestNotification extends Notification
{
    use Queueable;

    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    // Define the channels: Email + Database
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    // Email notification content
    public function toMail($notifiable)
    {
        // Passing the request and the notifiable user to the Blade view
        return (new MailMessage)
            ->subject('Urgent Blood Donation Needed')
            ->markdown('emails.request_email', [
                'notifiable' => $notifiable,
                'request' => $this->request
            ]);
    }

    // Data stored in the notifications table
    public function toArray($notifiable)
    {
        return [
            'type' => 'donor_request',
            'request_id'    => $this->request->id,
            'blood_group'   => $this->request->blood_group,
            'location'      => $this->request->location,
            'hospital'      => $this->request->hospital,
            'urgency'       => $this->request->urgency,
            'needed_by'     => $this->request->needed_by,
            'request_status' => $this->request->status,
            'confirmation' => $this->request->confirmation,
            'recipient_name'=> optional($this->request->recipient)->name ?? 'Unknown Recipient',
        ];
    }

}
