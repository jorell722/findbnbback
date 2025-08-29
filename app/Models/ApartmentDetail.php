<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApartmentDetail extends Model
{
    public function apartments(){
        return $this->belongsTo(Apartments::class);
    }
}
