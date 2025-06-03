<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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

    // ✅ Donation Eligibility Logic
    $status = '';
    $eligible = false;

    if ($user->role == 1) {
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

    // Get total requests per month
    $totalRequests = DB::table('blood_request_donor')
    ->select(DB::raw("MONTHNAME(created_at) as month"), 'status', DB::raw('COUNT(*) as count'))
    ->groupBy(DB::raw("MONTH(created_at)"))
    ->orderBy('month', 'asc')
    ->pluck('month','count')
    ->toArray();
    dd($totalRequests);




    return view('dashboard.index', compact(
        'totalDonors',
        'maleDonors',
        'femaleDonors',
        'totalRecipients',
        'maleRecipients',
        'femaleRecipients',
        'status',
        'eligible',
        'months',
        'totalData',
        'pendingData',
        'acceptedData',
        'rejectedData',
    ));
}



}




