<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessories extends Model
{
    use HasFactory;
    protected $table = 'accessories';
    protected $fillable = ['name','brand','description','material','price',
        'additional_information','quantity','status'];

    public function images()
    {
        return $this->hasMany(AccessoriesImages::class, 'accessory_id');
    }
}
