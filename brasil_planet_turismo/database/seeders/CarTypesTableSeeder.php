<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CarTypesTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('car_types')->delete();

        \DB::table('car_types')->insert([
            0 => [
                'id' => 1,
                'name' => 'SUVs',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'name' => 'Vans / Minivans',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'name' => 'Luxury',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            3 => [
                'id' => 4,
                'name' => 'Off Road Vehicle (Jeeps)',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            4 => [
                'id' => 5,
                'name' => 'Coaches / Buses',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            5 => [
                'id' => 6,
                'name' => 'Compact',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            6 => [
                'id' => 7,
                'name' => 'Vintage',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
