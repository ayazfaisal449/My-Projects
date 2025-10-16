<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LabRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Prevent duplicate entry
        DB::table('roles')->updateOrInsert(
            ['name' => 'Lab'],
            ['guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()]
        );
    }
}
