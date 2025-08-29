<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       $this->call(RolesSeeder::class);
       $this->call(UserSeeder::class);
       $this->call(SupplierSeeder::class);
       $this->call(MarketerSeeder::class);
       $this->call(CleanerSeeder::class);
       $this->call(HouseManagerSeeder::class);
       $this->call(SuppliesSeeder::class);
       $this->call(HostsSeeder::class);
         $this->call(RealtorSeeder::class);
       $this->call(ApartmentsSeeder::class);
       $this->call(ApartmentDetailsSeeder::class);

    }
}
