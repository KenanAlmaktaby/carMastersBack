<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpareParts extends Model
{
    use HasFactory;

    protected $table = 'spare_parts';
    protected $fillable = ['name','brand','description','price',
        'additional_information','quantity','status'];

    public function images()
    {
        return $this->hasMany(SparePartImages::class, 'spare_part_id');
    }
}
