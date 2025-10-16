<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PromoCodesTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run(): void
    {
        \DB::table('promo_codes')->delete();
        
        \DB::table('promo_codes')->insert(array (
            0 => 
            array (
                'id' => 1,
                'title' => 'Test Promo Code',
                'start_date' => Carbon::now()->toDateString(),
                'end_date' => Carbon::now()->addDays(30)->toDateString(),
                'amount' => '10',
                'allow_user' => '10',
                'description' => 'This is my test promo code',
                'added_by' => 1,
                'created_at' => Carbon::now(),
            ),
        ));
    }
}