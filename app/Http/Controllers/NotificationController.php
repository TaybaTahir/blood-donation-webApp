<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\DonationResponseMail;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function accept(string $notificationId)
    {
        $donor = auth()->user();
        $notification = $donor->notifications()->findOrFail($notificationId);

        // 1) pull request ID from payload
        $requestId = $notification->data['blood_request_id'];

        // 2) update pivot table status
        $bloodRequest = BloodRequest::findOrFail($requestId);
        $bloodRequest
            ->donors()
            ->updateExistingPivot($donor->id, ['status' => 'accepted']);

        // 3) mark the notification read
        $notification->markAsRead();

        // 4) notify the **recipient**
        $recipient = $bloodRequest->recipient; // assuming your BloodRequest model has recipient() relationship
        $recipient->notify(new DonationResponseMail($bloodRequest, $donor, 'accepted'));

        return back()->with('success', 'You have accepted the request.');
    }

    public function reject(string $notificationId)
    {
        $donor = auth()->user();
        $notification = $donor->notifications()->findOrFail($notificationId);

        $requestId = $notification->data['blood_request_id'];
        $bloodRequest = BloodRequest::findOrFail($requestId);

        $bloodRequest
            ->donors()
            ->updateExistingPivot($donor->id, ['status' => 'rejected']);

        $notification->markAsRead();

        $recipient = $bloodRequest->recipient;
        $recipient->notify(new DonationResponseMail($bloodRequest, $donor, 'rejected'));

        return back()->with('info', 'You rejected the request.');
    }
}
