<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        // \App\Models\User::factory(10)->create();



        $this->call(PlanSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(CaseManagerSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(AdvisorSeeder::class);
        $this->call(AttorneySeeder::class);
        $this->call(TemplateSeeder::class);
        $this->call(CaseColorSeeder::class);
        $this->call(CaseTypeSeeder::class);
        $this->call(TooltipSeeder::class);

    }
}
