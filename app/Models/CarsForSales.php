<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarsForSales extends Model
{
    use HasFactory;
    protected $table = 'cars_for_sales';
    protected $fillable = ['car_brand_id','model','type','car_class','car_transmission','propulsion_type','engine_type',
        'engine_size','fuel_tank_capacity','fuel_type','fuel_economy','color','number_of_seats',
        'agency_warranty','number_of_cars','deposit_amount', 'price','status','Discount','offer_Status',
        'discount_value',];



    public function offersFromData()
    {
        return $this->hasOne(OffersFromData::class, 'car_for_sale_id');
    }

    public function images()
    {
        return $this->hasMany(CarForSaleImagesModel::class, 'car_id');
    }

    public function carBrand()
    {
        return $this->belongsTo(CarBrandsModel::class, 'car_brand_id', 'id');
    }

    public function comfortSpecifications()
    {
        return $this->belongsToMany(ComfortSpecificationsModel::class, 'car_for_sale_comfort', 'car_sale_id', 'comfort_id');
    }

    public function safetyMeans()
    {
        return $this->belongsToMany(SafetyMeansModel::class, 'car_for_sale_safety', 'car_sale_id', 'safety_id');
    }

    public function Technology()
    {
        return $this->belongsToMany(TechnologyModel::class, 'car_for_sale_technology', 'car_sale_id', 'technology_id');
    }

    public function exteriorEquipment()
    {
        return $this->belongsToMany(ExteriorEquipmentModel::class, 'car_for_sale_exterior_equipment', 'car_sale_id', 'exterior_equipment_id');
    }
}
