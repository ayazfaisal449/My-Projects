<?php
namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppointmentLabTestSeeder extends Seeder
{
    public function run()
    {
        $appointments = DB::table('appointments')->pluck('id');
        $labs         = DB::table('labs')->pluck('id');
        $adminUser    = User::where('type', 'Admin')->first();

        if ($appointments->isEmpty() || $labs->isEmpty() || ! $adminUser) {
            $this->command->error('At least one appointment, lab, and admin user must exist.');
            return;
        }

        // Fallback to the first available if not enough
        $appointment1 = $appointments[0];
        $appointment2 = $appointments[1] ?? $appointment1;

        $lab1 = $labs[0];
        $lab2 = $labs[1] ?? $lab1;

        DB::table('appointment_lab_tests')->insert([
            [
                'appointment_id' => $appointment1,
                'test_name'      => 'Complete Blood Count',
                'test_type_id'   => 2,
                'instructions'   => 'Fast for 8 hours',
                'lab_id'         => $lab1,
                'notes'          => 'Patient on medication',
                'attachments'    => 'cbc_report.pdf',
                'added_by'       => $adminUser->id,
                'created_at'     => Carbon::now(),
                'updated_at'     => Carbon::now(),
            ],
            [
                'appointment_id' => $appointment2,
                'test_name'      => 'Liver Function Test',
                'test_type_id'   => 3,
                'instructions'   => 'No alcohol 24 hours prior',
                'lab_id'         => $lab2,
                'notes'          => 'Check ALT/AST levels',
                'attachments'    => 'lft_report.pdf',
                'added_by'       => $adminUser->id,
                'created_at'     => Carbon::now(),
                'updated_at'     => Carbon::now(),
            ],
        ]);

        $this->command->info('Appointment lab tests seeded with available records.');
    }
}
