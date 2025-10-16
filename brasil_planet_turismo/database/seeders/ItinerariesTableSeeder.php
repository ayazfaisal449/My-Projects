<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItinerariesTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('itineraries')->delete();

        \DB::table('itineraries')->insert([
            0 => [
                'id' => 1,
                'name' => 'The wonders of Brazil',
                'country_id' => 31,
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'name' => 'Navigation on the Rio Negro - 4 days and 3 nights',
                'country_id' => 31,
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'name' => 'Rio, the Jaguar Pantanal and Lençóis Maranchenses',
                'country_id' => 31,
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
