<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

// Show all rooms
Route::get('/', [BookingController::class, 'index']);

// Show booking form
Route::get('/book/{id}', [BookingController::class, 'book']);

// Store booking
Route::post('/book', [BookingController::class, 'store']);
