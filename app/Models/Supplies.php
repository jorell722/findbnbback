<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplies extends Model
{
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function host()
    {
        return $this->belongsTo(Host::class);
    }
}