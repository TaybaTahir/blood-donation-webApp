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
        return (new MailMessage)
            ->subject('Urgent Blood Donation Needed')
            ->greeting("Hello {$notifiable->name},")
            ->line("Someone nearby urgently needs your help.")
            ->line("Blood Group: {$this->request->blood_group}")
            ->line("Location: {$this->request->location}")
            ->line("Urgency: {$this->request->urgency}")
            ->line("Needed By: {$this->request->needed_by}")
            ->line("Recipient: {$this->request->recipient_name}")
            ->line("Contact: {$this->request->contact_no}")
            ->line("Reason: {$this->request->reason}")
            ->action('Respond Now', url('/login')) // or custom route to view request
            ->line('Thank you for being a lifesaver!');
    }

    // Data stored in the notifications table
    public function toArray($notifiable)
    {
        return [
            'blood_group' => $this->request->blood_group,
            'location' => $this->request->location,
            'urgency' => $this->request->urgency,
            'needed_by' => $this->request->needed_by,
            'recipient_name' => auth()->user()->name,
        ];
    }
}
