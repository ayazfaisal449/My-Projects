<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelRoomBedsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('hotel_room_beds')->delete();
        
        DB::table('hotel_room_beds')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Test Hotel Room Bed',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ),
        ));
        
        
    }
}