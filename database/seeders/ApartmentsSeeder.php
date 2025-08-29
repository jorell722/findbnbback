<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Apartments;

class ApartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Apartments::create([
           'id'=>1,
           'image_url'=>'public\pexels-lisa-anna-901356985-19889136.jpg',
           'realtor_id'=>1,
           'location' => 'Kileleshwa',
           'price' => 7000000,
           'description' => 'Luxury apartment in Kileleshwa',
           'num_bedrooms' => 2,
           'num_square_feet' => 1200,
           'host_id' => 1
       ]);
       Apartments::create([
           'id'=>2,
           'image_url'=>'public\pexels-lisa-anna-901356985-19889136.jpg',
           'realtor_id'=>1,
           'location' => 'Westlands',
           'price' => 8500000,
           'description' => 'Spacious apartment in Westlands',
           'num_bedrooms' => 3,
           'num_square_feet' => 1500,
           'host_id' => 2
       ]);
       Apartments::create([
           'id'=>3,
           'image_url'=>'public\pexels-lisa-anna-901356985-19889136.jpg',
           'realtor_id'=>2,
           'location' => 'Nairobi CBD',
           'price' => 9000000,
           'description' => 'Modern apartment in Nairobi CBD',
           'num_bedrooms' => 2,
           'num_square_feet' => 1100,
           'host_id' => 3
       ]);
       Apartments::create([
           'id'=>4,
           'image_url'=>'public\pexels-lisa-anna-901356985-19889136.jpg',
           'realtor_id'=>2,
           'location' => 'Kilimani',
           'price' => 8000000,
           'description' => 'Stylish apartment in Kilimani',
           'num_bedrooms' => 2,
           'num_square_feet' => 1300,
           'host_id' => null
       ]);
       Apartments::create([
           'id'=>5,
           'realtor_id' => 2,
           'image_url'=>'public\pexels-lisa-anna-901356985-19889136.jpg',
           'location' => 'Lavington',
           'price' => 9500000,
           'description' => 'Elegant apartment in Lavington',
           'num_bedrooms' => 3,
           'num_square_feet' => 1400,
           'host_id' => 5
       ]);
       Apartments::create([
           'id'=>6,
           'image_url'=>'public\pexels-lisa-anna-901356985-19889136.jpg',
           'realtor_id' => 3,
           'location' => 'Kilimani',
           'price' => 8000000,
           'description' => 'Stylish apartment in Kilimani',
           'num_bedrooms' => 2,
           'num_square_feet' => 1300,
           "host_id" => 6
       ]);
       Apartments::create([
           'id'=>7,
           'image_url'=>'public\pexels-lisa-anna-901356985-19889136.jpg',
           'realtor_id' => 3,
           'location' => 'Lavington',
           'price' => 9500000,
           'description' => 'Elegant apartment in Lavington',
           'num_bedrooms' => 3,
           'num_square_feet' => 1400,
           'host_id' => null

       ]);
   }
}
