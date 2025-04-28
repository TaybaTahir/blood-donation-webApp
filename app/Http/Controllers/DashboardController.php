<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDonors = User::where('role', '1')->count();

        $maleDonors = User::where('role', '1')
            ->where('gender', 'Male')
            ->count();

        $femaleDonors = User::where('role', '1')
            ->where('gender', 'Female')
            ->count();

     $totalRecipients = User::where('role', '2')->count();

        $maleRecipients = User::where('role', '2')
            ->where('gender', 'Male')
            ->count();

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
