<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get total donors count
        $totalDonors = User::where('role', '1')->count();

        // Get male donors count
        $maleDonors = User::where('role', '1')
            ->where('gender', 'Male')
            ->count();

        // Get female donors count
        $femaleDonors = User::where('role', '1')
            ->where('gender', 'Female')
            ->count();

        // Get total recipients count
     $totalRecipients = User::where('role', '2')->count();

        // Get male recipients count
        $maleRecipients = User::where('role', '2')
            ->where('gender', 'Male')
            ->count();

        // Get female recipients count
        $femaleRecipients = User::where('role', '2')
            ->where('gender', 'Female')
            ->count();

        return view('dashboard.index', compact(
            'totalDonors',
            'maleDonors',
            'femaleDonors',
            'totalRecipients',
            'maleRecipients',
            'femaleRecipients'
        ));
    }
}
