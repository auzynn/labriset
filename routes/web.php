<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\GoogleController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])
->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])
->name('auth.google.callback');

Route::get('/{any}', function () {
    return view('welcome'); // Atau view utama Vue Anda
})->where('any', '.*');