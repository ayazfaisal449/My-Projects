<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles with api guard
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $userRole = Role::create(['name' => 'user', 'guard_name' => 'api']);

        // Create permissions
        $permissions = [
            // User management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'activate_users',
            'deactivate_users',
            
            // Event management
            'view_events',
            'create_events',
            'edit_events',
            'delete_events',
            'approve_events',
            'reject_events',
            
            // Team management
            'view_teams',
            'create_teams',
            'edit_teams',
            'delete_teams',
            'manage_teams',
            
            // Sport types
            'view_sport_types',
            'create_sport_types',
            'edit_sport_types',
            'delete_sport_types',
            
            // Boost plans
            'view_boost_plans',
            'create_boost_plans',
            'edit_boost_plans',
            'delete_boost_plans',
            
            // Reports
            'view_reports',
            'resolve_reports',
            'dismiss_reports',
            
            // Payments
            'view_payments',
            'refund_payments',
            
            // Analytics
            'view_analytics',
            'export_data',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'api']);
        }

        // Assign all permissions to admin role
        $adminRole->givePermissionTo(Permission::all());

        // Assign basic permissions to user role
        $userRole->givePermissionTo([
            'view_events',
            'create_events',
            'edit_events',
            'delete_events',
            'view_teams',
            'create_teams',
            'edit_teams',
            'delete_teams',
            'view_sport_types',
            'create_sport_types',
        ]);

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@playli.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
            'is_active' => true,
            'signup_paid_at' => now(),
            'age' => 30,
            'gender' => 'prefer_not_to_say',
        ]);

        // Assign admin role
        $admin->assignRole($adminRole);

        // Create a test regular user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@playli.com',
            'password' => Hash::make('user123'),
            'email_verified_at' => now(),
            'is_active' => true,
            'signup_paid_at' => now(),
            'age' => 25,
            'gender' => 'male',
        ]);

        // Assign user role
        $user->assignRole($userRole);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@playli.com');
        $this->command->info('Password: admin123');
        $this->command->info('');
        $this->command->info('Test user created successfully!');
        $this->command->info('Email: user@playli.com');
        $this->command->info('Password: user123');
    }
}