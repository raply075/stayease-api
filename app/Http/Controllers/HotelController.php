<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
class HotelController extends Controller
{
   public function index(Request $request)
{
    $query = Hotel::query();

    // Search nama hotel
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter kota
    if ($request->filled('city')) {
        $query->where('city', $request->city);
    }

    // Filter rating minimum
    if ($request->filled('rating')) {
        $query->where('rating', '>=', $request->rating);
    }

    // Filter harga maksimum
    if ($request->filled('price')) {
        $query->where('price', '<=', $request->price);
    }

   return $query->paginate(2);
}

    public function show(string $id)
    {
        return Hotel::findOrFail($id);
    }

  public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'city' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'rating' => 'required|integer',
        'rooms' => 'required|integer',
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $imageName = time().'.'.$request->image->extension();

    $request->image->move(public_path('images'), $imageName);

    $hotel = Hotel::create([
        'name' => $request->name,
        'city' => $request->city,
        'description' => $request->description,
        'price' => $request->price,
        'rating' => $request->rating,
        'rooms' => $request->rooms,
        'image' => $imageName,
    ]);

    return response()->json($hotel, 201);
}

   public function update(Request $request, string $id)
{
    $hotel = Hotel::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'city' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'rating' => 'required|integer',
        'rooms' => 'required|integer',
    ]);

    // Jika upload gambar baru
    if ($request->hasFile('image')) {

        // Hapus gambar lama jika ada
        $oldImage = public_path('images/' . $hotel->image);

        if (file_exists($oldImage)) {
            unlink($oldImage);
        }

        // Upload gambar baru
        $imageName = time() . '.' . $request->image->extension();

        $request->image->move(public_path('images'), $imageName);

        $hotel->image = $imageName;
    }

    $hotel->name = $request->name;
    $hotel->city = $request->city;
    $hotel->description = $request->description;
    $hotel->price = $request->price;
    $hotel->rating = $request->rating;
    $hotel->rooms = $request->rooms;

    $hotel->save();

    return response()->json([
        'message' => 'Hotel berhasil diupdate',
        'hotel' => $hotel
    ]);
}

   public function destroy(string $id)
{
    $hotel = Hotel::findOrFail($id);

    // Hapus gambar dari folder
    $imagePath = public_path('images/' . $hotel->image);

    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Hapus data hotel
    $hotel->delete();

    return response()->json([
        'message' => 'Hotel berhasil dihapus'
    ]);
}
}