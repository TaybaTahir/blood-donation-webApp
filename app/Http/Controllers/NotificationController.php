<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\DonationResponseMail;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $unread = $user->unreadNotifications;
        $read = $user->readNotifications;

        return view('notifications.index', compact('unread', 'read'));
}

    public function accept(string $notificationId)
    {
        $donor = auth()->user();
        $notification = $donor->notifications()->findOrFail($notificationId);
        $requestId = $notification->data['request_id'];

        $bloodRequest = BloodRequest::findOrFail($requestId);
        $bloodRequest
            ->donors()
            ->updateExistingPivot($donor->id, ['status' => 'accepted']);

        $notification->markAsRead();

        $recipient = $bloodRequest->recipient;
        $recipient->notify(new DonationResponseMail($bloodRequest, $donor, 'accepted'));

        return back()->with('success', 'You have accepted the request.');
    }

    public function reject(string $notificationId)
    {
        $donor = auth()->user();
        $notification = $donor->notifications()->findOrFail($notificationId);

        $requestId = $notification->data['request_id'];
        $bloodRequest = BloodRequest::findOrFail($requestId);

        $bloodRequest
            ->donors()
            ->updateExistingPivot($donor->id, ['status' => 'rejected']);

        $notification->markAsRead();

        $recipient = $bloodRequest->recipient;
        $recipient->notify(new DonationResponseMail($bloodRequest, $donor, 'rejected'));

        return back()->with('info', 'You rejected the request.');
    }
    
    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();

        return redirect()->route('notifications.index')->with('success', 'All notifications marked as read.');
    }



}
