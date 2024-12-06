<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    use HasFactory;


    protected $table = 'orders';
    protected $fillable = ['Driving certificate','Price_After_Modification','start_date_rent','start_date_rent', 'car_id', 'user_id'];



    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
public function car_for_rent()
{
    return $this->belongsTo(carsforrent::class, 'car_id');
}

}
