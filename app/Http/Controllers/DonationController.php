<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\BloodRequest;
use App\Notifications\DonationReceivedNotification;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DonationMadeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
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

    public function store(Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }
        \Log::info('User trying to donate:', ['user_id' => $user->id]);

        $bloodRequest = BloodRequest::findOrFail($request->input('request_id'));
        $requests = $user->requestsReceived()->wherePivot('status', 'accepted')->get();

        $donation = Donation::firstOrCreate(
            [
                'donor_id' => $user->id,
                'recipient_id' => $bloodRequest->recipient_id,
                'blood_request_id' => $bloodRequest->id,
            ],
            [
                'donor_id' => $user->id,
                'recipient_id' => $bloodRequest->recipient_id,
                'blood_request_id' => $bloodRequest->id,
                'donor_confirmed_at' => now(),
                'status' => 'partial',
            ]
        );

        $donation->donor_confirmed_at = now();

        if ($donation->donor_confirmed_at && $donation->recipient_confirmed_at) {
            $donation->status = 'confirmed';
        } else {
            $donation->status = 'partial';
        }
        $donation->save();

        $admins = User::where('role', 0)->get();

        $user->status = 'Donated';
        $user->last_donation_date = now();
        $user->save();
        Notification::send($admins, new DonationMadeNotification($donation));

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 200,
                'message' => 'Donation marked as Donated',
            ]);
        }

        return redirect()->back()->with('success', 'Donation marked as Donated.');
    }


    public function markAsReceived(Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }
        \Log::info('User trying to donate:', ['user_id' => $user->id]);


        $donorId = $request->input('donor_id');
        $requestId = $request->input('request_id');

        $donation = Donation::where('donor_id', $donorId)
            ->where('blood_request_id', $requestId)
            ->first();

        if (!$donation) {
            return redirect()->back()->with('error', 'Donation not found.');
        }
        $donation->recipient_confirmed_at = now();

        if ($donation->donor_confirmed_at && $donation->recipient_confirmed_at) {
            $donation->status = 'confirmed';
        } else {
            $donation->status = 'partial';
        }


        $donation->save();
        $admins = User::where('role', 0)->get();
        $user->status = 'Received';
        $user->save();
        Notification::send($admins, new DonationReceivedNotification($donation));


        if ($request->expectsJson()) {
            return response()->json([
                'status' => 200,
                'message' => 'Donation marked as Donated',
            ]);
        }


        return redirect()->back()->with('success', 'Donation marked as received.');
    }


}
