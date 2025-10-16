<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffDetailsTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('staff_details')->delete();

        \DB::table('staff_details')->insert([
            0 => [
                'id' => 1,
                'user_id' => 3,
                'status' => 'Active',
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
