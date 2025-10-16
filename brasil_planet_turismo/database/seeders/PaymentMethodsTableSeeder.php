<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PaymentMethodsTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('payment_methods')->delete();

        \DB::table('payment_methods')->insert([
            0 => [
                'id' => 1,
                'name' => 'Dollar',
                'iso_code' => 'USD',
                'symbol' => '$',
                'created_at' => Carbon::now(),
            ],
            1 => [
                'id' => 2,
                'name' => 'Real',
                'iso_code' => 'BRL',
                'symbol' => 'R$',
                'created_at' => Carbon::now(),
            ],
            2 => [
                'id' => 3,
                'name' => 'Euro',
                'iso_code' => 'EUR',
                'symbol' => '€',
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
