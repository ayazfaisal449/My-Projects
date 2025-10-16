<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('users')->delete();

        DB::table('users')->insert([
            0 => [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@brasilplanetturismo.com',
                'type' => 'Admin',
                'status' => 'Active',
                'password' => Hash::make('123456789'),
                'created_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'name' => 'Supplier',
                'email' => 'supplier@brasilplanetturismo.com',
                'type' => 'Supplier',
                'status' => 'Active',
                'password' => Hash::make('123456789'),
                'created_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'name' => 'Staff',
                'email' => 'staff@brasilplanetturismo.com',
                'type' => 'Staff',
                'password' => Hash::make('123456789'),
                'status' => 'Active',
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
