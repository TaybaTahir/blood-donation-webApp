<?php

namespace App\Http\Controllers;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ This line is required
use Carbon\Carbon;


class DonateController extends Controller
{

    public function index()
    {
$user = Auth::user();
        $status = '';
        $eligible = false;

        if ($user && $user->role == 1) { // only for donors
            if (!$user->last_donation_date) {
                $status = 'You have not donated yet. You are eligible to donate.';
                $eligible = true;
            } else {
                $lastDonation = Carbon::parse($user->last_donation_date);
                $nextEligibleDate = $lastDonation->copy()->addDays(90);
                $today = Carbon::now();

                if ($today->greaterThanOrEqualTo($nextEligibleDate)) {
                    $status = 'Eligible to donate';
                    $eligible = true;
                } else {
                    $status = 'Not eligible to donate until ' . $nextEligibleDate->toDateString();
                    $eligible = false;
                }
            }
        }
        // Pass variables to view here
        
        return view('donate.index');
    }





public function store(Request $request)
{
     $user = Auth::user();

        // Eligibility check
        if ($user->last_donation_date) {
            $lastDonation = Carbon::parse($user->last_donation_date);
            $nextEligible = $lastDonation->addDays(90);

            if (now()->lt($nextEligible)) {
                return back()->with('error', 'You are not eligible to donate again until ' . $nextEligible->toDateString());
            }
        }

    // Validate form input
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'contact_no' => 'required|string',
        'dob' => 'required|date',
        'blood_group' => 'required|string',
        'weight' => 'nullable|numeric|min:45',
        'location_id' => 'required|exists:locations,id',
        'health_confirmed' => 'required|accepted',
    ]);

    // Update user data
    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'contact_no' => $request->contact_no,
        'dob' => $request->dob,
        'blood_group' => $request->blood_group,
        'weight' => $request->weight,
        'location_id' => $request->location_id,
        'last_donation_date' => $request->last_donation_date,
        'status' => 'pending', // or 'eligible'
    ]);

    return redirect()->route('home')->with('success', 'Thank you! Your donation information has been updated.');
}





}
