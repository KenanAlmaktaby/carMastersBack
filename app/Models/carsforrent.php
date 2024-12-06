<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class carsforrent extends Model
{
    protected $table = 'carsforrents';
    protected $fillable = ['Image','Car_Brand_Id','Model','Type','Car_Class','Color','Car_Transmission','Propulsion_Type',
    'Engine_Size','Fuel_Type','Mileage','Number_Of_Seats','registration_plate','Number_For_Rented_Time','Price','price_type'];



    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function bookcarforrent()
    {
        return $this->hasMany(book_car_for_rent::class);
    }

    public function carBrand()
    {
        return $this->belongsTo(CarBrandsModel::class, 'Car_Brand_Id', 'id');
    }

    // relation with comfort specifications table
    public function comfortSpecifications()
    {
        return $this->belongsToMany(ComfortSpecificationsModel::class, 'car_for_rent_comfort', 'car_rent_id', 'comfort_id');
    }

    // relation with safety means table
    public function safetyMeans()
    {
        return $this->belongsToMany(SafetyMeansModel::class, 'car_for_rent_safety', 'car_rent_id', 'safety_id');
    }

    // relation with technology table
    public function Technology()
    {
        return $this->belongsToMany(TechnologyModel::class, 'car_for_rent_technology', 'car_rent_id', 'technology_id');
    }

    // relation with exterior equipment table
    public function exteriorEquipment()
    {
        return $this->belongsToMany(ExteriorEquipmentModel::class, 'car_for_rent_exterior_equipment', 'car_rent_id', 'exterior_equipment_id');
    }
}
