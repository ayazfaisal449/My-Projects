<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\RoleEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder {
    public function run() {

        $roles = RoleEnum::cases();

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }

        $permissions =[
            'dashboard_read',
            'dashboard_full',
            'employee_read',
            'employee_full',
            'recruitment_read',
            'recruitment_full',
            'attendance_read',
            'attendance_full',
            'payroll_read',
            'payroll_full',
            'timeoff_read',
            'timeoff_full',
            'performance_read',
            'performance_full',
            'report_read',
            'report_full',
            'settings_read',
            'settings_full',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $users = [
            ['email' => 'admin@test.com','password' => '12345678','role' => RoleEnum::ADMIN->value],
            ['email' => 'employee@test.com','password' => '12345678','role' => RoleEnum::EMPLOYEE->value],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
                'verify' => '1',
            ]);
            $user->assignRole($userData['role']);
        }
    }
}
