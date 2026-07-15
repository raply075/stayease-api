<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\User;
use App\Models\Booking;
use App\Models\Favorite;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_hotels' => Hotel::count(),
            'total_users' => User::count(),
            'total_bookings' => Booking::count(),
            'total_favorites' => Favorite::count(),
        ]);
    }
}