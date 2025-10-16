<?php
namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorAvailabilitySeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create();

        // Days with numeric keys starting from 1
        $days = [
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            7 => 'Sunday',
        ];

        // Step 1: Get the first user of type Doctor
        $doctorUser = User::where('type', 'Doctor')->first();

        if (! $doctorUser) {
            $this->command->error('No user with type Doctor found.');
            return;
        }

        // Step 2: Get the doctor record using user_id
        $doctor = DB::table('doctors')->where('user_id', $doctorUser->id)->first();

        if (! $doctor) {
            $this->command->error('No doctor record found for user ID: ' . $doctorUser->id);
            return;
        }

        // Step 3: Insert doctor availability
        foreach (range(1, 5) as $i) {
            // Get random day keys (not the values)
            $dayKeys     = array_keys($days);
            $startDayKey = $faker->randomElement($dayKeys);
            $endDayKey   = $faker->randomElement($dayKeys);

            // Ensure end day is not before start day
            if ($endDayKey < $startDayKey) {
                $temp        = $endDayKey;
                $endDayKey   = $startDayKey;
                $startDayKey = $temp;
            }

            DB::table('doctor_availabilities')->insert([
                'doctor_id'  => $doctor->id,
                'day_start'  => $startDayKey,          // Store the numeric key
                'day_end'    => $endDayKey,            // Store the numeric key
                'time_start' => $faker->time('H:i:s'), // e.g., 09:00:00
                'time_end'   => $faker->time('H:i:s'), // e.g., 17:00:00
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'deleted_at' => null,
            ]);
        }

        $this->command->info("Doctor availability seeded for doctor ID: {$doctor->id}");
    }
}
