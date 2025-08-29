<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cleaner extends Model
{
    public function host(){
        return $this->hasMany(Host::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
