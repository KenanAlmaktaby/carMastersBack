<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessoriesColors extends Model
{
    use HasFactory;
    protected $table = 'accessories_colors';
    protected $fillable = ['quantity'];

    public function accessoriesRelation()
    {
        return $this->belongsTo(Accessories::class, 'accessory_id');
    }

    public function colorRelation()
    {
        return $this->belongsTo(Colors::class, 'color_id');
    }
}
