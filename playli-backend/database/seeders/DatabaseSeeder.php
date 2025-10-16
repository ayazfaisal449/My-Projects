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
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Call AdminSeeder first to create roles and admin user
        $this->call([
            AdminSeeder::class,
        ]);

        // Create Passport personal access client for API authentication
        $this->command->info('Creating Passport personal access client...');
        $this->command->call('passport:client', [
            '--personal' => true,
            '--name' => 'Playli Personal Access Client',
        ]);
        $this->command->info('✅ Passport personal access client created successfully!');
    }
}
