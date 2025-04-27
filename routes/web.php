<?php

use App\Http\Controllers\BloodTypeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipientController;
use App\Http\Controllers\RegisterController;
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

// Dashboard
Route::get('/home', [DashboardController::class, 'index'])->name('home');

// Donor related
Route::get('/donor', [DonorController::class, 'index']);
Route::get('/edit-donor', [DonorController::class, 'edit']);  // changed

// Recipient related
Route::get('/recipient', [RecipientController::class, 'index']);
Route::get('/edit-recipient', [RecipientController::class, 'edit']);  // changed

// Roles related
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::put('/roles', [RoleController::class, 'updatePermissions'])->name('roles.updatePermissions');

//Profile
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

//faq
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

//blood_types
Route::get('/types', [BloodTypeController::class, 'index'])->name('types.index');


Route::get('/findDonors', function () {
    return view('findDonors');
});
Route::get('/request', function () {
    return view('request');
});
Route::get('/donate', function () {
    return view('donate');
});
