<?php

use App\Http\Controllers\DonationController;
use App\Http\Controllers\CallbackController;

Route::get('/', function () {
    return view('donate');
});

Route::post('/donate', [DonationController::class, 'donate']);
Route::post('/callback', [CallbackController::class, 'handle']);
