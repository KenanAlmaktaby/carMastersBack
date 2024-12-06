<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpareParts extends Model
{
    use HasFactory;
    
    protected $table = 'spare_parts';
    protected $fillable = ['Images','Name','Brand','Description','Material','price','Features','Additional_information','AllQuantity'];
}
