<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;
    protected $table = 'statuses';
    protected $fillable = ['name','description'];

    public function carForSaleOrders()
    {
        return $this->belongsToMany(CarForSaleOrders::class, 'car_statuses', 'status_id', 'car_sale_id');
    }
}
