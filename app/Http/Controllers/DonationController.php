<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user(); // donor
        $bloodRequest = BloodRequest::findOrFail($request->input('request_id'));

        Donation::create([
            'user_id' => $user->id,
            'request_id' => $bloodRequest->id,
            'recipient_id' => $bloodRequest->recipient_id,
            'donation_date' => now(),
            'blood_group' => $user->blood_group,
            'location_id' => $user->location_id,
            'status' => 'Donated'
        ]);

        return redirect()->back()->with('success', 'Donation recorded!');
    }
}
