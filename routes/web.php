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
use App\Http\Controllers\RoleController;
use App\Http\Controllers\switchRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/login', [RegisterController::class, 'login'])->name('login');
Route::post('/login', [RegisterController::class, 'loginPost'])->name('loginPost');
Route::post('/logout', [RegisterController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [RegisterController::class, 'forgot'])->name('password.request');
Route::post('/forgot-password', [RegisterController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [RegisterController::class, 'reset'])->name('password.reset');
Route::post('/reset-password', [RegisterController::class, 'resetPassword'])->name('password.update');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/home', [DashboardController::class, 'index'])->name('home');

    // Donor
    Route::get('/donor', [DonorController::class, 'index'])->name('donor');
    Route::get('/donor/{id}/edit', [DonorController::class, 'edit'])->name('donor.edit');
    Route::put('/donor/{id}', [DonorController::class, 'update'])->name('donor.update');
    Route::delete('/donor/{id}',[DonorController::class,'destroy'])->name('donor.destroy');

    // Recipient
    Route::get('/recipient', [RecipientController::class, 'index'])->name('recipient');
    Route::get('/recipient/{id}/edit', [RecipientController::class, 'edit'])->name('recipient.edit');
    Route::put('/recipient/{id}', [RecipientController::class, 'update'])->name('recipient.update');
    Route::delete('/recipient/{id}', [RecipientController::class, 'destroy'])->name('recipient.destroy');
    Route::match(['get', 'post'], '/findDonors', [RecipientController::class, 'findDonors'])->name('recipients.findDonors');

    //Approval
    Route::get('/recipient/approve/{id}', [RecipientController::class, 'approve'])->name('recipient.approve');
    Route::get('/recipient/reject/{id}', [RecipientController::class, 'reject'])->name('recipient.reject');

    // Request
    Route::match(['get', 'post'],'/request-form', [RequestController::class, 'showRequestForm'])->name('recipients.showRequestForm');
    Route::post('/request-blood', [RequestController::class, 'submitRequest'])->name('recipients.submitRequest');
    Route::get('/donation/respond/{request}/{donor}', [RequestController::class, 'handleResponse'])->name('donation.handleResponse');

    // Notifications
    Route::match(['get', 'post'], '/notification/{id}/accept', [NotificationController::class, 'accept'])
        ->where('id', '[0-9a-fA-F\-]+')
        ->name('notification.accept');

    Route::match(['get', 'post'], '/notification/{id}/reject', [NotificationController::class, 'reject'])
        ->where('id', '[0-9a-fA-F\-]+')
        ->name('notification.reject');

    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::get('/admin_notification', [NotificationController::class, 'showNotificationForm'])->name('admin_notification');
    Route::post('/admin/send-notification', [NotificationController::class, 'customNotification'])->name('admin.send.notification');

    // Roles
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::put('/roles', [RoleController::class, 'updatePermissions'])->name('roles.updatePermissions');
    Route::post('/switch-role', [switchRoleController::class, 'switch'])->name('role.switch');
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // FAQs
    Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

    // Blood Types
    Route::get('/types', [BloodTypeController::class, 'index'])->name('types.index');

    // Donations
    Route::get('/requests', [DonationController::class, 'index'])->name('requests.index');
    Route::delete('/requests/{id}', [DonationController::class, 'destroy'])->name('requests.destroy');
    Route::post('/blood-requests/{bloodRequest}/cancel', [DonationController::class, 'cancelRequest'])
        ->name('blood-requests.cancel')
        ->middleware('auth');

    Route::post('/blood-requests/{bloodRequest}/donors/{donor}/cancel', [DonationController::class, 'cancelForDonor'])
        ->name('blood-requests.cancel.donor')
        ->middleware('auth');
    Route::post('/requests/{id}/remind', [DonationController::class, 'remindDonors']) ->name('requests.remind');
    Route::match(['get', 'post'],'/donation', [DonationController::class, 'store'])->name('donation.store');
    Route::post('/markReceived', [DonationController::class, 'markAsReceived'])->name('donation.markReceived');
});
