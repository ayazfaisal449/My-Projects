<?php
namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppointmentSeeder extends Seeder
{
    public function run()
    {
        // Get first user of each type
        $patientUser  = User::where('type', 'Patient')->first();
        $hospitalUser = User::where('type', 'Hospital')->first();
        $doctorUser   = User::where('type', 'Doctor')->first();

        // Get related models
        $patient   = DB::table('patients')->where('user_id', $patientUser?->id)->first();
        $doctor    = DB::table('doctors')->where('user_id', $doctorUser?->id)->first();
        $specialty = DB::table('specialties')->first();

        if (! $patient || ! $hospitalUser || ! $doctor || ! $specialty) {
            $this->command->error('Required patient, doctor, hospital or specialty not found.');
            return;
        }

        // Insert appointments
        DB::table('appointments')->insert([
            [
                'patient_id'             => $patient->id,
                'hospital_id'            => $hospitalUser->id,
                'doctor_id'              => $doctor->id,
                'specialty_id'           => $specialty->id,
                'date'                   => '2025-06-10',
                'time'                   => '10:00 AM',
                'symptoms_and_condition' => 'Mild headache and dizziness',
                'type'                   => 'Physical',
                'status'                 => 'Pending',
                'created_at'             => Carbon::now(),
                'updated_at'             => Carbon::now(),
            ],
            [
                'patient_id'             => $patient->id,
                'hospital_id'            => $hospitalUser->id,
                'doctor_id'              => $doctor->id,
                'specialty_id'           => $specialty->id,
                'date'                   => '2025-06-11',
                'time'                   => '02:00 PM',
                'symptoms_and_condition' => 'Frequent migraines and nausea',
                'type'                   => 'Video Call',
                'status'                 => 'In-progress',
                'created_at'             => Carbon::now(),
                'updated_at'             => Carbon::now(),
            ],
            [
                'patient_id'             => $patient->id,
                'hospital_id'            => $hospitalUser->id,
                'doctor_id'              => $doctor->id,
                'specialty_id'           => $specialty->id,
                'date'                   => '2025-06-12',
                'time'                   => '09:00 AM',
                'symptoms_and_condition' => 'Chest pain and shortness of breath',
                'type'                   => 'Physical',
                'status'                 => 'Completed',
                'created_at'             => Carbon::now(),
                'updated_at'             => Carbon::now(),
            ],
        ]);

        $this->command->info('Appointments seeded successfully with dynamic IDs.');
    }
}
