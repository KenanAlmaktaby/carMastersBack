<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessoriesImages extends Model
{
    use HasFactory;
    protected $table = 'accessories_images';
    protected $fillable = ['accessory_id','url'];

    public function accessoriesImages()
    {
        return $this->belongsTo(Accessories::class, 'accessory_id', 'id');
    }
}
