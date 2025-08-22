<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
   
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function role(){
        return $this->belongsTo(Role::class);
    }
    public function isAdmin(){
        return $this->role->id === 1;

    }
    public function isHost(){
        return $this->role->id === 2;
    }
    public function isHouseManager(){
        return $this->role->id === 3;

    }
    public function isMarketer(){
        return $this->role->id === 4;
    }
    public function isCleaner(){
        return $this->role->id === 5;
    }
    public function isApartmentSupplier(){
           return $this->role->id === 6;
    }
    public function isFurnitureSupplier(){
        return $this->role->id === 7;
    }
    public function isElectronicsSupplier(){
        return $this->role->id === 8;
    }
    public function isExtraSuppliesSupplier(){
        return $this->role->id === 9;
    }
    public function isClothSupplier(){
        return $this->role->id === 10;
    }
    public function abilities(){
        return[
            'Admin' => $this->isAdmin(),
            'Host' => $this->isHost(),
            'House Manager' => $this->isHouseManager(),
            'Marketer' => $this->isMarketer(),
            'Cleaner' => $this->isCleaner(),
            'Apartment Supplier' => $this->isApartmentSupplier(),
            'Furniture Supplier' => $this->isFurnitureSupplier(),
            'Electronics Supplier' => $this->isElectronicsSupplier(),
            'Extra Supplies Supplier' => $this->isExtraSuppliesSupplier(),
            'Cloth Supplier' => $this->isClothSupplier(),
        ];
    }
}
