<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Roles;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles=[
            ['id'=>1,'name' => 'Admin','description' => 'Administrator role with full access'],

           
            [
                'id'=>2,
                'name' => 'Host',
                'description' => 'Host role with permissions to manage listings'
            ],
            [
                'id'=>3,
                'name' => 'House Manager',
                'description' => 'House Manager role with permissions to manage properties' 
            ],
            [
                'id'=>4,
                'name'=> 'Cleaner',
                'description' => 'Cleaner role with permissions to manage cleaning tasks'
            ],
            [
                'id'=>5,
                'name' => 'Marketer',
                'description' => 'Marketer role with permissions to manage marketing campaigns'
            ],
            [
                'id'=>6,
                'name' => 'Supplier',
                'description' => 'Supplies items'
            ],
            [
                'id'=>7,
                'name' => 'Realtor',
                'description' => 'Realtor role with permissions to manage real estate listings'
            ],
        ];
      Roles::insert($roles);
    }
}
