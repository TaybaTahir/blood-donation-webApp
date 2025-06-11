<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('vendor.pagination.paginate');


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

                if ($user->status !== 'Pending') {
                    $user->status = 'Pending';
                    $user->save();
                }
            } else {
                $lastDonation = Carbon::parse($user->last_donation_date);
                $nextEligibleDate = $lastDonation->copy()->addDays(90);
                $today = Carbon::now();

                if ($today->greaterThanOrEqualTo($nextEligibleDate)) {
                    $status = 'Eligible';
                    $eligible = true;

                    // ✅ Update status if needed
                    if ($user->status !== 'Pending') {
                        $user->status = 'Pending';
                        $user->save();
                    }
                } else {
                    $status = 'Not eligible';
                    $eligible = false;
                }
            }
        }

        $view->with(compact('eligible', 'status'));
    });
}

}