<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DonationResponseMail extends Mailable
{
    use Queueable, SerializesModels;

    public $donor;
    public $response;
    public $request;

    public function __construct($donor, $response, $request)
    {
        $this->donor = $donor;
        $this->response = $response;
        $this->request = $request;
    }
    public function via($notifiable)
    {
        return ['database,email']; // Only stored in DB
    }

    public function build()
    {
        return $this->subject("Donor {$this->response}ed your blood request")
            ->view('emails.response_notification');
    }


    public function toArray($notifiable)
    {
        return [
            'donor_name'   => $this->donor->name,
            'response'     => $this->response,
            'contact_no'   => $this->donor->contact_no,
            'request_id'   => $this->request->id,
        ];
    }
}
