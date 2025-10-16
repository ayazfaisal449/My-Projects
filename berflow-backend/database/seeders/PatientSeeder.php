<?php
namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PatientSeeder extends Seeder
{
    public function run()
    {
        // Get the first user with type = 'Patient'
        $user = User::where('type', 'Patient')->first();

        if (! $user) {
            $this->command->error('No patient user found. Patient seeding skipped.');
            return;
        }

        // Either update or create patient record
        Patient::updateOrCreate(
            ['user_id' => $user->id],
            [
                'patient_uid'       => 'PUID-' . strtoupper(Str::random(6)),
                'dob'               => '199' . rand(0, 9) . '-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(10, 28), 2, '0', STR_PAD_LEFT),
                'contact'           => '03' . rand(100000000, 999999999),
                'emergency_contact' => '03' . rand(100000000, 999999999),
                'gender'            => rand(0, 1) ? 'Male' : 'Female',
                'material_status'   => rand(0, 1) ? 'Yes' : 'No',
                'main_language'     => 'English',
                'weight'            => rand(50, 100) . 'kg',
                'height'            => rand(140, 200) . 'cm',
                'blood_group'       => ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+'][rand(0, 6)],
                'street_address'    => 'Street ' . rand(1, 100),
                'city'              => 'City ' . rand(1, 5),
                'state'             => 'State ' . rand(1, 3),
                'zip_code'          => rand(10000, 99999),
                'status'            => rand(0, 1) ? 'Active' : 'In-active',
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
                'deleted_at'        => null,
            ]
        );

        $this->command->info('Patient record seeded successfully.');
    }
}
