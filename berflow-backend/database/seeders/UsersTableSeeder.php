<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // First delete existing data
        DB::table('model_has_roles')->delete();
        DB::table('roles')->delete();
        DB::table('users')->delete();

        // Create roles
        $roles = ['admin', 'owner', 'pharmacy', 'doctor', 'patient', 'hospital', 'doctor nurse', 'hospital nurse', 'hospital user', 'doctor user', 'lab'];
        foreach ($roles as $role) {
            Role::create(['name' => $role, 'guard_name' => 'web']);
        }

        // Create users array
        $users = [
            'Admin' => [
                'first_name' => 'Admin',
                'last_name'  => 'User',
                'email'      => 'admin@berflow.com',
            ],
            // 'Owner'    => [
            //     'first_name' => 'Owner',
            //     'last_name'  => 'User',
            //     'email'      => 'owner@berflow.com',
            // ],
            // 'Pharmacy' => [
            //     'first_name' => 'Pharmacy',
            //     'last_name'  => 'User',
            //     'email'      => 'pharmacy@berflow.com',
            // ],
            // 'Doctor'   => [
            //     'first_name' => 'Doctor',
            //     'last_name'  => 'User',
            //     'email'      => 'doctor@berflow.com',
            // ],
            // 'Patient'  => [
            //     'first_name' => 'Patient',
            //     'last_name'  => 'User',
            //     'email'      => 'patient@berflow.com',
            // ],
            // 'Hospital' => [
            //     'first_name' => 'Hospital',
            //     'last_name'  => 'User',
            //     'email'      => 'hospital@berflow.com',
            // ],
        ];

        $createdUsers = [];
        foreach ($users as $type => $data) {
            $userData = [
                'first_name'        => $data['first_name'],
                'last_name'         => $data['last_name'],
                'type'              => $type,
                'email'             => $data['email'],
                'email_verified_at' => now(),
                'password'          => Hash::make('123456789'),
                'remember_token'    => Str::random(10),
                'created_at'        => now(),
                'updated_at'        => now(),
            ];

            // If Hospital, add added_by = owner id
            if ($type === 'Hospital') {
                $ownerUser            = $createdUsers['Owner'] ?? User::where('type', 'Owner')->first();
                $userData['added_by'] = $ownerUser->id ?? null;
            }

            $user = User::create($userData);
            $user->assignRole($type);

            if ($type === 'Hospital') {
                $permissions = [
                    'hospital-dashboard',
                    'hospital-doctors',
                    'hospital-patients',
                    'hospital-appointments',
                    'hospital-communication',
                    'hospital-billing',
                    'hospital-pharmacies',
                    'hospital-labs',
                    'hospital-reports',
                    'hospital-profile',
                ];
                $user->givePermissionTo($permissions);
            }

            $createdUsers[$type] = $user;

            // Add profile entry
            $tableMap = [
                'Admin' => 'admins',
                // 'Owner'    => 'owners',
                // 'Pharmacy' => 'pharmacies',
                // 'Doctor'   => 'doctors',
                // 'Patient'  => 'patients',
                // 'Hospital' => 'hospitals',
            ];
            if (isset($tableMap[$type])) {
                DB::table($tableMap[$type])->insert([
                    'user_id'    => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        $hospital = User::where('type', 'Hospital')->first();

        if (! $hospital) {
            $this->command->error('No hospital user found. Lab seeding skipped.');
            return;
        }

        $password = '12345678';

// Insert multiple records
        $labUsers = DB::table('users')->insert([
            [
                'first_name' => 'Central',
                'last_name'  => 'Lab',
                'email'      => 'central@example.com',
                'type'       => 'Lab',
                'added_by'   => $hospital->id,
                'password'   => Hash::make($password),
            ],
            [
                'first_name' => 'Eastside',
                'last_name'  => 'Diagnostics',
                'email'      => 'eastside@example.com',
                'type'       => 'Lab',
                'added_by'   => $hospital->id,
                'password'   => Hash::make($password),
            ],
        ]);
        $labUsers = User::whereIn('email', ['central@example.com', 'eastside@example.com'])->get();
        foreach ($labUsers as $user) {
            $user->assignRole('Lab');
        }

    }
}
