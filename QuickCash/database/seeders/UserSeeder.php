<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\UserBusinessInformation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name'  => 'Admin',
            'email'      => 'admin@test.com',
            'password'   => Hash::make('12345678'),
        ]);
        $admin->assignRole('admin');
        $userInformation = UserBusinessInformation::create([
            'user_id'       => $admin->id,
            'business_name' => 'Admin Business',
            'type'          => 'Admin Business Type',
            'address'       => 'Admin Address',
            'city'          => 'Admin City',
            'state'         => 'Admin State',
            'country'       => 'Admin Country',
            'zip_code'      => '12345',
        ]);

        $client = User::create([
            'first_name' => 'Client',
            'last_name'  => 'Client',
            'email'      => 'client@test.com',
            'password'   => Hash::make('12345678'),
        ]);
        $client->assignRole('client');
        $userInformation = UserBusinessInformation::create([
            'user_id'       => $client->id,
            'business_name' => 'Client Business',
            'type'          => 'Client Business Type',
            'address'       => 'Client Address',
            'city'          => 'Client City',
            'state'         => 'Client State',
            'country'       => 'Client Country',
            'zip_code'      => '12345',
        ]);
    }
}
