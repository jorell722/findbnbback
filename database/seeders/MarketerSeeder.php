<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Marketer;
class MarketerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Marketer::create([
            'id' => 1,
            'name'=>'Alex Tate',
            'email'=>'alex.smith@example.com',
            'phone'=>'0728123456',
            'years_of_experience'=>5,
            'social_media'=>'www.tiktok.com/@alextate/',
            'user_id'=>17,
        ]);
        Marketer::create([
            'id' => 2,
            'name'=>'Peter Gubert',
            'email'=>'peter.gubert@example.com',
            'phone'=>'0728123456',
            'years_of_experience'=>4,
            'social_media'=>'www.tiktok.com/@petergubert/',
            'user_id'=>18,
        ]);
        Marketer::create([
            'id' => 3,
            'name'=>'Michael Brown',
            'email'=>'michael.brown@example.com',
            'phone'=>'0728123456',
            'years_of_experience'=>6,
            'social_media'=>'www.tiktok.com/@michaelbrown/',
            'user_id'=>19,
        ]);
        Marketer::create([
            'id' => 4,
            'name'=>'Sarah Wilson',
            'email'=>'sarah.wilson@example.com',
            'phone'=>'0728123456',
            'years_of_experience'=>3,
            'social_media'=>'www.tiktok.com/@sarahwilson/',
            'user_id'=>20,
        ]);
        Marketer::create([
            'id' => 5,
            'name'=>'David Johaness',
            'email'=>'david.johaness@example.com',
            'phone'=>'0728123456',
            'years_of_experience'=>5,
            'social_media'=>'www.tiktok.com/@davidjohaness/',
            'user_id'=>21,
        ]);
        Marketer::create([
            'id' => 6,
            'name'=>'Bob Cousy',
            'email'=>'bob.cousy@example.com',
            'phone'=>'0728123456',
            'years_of_experience'=>4,
            'social_media'=>'www.tiktok.com/@emilydavis/',
            'user_id'=>16,
        ]);
    }
}
