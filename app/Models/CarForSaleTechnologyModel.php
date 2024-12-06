<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CarForSaleTechnologyModel extends Pivot
{
    protected $table = 'car_for_sale_technology';
}
