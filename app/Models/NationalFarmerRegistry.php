<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NationalFarmerRegistry extends Model
{
     protected $table = 'national_farmers_registry';

    protected $fillable = [
        'national_farm_number',
        'full_name_fr',
        'first_name_fr',
        'last_name_fr',
        'is_used'
    ];
}
