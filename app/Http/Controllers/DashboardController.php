<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Stats for admin or general dashboard (role 0)
        $totalDonors = User::where('role', '1')->count();
        $maleDonors = User::where('role', '1')->where('gender', 'Male')->count();
        $femaleDonors = User::where('role', '1')->where('gender', 'Female')->count();

        $totalRecipients = User::where('role', '2')->count();
        $maleRecipients = User::where('role', '2')->where('gender', 'Male')->count();
        $femaleRecipients = User::where('role', '2')->where('gender', 'Female')->count();

        // Eligibility logic for donors (role 1)
        $eligible = null;
        $donor = null;

        if ($user && $user->role == '1') {
            $donor = Donation::where('user_id', $user->id)->latest('donation_date')->first();

            if ($donor) {
                $lastDonationDate = Carbon::parse($donor->donation_date);
                // Using diffInRealDays for fractional day calculation
                $daysSinceLastDonation = Carbon::now()->diffInRealDays($lastDonationDate);
                
                // Debug log - uncomment for debugging
                // \Log::info("User ID {$user->id} last donation date: {$lastDonationDate}, days since last donation: {$daysSinceLastDonation}");

                $waitingPeriod = 90; // days needed between donations
                $eligible = $daysSinceLastDonation >= $waitingPeriod;
            } else {
                // No prior donation means eligible
                $eligible = true;
            }
        }

        return view('dashboard.index', compact(
            'totalDonors',
            'maleDonors',
            'femaleDonors',
            'totalRecipients',
            'maleRecipients',
            'femaleRecipients',
            'donor',
            'eligible'
        ));
    }

    // Optional: Separate dashboard method for home or redirect
    public function dashboard()
    {
        $user = Auth::user();
        $latestDonation = Donation::where('user_id', $user->id)->latest('donation_date')->first();

        // Eligibility check for the home dashboard
        $eligible = null;
        if ($user && $user->role == '1') {
            if ($latestDonation) {
                $lastDonationDate = Carbon::parse($latestDonation->donation_date);
                $daysSinceLastDonation = Carbon::now()->diffInRealDays($lastDonationDate);
                $waitingPeriod = 90;
                $eligible = $daysSinceLastDonation >= $waitingPeriod;
            } else {
                $eligible = true;
            }
        }

        return view('home', [
            'donor' => $latestDonation,
            'user' => $user,
            'eligible' => $eligible,
        ]);
    }
}
