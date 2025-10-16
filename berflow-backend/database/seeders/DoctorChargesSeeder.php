<?php
namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorChargesSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create();

        // Step 1: Get the first user of type Doctor
        $doctorUser = User::where('type', 'Doctor')->first();

        if (! $doctorUser) {
            $this->command->error('No user of type Doctor found. Seeding skipped.');
            return;
        }

        // Step 2: Get the doctor profile for this user
        $doctor = DB::table('doctors')->where('user_id', $doctorUser->id)->first();

        if (! $doctor) {
            $this->command->error('Doctor profile not found for user ID: ' . $doctorUser->id);
            return;
        }

        // Step 3: Insert charges using that doctor's ID
        foreach (range(1, 5) as $index) {
            DB::table('doctor_charges')->insert([
                'doctor_id'                     => $doctor->id,
                'doctor_service_id'             => $faker->numberBetween(1, 10),
                'audio_call_appointment'        => $faker->randomFloat(2, 50, 500), // 2 decimals, between 50-500
                'status_audio_call_appointment' => $faker->randomElement(['Yes', 'No']),
                'video_call_appointment'        => $faker->randomFloat(2, 100, 800),
                'status_video_call_appointment' => $faker->randomElement(['Yes', 'No']),
                'physical_appointment'          => $faker->randomFloat(2, 200, 1000),
                'status_physical_appointment'   => $faker->randomElement(['Yes', 'No']),
                'created_at'                    => Carbon::now(),
                'updated_at'                    => Carbon::now(),
                'deleted_at'                    => null,
            ]);
        }

        $this->command->info('Doctor charges seeded successfully for doctor ID: ' . $doctor->id);
    }
}
