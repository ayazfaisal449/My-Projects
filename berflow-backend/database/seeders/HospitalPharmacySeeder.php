<?php
namespace Database\Seeders;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalPharmacySeeder extends Seeder
{
    public function run()
    {
        // Step 1: Get the first pharmacy and hospital user
        $pharmacyUser = User::where('type', 'Pharmacy')->first();
        $hospitalUser = User::where('type', 'Hospital')->first();

        if (! $pharmacyUser || ! $hospitalUser) {
            $this->command->error('Pharmacy or Hospital user not found.');
            return;
        }

        // Step 2: Create or update pharmacy profile for this user
        $pharmacy = Pharmacy::updateOrCreate(
            ['user_id' => $pharmacyUser->id],
            [
                'pharmacist'     => 'Dr. Jane Doe',
                'license_number' => 'PH-112233',
                'gender'         => 'Female',
                'phone_number'   => '03009876543',
                'your_location'  => 'Gulshan, Karachi',
                'latitude'       => '24.9263',
                'longitude'      => '67.0224',
                'dob_month'      => '07',
                'dob_day'        => '12',
                'dob_year'       => '1992',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]
        );

        // Step 3: Check if relation already exists, if not, insert it

        DB::table('pharmacy_affiliated_hospitals')->insert([
            'hospital_id'    => $hospitalUser->hospital?->id,
            'pharmacy_id'    => $pharmacy->id,
            'request_status' => 'pending',
            'status'         => 'Active',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

    }
}
