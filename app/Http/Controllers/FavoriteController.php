<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        return Favorite::with('hotel')->get();
    }

    public function store(Request $request)
    {
        $favorite = Favorite::create($request->all());

        return response()->json($favorite, 201);
    }

    public function show(Favorite $favorite)
    {
        return $favorite;
    }

    public function update(Request $request, Favorite $favorite)
    {
        $favorite->update($request->all());

        return $favorite;
    }

    public function destroy(Favorite $favorite)
    {
        $favorite->delete();

        return response()->json([
            "message" => "Favorite deleted"
        ]);
    }
}