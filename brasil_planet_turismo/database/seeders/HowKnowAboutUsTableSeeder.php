<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HowKnowAboutUsTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('how_know_about_us')->delete();

        \DB::table('how_know_about_us')->insert([
            0 => [
                'id' => 1,
                'name' => 'Already Customer',
                'created_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'name' => 'By Friend',
                'created_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'name' => 'Google',
                'created_at' => Carbon::now(),
            ],
            3 => [
                'id' => 4,
                'name' => 'Facebook',
                'created_at' => Carbon::now(),
            ],
            4 => [
                'id' => 5,
                'name' => 'Instagram',
                'created_at' => Carbon::now(),
            ],
            5 => [
                'id' => 6,
                'name' => 'Whatsapp',
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
