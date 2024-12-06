<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComfortSpecificationsModel extends Model
{
    use HasFactory;
    protected $table = 'comfort_specifications';
    protected $fillable = ['name'];

    public function carForSales()
    {
        return $this->belongsToMany(CarsForSales::class, 'car_for_sale_comfort', 'comfort_id', 'car_sale_id');
    }

    public function carForRents()
    {
        return $this->belongsToMany(carsforrent::class, 'car_for_rent_comfort', 'comfort_id', 'car_rent_id');
    }
}
