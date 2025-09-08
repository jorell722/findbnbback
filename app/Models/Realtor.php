<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Realtor extends Model
{
    public function apartments()
    {
        return $this->hasMany(Apartment::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
