<?php

namespace App\Http\Controllers;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ This line is required
use Carbon\Carbon;


class DonateController extends Controller
{

    public function create()
    {
        $user = auth()->user();

        // Optional logic for eligibility and status (example logic)
        $status = '';
        $eligible = false;

        if ($user->role == 1) { // only for donors
            if (!$user->last_donation_date) {
                $status = 'You have not donated yet. You are eligible to donate.';
                $eligible = true;
            } else {
                $lastDonation = Carbon::parse($user->last_donation_date);
                $nextEligibleDate = $lastDonation->copy()->addDays(90);
                $today = Carbon::now();

                if ($today->greaterThanOrEqualTo($nextEligibleDate)) {
                    $status = 'You are eligible to donate again.';
                    $eligible = true;
                } else {
                    $status = 'Not eligible until ' . $nextEligibleDate->toDateString();
                    $eligible = false;
                }
            }
        }

        return view('donate.index', compact('user', 'eligible', 'status'));
    }




    public function store(Request $request)
    {
        $user = Auth::user();

        // Validate user inputs (you can keep your validation rules here)
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'contact_no' => 'required',
            'dob' => 'required|date',
            'blood_group' => 'required',
            'weight' => 'nullable|numeric',
            'last_donation_date' => 'nullable|date',
            'location_id' => 'required|exists:locations,id',
            'health_confirmed' => 'required|accepted',
        ]);

        // Update user profile
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'contact_no' => $request->contact_no,
            'blood_group' => $request->blood_group,
            'dob' => $request->dob,
            'weight' => $request->weight,
            'location_id' => $request->location_id,
            'last_donation_date' => now(),
            'status' => 'pending',
        ]);



        return redirect()->route('home')->with('success', 'You are now again eligible to donate');
    }




}
