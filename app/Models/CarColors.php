<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CarColors extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'car_colors';
    protected $fillable = ['quantity'];

    public function carForSaleRelation()
    {
        return $this->belongsTo(CarsForSales::class, 'car_id');
    }

    public function colorRelation()
    {
        return $this->belongsTo(Colors::class, 'color_id');
    }

    public function imagesSaleRelation()
    {
        return $this->hasMany(CarForSaleImagesModel::class, 'car_color_id', 'id');
    }
}
