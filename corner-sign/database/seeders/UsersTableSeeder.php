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

        DB::table('users')->insert(array (
            0 =>
            array (
                'id' => 1,
                'first_name' => 'Test',
                'last_name' => 'Admin',
                'user_name' => 'test_admin',
                'email' => 'superadmin@cornersign.com',
                'password' => Hash::make('123456789'),
                'stripe_customer_id' => Null,
                'paypal_customer_id' => Null,
                'type' => 'Super Admin',
                'status' => 'Active',
                'created_at' => Carbon::now(),
            ),
            1 =>
            array (
                'id' => 2,
                'first_name' => 'Test',
                'last_name' => 'Agent',
                'user_name' => 'test_agent',
                'email' => 'agent@cornersign.com',
                'password' => Hash::make('123456789'),
                'stripe_customer_id' => 'cus_SdqNNkO4izkOv8',
                'paypal_customer_id' => Null,
                'type' => 'Agent',
                'status' => 'Active',
                'created_at' => Carbon::now(),
            ),
            2 =>
            array (
                'id' => 3,
                'first_name' => 'Test',
                'last_name' => 'Driver',
                'user_name' => 'test_driver',
                'email' => 'driver@cornersign.com',
                'password' => Hash::make('123456789'),
                'stripe_customer_id' => 'cus_SoeiGkV99R9orG',
                'paypal_customer_id' => Null,
                'type' => 'Driver',
                'status' => 'Active',
                'created_at' => Carbon::now(),
            ),
        ));
    }
}
