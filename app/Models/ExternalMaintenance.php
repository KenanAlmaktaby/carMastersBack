<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExternalMaintenance extends Model
{
    protected $table = 'external_maintenances';
    protected $fillable = ['phone_number','type_of_car','color_of_car','plate_number','model','year_of_manufacture'
,'location','user_id'];


public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
