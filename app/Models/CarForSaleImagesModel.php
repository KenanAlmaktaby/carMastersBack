<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarForSaleImagesModel extends Model
{
    use HasFactory;
    protected $table = 'car_for_sale_images';
    protected $fillable = ['car_color_id','url'];

    public function carColor()
    {
        return $this->belongsTo(CarColors::class, 'car_color_id', 'id');
    }
}
