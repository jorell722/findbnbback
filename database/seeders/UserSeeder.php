<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => bcrypt('password'),
            'role_id' =>2

        ]);
        
        User::create([
             'id'=>2,
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'password' => bcrypt('password'),
            'role_id' =>2
        ]);
        User::create([
            'id' => 3,
            'name' => 'Alice Williams',
            'email' => 'alice.williams@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2
        ]);
        User::create([
            'id' => 4,
            'name' => 'Bob Johnson',
            'email' => 'bob.johnson@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2
        ]);
        User::create([
            'id' => 5,
            'name' => 'Charlie Brown',
            'email' => 'charlie.brown@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2
        ]);
        User::create([
            'id' => 6,
            'name' => 'Frank Miller',
            'email' => 'frank.miller@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2
        ]);
        User::create([
            'id' => 7,
            'name' => 'Eve Davis',
            'email' => 'eve.davis@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2
        ]);
    User::create([
        'id' => 8,
        'name' => 'Charlie Davis',
        'email' => 'charlie.davis@example.com',
        'password' => bcrypt('password'),
        'role_id' => 3
    ]);
    User::create([
        'id' => 9,
        'name' => 'Grace Lee',
        'email' => 'grace.lee@example.com',
        'password' => bcrypt('password'),
        'role_id' => 2
    ]);
    User::create([
        'id' => 10,
        'name' => 'Hank Wilson',
        'email' => 'hank.wilson@example.com',
        'password' => bcrypt('password'),
        'role_id' => 2
    ]);
    User::create([
        'id'=>11,
        'name' => 'Ivy Martinez',
        'email' => 'ivy.martinez@example.com',
        'password' => bcrypt('password'),
        'role_id' => 2
    ]);
         

    User::create([
        'id'=>12,
        'name'=>'Stephen Curry',
        'email'=>'stephen.curry@example.com',
        'password'=>bcrypt('password'),
        'role_id' => 3
    ]);
    User::create([
        'id'=> 13,
        'name'=>'Alyssa Johnson',
        'email'=>'alyssa.johnson@example.com',
        'password'=>bcrypt('password'),
        'role_id' => 3
    ]);
    User::create([
        'id'=>14,
        'name'=>'Peter Chao',
        'email'=>'peter.chao@example.com',
        'password'=>bcrypt('password'),
        'role_id' => 3
    ]);
    User::create([
        'id'=>15,
        'name'=>'Jaden Smith',
        'email'=>'jaden.smith@example.com',
        'password'=>bcrypt('password'),
        'role_id' => 3
    ]);
    User::create([
        'id'=>16,
        'name'=>'Bob Cousy',
        'email'=>'bob.cousy@example.com',
        'password'=>bcrypt('password'),
        'role_id' => 5
    ]);
    User::create([
        'id'=>17,
        'name'=>'Alex Tate',
        'email'=>'alex.tate@example.com',
        'password'=>bcrypt('password'),
        'role_id' => 5
    ]);
    User::create([
        'id'=>18,
        'name'=> 'Peter Gubert',
        'email'=> 'peter.gubert@example.com',
        'password'=> bcrypt('password'),
        'role_id' => 5
    ]);
    User::create([
        'id'=>19,
        'name'=>'Michael Brown',
        'email'=>'michael.brown@example.com',
        'password'=>bcrypt('password'),
        'role_id' => 5
    ]);
    User::create([
        'id'=>20,
        'name'=>'Sarah Wilson',
        'email'=>'sarah.wilson@example.com',
        'password'=>bcrypt('password'),
        'role_id' => 5
    ]);

User::create([
    'id'=>21,
    'name'=>'David Johaness',
    'email'=>'david.johaness@example.com',
    'password'=>bcrypt('password'),
    'role_id' => 5
]);
User::create([
    'id'=>22,
    'name'=>'Miiza Furniture',
    'email'=>'miizafurniture@example.com',
    'password'=>bcrypt('password'),
    'role_id' => 6
]);
User::create([
    'id'=>23,
    'name'=>'Your Home',
    'email'=>'your.home@example.com',
    'password'=>bcrypt('password'),
    'role_id' => 7
]);
User::create([
    'id'=>24,
    'name'=>'Peace Electronics',
    'email'=>'peace.electronics@example.com',
    'password'=>bcrypt('password'),
    'role_id' => 6
]);
User::create([
    'id'=> 25,
    'name' => 'Lebron James',
    'email' => 'lebron.james@example.com',
    'password' => bcrypt('password'),
    'role_id' => 4
]);
User::create([
    'id'=> 26,
    'name' => 'James Harden',
    'email' => 'james.harden@example.com',
    'password' => bcrypt('password'),
    'role_id' => 4
]);
User::create([
    'id'=> 27,
    'name' => 'Paul George',
    'email' => 'paul.george@example.com',
    'password' => bcrypt('password'),
    'role_id' => 4
]);
User::create([
    'id' => 28,
    'name' => 'Obi Toppin',
    'email' => 'obi.toppin@example.com',
    'password' => bcrypt('password'),
    'role_id' => 4
]);
User::create([
    'id' => 29,
    'name' => 'Mike Breen',
    'email' => 'mike.breen@example.com',
    'password' => bcrypt('password'),
    'role_id' => 4
]);
User::create([
    'id' => 30,
    'name' => 'Klay Thompson',
    'email' => 'klay.thompson@example.com',
    'password' => bcrypt('password'),
    'role_id' => 4
]);
User::create([
    'id' => 31,
    'name' => 'Green Cloths',
    'email' => 'green.cloths@example.com',
    'password' => bcrypt('password'),
    'role_id' => 6
]);
User::create([
    'id' => 32,
    'name' => 'Blue Electronics',
    'email' => 'blue.electronics@example.com',
    'password' => bcrypt('password'),
    'role_id' => 6
]);
User::create([
    'id' => 33,
    'name' => 'Red Furniture',
    'email' => 'red.furniture@example.com',
    'password' => bcrypt('password'),
    'role_id' => 6
]);
User::create([
    'id' => 34,
    'name' => 'Realty Boris',
    'email' => 'realty.boris@example.com',
    'password' => bcrypt('password'),
    'role_id' => 7
]);
User::create([
    'id' => 35,
    'name' => 'Whirt Cloths',
    'email' => 'whirt.cloths@example.com',
    'password' => bcrypt('password'),
    'role_id' => 6
]);
User::create([
    'id' => 36,
    'name' => 'Brew Extra',
    'email' => 'brew.extra@example.com',
    'password' => bcrypt('password'),
    'role_id' => 6
]);
User::create([
    'id' => 37,
    'name' => 'Gadget World',
    'email' => 'gadget.world@example.com',
    'password' => bcrypt('password'),
    'role_id' => 6
]);
User::create([
    'id' => 38,
    'name' => 'GLO Realtors',
    'email' => 'glo.realtors@example.com',
    'password' => bcrypt('password'),
    'role_id' => 7
]);

    }
}