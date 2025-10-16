<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SuppliersTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('suppliers')->delete();

        \DB::table('suppliers')->insert([
            0 => [
                'id' => 1,
                'status' => 'Active',
                'supplier_type' => 'Driver',
                'user_id' => 2,
                'allow_access' => 'Yes',
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
