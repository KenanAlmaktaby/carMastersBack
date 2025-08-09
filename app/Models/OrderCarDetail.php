<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderCarDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_item_id',
        'birth_date',
        'place_of_birth',
        'national_id',
        'id_front_face',
        'id_back_face',
        'driving_license',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItems::class,'order_item_id');
    }
}
