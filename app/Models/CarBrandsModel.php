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
        return $this->hasMany(CarsForSales::class, 'car_brand_id', 'id');
    }

}
