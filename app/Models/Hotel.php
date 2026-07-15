<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'city',
        'description',
        'price',
        'rating',
        'image',
        'rooms',
    ];
    public function reviews()
{
    return $this->hasMany(Review::class);
}
}