<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomCategoriesTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('room_categories')->delete();

        DB::table('room_categories')->insert([
            0 => [
                'id' => 1,
                'name' => 'Standard',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'name' => 'Deluxe',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'name' => 'Supreme',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            3 => [
                'id' => 4,
                'name' => 'Sea View',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            4 => [
                'id' => 5,
                'name' => 'Suite',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
            5 => [
                'id' => 6,
                'name' => 'Studio',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
