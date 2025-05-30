<?php

use App\Http\Controllers\BloodTypeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipientController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

// Registration
Route::get('/', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'register']);

// Login
Route::get('/login', [RegisterController::class, 'login'])->name('login');
Route::post('/home', [RegisterController::class, 'loginPost'])->name('loginPost');

// Logout
Route::post('logout', [RegisterController::class, 'logout'])->name('logout');

//Forgot Password
Route::get('/forgot-password', [RegisterController::class, 'forgot'])->name('password.request');
Route::post('/forgot-password', [RegisterController::class, 'sendResetLink'])->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', [RegisterController::class, 'reset'])->name('password.reset');
Route::post('/reset-password', [RegisterController::class, 'resetPassword'])->name('password.update');

// Dashboard
Route::get('/home', [DashboardController::class, 'index'])->name('home');

// Donor related
Route::get('/donor', [DonorController::class, 'index'])->name('donor');
Route::get('/donor/{id}/edit', [DonorController::class, 'edit'])->name('donor.edit');
Route::put('/donor/{id}', [DonorController::class, 'update'])->name('donor.update');
Route::delete('/donor/{id}',[DonorController::class,'destroy'])->name('donor.destroy');

// Recipient related
Route::get('/recipient', [RecipientController::class, 'index'])->name('recipient');
Route::get('/recipient/{id}/edit', [RecipientController::class, 'edit'])->name('recipient.edit');
Route::put('/recipient/{id}', [RecipientController::class, 'update'])->name('recipient.update');
Route::delete('/recipient/{id}', [RecipientController::class, 'destroy'])->name('recipient.destroy');
Route::get('/findDonors', [RecipientController::class, 'findDonors'])->name('recipients.findDonors');

//Request
Route::post('/request-form', [RequestController::class, 'showRequestForm'])->name('recipients.showRequestForm');
Route::post('/request-blood', [RequestController::class, 'submitRequest'])->name('recipients.submitRequest');
Route::get('/donation/respond/{request}/{donor}', [RequestController::class, 'handleResponse'])->name('donation.handleResponse');

//Notification
Route::match(['get', 'post'], '/notification/{id}/accept', [NotificationController::class, 'accept'])->name('notification.accept');
Route::match(['get', 'post'], '/notification/{id}/reject', [NotificationController::class, 'reject'])->name('notification.reject');
Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');


// Roles related
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::put('/roles', [RoleController::class, 'updatePermissions'])->name('roles.updatePermissions');

//Profile
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

//faq
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

//blood_types
Route::get('/types', [BloodTypeController::class, 'index'])->name('types.index');


Route::get('/donate', function () {
    return view('donate');
});

//donation history
Route::post('/donation', [DonationController::class, 'store'])->name('donation.store');
Route::post('/markReceived', [DonationController::class, 'markAsReceived'])->name('donation.markReceived');


//Re-donate
Route::get('/donate', [DonateController::class, 'create'])->name('donate.create');
Route::post('/donate', [DonateController::class, 'store'])->name('donate.store');