<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\DonationMadeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user(); // donor
        $bloodRequest = BloodRequest::findOrFail($request->input('request_id'));

        // Update pivot table status
        $user->requestsReceived()->updateExistingPivot($bloodRequest->id, ['status' => 'donated']);

        // Optionally update user's donation_date or status
        $user->last_donation_date = now();
        $user->status            = 'Donated';
        $user->save();



        // Record donation in Donation table
        $donation = Donation::create([
            'user_id' => $user->id,
            'request_id' => $bloodRequest->id,
            'recipient_id' => $bloodRequest->recipient_id,
            'donation_date' => now(),
            'blood_group' => $user->blood_group,
            'location_id' => $user->location_id,
            'status' => 'Donated'
        ]);

        // Send notification to recipient user (assuming recipient_id is user id)
        $recipientUser = User::find($bloodRequest->recipient_id);

        if ($recipientUser) {
            $recipientUser->notify(new DonationMadeNotification($donation));
        }

        return redirect()->back()->with('success', 'Donation recorded and recipient notified!');
    }
}
