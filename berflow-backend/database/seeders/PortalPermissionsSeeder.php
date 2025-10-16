<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PortalPermissionsSeeder extends Seeder
{
    public function run()
    {
        $portalModules = [
            'admin'    => [
                'dashboard'  => [
                    'text' => 'Dashboard',
                ],
                'owners'     => [
                    'text' => 'Owners',
                ],
                'doctors'    => [
                    'text' => 'Doctors',
                ],
                'pharmacies' => [
                    'text' => 'Pharmacies',
                ],
                'patients'   => [
                    'text' => 'Patients',
                ],
                'settings'   => [
                    'text' => 'Settings',
                ],
            ],
            'owner'    => [
                'dashboard'     => [
                    'text' => 'Dashboard',
                ],
                'hospitals'     => [
                    'text' => 'Hospitals',
                ],
                'communication' => [
                    'text' => 'Communication',
                ],
                'settings'      => [
                    'text' => 'Settings',
                ],
            ],
            'pharmacy' => [
                'dashboard'            => [
                    'text' => 'Dashboard',
                ],
                'affiliated_hospitals' => [
                    'text' => 'Affiliated Hospitals',
                ],
                'prescriptions'        => [
                    'text' => 'Prescriptions',
                ],
                'communication'        => [
                    'text' => 'Communication',
                ],
                'settings'             => [
                    'text' => 'Settings',
                ],
            ],
            'patient'  => [
                'dashboard'     => [
                    'text' => 'Dashboard',
                ],
                'appointments'  => [
                    'text' => 'Appointments',
                ],
                'communication' => [
                    'text' => 'Communication',
                ],
                'prescriptions' => [
                    'text' => 'Prescriptions',
                ],
                'test_reports'  => [
                    'text' => 'Test Reports',
                ],
                'patient_data'  => [
                    'text' => 'My Patient Data',
                ],
                'settings'      => [
                    'text' => 'Settings',
                ],
            ],
            'doctor'   => [
                'dashboard'     => [
                    'text' => 'Dashboard',
                ],
                'patients'      => [
                    'text' => 'Patients',
                ],
                'appointments'  => [
                    'text' => 'Appointments',
                ],
                'communication' => [
                    'text' => 'Communication',
                ],
                'billing'       => [
                    'text'    => 'Billing',
                    'submenu' => [
                        'eob'        => [
                            'text' => 'EOB',
                        ],
                        'accounting' => [
                            'text' => 'Accounting',
                        ],
                    ],
                ],
                'pharmacies'    => [
                    'text' => 'Pharmacies',
                ],
                'labs'          => [
                    'text' => 'Labs',
                ],
                'reports'       => [
                    'text' => 'Reports',
                ],
                'profile'       => [
                    'text' => 'Settings',
                ],
            ],
            'hospital' => [
                'dashboard'     => [
                    'text' => 'Dashboard',
                ],
                'doctors'       => [
                    'text' => 'Doctors',
                ],
                'patients'      => [
                    'text' => 'Patients',
                ],
                'appointments'  => [
                    'text' => 'Appointments',
                ],
                'communication' => [
                    'text' => 'Communication',
                ],
                'billing'       => [
                    'text'    => 'Billing',
                    'submenu' => [
                        'eob'        => [
                            'text' => 'EOB',
                        ],
                        'accounting' => [
                            'text' => 'Accounting',
                        ],
                    ],
                ],
                'pharmacies'    => [
                    'text' => 'Pharmacies',
                ],
                'labs'          => [
                    'text' => 'Labs',
                ],
                'reports'       => [
                    'text' => 'Reports',
                ],
                'profile'       => [
                    'text' => 'Settings',
                ],
            ],
        ];

        foreach ($portalModules as $type => $modules) {
            foreach ($modules as $module => $data) {
                // Create main permission
                Permission::firstOrCreate([
                    'name'         => "$type-$module",
                    'type'         => $type,
                    'display_name' => $data['text'],
                    'guard_name'   => 'web',
                ]);

                // // Handle submenus if they exist
                // if (isset($data['submenu'])) {
                //     foreach ($data['submenu'] as $submodule => $subdata) {
                //         Permission::firstOrCreate([
                //             'name'       => $subdata['text'],
                //             'type'       => $type,
                //             'guard_name' => 'web',
                //         ]);
                //     }
                // }

            }
        }
    }
}
