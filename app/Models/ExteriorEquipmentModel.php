<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExteriorEquipmentModel extends Model
{
    use HasFactory;
    protected $table = 'exterior_equipment';
    protected $fillable = ['name'];

    public function carForSales()
    {
        return $this->belongsToMany(CarsForSales::class, 'car_for_sale_exterior_equipment', 'exterior_equipment_id', 'car_sale_id');
    }

    public function carForRents()
    {
        return $this->belongsToMany(carsforrent::class, 'car_for_rent_exterior_equipment', 'exterior_equipment_id', 'car_rent_id');
    }
}
