<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class book_car_for_rent extends Model
{
    protected $table = 'book_car_for_rent';
    protected $fillable = ['Driving_certificate','National_identity','Price_After_Modification','start_date_rent','end_date_rent', 'car_id', 'user_id'];



    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function car_for_rent()
    {
        return $this->belongsTo(carsforrent::class, 'car_id');
    }
}
