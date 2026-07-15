<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        Hotel::insert([
            [
                'name' => 'Grand Luxury Hotel',
                'city' => 'Bali',
                'description' => 'Luxury hotel with ocean view.',
                'price' => 850000,
                'rating' => 5,
                'image' => 'hotel1.jpg',
                'rooms' => 20,
            ],
            [
                'name' => 'Ocean Paradise',
                'city' => 'Lombok',
                'description' => 'Beautiful beach resort.',
                'price' => 950000,
                'rating' => 5,
                'image' => 'hotel2.jpg',
                'rooms' => 15,
            ],
            [
                'name' => 'Mountain View Resort',
                'city' => 'Bandung',
                'description' => 'Cold weather and mountain scenery.',
                'price' => 700000,
                'rating' => 4,
                'image' => 'hotel3.jpg',
                'rooms' => 18,
            ],
            [
                'name' => 'City Business Hotel',
                'city' => 'Jakarta',
                'description' => 'Perfect for business travelers.',
                'price' => 1200000,
                'rating' => 5,
                'image' => 'hotel4.jpg',
                'rooms' => 40,
            ],
            [
                'name' => 'Sunset Villa',
                'city' => 'Yogyakarta',
                'description' => 'Private villa with swimming pool.',
                'price' => 1500000,
                'rating' => 5,
                'image' => 'hotel5.jpg',
                'rooms' => 10,
            ],
        ]);
    }
}