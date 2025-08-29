<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseManager extends Model
{
    public function hosts(){
        return $this->hasMany(Host::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
