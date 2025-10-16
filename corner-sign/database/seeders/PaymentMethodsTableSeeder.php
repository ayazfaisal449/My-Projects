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
    public function run(): void
    {
        \DB::table('payment_methods')->delete();

        \DB::table('payment_methods')->insert(array (
            0 =>
            array (
                'id' => 1,
                'method' => 'Stripe',
                'details' => '{"brand":"visa","last4":"4242","exp_month":12,"exp_year":2049}',
                'added_by' => 2,
                'created_at' => Carbon::now(),
            ),
            1 =>
            array (
                'id' => 2,
                'method' => 'Stripe',
                'details' => '{"brand":"visa","last4":"4242","exp_month":12,"exp_year":2049}',
                'added_by' => 3,
                'created_at' => Carbon::now(),
            )
        ));
    }
}
