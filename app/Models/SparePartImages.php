<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePartImages extends Model
{
    use HasFactory;
    protected $table = 'spare_part_images';
    protected $fillable = ['spare_part_id','url'];

    public function sparePartImages()
    {
        return $this->belongsTo(SpareParts::class, 'spare_part_id', 'id');
    }
}
