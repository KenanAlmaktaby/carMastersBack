<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TechnologyModel extends Model
{
    use HasFactory;
    protected $table = 'technology';
    protected $fillable = ['name'];

    public function carForSales()
    {
        return $this->belongsToMany(CarsForSales::class, 'car_for_sale_technology', 'technology_id', 'car_sale_id');
    }

    public function carForRents()
    {
        return $this->belongsToMany(carsforrent::class, 'car_for_rent_technology', 'technology_id', 'car_rent_id');
    }
}
