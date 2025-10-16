<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TooltipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tooltips')->truncate();
        if (DB::table('tooltips')->count() > 0) {
            return;
        }

        DB::table('tooltips')->insert([
            ['type_name' => "Trust Name", 'is_active' => '1'],
            ['type_name' => "Settlor", 'is_active' => '1'],
            ['type_name' => "Beneficiary", 'is_active' => '1'],
            ['type_name' => "Special Needs", 'is_active' => '1'],
            ['type_name' => "Minor", 'is_active' => '1'],
            ['type_name' => "Subject To Probate", 'is_active' => '1'],
            ['type_name' => "Trust Assets", 'is_active' => '1'],
            ['type_name' => "Non-trust assets", 'is_active' => '1'],
            ['type_name' => "Contingent Beneficiary", 'is_active' => '1'],
            ['type_name' => "% Gifted", 'is_active' => '1'],
            ['type_name' => "Special Terms/Conditions", 'is_active' => '1'],
            ['type_name' => "Life sustaining measures", 'is_active' => '1'],
            ['type_name' => "Resuscitation", 'is_active' => '1'],
            ['type_name' => "Organ Donation", 'is_active' => '1'],
            ['type_name' => "Release Agent Form Liability", 'is_active' => '1'],
            ['type_name' => "Autopsy", 'is_active' => '1'],
            // new additions
            ['type_name' => "List Beneficiaries If Your Descendants Fail To Survive", 'is_active' => '1'],
            ['type_name' => "Real Estate", 'is_active' => '1'],
            ['type_name' => "How Is Property Owned", 'is_active' => '1'],
            ['type_name' => "Real Estate: Estimated Value", 'is_active' => '1'],
            ['type_name' => "Property ID Number", 'is_active' => '1'],
            ['type_name' => "Name of the Business", 'is_active' => '1'],
            ['type_name' => "How Is Your Interest In The Business Owned", 'is_active' => '1'],
            ['type_name' => "Business Interest: Who/What Entity Owns It", 'is_active' => '1'],
            ['type_name' => "% Ownership", 'is_active' => '1'],
            ['type_name' => "Business Interest: Estimated Value", 'is_active' => '1'],
            ['type_name' => "Life Insurance: Who/What Entity Owns It", 'is_active' => '1'],
            ['type_name' => "Name of Person Who Is Insured", 'is_active' => '1'],
            ['type_name' => "Who Should Receive It", 'is_active' => '1'],
            ['type_name' => "Trustee", 'is_active' => '1'],
            ['type_name' => "Objectivity", 'is_active' => '1'],
            ['type_name' => "Executor", 'is_active' => '1'],
            ['type_name' => "Guardian", 'is_active' => '1'],
            ['type_name' => "Agents for Healthcare Decisions", 'is_active' => '1'],
            ['type_name' => "Agents for Financial Decisions", 'is_active' => '1'],
            ['type_name' => "Cost Of Trustee Services", 'is_active' => '1'],
            ['type_name' => "Conflicts", 'is_active' => '1'],
            ['type_name' => "Disposition of Remains", 'is_active' => '1'],
            ['type_name' => "Funeral Arrangements", 'is_active' => '1'],

            //more tooltip
            ['type_name' => "Real Estate -Who/What entity owns it", 'is_active' => '1'],
            ['type_name' => "Life Insurance - Type of Beneficiary", 'is_active' => '1'],
            ['type_name' => "Life Insurance - Death Benefit", 'is_active' => '1'],
            ['type_name' => "Financial Assets - Who/What entity owns it", 'is_active' => '1'],
            //team build new tooltips
            ['type_name' => "Trustee: Responsibility & Trustworthiness", 'is_active' => '1'],
            ['type_name' => "Trustee: Financial Intelligence & Decision-Making", 'is_active' => '1'],
            ['type_name' => "Trustee: Relevant Professional Expertise/Aptitudes", 'is_active' => '1'],
            ['type_name' => "Trustee: Health, Age, or Availability In the Future", 'is_active' => '1'],
            ['type_name' => "Trustee: Alleviation of Family Conflict ", 'is_active' => '1'],
            ['type_name' => "Trustee: Good Personal Financial Standing", 'is_active' => '1'],
            ['type_name' => "Executor: Health, Age, or Availability In the Future", 'is_active' => '1'],
            ['type_name' => "Executor: Flexible Schedule ", 'is_active' => '1'],
            ['type_name' => "Executor: Location ", 'is_active' => '1'],
            ['type_name' => "Executor: Understands My Heart", 'is_active' => '1'],
            ['type_name' => "Executor: Relevant Professional Expertise/Aptitudes", 'is_active' => '1'],
            ['type_name' => "Executor: Financial Intelligence & Decision-Making", 'is_active' => '1'],
            ['type_name' => "Guardian: Love for the child(ren) as their own", 'is_active' => '1'],
            ['type_name' => "Guardian: Shared Values, Lifestyle and Parenting", 'is_active' => '1'],
            ['type_name' => "Guardian: Age & Health", 'is_active' => '1'],
            ['type_name' => "Guardian: Stable, Protective Environment", 'is_active' => '1'],
            ['type_name' => "Guardian: Financial Responsibility & Trustworthiness", 'is_active' => '1'],
            ['type_name' => "Guardian: Location", 'is_active' => '1'],
            ['type_name' => "Guardian: Ability to provide time and attention", 'is_active' => '1'],
            ['type_name' => "Guardian: Household/Family Dynamic", 'is_active' => '1'],
            ['type_name' => "healthcare decisions: Emotional Control to Carry Out My Wishes", 'is_active' => '1'],
            ['type_name' => "healthcare decisions: Absence of Conflicts of Interest", 'is_active' => '1'],
            ['type_name' => "healthcare decisions: Love & Care For My Well-being", 'is_active' => '1'],
            ['type_name' => "healthcare decisions: Trustworthiness", 'is_active' => '1'],
            ['type_name' => "healthcare decisions: Location", 'is_active' => '1'],
            ['type_name' => "financial decisions: Health, Age or Availability In the Future", 'is_active' => '1'],
            ['type_name' => "financial decisions: Flexible Schedule", 'is_active' => '1'],
            ['type_name' => "financial decisions: Location", 'is_active' => '1'],
            ['type_name' => "financial decisions: Financial Intelligence & Decision-Making ", 'is_active' => '1'],
            ['type_name' => "financial decisions: Relevant Professional Expertise/Aptitudes", 'is_active' => '1'],
            ['type_name' => "financial decisions: Financial Responsibility & Trustworthiness", 'is_active' => '1'],


        ]);
    }
}
