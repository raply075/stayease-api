<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
{
    return Booking::with(['user', 'hotel'])->get();
}

    public function store(Request $request)
    {
        $booking = Booking::create($request->all());

        return response()->json($booking,201);
    }

    public function show($id)
{
    $booking = Booking::with(['hotel','user'])->findOrFail($id);

    return response()->json($booking);
}
public function updateStatus(Request $request, $id)
{
    $booking = Booking::findOrFail($id);

    $booking->status = $request->status;

    $booking->save();

    return response()->json([
        "message" => "Status berhasil diubah"
    ]);
}

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return response()->json([
            "message"=>"Booking deleted"
        ]);
    }
}