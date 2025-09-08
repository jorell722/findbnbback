<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartments extends Model
{
    protected $fillable = [  'realtor_id',
    'host_id',
    'image_url',
    'location',
    'price',
    'num_bedrooms',
    'num_square_feet',
    'description'];

    public function host()
    {
        return $this->belongsTo(Hosts::class);
    }
    public function apartmentDetails()
    {
        return $this->hasMany(Apartment_Details::class);
    }
    public function realtor()
    {
        return $this->belongsTo(Realtor::class);
    }
}
