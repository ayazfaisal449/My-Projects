<?php

namespace Database\Seeders;

use App\Models\BasicInfoCreator;
use App\Models\OnboardingBasicInformation;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Subscription;
use Carbon\Carbon;
class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try{
        DB::beginTransaction();
       $client =  User::create([
            'first_name' => 'Client',
            'last_name' => 'Test',
            'full_name' => 'Client Test',
            'email' => 'client@test.com',
            'is_paid' => '1',
            'package_id' => '1',
            'password' => bcrypt('12345678'),
            'onboarding_completed_steps'=> '1',
        ]);

        $client->assignRole('Client');

      $basicinfo=  OnboardingBasicInformation::create([
            'trust_name'=>'test Trust',
            'user_id'=>$client->id,
        ]);
        BasicInfoCreator::insert([
            'settlor_name' => 'test Settlor',
            'settlor_dob' => '12-10-1999',
            'settlor_taxID' => 'PK-23423',
            'settlor_email' => 'settlor@test.com',
            'settlor_maritalStatus' =>'Single',
            'basic_info_id' => $basicinfo->id,
        ]);

        Subscription::insert([
            'user_id' => $client->id,
            'plan_id' => 1,
            'payment_type' => 'full',
            'month' => Carbon::now()->format('F'),
            'status' =>'paid',
        ]);

        DB::commit();
    } catch (\Exception $e) {
        DB::rollBack();

    }
    }
}
