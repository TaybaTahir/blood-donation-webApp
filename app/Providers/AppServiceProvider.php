<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\Donation;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
public function boot(): void
{
    View::composer('*', function ($view) {
        if (Auth::check()) {
            $view->with('notifications', Auth::user()->unreadNotifications);
        } else {
            $view->with('notifications', collect()); // empty collection if not logged in
        }
    });

    View::composer('*', function ($view) { 
        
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
        $view->with(compact('eligible', 'status'));
    });
}

}