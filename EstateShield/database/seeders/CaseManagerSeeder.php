<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
class CaseManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $caseManager =  User::create([
            'first_name' => 'Case',
            'last_name' => 'Manager',
            'full_name' => 'Case Manager',
            'email' => 'casemanager@test.com',
            'password' => bcrypt('12345678'),
        ]);

        $caseManager->assignRole('Case Manager');
    }
}
