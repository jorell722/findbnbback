<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hosts;

class HostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hosts::create([
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '0728123456',
            'user_id' => 1,

        ]); 
       
        Hosts::create([
            'id' => 2,
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '0728123456',
            'user_id'=>2,
            
            
        ]);
        Hosts::create([
            'id' => 3,
            'name' => 'Bob Johnson',
            'email' => 'bob.johnson@example.com',
            'phone' => '0728123456',
            'user_id'=>4,
            
           
        ]);
        Hosts::create([
            'id' => 4,
            'name' => 'Alice Williams',
            'email' => 'alice.williams@example.com',
            'phone' => '0728123456',
            'user_id'=>3,
           
            
        ]);
        Hosts::create([
            'id' => 5,
            'name' => 'Charlie Brown',
            'email' => 'charlie.brown@example.com',
            'phone' => '0728123456',
            'user_id' => 5,

        ]);
        Hosts::create([
            'id'=>6,
            'name' => 'Eve Davis',
            'email' => 'eve.davis@example.com',
            'phone' => '0728123456',
            'user_id' => 7,

        ]);
        Hosts::create([
            'id' => 7,
            'name' => 'Frank Miller',
            'email' => 'frank.miller@example.com',
            'phone' => '0728123456',
            'user_id' => 6,

        ]);
        Hosts::create([
            'id' => 8,
            'name' => 'Grace Lee',
            'email' => 'grace.lee@example.com',
            'phone' => '0728123456',
            'user_id' => 9,

        ]);
        Hosts::create([
            'id' => 9,
            'name' => 'Hank Wilson',
            'email' => 'hank.wilson@example.com',
            'phone' => '0728123456',
            'user_id' => 10,

        ]);
        Hosts::create([
            'id' => 10,
            'name' => 'Ivy Martinez',
            'user_id' => 11,
            'email' => 'ivy.martinez@example.com',
            'phone' => '0728123456',

        
        ]);
    }
}
