<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cleaner;
class CleanerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cleaner::create([
            'id' => 1,
            'name' => 'Lebron James',
            'email' => 'lebron.james@example.com',
            'phone' => '0712345678',
            'location' => 'Nairobi',
            'experience' => 5,
            'user_id' => 25
        ]);
        Cleaner::create([
            'id' => 2,
            'name' => 'James Harden',
            'email' => 'jane@example.com',
            'phone' => '0712345678',
            'location' => 'Mombasa',
            'experience' => 3,
            'user_id' =>26
        ]);
        Cleaner::create([
            'id' => 3,
            'name' => 'Paul George',
            'email' => 'paul.george@example.com',
            'phone' => '0712345678',
            'location' => 'Kisumu',
            'experience' => 4,
            'user_id' => 27
        ]);
        Cleaner::create([
            'id' => 4,
            'name' => 'Obi Toppin',
            'email' => 'obi.toppin@example.com',
            'phone' => '0712345678',
            'location' => 'Nairobi',
            'experience' => 6,
            'user_id' => 28 
        ]);
        Cleaner::create([
            'id' => 5,
            'name' => 'Mike Breen',
            'email' => 'mike.breen@example.com',
            'phone' => '0712345678',
            'location' => 'Nairobi',
            'experience' => 2,
            'user_id' => 29
        ]);
        Cleaner::create([
            'id' => 6,
            'name' => 'Klay Thompson',
            'email' => 'klay.thompson@example.com',
            'phone' => '0712345678',
            'location' => 'Nairobi',
            'experience' => 5,
            'user_id' => 30
        ]);
        
    }
}
