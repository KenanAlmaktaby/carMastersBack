<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalMaintenance extends Model
{
    protected $table = 'internal_maintenances';
    protected $fillable = ['user_id','phone_number','type_of_car','date','periods'];


public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}

