<?php
namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecialtySeeder extends Seeder
{
    public function run()
    {
        // Get the first user with type 'Admin'
        $admin = User::where('type', 'Admin')->first();

        if (! $admin) {
            $this->command->error('No admin user found. Specialty seeding skipped.');
            return;
        }

        DB::table('specialties')->insert([
            [
                'title'      => 'Cardiology',
                'added_by'   => $admin->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title'      => 'Neurology',
                'added_by'   => $admin->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title'      => 'Dermatology',
                'added_by'   => $admin->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title'      => 'Pediatrics',
                'added_by'   => $admin->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        $this->command->info('Specialties seeded successfully.');
    }
}
