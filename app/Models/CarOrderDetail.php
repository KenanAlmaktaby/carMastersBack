<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarOrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_item_id',
        'birth_date',
        'place_of_birth',
        'national_id',
        'id_front_face',
        'id_back_face',
        'driving_license',
    ];


    public function cartItem()
    {
        return $this->belongsTo(CartItems::class, 'cart_item_id');
    }

    public function car()
    {
        return $this->hasOneThrough(
            CarsForSales::class,
            OrderItems::class,
            'id', // Foreign key on OrderItems table
            'id', // Foreign key on CarsForSales table
            'order_item_id', // Local key on CarOrderDetails table
            'item_id' // Local key on OrderItems table
        )->where('order_items.item_type', CarsForSales::class);
    }
}
