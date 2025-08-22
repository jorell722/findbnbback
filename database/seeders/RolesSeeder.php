<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles=[
            ['name' => 'Admin','description' => 'Administrator role with full access'],

           
            [
                'name' => 'Host',
                'description' => 'Host role with permissions to manage listings'
            ],
            [
                'name' => 'House Manager',
                'description' => 'House Manager role with permissions to manage properties' 
            ],
            [
                'name'=> 'Cleaner',
                'description' => 'Cleaner role with permissions to manage cleaning tasks'
            ],
            [
                'name' => 'Marketer',
                'description' => 'Marketer role with permissions to manage marketing campaigns'
            ],
            [
                'name' => 'Apartment Supplier',
                'description' => 'Apartment Supplier role with permissions to manage apartment listings'
            ],
            [
                'name' => 'Furniture Supplier',
                'description' => 'Furniture Supplier role with permissions to manage furniture listings'
            ],
            [
                'name' => 'Electronics Supplier',
                'description' => 'Electronics Supplier role with permissions to manage electronics listings'
            ],
            [
                'name' => 'Extra Supplies Supplier',
                'description' => 'Extra Supplies Supplier role with permissions to manage extra supplies listings'
            ],
            [
                'name' => 'Cloth Supplier',
                'description' => 'Distributes cloths and beddings in units'
            ],

        ];
      
    }
}
