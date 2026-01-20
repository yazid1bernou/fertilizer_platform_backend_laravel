<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
      protected $fillable = [
  
        'user_id',
        'national_farm_number',
        'farmer_card_number',
        'birth_date',
        'address'
      ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function farms()
    {
        return $this->hasMany(Farm::class);
    }
}
