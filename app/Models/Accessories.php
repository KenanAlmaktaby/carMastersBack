<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessories extends Model
{
    use HasFactory;
    protected $table = 'accessories';
    protected $fillable = ['Images','Name','Brand','Description','Material','price','Features','Additional_information','AllQuantity'];

    public function colorsRelation()
    {
        return $this->belongsToMany(AccessoriesColors::class, 'accessories_colors', 'color_id', 'accessory_id')->withPivot('quantity');
    }
}
