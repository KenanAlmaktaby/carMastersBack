<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CarForRentComfortModel extends Pivot
{
    protected $table = 'car_for_rent_comfort';
}
