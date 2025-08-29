<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier; 

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Supplier::create([
            'id' => 1,
            'category' => 'Furniture',
            'name' => 'Miiza Furniture',
            'email' => 'miizafurniture@example.com',
            'phone' => '0728123456',
            'address' => '123 Supplier St, Nairobi',
            'website' => 'www.supplier1.com',
            'user_id'=>22,
        ]);

        Supplier::create([
            'id'=>2,
            'category' => 'Electronics',
            'name' => 'Peace Electronics',
            'email' => 'peace.electronics@example.com',
            'phone' => '0728123456',
            'address' => '789 Supplier Blvd, Nairobi',
            'website' => 'www.supplier3.com',
            'user_id'=>24,
        ]);
        Supplier::create([
            'id'=>3,
            'category' => 'Cloths',
            'name' => 'Green Cloths',
            'email' => 'green.cloths@example.com',
            'phone' => '0728123456',
            'address' => '321 Supplier Rd, Nairobi',
            'website' => 'www.supplier4.com',
            'user_id'=>31,
        ]);
        Supplier::create([
            'id'=>4,
            'category' => 'Electronics',
            'name' => 'Blue Electronics',
            'email' => 'blue.electronics@example.com',
            'phone' => '0728123456',
            'address' => '654 Supplier Ave, Nairobi',
            'website' => 'www.supplier5.com',
            'user_id'=>32,
        ]);
        Supplier::create([
            'id'=>5,
            'category' => 'Furniture',
            'name' => 'Red Furniture',
            'email' => 'red.furniture@example.com',
            'phone' => '0728123456',
            'address' => '987 Supplier Blvd, Nairobi',
            'website' => 'www.supplier6.com',
            'user_id'=>33,
        ]);

        Supplier::create([
            'id' => 6,
            'category' => 'Cloths',
            'name' => 'Whirt Cloths',
            'email' => 'whirt.cloths@example.com',
            'phone' => '0728123456',
            'address' => '654 Supplier Ave, Nairobi',
            'website' => 'www.supplier8.com',
            'user_id'=>35,
        ]);
        Supplier::create([
            'id' => 7,
            'category' => 'Extra Supplies',
            'name' => 'Brew Extra',
            'email' => 'brew.extra@example.com',
            'phone' => '0728123456',
            'address' => '987 Supplier Blvd, Nairobi',
            'website' => 'www.supplier9.com',
            'user_id'=>36,
        ]);
        Supplier::create([
            'id' => 8,
            'category' => 'Extra Supplies',
            'name' => 'Gadget World',
            'email' => 'gadget.world@example.com',
            'phone' => '0728123456',
            'address' => '321 Supplier Rd, Nairobi',
            'website' => 'www.supplier10.com',
            'user_id'=>37,
        ]);
    }
}
