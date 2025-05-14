<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{

    public function accept($id)
    {
        $notification = DatabaseNotification::findOrFail($id);
        $notification->markAsRead();

        // Optional: Log response, notify recipient, etc.
        return back()->with('success', 'You accepted the blood request.');
    }

    public function reject($id)
    {
        $notification = DatabaseNotification::findOrFail($id);
        $notification->delete(); // or mark as read if you want to keep it

        // Optional: Log rejection, notify recipient, etc.
        return back()->with('info', 'You rejected the blood request.');
    }

}
