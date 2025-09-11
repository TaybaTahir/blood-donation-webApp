<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\CustomAdminNotification;
use App\Notifications\DonationResponseMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class NotificationController extends Controller
{
    protected function getUserFromToken(Request $request)
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return null;
        }

        $token = substr($authHeader, 7);
        $parts = explode('|', $token);
        if (count($parts) !== 2) return null;

        $tokenId = $parts[0];
        $plainToken = $parts[1];

        $record = DB::table('personal_access_tokens')
            ->where('id', $tokenId)
            ->where('token', hash('sha256', $plainToken))
            ->first();

        return $record ? User::find($record->tokenable_id) : null;
    }

    //Notification Page view
    public function index(Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login')->with('error', 'Please log in');
        }

        $unread = $user->unreadNotifications;
        $read = $user->readNotifications;

        $notifications = $user->notifications()->latest()->get();

        $requestIds = $notifications->pluck('data.request_id')->filter()->unique();

        $pivotStatuses = DB::table('blood_request_donor')
            ->whereIn('blood_request_id', $requestIds)
            ->where('donor_id', $user->id)
            ->pluck('status', 'blood_request_id');

        if ($request->expectsJson()) {
            return response()->json([
                'unread' => $unread,
                'read' => $read,
            ]);
        }

        return view('notifications.index', compact('unread', 'read','notifications','pivotStatuses'));
    }

    //Accept Request by Donor
    public function accept(string $notificationId, Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        $notification = $user->notifications()->findOrFail($notificationId);
        $requestId = $notification->data['request_id'];

        $bloodRequest = BloodRequest::findOrFail($requestId);
        $bloodRequest->donors()->updateExistingPivot($user->id, ['status' => 'accepted']);
        $notification->markAsRead();

        $recipient = $bloodRequest->recipient;
        $recipient->notify(new DonationResponseMail($bloodRequest, $user, 'accepted'));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Request accepted.']);
        }

        return back()->with('success', 'You have accepted the request.');
    }

    //Reject Request by Donor

    public function reject(string $notificationId, Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        $notification = $user->notifications()->findOrFail($notificationId);
        $requestId = $notification->data['request_id'];

        $bloodRequest = BloodRequest::findOrFail($requestId);
        $bloodRequest->donors()->updateExistingPivot($user->id, ['status' => 'rejected']);
        $notification->markAsRead();

        $recipient = $bloodRequest->recipient;
        $recipient->notify(new DonationResponseMail($bloodRequest, $user, 'rejected'));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Request rejected.']);
        }

        return back()->with('info', 'You rejected the request.');
    }

    //Mark Notification as Read
    public function markAsRead(string $id, Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        $notification = $user->notifications()->findOrFail($id);
        $notification->markAsRead();

        return $request->expectsJson()
            ? response()->json(['message' => 'Notification marked as read.'])
            : back()->with('success', 'Notification marked as read.');
    }

    //Mark all Notifications as Read

    public function markAllAsRead(Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        $user->unreadNotifications->markAsRead();

        return $request->expectsJson()
            ? response()->json(['message' => 'All notifications marked as read.'])
            : back()->with('success', 'All notifications marked as read.');
    }

    //Show Custom Notification page to Admin
    public function showNotificationForm(){
        $users = User::all();
        return view('dashboard.admin_notification', compact('users'));
    }

    //Send Custom Notification

    public function customNotification(Request $request)
    {
        $validated = $request->validate([
            'message'   => 'required|string',
            'target'    => 'required|string',
            'user_ids'  => 'required_if:target,specific|array',
            'user_ids.*'=> 'exists:users,id',
        ]);

        $message = $validated['message'];

        switch ($validated['target']) {
            case 'all':
                $users = User::all();
                break;

            case 'donors':
                $users = User::role('1')->get(); // adjust to your role names/logic
                break;

            case 'recipients':
                $users = User::role('2')->get(); // adjust
                break;

            case 'specific':
                $users = User::whereIn('id', $validated['user_ids'])->get();
                break;

            default:
                $users = collect();
        }

        if ($users->isNotEmpty()) {
            Notification::send($users, new CustomAdminNotification($message));
        }

        return back()->with('success', 'Notification sent.');
    }
}
