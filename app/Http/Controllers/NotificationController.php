<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\DonationResponseMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        if ($request->expectsJson()) {
            return response()->json([
                'unread' => $unread,
                'read' => $read,
            ]);
        }

        return view('notifications.index', compact('unread', 'read'));
    }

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
}
