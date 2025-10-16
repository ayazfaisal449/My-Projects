<?php
namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        // Get the first user with type = 'Doctor'
        $doctorUser = User::where('type', 'Doctor')->first();

        if (! $doctorUser) {
            $this->command->error('No doctor user found. Doctor seeding skipped.');
            return;
        }

        $doctorData = [
            'user_id'                  => $doctorUser->id,
            'gender'                   => 'Male',
            'phone_number'             => '03123456789',
            'specialty_id'             => 2, // Ensure this specialty exists
            'department'               => 'Cardiology',
            'services'                 => 'Heart Checkup, ECG',
            'specialty_area_expertise' => 'Heart diseases and surgeries',
            'street_address'           => '123 Main Street',
            'city'                     => 'Lahore',
            'state'                    => 'Punjab',
            'zip_code'                 => '54000',
            'updated_at'               => Carbon::now(),
        ];

        $existingDoctor = DB::table('doctors')->where('user_id', $doctorUser->id)->first();

        if ($existingDoctor) {
            DB::table('doctors')
                ->where('user_id', $doctorUser->id)
                ->update($doctorData);

            $this->command->info('Existing doctor profile updated.');
        } else {
            $doctorData['created_at'] = Carbon::now();
            DB::table('doctors')->insert($doctorData);
            $this->command->info('New doctor profile inserted.');
        }
    }
}
