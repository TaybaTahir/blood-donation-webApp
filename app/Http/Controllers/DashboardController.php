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
        $donor = Donation::where('donor_id', $user->id)->latest('donor_confirmed_at')->first();
        if ($donor && $donor->donor_confirmed_at) {
            $lastDonationDate = Carbon::parse($donor->donor_confirmed_at);
            $daysSinceLastDonation = Carbon::now()->diffInRealDays($lastDonationDate);

            $waitingPeriod = 90; 
            $eligible = $daysSinceLastDonation >= $waitingPeriod;
        } else {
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

}
