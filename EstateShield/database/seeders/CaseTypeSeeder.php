<?php

namespace Database\Seeders;

use App\Models\CaseType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CaseTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $case_type1= CaseType::create([
            'title' => 'Basic',
            'added_by' => 'Admin',
            'status' => '1',
            'details' => 'about Basic Plan',

        ]);
        $case_type2= CaseType::create([
            'title' => 'Premium',
            'added_by' => 'Admin',
            'status' => '1',
            'details' => 'about Premium Plan',

        ]);
    }
}
