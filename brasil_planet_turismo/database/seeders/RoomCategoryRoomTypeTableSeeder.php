<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomCategoryRoomTypeTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('room_category_room_type')->delete();

        \DB::table('room_category_room_type')->insert([
            0 => [
                'id' => 1,
                'room_category_id' => 1,
                'room_type_id' => 1,
                'created_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'room_category_id' => 2,
                'room_type_id' => 1,
                'created_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'room_category_id' => 1,
                'room_type_id' => 2,
                'created_at' => Carbon::now(),
            ],
            3 => [
                'id' => 4,
                'room_category_id' => 2,
                'room_type_id' => 2,
                'created_at' => Carbon::now(),
            ],
            4 => [
                'id' => 5,
                'room_category_id' => 3,
                'room_type_id' => 2,
                'created_at' => Carbon::now(),
            ],
            5 => [
                'id' => 6,
                'room_category_id' => 2,
                'room_type_id' => 3,
                'created_at' => Carbon::now(),
            ],
            6 => [
                'id' => 7,
                'room_category_id' => 3,
                'room_type_id' => 3,
                'created_at' => Carbon::now(),
            ],
            7 => [
                'id' => 8,
                'room_category_id' => 3,
                'room_type_id' => 4,
                'created_at' => Carbon::now(),
            ],
            8 => [
                'id' => 9,
                'room_category_id' => 4,
                'room_type_id' => 5,
                'created_at' => Carbon::now(),
            ],
            9 => [
                'id' => 10,
                'room_category_id' => 1,
                'room_type_id' => 6,
                'created_at' => Carbon::now(),
            ],
            10 => [
                'id' => 11,
                'room_category_id' => 5,
                'room_type_id' => 5,
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
