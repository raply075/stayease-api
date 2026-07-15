<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Hotels
    Route::apiResource('hotels', HotelController::class);

    // Booking
    Route::apiResource('bookings', BookingController::class);
    Route::put('/bookings/{id}/status', [BookingController::class, 'updateStatus']);

    // Favorite
    Route::apiResource('favorites', FavoriteController::class);

    // User Management
    Route::get('/users', [UserController::class, 'index']);
    Route::put('/users/{id}/role', [UserController::class, 'updateRole']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
    Route::put('/change-password', [AuthController::class, 'changePassword']);
    Route::apiResource('reviews', ReviewController::class);

Route::delete('/account', [AuthController::class, 'destroyAccount']);

Route::post('/logout-all', [AuthController::class, 'logoutAll']);
});