<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CarForRentExteriorEquipmentModel extends Pivot
{
    protected $table = 'car_for_rent_exterior_equipment';
}
