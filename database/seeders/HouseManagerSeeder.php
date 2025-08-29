<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HouseManager;
class HouseManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HouseManager::create([
            'id' => 1,
            'name'=>'Peter Chao',
            'email'=>'peter.chao@example.com',
            'phone'=>'0727135657',
            'experience'=>5,
            'user_id'=>14,

        ]);
        HouseManager::create([
            'id' => 2,
            'name'=>'Jaden Smith',
            'email'=>'jaden.smith@example.com',
            'phone'=>'0728123456',
            'experience'=>3,
            'user_id'=>15,
        ]);
        HouseManager::create([
            'id' => 3,
            'name'=>'Alyssa Johnson',
            'email'=>'alyssa.johnson@example.com',
            'phone'=>'0728123456',
            'experience'=>4,
            'user_id'=>13,
        ]);
        HouseManager::create([
            'id' => 4,
            'name'=>'Stephen Curry',
            'email'=>'stephen.curry@example.com',
            'phone'=>'0728123456',
            'experience'=>2,
            'user_id'=>12,
        ]);
        HouseManager::create([
            'id' => 5,
            'name'=>'Charlie Davis',
            'email'=>'charlie.davis@example.com',
            'phone'=>'0728123456',
            'experience'=>6,
            'user_id'=>8,
        ]);
    }
}
