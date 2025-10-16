<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ServiceAgendasTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('service_agendas')->delete();

        \DB::table('service_agendas')->insert([
            0 => [
                'id' => 1,
                'name' => 'Bus Tours',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'name' => 'Car Tours',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'name' => 'Train Tours',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            3 => [
                'id' => 4,
                'name' => 'Cruise / Boat Tours',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            4 => [
                'id' => 5,
                'name' => 'Air Travel',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            5 => [
                'id' => 6,
                'name' => 'Adventure Vehicles (Jeeps, ATVs)',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            6 => [
                'id' => 7,
                'name' => 'Minibuses',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            7 => [
                'id' => 8,
                'name' => 'Coaches',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
