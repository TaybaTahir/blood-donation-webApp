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
    public function store(Request $request)
    {
        $user = Auth::user();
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
        // Send notification to all admins
        Notification::send($admins, new DonationMadeNotification($donation));
        return redirect()->back()->with('success', 'Donation marked as Donated.');
    }



    public function markAsReceived(Request $request)
    {
        $user = Auth::user(); 

        $donorId = $request->input('donor_id');
        $requestId = $request->input('request_id');

        $donation = Donation::where('donor_id', $donorId)
            ->where('blood_request_id', $requestId)
            ->first();

        if (!$donation) {
            return redirect()->back()->with('error', 'Donation not found.');
        }
// In markAsReceived()
        $donation->recipient_confirmed_at = now();

        if ($donation->donor_confirmed_at && $donation->recipient_confirmed_at) {
            $donation->status = 'confirmed';
        } else {
            $donation->status = 'partial';
        }
        $donation->save();


        $donation->save();
        $admins = User::where('role', 0)->get();
        $user->status = 'Received';
        $user->save();
        Notification::send($admins, new DonationReceivedNotification($donation));
        return redirect()->back()->with('success', 'Donation marked as received.');
    }


}
