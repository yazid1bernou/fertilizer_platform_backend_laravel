<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
      protected $fillable = [
        'user_id',
        'company_name',
        'commercial_register',
        'tax_number',
        'address'
    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}
