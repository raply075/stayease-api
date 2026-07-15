<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Menampilkan semua review
    public function index(Request $request)
{
    $query = Review::with('user');

    if ($request->hotel_id) {
        $query->where('hotel_id', $request->hotel_id);
    }

    return response()->json(
        $query->latest()->get()
    );
}

    // Menyimpan review baru
    public function store(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
        ]);

        $review = Review::create([
            'user_id' => auth()->id(),
            'hotel_id' => $request->hotel_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'message' => 'Review berhasil ditambahkan',
            'review' => $review,
        ], 201);
    }

    // Menampilkan detail review
    public function show(Review $review)
    {
        return response()->json($review->load('user'));
    }

    // Update review
    public function update(Request $request, Review $review)
{
    if ($review->user_id !== auth()->id()) {
        return response()->json([
            'message' => 'Unauthorized'
        ], 403);
    }

    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string',
    ]);

    $review->update([
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);

    return response()->json([
        'message' => 'Review berhasil diupdate',
        'review' => $review,
    ]);
}

    // Hapus review
    public function destroy(Review $review)
{
    if ($review->user_id !== auth()->id()) {
        return response()->json([
            'message' => 'Unauthorized'
        ], 403);
    }

    $review->delete();

    return response()->json([
        'message' => 'Review berhasil dihapus'
    ]);
}
}