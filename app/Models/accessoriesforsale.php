<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class accessoriesforsale extends Model
{
    protected $table = 'accessoriesforsales';
    protected $fillable = ['Image','Name','Brand','Description','Materrial','Colors','price','Features','Additional_information'];
}
