<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CarForSaleComfortModel extends Pivot
{
    protected $table = 'car_for_sale_comfort';
}
