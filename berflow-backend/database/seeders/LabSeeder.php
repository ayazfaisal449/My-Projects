<?php
namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabSeeder extends Seeder
{
    public function run()
    {
        // Get first user with type = 'Hospital'
        $hospital = User::where('type', 'Hospital')->first();

        if (! $hospital) {
            $this->command->error('No hospital user found. Lab seeding skipped.');
            return;
        }

        DB::table('labs')->insert([
            [
                'name'       => 'Central Lab',
                'in_charge'  => 'Dr. John Doe',
                'location'   => 'New York',
                'latitude'   => '40.7128',
                'longitude'  => '-74.0060',
                'contact'    => '123-456-7890',
                'email'      => 'central@example.com',
                'status'     => 'Active',
                'added_by'   => $hospital->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name'       => 'Eastside Diagnostics',
                'in_charge'  => 'Dr. Jane Smith',
                'location'   => 'Chicago',
                'latitude'   => '41.8781',
                'longitude'  => '-87.6298',
                'contact'    => '321-654-0987',
                'email'      => 'eastside@example.com',
                'status'     => 'In-active',
                'added_by'   => $hospital->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        $this->command->info('Labs seeded successfully.');
    }
}
