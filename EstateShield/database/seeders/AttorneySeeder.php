<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
class AttorneySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $attorny= User::create([
            'first_name' => 'Attorney',
            'last_name' => 'Test',
            'full_name' => 'Attorney Test',
            'email' => 'attorney@test.com',
            'password' => bcrypt('12345678'),
        ]);
        $attorny->assignRole('Attorney');
    }
}
