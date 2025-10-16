<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PlacementPricingTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run(): void
    {
        \DB::table('placement_pricings')->delete();
        
        \DB::table('placement_pricings')->insert(array (
            0 => 
            array (
                'id' => 1,
                'no_of_signs_start' => '3',
                'no_of_signs_end' => '5',
                'total_cost' => '129',
                'drivers_pay' => '60',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ),
        ));
    }
}