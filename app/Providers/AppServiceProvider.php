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

    if ($user && $user->last_donation_date) {
        $lastDonation = $user->last_donation_date;
        $daysSinceLastDonation = now()->diffInDays($lastDonation);
        $eligible = $daysSinceLastDonation >= 90;
        \Log::info("Last Donation Date: " . $lastDonation);
    } else {
            $eligible = true; // No last donation date means eligible
        }

            $view->with('eligible', $eligible);
        });
    }
}