<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fruit extends Model
{
    protected $fillable = [
        'fruit_name',
        'category',
        'price',
        'stock',
        'availability',
        'description'
    ];

    // set availability depending on stocks on create or update
    protected static function booted()
    {
        $setAvailability = function (Fruit $fruit) {
            $fruit->availability = $fruit->stock > 0 ? 'Available' : 'Out of Stock';
        };

        static::creating($setAvailability);
        static::updating($setAvailability);
    }
}
