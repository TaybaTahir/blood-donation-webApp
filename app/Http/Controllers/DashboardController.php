<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // ✅ required for middleware() method
use App\Models\Donation;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\BloodRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        $totalDonors = User::where('role', '1')->count();
        $maleDonors = User::where('role', '1')->where('gender', 'Male')->count();
        $femaleDonors = User::where('role', '1')->where('gender', 'Female')->count();
        $totalRecipients = User::where('role', '2')->count();
        $maleRecipients = User::where('role', '2')->where('gender', 'Male')->count();
        $femaleRecipients = User::where('role', '2')->where('gender', 'Female')->count();

        // ✅ Donation Eligibility Logic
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


        $total = [];
        $pending = [];
        $accepted = [];
        $rejected = [];
        $totalDonations = [];

        foreach (range(1, 12) as $month) {
            $total[] = DB::table('blood_requests')
                ->whereMonth('created_at', $month)
                ->count();

            $pending[] = DB::table('blood_request_donor')
                ->whereMonth('created_at', $month)
                ->where('status', 'pending')
                ->count();

            $accepted[] = DB::table('blood_request_donor')
                ->whereMonth('created_at', $month)
                ->where('status', 'accepted')
                ->count();

            $rejected[] = DB::table('blood_request_donor')
                ->whereMonth('created_at', $month)
                ->where('status', 'rejected')
                ->count();
            $totalDonations[] = DB::table('donations')
                ->whereMonth('created_at', $month)
                ->where('status', 'confirmed')
                ->count();
        }
        return view('dashboard.index', compact(
            'totalDonors',
            'maleDonors',
            'femaleDonors',
            'totalRecipients',
            'maleRecipients',
            'femaleRecipients',
            'status',
            'eligible',
            'total', 'pending', 'accepted', 'rejected',
            'totalDonations'

        ));

    }


}
