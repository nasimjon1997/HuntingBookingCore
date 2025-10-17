<?php

use App\Http\Controllers\Api\GuideController;
use App\Http\Controllers\Api\HuntingBookingController;
use Illuminate\Support\Facades\Route;

Route::get('/guides', [GuideController::class, 'index']);
Route::post('/bookings', [HuntingBookingController::class, 'store']);