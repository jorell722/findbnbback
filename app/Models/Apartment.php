<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Apartment extends Model
{
    use HasFactory;
    public $timestamps = false;

    // Explicitly set table name (good since we’re overriding the plural convention)
    protected $table = 'apartments';

    // Fillable fields
    protected $fillable = [
        'realtor_id',
        'host_id',
        'image_url',
        'location',
        'price',
        'num_bedrooms',
        'num_square_feet',
        'description',
    ];

    /**
     * Relationships
     */
    public function host()
    {
        return $this->belongsTo(Host::class, 'host_id');
    }

    public function apartmentDetails()
    {
        return $this->hasMany(ApartmentDetail::class, 'apartment_id');
    }

    public function realtor()
    {
        return $this->belongsTo(Realtor::class, 'realtor_id');
    }
}
