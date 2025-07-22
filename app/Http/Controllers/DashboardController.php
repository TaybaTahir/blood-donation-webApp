<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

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

        $total = [];
        $pending = [];
        $accepted = [];
        $rejected = [];
        $totalDonations = [];

        foreach (range(1, 12) as $month) {
            // Count total recipient blood requests (one per request form)
            $total[] = DB::table('blood_request_donor')
                ->whereMonth('created_at', $month)
                ->count();


            $pending[] = DB::table('blood_request_donor')
                ->whereMonth('created_at', $month)
                ->where('status', 'pending')
                ->count(); // ← this counts all rows with pending

            $accepted[] = DB::table('blood_request_donor')
                ->whereMonth('created_at', $month)
                ->where('status', ['accepted'])
                ->count(); // ← this counts all rows with accepted

            $rejected[] = DB::table('blood_request_donor')
                ->whereMonth('created_at', $month)
                ->where('status', 'rejected')
                ->count(); // ← for rejected rows

            $totalDonations[] = DB::table('donations')
                ->whereMonth('created_at', $month)
                ->where('status', 'confirmed')
                ->count();
        }

        // Daily chart for regular patient approvals
        $dailyRegularApprovals = DB::table('users')
            ->where('needs_regular', true)
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw("SUM(CASE WHEN approval_status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN approval_status = 'approved' THEN 1 ELSE 0 END) as approved")
            ->selectRaw("SUM(CASE WHEN approval_status = 'rejected' THEN 1 ELSE 0 END) as rejected")
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return view('dashboard.index', compact(
            'totalDonors',
            'maleDonors',
            'femaleDonors',
            'totalRecipients',
            'maleRecipients',
            'femaleRecipients',
            'total',
            'pending',
            'accepted',
            'rejected',
            'totalDonations',
            'dailyRegularApprovals'
        ));
    }
}
