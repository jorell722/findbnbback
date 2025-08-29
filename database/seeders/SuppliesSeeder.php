<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplies;
class SuppliesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplies::create([
            'id' => 1,
            'category' => 'Cloth Supplies',
            'name' => 'Duvet',
            'description' => 'Very comfy and cozy two-layered duvet',
            'supplier_id' =>3,
            'price' => 1500.00
        ]);
        Supplies::create([
            'id' => 2,
            'category' => 'Cloth Supplies',
            'name' => 'Bed Sheet',
            'description' => 'Soft and breathable bed sheet',
            'price' => 800.00,
            'supplier_id' => 3
        ]);
        Supplies::create([
            'id' => 3,
            'category' => 'Cloth Supplies',
            'name' => 'Pillow',
            'description' => 'Comfortable pillow for a good night sleep',
            'price' => 600.00,
            'supplier_id' => 6
        ]);
        Supplies::create([
            'id' => 4,
            'category'=>'Furniture',
            'name' => 'Sofa',
            'description' => 'Comfortable  grey three-seater sofa',
            'price' => 25000.00,
            'supplier_id' => 1
        ]);
        Supplies::create([
            'id' => 5,
            'category'=>'Furniture',
            'name' => 'Coffee Table',
            'description' => 'Elegant wooden coffee table',
            'price' => 15000.00,
            'supplier_id' => 1
        ]);
        Supplies::create([
            'id' => 6,
            'category'=>'Furniture',
            'name'=>'Bed',
            'description' => 'King size bed with comfortable mattress',
            'price' => 50000.00,
            'supplier_id' => 5
        ]);
        Supplies::create([
            'id' => 7,
            'category'=>'Electronics',
            'name'=>'Television',
            'description' => '55 inch 4K Ultra HD Smart TV',
            'price' => 75000.00,
            'supplier_id' => 2
        ]);
        Supplies::create([
            'id' => 8,
            'category'=>'Electronics',
            'name'=>'Refrigerator',
            'description' => 'Double door fridge with freezer',
            'price' => 90000.00,
            'supplier_id' => 4
        ]);
        Supplies::create([
            'id' => 9,
            'category'=>'Electronics',
            'name'=>'Microwave Oven',
            'description' => '700W microwave oven with multiple settings',
            'price' => 20000.00,
            'supplier_id' => 4
        ]);
        Supplies::create([
            'id' => 10,
            'category'=>'Extra Supplies',
            'name'=>'First Aid Kit',
            'description' => 'Comprehensive first aid kit for emergencies',
            'price' => 2500.00,
            'supplier_id' => 7
        ]);
        Supplies::create([
            'id' => 11,
            'category'=>'Extra Supplies',
            'name'=>'Portable Charger',
            'description' => 'High-capacity portable charger for devices',
            'price' => 3000.00,
            'supplier_id' => 7
        ]);
        Supplies::create([
            'id' => 12,
            'category'=>'Extra Supplies',
            'name'=>'Key Lock Box',
            'description' => 'Secure key lock box for safekeeping keys',
            'price' => 1500.00,
            'supplier_id' => 8
        ]);
    }
}
