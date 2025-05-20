<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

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

        $donor = null;
        if ($user && $user->role == '1') {
            $donor = Donation::where('user_id', $user->id)->latest('donation_date')->first();
        }

        return view('dashboard.index', compact(
            'totalDonors',
            'maleDonors',
            'femaleDonors',
            'totalRecipients',
            'maleRecipients',
            'femaleRecipients',
                    'donor' // 👈 Make sure this is passed

        ));
    }
    public function dashboard(){
        $user = Auth::user();
        $latestDonation = Donation::where('user_id', $user->id)->latest('donation_date')->first();
        return view('home', [
            'donor' => $latestDonation,
            'user' => $user,
        ]);    }
}
