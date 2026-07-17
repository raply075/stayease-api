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

// Hotel dapat dilihat tanpa login
Route::apiResource('hotels', HotelController::class)->only([
    'index',
    'show'
]);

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
    Route::put('/change-password', [AuthController::class, 'changePassword']);
    Route::delete('/account', [AuthController::class, 'destroyAccount']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Hotel (hanya create, update, delete)
    Route::apiResource('hotels', HotelController::class)->except([
        'index',
        'show'
    ]);

    // Booking
    Route::apiResource('bookings', BookingController::class);
    Route::put('/bookings/{id}/status', [BookingController::class, 'updateStatus']);

    // Favorite
    Route::apiResource('favorites', FavoriteController::class);

    // Review
    Route::apiResource('reviews', ReviewController::class);

    // User Management
    Route::get('/users', [UserController::class, 'index']);
    Route::put('/users/{id}/role', [UserController::class, 'updateRole']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
});