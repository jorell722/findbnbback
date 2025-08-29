<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Realtor;
class RealtorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Realtor::create([
            'id' => 1,
            'name' => 'Your Home',
            'user_id' => 23

        ]);
        Realtor::create([
            'id' => 2,
            'name' => 'Realty Boris',
            'user_id' => 34
        ]);
        Realtor::create([
            'id' => 3,
            'name' => 'GLO Realtors',
            'user_id' => 38
        ]);
    }
}
