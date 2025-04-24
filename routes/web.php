<?php

use App\Http\Controllers\DonorController;
use App\Http\Controllers\RecipientController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;


Route::get('/', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'register']);

//Login
Route::get('/login', [RegisterController::class, 'login'])->name('login');  // This is the login route
Route::post('/home', [RegisterController::class, 'loginPost'])->name('loginPost');

//logout
Route::post('logout', [RegisterController::class, 'logout'])->name('logout');

Route::get('/home', function () {
    return view('/home');
});
Route::get('/types', function () {
    return view('/types');
});
Route::get('/faq', function () {
    return view('/faq');
});
Route::get('/findDonors', function () {
    return view('/findDonors');
});
Route::get('/request', function () {
    return view('/request');
});

Route::get('/profile', function () {
    return view('profile.index');
});
Route::get('/donate', function () {
    return view('donate');
});
Route::get('/donor', [DonorController::class, 'index']);
Route::get('/edit', [DonorController::class, 'edit']);

Route::get('/recipient', [RecipientController::class, 'index']);
Route::get('/edit', [RecipientController::class, 'edit']);


Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::put('/roles', [RoleController::class, 'updatePermissions'])->name('roles.updatePermissions');

