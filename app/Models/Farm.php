<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
     protected $fillable = [
        'farmer_id',
        'farm_name',
        'area_hectare',
        'crop_type',
        'wilaya',
        'commune',
        'latitude',
        'longitude'
    ];

     public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }
}
