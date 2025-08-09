<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItems extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id', 'item_id', 'item_type', 'quantity'];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function item()
    {
        return $this->morphTo();
    }

    public function carDetails()
    {
        return $this->hasOne(CarOrderDetail::class, 'cart_item_id');
    }
}
