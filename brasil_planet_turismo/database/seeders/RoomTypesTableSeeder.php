<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomTypesTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('room_types')->delete();

        DB::table('room_types')->insert([
            0 => [
                'id' => 1,
                'name' => 'Single Bed',
                'icon' => null,
                'max_guests' => 1,
                'added_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'name' => 'Double Bed',
                'icon' => null,
                'max_guests' => 2,
                'added_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'name' => 'Double Twin',
                'icon' => null,
                'max_guests' => 2,
                'added_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            3 => [
                'id' => 4,
                'name' => 'Triple Double + Single Bed',
                'icon' => null,
                'max_guests' => 3,
                'added_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            4 => [
                'id' => 5,
                'name' => 'Triple Twin Beds',
                'icon' => null,
                'max_guests' => 3,
                'added_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            5 => [
                'id' => 6,
                'name' => 'Quadruple',
                'icon' => null,
                'max_guests' => 4,
                'added_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
