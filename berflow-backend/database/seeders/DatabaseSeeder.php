<?php
namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            PortalPermissionsSeeder::class,
            UsersTableSeeder::class,
            // DoctorSeeder::class,
            // PatientSeeder::class,
            // HospitalPharmacySeeder::class,
            // LabSeeder::class,
            // SpecialtySeeder::class,
            // AppointmentSeeder::class,
            // DoctorChargesSeeder::class,
            // DoctorAvailabilitySeeder::class,
            SubscriptionPlansSeeder::class,
        ]);
    }

}
