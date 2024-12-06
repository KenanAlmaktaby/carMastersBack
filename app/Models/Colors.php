<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colors extends Model
{
    use HasFactory;
    protected $table = 'colors';
    protected $fillable = ['name'];

    public function carsForSaleRelation()
    {
        return $this->belongsToMany(CarsForSales::class, 'car_colors', 'color_id', 'car_id')->withPivot('quantity');
    }

    public function accessoryRelation()
    {
        return $this->belongsToMany(Accessories::class, 'accessories_colors', 'color_id', 'accessory_id')->withPivot('quantity');
    }

}
