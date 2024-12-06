<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarBrandsModel extends Model
{
    use HasFactory;
    protected $table = 'car_brands';
    protected $fillable = ['brand'];

    public function carsForSaleRelation()
    {
        return $this->hasMany(CarsForSales::class, 'Car_Brand_Id', 'id');
    }

    // Relationship with the car_for_rent table (One to Many)
    public function carsForRentRelation()
    {
        return $this->hasMany(carsforrent::class, 'Car_Brand_Id', 'id');
    }
}
