<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserDetailsTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run(): void
    {
        \DB::table('user_details')->delete();
        
        \DB::table('user_details')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 1,
                'phone_number' => '1234567890',
                'drivers_license_no' => NULL,
                'company_name' => NULL,
                'ssn' => NULL,
                'profile' => NULL,
                'gender' => NULL,
                'dob' => NULL,
                'address' => NULL,
                'city' => NULL,
                'state_province' => NULL,
                'zip_code' => NULL,
                'created_at' => Carbon::now(),
            ),
            1 => 
            array (
                'id' => 2,
                'user_id' => 2,
                'phone_number' => '123456789',
                'drivers_license_no' => NULL,
                'company_name' => 'Test Company',
                'ssn' => NULL,
                'profile' => NULL,
                'gender' => NULL,
                'dob' => NULL,
                'address' => NULL,
                'city' => NULL,
                'state_province' => NULL,
                'zip_code' => NULL,
                'created_at' => Carbon::now(),
            ),
            2 => 
            array (
                'id' => 3,
                'user_id' => 3,
                'phone_number' => '1234567890',
                'drivers_license_no' => '12978900011',
                'company_name' => NULL,
                'ssn' => '789000',
                'profile' => NULL,
                'gender' => 'Male',
                'dob' => '07-04-1998',
                'address' => '1122 E Stanley Blvd, Livermore 94550, California',
                'city' => 'Livermore',
                'state_province' => 'California',
                'zip_code' => '94550',
                'created_at' => Carbon::now(),
            ),
        ));
    }
}