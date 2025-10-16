<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('roles')->insert([
            [
              'name' => 'Admin',
              'guard_name'=>'web',
            ],
            [
              'name' => 'Case Manager',
              'guard_name'=>'web',
            ],
            [
              'name' => 'Client',
              'guard_name'=>'web',

            ],

            [
              'name' => 'Advisor',
              'guard_name'=>'web',

            ],
            [
                'name' => 'Attorney',
                'guard_name'=>'web',

              ]
        ]);
    }
}
