<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CarsForSales extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cars_for_sales';
    protected $fillable = ['Car_Brand_Id','Model','Type','Car_Class','Car_Transmission','Propulsion_Type','Engine_Type',
        'Engine_Size','Fuel_Tank_Capacity','Fuel_Type','Fuel_Economy','Number_Of_Seats',
        'Agency_warranty','Number_Of_Cars','Deposit_Amount', 'Price','Discount','offer_Status'];



    public function carForSaleColorsRelation()
    {
        return $this->belongsToMany(Colors::class, 'car_colors', 'car_id', 'color_id')->withPivot('quantity');
    }

    public function offersFromData()
    {
        return $this->hasOne(OffersFromData::class, 'car_for_sale_id');
    }

    public function carBrand()
    {
        return $this->belongsTo(CarBrandsModel::class, 'Car_Brand_Id', 'id');
    }

    // relation with comfort specifications table
    public function comfortSpecifications()
    {
        return $this->belongsToMany(ComfortSpecificationsModel::class, 'car_for_sale_comfort', 'car_sale_id', 'comfort_id');
    }

    // relation with safety means table
    public function safetyMeans()
    {
        return $this->belongsToMany(SafetyMeansModel::class, 'car_for_sale_safety', 'car_sale_id', 'safety_id');
    }

    // relation with technology table
    public function Technology()
    {
        return $this->belongsToMany(TechnologyModel::class, 'car_for_sale_technology', 'car_sale_id', 'technology_id');
    }

    // relation with exterior equipment table
    public function exteriorEquipment()
    {
        return $this->belongsToMany(ExteriorEquipmentModel::class, 'car_for_sale_exterior_equipment', 'car_sale_id', 'exterior_equipment_id');
    }
}
