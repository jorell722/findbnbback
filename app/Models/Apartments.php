<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartments extends Model
{
    protected $fillable = ['location', 'price', 'num_bedrooms', 'num_square_feet', 'description'];

    public function hosts()
    {
        return $this->belongsTo(Hosts::class);
    }
}
