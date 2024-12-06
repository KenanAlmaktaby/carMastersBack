<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarForSaleOrders extends Model
{
    use HasFactory;
    protected $table = 'car_for_sale_orders';
    protected $fillable = ['user_id','car_color_id','total_price','deposit_amount','remaining_amount',
        'front_face_of_id_image', 'back_face_of_id_image','father_name','mother_name','place_of_birth','date_of_birth',
        'national_number', 'registration','registration_number'];

    public function order_statuses()
    {
        return $this->belongsToMany(Status::class, 'car_statuses','car_sale_id', 'status_id');
    }
    public function user_relation(){

    }
}
