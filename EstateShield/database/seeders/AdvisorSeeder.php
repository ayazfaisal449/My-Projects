<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
class AdvisorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $advisor= User::create([
            'first_name' => 'Advisor',
            'last_name' => 'Test',
            'full_name' => 'Advisor Test',
            'email' => 'advisor@test.com',
            'password' => bcrypt('12345678'),
        ]);
        $advisor->assignRole('Advisor');
    }
}
