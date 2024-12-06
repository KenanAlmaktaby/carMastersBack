<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffersFromData extends Model
{
   
    protected $table = 'offers_from_data';
    protected $fillable = ['car_for_sale_id','offer_Status'];




    
    public function carForSale()
{
    return $this->belongsTo(CarsForSales::class, 'car_for_sale_id');
}
}

