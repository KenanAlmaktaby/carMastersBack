<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarForSaleImagesModel extends Model
{
    use HasFactory;
    protected $table = 'car_images';
    protected $fillable = ['car_id','url'];

    public function carImages()
    {
        return $this->belongsTo(CarsForSales::class, 'car_id', 'id');
    }
}
