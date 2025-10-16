<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CaseColor;
use DB;
class CaseColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $caseColors = [
            // [
            //     'card_bg_color' => '#F5F5F5',
            //     'circle_bg_color' => '#cdcdcd29',
            //     'google_icon' => '#01A6FF',
            //     'text_color' => '#01A6FF',
            // ],
            [
                'card_bg_color' => '#C8FACD',
                'circle_bg_color' => '#c4edc8',
                'google_icon' => 'equalizer',
                'text_color' => '#005249',
            ],
            [
                'card_bg_color' => '#CAFDF5',
                'circle_bg_color' => '#A8E5E6',
                'google_icon' => 'how_to_vote',
                'text_color' => '#006C9C',
            ],
            [
                'card_bg_color' => '#FFF5CC',
                'circle_bg_color' => '#F2DCA6',
                'google_icon' => 'shuffle',
                'text_color' => '#844E0F',
            ],
            [
                'card_bg_color' => '#FFE9D5',
                'circle_bg_color' => '#F4CBB9',
                'google_icon' => 'how_to_vote',
                'text_color' => '#7A0916',
            ],
            [
                'card_bg_color' => '#FFEBC2',
                'circle_bg_color' => '#ff933754',
                'google_icon' => 'shuffle',
                'text_color' => '#FFAB00',
            ],
            // Add more data entries as needed
        ];

        // Insert the data into the database
        CaseColor::insert($caseColors);
    }

}
