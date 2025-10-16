<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\QuestionBank;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //QuestionBank::factory()->count(10)->create();
        $user=User::create([
            'name' => 'Admin',
            'email' =>'admin@gmail.com',
            'password' => bcrypt('12345678'),
            'contact' => '03365543678',
            'role'=> 1,
            'status' => 1
        ]);

    }
}
