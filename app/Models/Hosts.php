<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hosts extends Model
{
    public function apartments()
    {
        return $this->hasMany(Apartments::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function houseManager()
    {
        return $this->hasMany(HouseManager::class);
    }
    public function cleaners()
    {
        return $this->hasMany(Cleaner::class);
    }
    public function supplies()
    {
        return $this->hasMany(Supply::class);
    }
    public function marketer()
    {
        return $this->hasMany(Marketer::class);
    }
}
