<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Templates;
class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $defaultTemplates = [
            ['title' => 'Revocable Trust - USVI'],
            ['title' => 'Pour over Last Will & Testament'],
            ['title' => 'Schedule of Trust Assets - USVI'],
            ['title' => 'Schedule of Non-Trust Assets - USVI'],
            ['title' => 'Assignment of Personal Affects, Furniture & Furnishings - USVI'],
            ['title' => 'Durable Power of Attorney - USVI'],
            ['title' => 'Advanced Medical Directives - USVI'],
            ['title' => 'Instructions For Funding The Trust & Assignment Letters - USVI'],
            ['title' => 'CONFLICT OF INTEREST DISCLOSURE AND WAIVER'],
            ['title' => 'RECEIPT ACKNOWLEDGEMENT AND DISCLAIMER'],
            ['title' => 'Last Will & Testament'],
            ['title' => 'Certification of Trust']
        ];

        Templates::insert($defaultTemplates);
    }
}
