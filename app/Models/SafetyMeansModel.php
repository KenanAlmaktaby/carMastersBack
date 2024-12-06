<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SafetyMeansModel extends Model
{
    use HasFactory;
    protected $table = 'safety_means';
    protected $fillable = ['name'];

    public function carForSales()
    {
        return $this->belongsToMany(CarsForSales::class, 'car_for_sale_safety', 'safety_id', 'car_sale_id');
    }

    public function carForRents()
    {
        return $this->belongsToMany(carsforrent::class, 'car_for_rent_safety', 'safety_id', 'car_rent_id');
    }
}
