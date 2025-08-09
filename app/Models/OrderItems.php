<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'item_id', 'item_type', 'quantity', 'price'];

    public function order()
    {
        return $this->belongsTo(Orders::class);
    }

    public function item()
    {
        return $this->morphTo();
    }

    public function carDetails()
    {
        return $this->hasOne(CarOrderDetail::class);
    }
}
