<?php

namespace App\Http\Controllers\common;

use App\events\SetNotification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Models\AdvanceMedicalDirectives;
use App\Models\BasicInfoBeneficiar;
use App\Models\BasicInfoCreator;
use App\Models\ClientCase;
use App\Models\GavelDocument;
use App\Models\GavelDocumentTracking;
use App\Models\Liabilities;
use App\Models\Notification;
use App\Models\OnboardingBasicInformation;
use App\Models\Subscription;
use App\Models\Task;
use App\Models\TeamExecutor;
use App\Models\TeamFinancialAgent;
use App\Models\TeamGuardian;
use App\Models\TeamHealthcareAgent;
use App\Models\TeamTrustee;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustFinancialAssets;
use App\Models\TrustLifeInsurance;
use App\Models\TrustRealEstate;
use App\Models\User;
use App\Models\WhoGetAccountGiftReceiver;
use App\Models\WhogetAutoMobile;
use App\Models\WhogetBusinessInterest;
use App\Models\WhogetFinancialAsset;
use App\Models\WhogetHouseHold;
use App\Models\WhoGetInsuranceGiftReceiver;
use App\Models\WhogetLifeInsurance;
use App\Models\WhogetRealEstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GavelController extends Controller
{
    public function sendToGavelWithDummy()
    {
        $baseUrl = config('services.gavel.base_url');
        $apiKey = config('services.gavel.api_key');

        $payload = [
            "variables" => [
                "Is_This_A_Will_or_Trust_Plan" => "Trust-based plan",
                "Trust_Name" => "Example Trust Name",
                "Creator_1_Full_Name" => "John Doe",
                "Creator_1_DOB" => "2020-01-01T00:00:00-07:00",
                "Creator_1_Mailing_Address" => "1234 Elm Street, Springfield, IL",
                "Creator_1_Marital_Status" => "Single",
                "Creator_1_Spouse_Name" => "Jane Doe",
                "Is_there_a_co_creator_of_this_trust" => true,
                "Creator_2_Full_Name" => "Jane Doe",
                "Creator_2_DOB" => "2020-01-01T00:00:00-07:00",
                "Creator_2_Mailing_Address" => "1234 Elm Street, Springfield, IL",
                "Creator_2_Marital_Status" => "Single",
                "Creator_2_Spouse_Name" => "John Doe",
                "Residuary_Beneficiaries" => [
                    [
                        "Residuary_Beneficiary_Name" => "Test Beneficiary",
                        "Residuary_Beneficiary_DOB" => "2020-01-01T00:00:00-07:00",
                        "Residuary_Beneficiary_Relationship_To_The_Creator" => "Child",
                        "Which_Creator_Is_This_Beneficiary_Related_To" => "Test text",
                        "Special_Needs_Status_of_Residuary_Beneficiary" => true,
                        "Minor_Status_of_Residuary_Beneficiary" => true
                    ]
                ],
                "Beneficiaries_If_Descendants_Do_Not_Survive" => [
                    [
                        "Beneficiary_Name_If_Descendants_Do_Not_Survive" => "Test Beneficiary 2",
                        "Beneficiary_DOB_If_Descendants_Do_Not_Survive" => "2020-01-01T00:00:00-07:00",
                        "Beneficiary_Relationship_To_The_Creators_If_Descendants_Do_Not_Survive" => "Child",
                        "Which_Creator_Is_This_Beneficiary_Related_To_If_Descendants_Do_Not_Survive" => "Both",
                        "Special_Needs_Status_of_Beneficiary_If_Descendants_Do_Not_Survive" => true,
                        "Minor_Status_of_Beneficiary_If_Descendants_Do_Not_Survive" => true
                    ]
                ],
                "Asset_types" => [
                    "Real Estate",
                    "Business Interests"
                ],
                "Real_Estate_Assets" => [
                    [
                        "Real_Estate_Physical_Address" => "1234 Maple St, Springfield, IL",
                        "How_is_the_property_owned" => "Individual/Sole Ownership",
                        "Property_ID_Number" => "123456789",
                        "Which_Creator_Owns_This_Property" => "John Doe",
                        "Property_Value" => 500000,
                        "Property_Ownership_Percentage" => 100
                    ]
                ],
                "Business_Interests" => [
                    [
                        "Legal_Name_of_Business" => "Doe Enterprises",
                        "How_Is_Your_Interest_In_The_Business_Owned_" => "By a Corporation",
                        "Which_Creator_Owns_The_Business" => "John Doe",
                        "Business_Ownership_Percentage" => 50,
                        "Business_Value" => 1000000
                    ]
                ],
                "Life_Insurance_Information" => [
                    [
                        "Insurance_Company" => "Test Insurance Co.",
                        "Type_of_Life_Insurance_Beneficiary" => "Life insurance with you or your estate as the beneficiary",
                        "Policy_Number" => "1234567890",
                        "Death_Benefit" => 200000,
                        "Which_Creator_Owns_the_Policy" => "John Doe",
                        "Name_of_Person_Who_Is_Insured_" => "John Doe"
                    ]
                ],
                "Financial_Assets" => [
                    [
                        "Name_Of_Financial_Institution" => "Test Bank",
                        "Type_of_Account" => "Bank Account with payable on death or transfer on death beneficiaries",
                        "Which_Creator_Owns_It_The_Account" => "John Doe",
                        "Account_Value" => 50000,
                        "Account_Number" => "1234567890",
                        "Account_Beneficiary" => "Jane Doe"
                    ]
                ],
                "Liability_types" => [
                    "Mortgage(s)",
                    "Student Loan(s)"
                ],
                "Mortgages" => [
                    [
                        "Mortgage_Lender_Name" => "Test Bank",
                        "Mortgage_Who_Is_Responsible_For_This_Debt" => "John Doe",
                        "Mortgage_Lender_Address" => "Test Bank Address",
                        "Mortgage_Lender_Telephone" => "555-1234",
                        "Mortgage_Account_Number" => "9876543210",
                        "Mortgage_Balance" => 150000,
                        "Mortgage_Payment" => 1500,
                        "Mortgage_Maturity_Date" => "2030-01-01T00:00:00-07:00"
                    ]
                ],
                "Student_Loans" => [
                    [
                        "Student_Loan_Lender_Name" => "Student Loan Co.",
                        "Student_Loan_Whos_Is_Responsible_For_This_Debt" => "John Doe",
                        "Student_Loan_Lender_Address" => "Student Loan Co. Address",
                        "Student_Loan_Lender_Telephone" => "555-5678",
                        "Student_Loan_Account_Number" => "1122334455",
                        "Student_Loan_Outstanding_Balance" => 30000,
                        "Student_Loan_Minimum_Monthly_Payment" => 300,
                        "Student_Loan_Schedule_Maturity_Date" => "2035-01-01T00:00:00-07:00"
                    ]
                ],
                "Vehicle_Loans" => [
                    [
                        "Vehicle_Loan_Lender_Name" => "Auto Loan Co.",
                        "Vehicle_Loan_Whos_Is_Responsible_For_This_Debt" => "John Doe",
                        "Vehicle_Loan_Lender_Address" => "Auto Loan Co. Address",
                        "Vehicle_Loan_Lender_Telephone" => "555-8765",
                        "Vehicle_Loan_Account_Number" => "9988776655",
                        "Vehicle_Loan_Outstanding_Balance" => 20000,
                        "Vehicle_Loan_Minimum_Monthly_Payment" => 400,
                        "Vehicle_Loan_Schedule_Maturity_Date" => "2027-01-01T00:00:00-07:00"
                    ]
                ],
                "Personal_Loans" => [
                    [
                        "Personal_Loan_Lender_Name" => "Personal Loan Co.",
                        "Personal_Loan_Whos_Is_Responsible_For_This_Debt" => "John Doe",
                        "Personal_Loan_Lender_Address" => "Personal Loan Co. Address",
                        "Personal_Loan_Lender_Telephone" => "555-3456",
                        "Personal_Loan_Account_Number" => "6677889900",
                        "Personal_Loan_Outstanding_Balance" => 10000,
                        "Personal_Loan_Minimum_Monthly_Payment" => 200,
                        "Personal_Loan_Schedule_Maturity_Date" => "2025-01-01T00:00:00-07:00"
                    ]
                ],
                "Credit_Cards" => [
                    [
                        "Credit_Cards_Lender_Name" => "Credit Card Co.",
                        "Credit_Cards_Whos_Is_Responsible_For_This_Debt" => "John Doe",
                        "Credit_Cards_Lender_Address" => "Credit Card Co. Address",
                        "Credit_Cards_Lender_Telephone" => "555-1234",
                        "Credit_Cards_Account_Number" => "1234567890",
                        "Credit_Cards_Outstanding_Balance" => 5000,
                        "Credit_Cards_Minimum_Monthly_Payment" => 150,
                        "Credit_Cards_Schedule_Maturity_Date" => "2028-01-01T00:00:00-07:00"
                    ]
                ],
                "Other_Liabilities" => [
                    [
                        "Other_Liabilities_Lender_Name" => "Other Lender",
                        "Other_Liabilities_Whos_Is_Responsible_For_This_Debt" => "John Doe",
                        "Other_Liabilities_Lender_Address" => "Other Lender Address",
                        "Other_Liabilities_Lender_Telephone" => "555-5678",
                        "Other_Liabilities_Account_Number" => "1122334455",
                        "Other_Liabilities_Outstanding_Balance" => 2000,
                        "Other_Liabilities_Minimum_Monthly_Payment" => 100,
                        "Other_Liabilities_Schedule_Maturity_Date" => "2026-01-01T00:00:00-07:00"
                    ]
                ],
                "Real_Estate_Distribution" => [
                    [
                        "Real_Estate_Who_Should_Receive_It" => "Test text",
                        "Real_Estate_Gift_Percentage" => 999.99,
                        "Real_Estate_Contingent_Beneficiary" => "Test text",
                        "Real_Estate_Special_Gift_Terms_Conditions_" => "Test text",
                        "Real_Estate_Allocation" => [
                            "Real_Estate_Physical_Address" => "Test text",
                            "How_is_the_property_owned" => "",
                            "Property_ID_Number" => "Test text",
                            "Which_Creator_Owns_This_Property" => "Test text",
                            "Property_Value" => 999,
                            "Property_Ownership_Percentage" => 999
                        ]
                    ]
                ],
                "Business_Interests_Distribution" => [
                    [
                        "Business_Interest_Who_Should_Receive_It" => "Test text",
                        "Business_Interest_Gift_Percentage" => 999.99,
                        "Business_Interest_Contingent_Beneficiary" => "Test text",
                        "Business_Interest_Special_Gift_Terms_Conditions" => "Test text",
                        "Business_Interest_Allocation" => [
                            "Legal_Name_of_Business" => "Test text",
                            "How_Is_Your_Interest_In_The_Business_Owned_" => "estateshield",
                            "Which_Creator_Owns_The_Business" => "estateshield",
                            "Business_Ownership_Percentage" => 999.99,
                            "Business_Value" => 999
                        ]
                    ]
                ],
                "Life_Insurance_Creator_1" => "Test text",
                "Creator_1_Life_Insurance_Allocation_Method" => "Percentage Allocation",
                "Life_Insurance_Creator_2" => "Test text",
                "Creator_2_Life_Insurance_Allocation_Method" => "Trustees Discretion",
                "Life_Insurance_Beneficiary" => [
                    [
                        "Life_Insurance_Beneficary_Name" => "Test text",
                        "Life_Insurance_Relationship_To_Creator_1" => "Spouse",
                        "Life_Insurance_Beneficary_Alocation_Percentage" => 999.99,
                        "Life_Insurance_Contingent_Beneficary_Name" => "Test text",
                        "Life_Insurance_Contingent_Beneficary_DOB" => "2020-01-01T00:00:00-07:00"
                    ]
                ],
                "Life_Insurance_Beneficiary_Creator_2" => [
                    [
                        "Life_Insurance_Beneficary_Name_Creator_2" => "Test text",
                        "Life_Insurance_Relationship_To_Creator_2" => "Spouse",
                        "Life_Insurance_Beneficary_Alocation_Percentage_Creator_2" => 999.99,
                        "Life_Insurance_Contingent_Beneficary_Name_Creator_2" => "Test text",
                        "Life_Insurance_Contingent_Beneficary_DOB_Creator_2" => "2020-01-01T00:00:00-07:00"
                    ]
                ],
                "Financial_Assets_Allocation" => [
                    [
                        "Financial_Account_Beneficary_Name" => "Test text",
                        "Financial_Account_Beneficiary_Relationship_To_Creator" => "Spouse",
                        "Financial_Account_Beneficary_Alocation_Percentage" => 999.99,
                        "Financial_Account_Contingent_Beneficary_Name" => "Test text",
                        "Financial_Account_Contingent_Beneficary_DOB" => "2020-01-01T00:00:00-07:00",
                        "Financial_Account_Contingent_Beneficary_Special_Terms_Conditions" => "terms"
                    ]
                ],
                "Vehicles_Allocation" => [
                    [
                        "Vehicle_Make_and_Model" => "Test text",
                        "Vehicle_Identification_Number" => "Test text",
                        "Vehicle_Location" => "Test text",
                        "Vehicle_Owner" => "Test text",
                        "Vehicle_Beneficiary" => "Test text",
                        "Vehicle_Contingent_Beneficary_Name" => "Test text",
                        "Vehicle_Special_Gift_Terms_Conditions" => "Test text"
                    ]
                ],
                "Personal_Efects_Allocation" => [
                    [
                        "Personal_Effect_Description" => "Test text",
                        "Personal_Effect_Identification_Number" => "Test text",
                        "Personal_Effect_Location" => "Test text",
                        "Personal_Effect_Owner" => "Test text",
                        "Personal_Effects_Beneficiary" => "Test text",
                        "Personal_Effects_Contingent_Beneficary_Name" => "Test text",
                        "Personal_Effects_Special_Gift_Terms_Conditions" => "Test text"
                    ]
                ],
                "Build_Team_estate_roles" => [
                    "Successor Trust (applicable if this is a trust-based estate plan)",
                    "Executor (always needed)"
                ],
                "Sucessor_Trustee_Name_Primary" => "Test text",
                "Sucessor_Trustee_Address_Primary" => "Test text",
                "Sucessor_Trustee_Name_Backup_1" => "Test text",
                "Sucessor_Trustee_Address_Backup_1" => "Test text",
                "Executor_Name_Primary_Creator_1" => "Test text",
                "Executor_Address_Primary_Creator_1" => "Test text",
                "Executor_Name_Backup_Creator_1" => "Test text",
                "Executor_Address_Backup_Creator_1" => "Test text",
                "Executor_Name_Primary_Creator_2" => "Test text",
                "Executor_Address_Primary_Creator_2" => "Test text",
                "Executor_Name_Backup_Creator_2" => "Test text",
                "Executor_Address_Backup_Creator_2" => "Test text",
                "Guardian_Name_Primary" => "Test text",
                "Guardian_Address_Primary" => "Test text",
                "Guardian_Name_Backup_1" => "Test text",
                "Guardian_Address_Backup_1" => "Test text",
                "Financial_Agent_Name_Primary_Creator_1" => "Test text",
                "Financial_Agent_Address_Primary_Creator_1" => "Test text",
                "Financial_Agent_Name_Backup_Creator_1" => "Test text",
                "Financial_Agent_Address_Backup_Creator_1" => "Test text",
                "Financial_Agent_Name_Primary_Creator_2" => "Test text",
                "Financial_Agent_Address_Primary_Creator_2" => "Test text",
                "Financial_Agent_Name_Backup__Creator_2" => "Test text",
                "Financial_Agent_Address_Backup_Creator_2" => "Test text",
                "Healthcare_Agent_Name_Primary_Creator_1" => "Test text",
                "Healthcare_Agent_Address_Primary_Creator_1" => "Test text",
                "Healthcare_Agent_Home_Number_Primary_Creator_1" => "Test text",
                "Healthcare_Agent_Cell_Number_Primary_Creator_1" => "Test text",
                "Healthcare_Agent_Name_Backup__Creator_1" => "Test text",
                "Healthcare_Agent_Address_Backup_Creator_1" => "Test text",
                "Healthcare_Agent_Home_Number_Backup_Creator_1" => "Test text",
                "Healthcare_Agent_Cell_Number_Backup_Creator_1" => "Test text",
                "Healthcare__Agent_Name_Primary_Creator_2" => "Test text",
                "Healthcare__Agent_Address_Primary_Creator_2" => "Test text",
                "Healthcare__Agent_Home_Number_Primary_Creator_2" => "Test text",
                "Healthcare__Agent_Cell_Number_Primary_Creator_2" => "Test text",
                "Healthcare_Agent_Name_Backup__Creator_2" => "Test text",
                "Healthcare__Agent_Address_Backup_Creator_2" => "Test text",
                "Healthcare__Agent_Home_Number_Backup_Creator_2" => "Test text",
                "Healthcare__Agent_Cell_Number_Backup_Creator_2" => "Test text",
                "LIFE_SUSTAINING_MEASURES_DIRECTIVE_CREATOR_1" => "DIRECTIVE 1",
                "Number_of_Days_To_Discountine_Life_Sustaining_Treatment_Creator_1" => "2",
                "RESUSCITATION_DIRECTIVE_Creator_1" => "I WANT to be resuscitated if my heart stops or if I stop breathing.",
                "ORGAN_DONATION_DIRECTIVE_CREATOR_1" => "I DO NOT WANT to donate any of my organs or tissues.",
                "The_Specific_Organ_I_Wish_to_Donate_Creator_1" => "Organ creator 1 abc",
                "Organ_Donation_Specific_Purpose_Creator_1" => "mra jism mri marzee",
                "Conflicts_Directive_Creator_1" => "My Physician",
                "Release_From_Liability_Directive_Creator_1" => "Release my agent from liability",
                "DISPOSITION_OF_REMAINS_DIRECTIVE_Creator_1" => "Cremation",
                "AUTOPSY_DIRECTIVE_CREATOR_1" => "I WANT an autopsy if my doctor recommends it",
                "LIFE_SUSTAINING_MEASURES_DIRECTIVE_CREATOR_2" => "DIRECTIVE 1",
                "Number_of_Days_To_Discountine_Life_Sustaining_Treatment_Creator_2" => "2",
                "RESUSCITATION_DIRECTIVE_Creator_2" => "I WANT to be resuscitated if my heart stops or if I stop breathing.",
                "ORGAN_DONATION_DIRECTIVE_CREATOR_2" => "I WANT to donate organs or tissue only for the specified purpose(s)",
                "The_Specific_Organ_I_Wish_to_Donate_Creator_2" => "heart, eyes",
                "Organ_Donation_Specific_Purpose_Creator_2" => "same as creator 1",
                "Conflicts_Directive_Creator_2" => "My Healthcare Agent",
                "Release_From_Liability_Directive_Creator_2" => "Do not release my agent from liability",
                "DISPOSITION_OF_REMAINS_DIRECTIVE_Creator_2" => "Cremation",
                "AUTOPSY_DIRECTIVE_CREATOR_2" => "I DO NOT WANT an autopsy",
                "Funeral_Arrangements_Person_in_charge_Creator_1" => "Test text",
                "Funeral_Arrangements_Telephone_Number_Creator_1" => "Test text",
                "Funeral_Arrangements_Address_Creator_1" => "Test text",
                "Funeral_Arrangements_Place_of_Service_Creator_1" => "Test text",
                "Funeral_Arrangements_Location_Address_Creator_1" => "Test text",
                "Funeral_Arrangements_Pallbearers_Names" => "Test text",
                "Funeral_Arrangements_Funeral_Speakers_Creator_1" => "Test text",
                "Funeral_Arrangements_Requested_Readings_Creator_1" => "Test text",
                "Funeral_Arrangements_Favorite_Music_Creator_1" => "Test text",
                "Funeral_Arrangements_Burial_Wardrobe_Creator_1" => "Test text",
                "Funeral_Arrangements_Additional_thoughts_requests_Creator_1" => "Test text",
                "Funeral_Arrangements_Person_in_charge_Creator_2" => "Test text",
                "Funeral_Arrangements_Telephone_Number_Creator_2" => "Test text",
                "Funeral_Arrangements_Address_Creator_2" => "Test text",
                "Funeral_Arrangements_Place_of_Service_Creator_2" => "Test text",
                "Funeral_Arrangements_Location_Address_Creator_2" => "Test text",
                "Funeral_Arrangements_Pallbearers_Names_2" => "Test text",
                "Funeral_Arrangements_Funeral_Speakers_Creator_2" => "Test text",
                "Funeral_Arrangements_Requested_Readings_Creator_2" => "Test text",
                "Funeral_Arrangements_Favorite_Music_Creator_2" => "Test text",
                "Funeral_Arrangements_Burial_Wardrobe_Creator_2" => "Test text",
                "Funeral_Arrangements_Additional_thoughts_requests_Creator_2" => "Test text"
            ]
        ];
        // dd($payload);
        try {
            $url = $baseUrl . '/api/documate/v1/interviews/Onboarding_Information_For_API_Call/new';

            $response = Http::withHeaders([
                'X-Api-Key' => $apiKey,
                'Accept' => 'application/json',
            ])->post($url, $payload);

            if ($response->successful()) {
                $responseData = $response->json();
                $sessionId = $responseData['id'] ?? $responseData['session_id'] ?? null;
                Log::info('SendToGavel Response', ['response' => $responseData]);
                return response()->json([
                    'message' => 'Data sent to Gavel successfully',
                    // 'document_id' => $responseData['document_id'] ?? null,
                    'session_id' => $sessionId,
                    'full_response' => $responseData,
                ]);
            } else {
                return response()->json([
                    'error' => 'Gavel returned an error',
                    'details' => $response->json(),
                ], $response->status());
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Request failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function GavelDocuments(Request $request)
    {
        $clientId = $request->client_id;
        $caseId = $request->caseId;
        ini_set('max_execution_time', 300);
        try {
            $trustData = OnboardingBasicInformation::where('user_id', $clientId)->first();
            if (!$trustData) {
                return response()->json(['error' => 'An error occurred', 'message' => 'Trust does not exist. Please complete onboarding information.'], 500);
            }

            // Check if documents already exist for this client
            $existingDocuments = GavelDocument::where('client_id', $clientId)->where('case_id', $caseId)->where('current_stage_status','legal_action')->delete();

            $sendResponse = $this->sendToGavel($trustData->id)->getData(true);
            $sessionId = $sendResponse['session_id'] ?? null;
            if (!$sessionId) {
                return response()->json(['error' => 'An error occurred', 'message' => 'No session_id returned from sendToGavel'], 500);
            }
            sleep(30);

            $documentsResponse = $this->getGavelDocuments($sessionId)->getData(true);
            if ($documentsResponse['message'] !== 'Document list fetched successfully') {
                return response()->json(['error' => 'An error occurred', 'message' => 'Failed to fetch documents from Gavel'], 500);
            }

            $documents = $documentsResponse['documents']['documents'] ?? [];
            // Save documents to database
            foreach ($documents as $document) {
                GavelDocument::create([
                    'session_id' => $sessionId,
                    'client_id' => $clientId,
                    'case_id' => $caseId,
                    'name' => $document['name'],
                    'slug' => Str::slug($document['name']) . '_' . $caseId,
                    'url' => $document['url'],
                    'format' => $document['format'],
                ]);
            }

            return view('attorney.cases.gavel-templates-list', compact('trustData', 'documents', 'clientId'));
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }

    public function sendToGavel($trustId)
    {
        $baseUrl = config('services.gavel.base_url');
        $apiKey = config('services.gavel.api_key');
        try {

            // Step 1: Fetch data from the database
            $basicInfo = OnboardingBasicInformation::findOrFail($trustId);
            $user_id = User::where('id', $basicInfo->user_id)->first();
            $creators = BasicInfoCreator::where('basic_info_id', $trustId)->orderBy('id')->get();
            $residuaryBeneficiaries = BasicInfoBeneficiar::where('basic_info_id', $trustId)->where('type', 1)->get();
            $descendantBeneficiaries = BasicInfoBeneficiar::where('basic_info_id', $trustId)->where('type', 2)->get();
            $realEstateAssets = TrustRealEstate::where('trust_id', $trustId)->get();
            $businessInterests = TrustBusinessIntrest::where('trust_id', $trustId)->get();
            $lifeInsurances = TrustLifeInsurance::where('trust_id', $trustId)->get();
            $financialAssets = TrustFinancialAssets::where('trust_id', $trustId)->get();
            $liabilities = Liabilities::where('trust_id', $trustId)->get();
            $realEstateDistributions = WhogetRealEstate::where('trust_id', $trustId)->get();
            $businessDistributions = WhogetBusinessInterest::where('trust_id', $trustId)->get();
            $lifeInsuranceDistributions = WhogetLifeInsurance::where('trust_id', $trustId)->get();
            $financialDistributions = WhogetFinancialAsset::where('trust_id', $trustId)->get();
            $autoMobileDistributions = WhogetAutoMobile::where('trust_id', $trustId)->get();
            $houseHoldDistributions = WhogetHouseHold::where('trust_id', $trustId)->get();
            $trustees = TeamTrustee::where('trust_id', $trustId)->orderBy('id')->get();
            $executors = TeamExecutor::where('trust_id', $trustId)->get();
            $guardians = TeamGuardian::where('trust_id', $trustId)->get();
            $healthcareAgents = TeamHealthcareAgent::where('trust_id', $trustId)->get();
            $financialAgents = TeamFinancialAgent::where('trust_id', $trustId)->get();
            $directives = AdvanceMedicalDirectives::where('trust_id', $trustId)->get();
            // Step 2: Map data to Gavel's structure
            $data = [];
            $planType = [
                1 => 'Will-based plan',
                2 => 'Trust-based plan',
            ];

            // Basic Information
            $data['Is_This_A_Will_or_Trust_Plan'] = $planType[$user_id?->package_id] ?? 'Trust-based plan';
            $data['Trust_Name'] = $basicInfo->trust_name ?? 'Example Trust Name';

            // Creators
            $creator1 = $creators->first();
            if ($creator1) {
                $data['Creator_1_Full_Name'] = $creator1->settlor_name ?? 'John Doe';
                $data['Creator_1_DOB'] = $creator1->settlor_dob ? \Carbon\Carbon::parse($creator1->settlor_dob)->format('Y-m-d\T00:00:00-07:00') : '2020-01-01T00:00:00-07:00';
                $data['Creator_1_Mailing_Address'] = $creator1->settlor_email ?? '1234 Elm Street, Springfield, IL';
                $data['Creator_1_Marital_Status'] = $creator1->settlor_maritalStatus ?? 'Single';
                $data['Creator_1_Spouse_Name'] = $creator1->spouse_name ?? 'Jane Doe';
            } else {
                $data['Creator_1_Full_Name'] = 'John Doe';
                $data['Creator_1_DOB'] = '2020-01-01T00:00:00-07:00';
                $data['Creator_1_Mailing_Address'] = '1234 Elm Street, Springfield, IL';
                $data['Creator_1_Marital_Status'] = 'Single';
                $data['Creator_1_Spouse_Name'] = 'Jane Doe';
            }

            $creator2 = $creators->skip(1)->first();
            $data['Is_there_a_co_creator_of_this_trust'] = $creator2 ? true : false;
            if ($creator2) {
                $data['Creator_2_Full_Name'] = $creator2->settlor_name ?? '';
                $data['Creator_2_DOB'] = $creator2->settlor_dob ? \Carbon\Carbon::parse($creator2->settlor_dob)->format('Y-m-d\T00:00:00-07:00') : '2020-01-01T00:00:00-07:00';
                $data['Creator_2_Mailing_Address'] = $creator2->settlor_email ?? '1234 Elm Street, Springfield, IL';
                $data['Creator_2_Marital_Status'] = $creator2->settlor_maritalStatus ?? 'Single';
                $data['Creator_2_Spouse_Name'] = $creator2->spouse_name ?? 'John Doe';
            }

            // Beneficiaries
            $data['Residuary_Beneficiaries'] = $residuaryBeneficiaries->map(function ($b) use ($creator1, $creator2) {
                $relationshipToSettlorTypes = [
                    1 => 'Child',
                    2 => 'Relative',
                    3 => 'Organization',
                    4 => 'Other Beneficiary',
                    5 => 'Spouse',
                ];
                return [
                    'Residuary_Beneficiary_Name' => $b->beneficiary_name ?? 'Test Beneficiary',
                    'Residuary_Beneficiary_DOB' => $b->beneficiary_dob ? \Carbon\Carbon::parse($b->beneficiary_dob)->format('Y-m-d\T00:00:00-07:00') : '2020-01-01T00:00:00-07:00',
                    'Residuary_Beneficiary_Relationship_To_The_Creator' => $relationshipToSettlorTypes[$b->relative_to_settlor] ?? '',
                    'Which_Creator_Is_This_Beneficiary_Related_To' => related_creator_name($b->relative_which_settlor, $creator1, $creator2),
                    'Special_Needs_Status_of_Residuary_Beneficiary' => (bool) ($b->special_needs ?? true),
                    'Minor_Status_of_Residuary_Beneficiary' => (bool) ($b->minor ?? true),
                ];
            })->values()->all();

            $data['Beneficiaries_If_Descendants_Do_Not_Survive'] = $descendantBeneficiaries->map(function ($b) use ($creator1, $creator2) {
                $relationshipToSettlorTypes = [
                    1 => 'Child',
                    2 => 'Relative',
                    3 => 'Organization',
                    4 => 'Other Beneficiary',
                    5 => 'Spouse',
                ];
                return [
                    'Beneficiary_Name_If_Descendants_Do_Not_Survive' => $b->beneficiary_name ?? 'Test Beneficiary 2',
                    'Beneficiary_DOB_If_Descendants_Do_Not_Survive' => $b->beneficiary_dob ? \Carbon\Carbon::parse($b->beneficiary_dob)->format('Y-m-d\T00:00:00-07:00') : '2020-01-01T00:00:00-07:00',
                    'Beneficiary_Relationship_To_The_Creators_If_Descendants_Do_Not_Survive' => $relationshipToSettlorTypes[$b->relative_to_settlor] ?? '',
                    'Which_Creator_Is_This_Beneficiary_Related_To_If_Descendants_Do_Not_Survive' => related_creator_name($b->relative_which_settlor, $creator1, $creator2),
                    'Special_Needs_Status_of_Beneficiary_If_Descendants_Do_Not_Survive' => (bool) ($b->special_needs ?? true),
                    'Minor_Status_of_Beneficiary_If_Descendants_Do_Not_Survive' => (bool) ($b->minor ?? true),
                ];
            })->values()->all();
            // Asset Types
            $assetTypes = [];
            if ($realEstateAssets->isNotEmpty()) $assetTypes[] = 'Real Estate';
            if ($businessInterests->isNotEmpty()) $assetTypes[] = 'Business Interests';
            if ($lifeInsurances->isNotEmpty()) $assetTypes[] = 'Life Insurance';
            if ($financialAssets->isNotEmpty()) $assetTypes[] = 'Financial Accounts';
            // if ($financialAssets->isNotEmpty()) $assetTypes[] = 'Vehicles';
            // if ($financialAssets->isNotEmpty()) $assetTypes[] = 'Personal Effects';
            $data['Asset_types'] = $assetTypes ?: [];

            // Real Estate Assets
            $data['Real_Estate_Assets'] = $realEstateAssets->map(function ($asset) use ($creator1, $creator2) {

                $realEstateDistribute = WhogetRealEstate::where('realestate_id', $asset->id)->first();
                $propertyOwnership = [
                    1 => 'Community Property with Survivorship Rights',
                    3 => 'Individual/Sole Ownership',
                    4 => 'Jointly Owned with Survivorship Rights',
                    6 => 'Tenancy In Common',
                    7 => 'Tenancy By Entirety',
                    8 => 'Owned By A Trust',

                ];
                return [
                    'Real_Estate_Physical_Address' => $asset->asset_realestate_address ?? '1234 Maple St, Springfield, IL',
                    'How_is_the_property_owned' => $propertyOwnership[$asset->realestate_property_owned] ?? '',
                    'Property_ID_Number' => $asset->realestate_id_number ?? '123456789',
                    'Which_Creator_Owns_This_Property' =>  related_creator_name($asset->realestate_entity_owned, $creator1, $creator2),
                    'Property_Value' => (float) ($asset->realestate_estimated ?? 500000),
                    'Property_Ownership_Percentage' => (float) ($asset->realestate_ownership_percentage ?? 100),
                    'Real_Estate_Contingent_Beneficiary' => isset($realEstateDistribute) ? $realEstateDistribute?->realestate_contingent_beneficiary ?? 'test contingent' : 'test contingent',
                    'Real_Estate_Contingent_Beneficiary_DOB' => $realEstateDistribute->realestate_contingent_beneficiary_dob
                        ? \Carbon\Carbon::parse($realEstateDistribute->realestate_contingent_beneficiary_dob)->format('Y-m-d\T00:00:00-07:00')
                        : '2020-01-01T00:00:00-07:00',
                    'Real_Estate_Who_Should_Receive_It_DOB' => $realEstateDistribute->realestate_reveiver_dob
                        ? \Carbon\Carbon::parse($realEstateDistribute->realestate_reveiver_dob)->format('Y-m-d\T00:00:00-07:00')
                        : '2020-01-01T00:00:00-07:00',
                    'Real_Estate_Gift_Percentage' => isset($realEstateDistribute) ? $realEstateDistribute->realestate_gift_percentage ?? '0:' : '0',
                    'Real_Estate_Special_Gift_Terms_Conditions' => isset($realEstateDistribute) ? $realEstateDistribute->realestate_terms_conditions ?? 'test terms and conditions' : 'test terms and conditions',
                    'Real_Estate_Who_Should_Receive_It' => isset($realEstateDistribute) ? $realEstateDistribute->realestate_reveiver_name ?? 'test receiver' : 'test receiver'
                ];
            })->values()->all();
            // Business Interests
            //   dd($businessDistributions);
            $data['Business_Interests'] = $businessInterests->map(function ($asset) use ($creator1, $creator2) {
                $businessOwned = [
                    1 => 'By a Corporation',
                    2 => 'By an Individual or Sole Proprietor',
                    3 => 'By a Limited Liability Corporation',
                    4 => 'Joint Ownership or By a Partnership',
                    5 => 'By a Trust',
                ];
                $businessDistribute = WhogetBusinessInterest::where('business_intrest_id', $asset->id)->first();

                return [
                    'Business_Interest_Contingent_Beneficiary' => isset($businessDistribute) ? $businessDistribute->business_contingent_beneficiary ?? ' Test business contingent' : 'Test business contingent',
                    'Business_Interest_Contingent_Beneficiary_DOB' => $businessDistribute->business_contingent_beneficiary_dob
                        ? \Carbon\Carbon::parse($businessDistribute->business_contingent_beneficiary_dob)->format('Y-m-d\T00:00:00-07:00')
                        : '2020-01-01T00:00:00-07:00',
                    'Business_Interest_Gift_Percentage' => isset($businessDistribute) ? $businessDistribute->business_gift_percentage ?? '20' : '20',
                    'Business_Interest_Special_Gift_Terms_Conditions' => isset($businessDistribute) ? $businessDistribute->business_terms_conditions ?? 'test business terms and conditions' : 'test business terms and conditions',
                    'Business_Interest_Who_Should_Receive_It' => isset($businessDistribute) ? $businessDistribute->business_receiver_name ?? 'Test Business Receiver' : '',
                    'Business_Interest_Who_Should_Receive_It_DOB' => $businessDistribute->business_receiver_dob
                        ? \Carbon\Carbon::parse($businessDistribute->business_receiver_dob)->format('Y-m-d\T00:00:00-07:00')
                        : '2020-01-01T00:00:00-07:00',
                    'Legal_Name_of_Business' => $asset->asset_business_name ?? 'Doe Enterprises',
                    'Legal_Name_of_Business' => $asset->asset_business_name ?? 'Doe Enterprises',
                    'How_Is_Your_Interest_In_The_Business_Owned_' => $businessOwned[$asset->asset_business_owned] ?? '',
                    'Which_Creator_Owns_The_Business' => related_creator_name($asset->business_entity_owns, $creator1, $creator2),
                    'Business_Ownership_Percentage' => (float) ($asset->asset_business_ownership ?? 50),
                    'Business_Value' => (float) ($asset->asset_business_estimated ?? 1000000),
                ];
            })->values()->all();
            // Life Insurance
            $data['Life_Insurance_Information'] = $lifeInsurances->map(function ($asset) use ($creator1, $creator2) {
                $beneficiaryType = [
                    1 => 'Life insurance with you or your estate as the beneficiary',
                    2 => 'Life insurance that lists someone else, other than you, as the beneficiary',
                    3 => 'Life insurance that list a trust/business as the beneficiary',
                ];
                return [
                    'Insurance_Company' => $asset->insurance_company_name ?? 'Test Insurance Co.',
                    'Type_of_Life_Insurance_Beneficiary' => $beneficiaryType[$asset->insurance_beneficiary_type] ?? 'Life insurance with you or your estate as the beneficiary',
                    'Policy_Number' => $asset->insurance_policy_number ?? '1234567890',
                    'Death_Benefit' => (float) ($asset->insurance_death_benefit ?? 200000),
                    'Which_Creator_Owns_the_Policy' => related_creator_name($asset->insurance_entity_owns, $creator1, $creator2),
                    'Name_of_Person_Who_Is_Insured_' => $asset->insurance_insured_person ?? 'John Doe',
                ];
            })->values()->all();


            // Financial Assets
            $data['Financial_Assets'] = $financialAssets->map(function ($asset) use ($creator1, $creator2) {
                $accountType = [
                    2 => 'Bank Account with payable on death or transfer on death beneficiaries',
                    3 => 'Individual',
                    4 => 'Investment/Retirement Account With Beneficiary',
                    5 => 'Investment/Retirement Account Without Beneficiary',
                    6 => 'Joint Account',
                    7 => 'Account owned by a trust or a business that is owned by a trust',
                    8 => 'Account owned by a business that is NOT owned by a trust',

                ];
                return [
                    'Name_Of_Financial_Institution' => $asset->financial_institute_name ?? 'Test Bank',
                    'Type_of_Account' => $accountType[$asset->financial_account_type] ?? '',
                    'Which_Creator_Owns_It_The_Account' =>  related_creator_name($asset->financial_entity_owns, $creator1, $creator2),
                    'Account_Value' => (float) ($asset->asset_finance_estimated ?? 50000),
                    'Account_Number' => $asset->financial_account_number ?? '1234567890',
                    'Account_Beneficiary' => $asset->financial_account_beneficiary ?? 'Jane Doe',
                ];
            })->values()->all();

            // Liability Types
            $liabilityTypes = [];
            if ($liabilities->where('type', 'mortgages')->isNotEmpty()) $liabilityTypes[] = 'Mortgage(s)';
            if ($liabilities->where('type', 'student_loan')->isNotEmpty()) $liabilityTypes[] = 'Student Loan(s)';
            if ($liabilities->where('type', 'vehicle_loan')->isNotEmpty()) $liabilityTypes[] = 'Vehicle Loan(s)';
            if ($liabilities->where('type', 'personal_loan')->isNotEmpty()) $liabilityTypes[] = 'Personal Loan(s)';
            if ($liabilities->where('type', 'credit_card')->isNotEmpty()) $liabilityTypes[] = 'Credit Card(s)';
            if ($liabilities->where('type', 'other_liability')->isNotEmpty()) $liabilityTypes[] = 'Other Liabilities';
            $data['Liability_types'] = $liabilityTypes ?: [];

            // Liabilities Mapping
            $data['Mortgages'] = $liabilities->where('type', 'mortgages')->map(function ($l) use ($creator1, $creator2) {
                return [
                    'Mortgage_Lender_Name' => $l->name ?? 'Test Bank',
                    'Mortgage_Who_Is_Responsible_For_This_Debt' => $l->loan_owned ?? 'John Doe',
                    'Mortgage_Lender_Address' => $l->address ?? 'Test Bank Address',
                    'Mortgage_Lender_Telephone' => $l->telephone ?? '555-1234',
                    'Mortgage_Account_Number' => $l->account_number ?? '9876543210',
                    'Mortgage_Balance' => (float) ($l->outstanding_balance ?? 150000),
                    'Mortgage_Payment' => (float) ($l->monthly_payment ?? 1500),
                    'Mortgage_Maturity_Date' => $l->payoff_date ? \Carbon\Carbon::parse($l->payoff_date)->format('Y-m-d\T00:00:00-07:00') : '2030-01-01T00:00:00-07:00',
                ];
            })->values()->all();

            $data['Student_Loans'] = $liabilities->where('type', 'student_loan')->map(function ($l) use ($creator1, $creator2) {
                return [
                    'Student_Loan_Lender_Name' => $l->name ?? 'Student Loan Co.',
                    'Student_Loan_Whos_Is_Responsible_For_This_Debt' => related_creator_name($l->loan_owned, $creator1, $creator2),
                    'Student_Loan_Lender_Address' => $l->address ?? 'Student Loan Co. Address',
                    'Student_Loan_Lender_Telephone' => $l->telephone ?? '555-5678',
                    'Student_Loan_Account_Number' => $l->account_number ?? '1122334455',
                    'Student_Loan_Outstanding_Balance' => (float) ($l->outstanding_balance ?? 30000),
                    'Student_Loan_Minimum_Monthly_Payment' => (float) ($l->monthly_payment ?? 300),
                    'Student_Loan_Schedule_Maturity_Date' => $l->payoff_date ? \Carbon\Carbon::parse($l->payoff_date)->format('Y-m-d\T00:00:00-07:00') : '2035-01-01T00:00:00-07:00',
                ];
            })->values()->all();

            $data['Vehicle_Loans'] = $liabilities->where('type', 'vehicle_loan')->map(function ($l) use ($creator1, $creator2) {
                return [
                    'Vehicle_Loan_Lender_Name' => $l->name ?? 'Auto Loan Co.',
                    'Vehicle_Loan_Whos_Is_Responsible_For_This_Debt' => related_creator_name($l->loan_owned, $creator1, $creator2),
                    'Vehicle_Loan_Lender_Address' => $l->address ?? 'Auto Loan Co. Address',
                    'Vehicle_Loan_Lender_Telephone' => $l->telephone ?? '555-8765',
                    'Vehicle_Loan_Account_Number' => $l->account_number ?? '9988776655',
                    'Vehicle_Loan_Outstanding_Balance' => (float) ($l->outstanding_balance ?? 20000),
                    'Vehicle_Loan_Minimum_Monthly_Payment' => (float) ($l->monthly_payment ?? 400),
                    'Vehicle_Loan_Schedule_Maturity_Date' => $l->payoff_date ? \Carbon\Carbon::parse($l->payoff_date)->format('Y-m-d\T00:00:00-07:00') : '2027-01-01T00:00:00-07:00',
                ];
            })->values()->all();

            $data['Personal_Loans'] = $liabilities->where('type', 'personal_loan')->map(function ($l) use ($creator1, $creator2) {
                return [
                    'Personal_Loan_Lender_Name' => $l->name ?? 'Personal Loan Co.',
                    'Personal_Loan_Whos_Is_Responsible_For_This_Debt' => related_creator_name($l->loan_owned, $creator1, $creator2),
                    'Personal_Loan_Lender_Address' => $l->address ?? 'Personal Loan Co. Address',
                    'Personal_Loan_Lender_Telephone' => $l->telephone ?? '555-3456',
                    'Personal_Loan_Account_Number' => $l->account_number ?? '6677889900',
                    'Personal_Loan_Outstanding_Balance' => (float) ($l->outstanding_balance ?? 10000),
                    'Personal_Loan_Minimum_Monthly_Payment' => (float) ($l->monthly_payment ?? 200),
                    'Personal_Loan_Schedule_Maturity_Date' => $l->payoff_date ? \Carbon\Carbon::parse($l->payoff_date)->format('Y-m-d\T00:00:00-07:00') : '2025-01-01T00:00:00-07:00',
                ];
            })->values()->all();

            $data['Credit_Cards'] = $liabilities->where('type', 'credit_card')->map(function ($l) use ($creator1, $creator2) {
                return [
                    'Credit_Cards_Lender_Name' => $l->name ?? 'Credit Card Co.',
                    'Credit_Cards_Whos_Is_Responsible_For_This_Debt' => related_creator_name($l->loan_owned, $creator1, $creator2),
                    'Credit_Cards_Lender_Address' => $l->address ?? 'Credit Card Co. Address',
                    'Credit_Cards_Lender_Telephone' => $l->telephone ?? '555-1234',
                    'Credit_Cards_Account_Number' => $l->account_number ?? '1234567890',
                    'Credit_Cards_Outstanding_Balance' => (float) ($l->outstanding_balance ?? 5000),
                    'Credit_Cards_Minimum_Monthly_Payment' => (float) ($l->monthly_payment ?? 150),
                    'Credit_Cards_Schedule_Maturity_Date' => $l->payoff_date ? \Carbon\Carbon::parse($l->payoff_date)->format('Y-m-d\T00:00:00-07:00') : '2028-01-01T00:00:00-07:00',
                ];
            })->values()->all();

            $data['Other_Liabilities'] = $liabilities->where('type', 'other_liability')->map(function ($l) use ($creator1, $creator2) {
                return [
                    'Other_Liabilities_Lender_Name' => $l->name ?? 'Other Lender',
                    'Other_Liabilities_Whos_Is_Responsible_For_This_Debt' => related_creator_name($l->loan_owned, $creator1, $creator2),
                    'Other_Liabilities_Lender_Address' => $l->address ?? 'Other Lender Address',
                    'Other_Liabilities_Lender_Telephone' => $l->telephone ?? '555-5678',
                    'Other_Liabilities_Account_Number' => $l->account_number ?? '1122334455',
                    'Other_Liabilities_Outstanding_Balance' => (float) ($l->outstanding_balance ?? 2000),
                    'Other_Liabilities_Minimum_Monthly_Payment' => (float) ($l->monthly_payment ?? 100),
                    'Other_Liabilities_Schedule_Maturity_Date' => $l->payoff_date ? \Carbon\Carbon::parse($l->payoff_date)->format('Y-m-d\T00:00:00-07:00') : '2026-01-01T00:00:00-07:00',
                ];
            })->values()->all();

            // Distributions
            $data['Real_Estate_Distribution'] = $realEstateDistributions->map(function ($d) use ($realEstateAssets, $creator1, $creator2) {
                $asset = $realEstateAssets->find($d->realestate_id);
                $propertyOwnership = [
                    1 => 'Community Property with Survivorship Rights',
                    3 => 'Individual/Sole Ownership',
                    4 => 'Jointly Owned with Survivorship Rights',
                    6 => 'Tenancy In Common',
                    7 => 'Tenancy By Entirety',
                    8 => 'Owned By A Trust',

                ];
                return [
                    'Real_Estate_Who_Should_Receive_It' => $d->realestate_reveiver_name ?? 'Test text',
                    'Real_Estate_Gift_Percentage' => (float) ($d->realestate_gift_percentage ?? 999.99),
                    'Real_Estate_Contingent_Beneficiary' => $d->realestate_contingent_beneficiary ?? 'Test text',
                    'Real_Estate_Special_Gift_Terms_Conditions_' => $d->realestate_terms_conditions ?? 'Test text',
                    'Real_Estate_Allocation' => $asset ? [
                        'Real_Estate_Physical_Address' => $asset->asset_realestate_address ?? 'Test text',
                        'How_is_the_property_owned' => $propertyOwnership[$asset->realestate_property_owned] ?? '',
                        'Property_ID_Number' => $asset->realestate_id_number ?? 'Test text',
                        'Which_Creator_Owns_This_Property' => related_creator_name($asset->realestate_entity_owned, $creator1, $creator2),
                        'Property_Value' => (float) ($asset->realestate_estimated ?? 999),
                        'Property_Ownership_Percentage' => (float) ($asset->realestate_ownership_percentage ?? 999),
                    ] : [],
                ];
            })->values()->all();

            $data['Business_Interests_Distribution'] = $businessDistributions->map(function ($d) use ($businessInterests, $creator1, $creator2) {
                $asset = $businessInterests->find($d->business_intrest_id);
                $businessOwned = [
                    1 => 'By a Corporation',
                    2 => 'By an Individual or Sole Proprietor',
                    3 => 'By a Limited Liability Corporation',
                    4 => 'Joint Ownership or By a Partnership',
                    5 => 'By a Trust',
                ];
                return [
                    'Business_Interest_Who_Should_Receive_It' => $d->business_receiver_name ?? 'Test text',
                    'Business_Interest_Gift_Percentage' => (float) ($d->business_gift_percentage ?? 999.99),
                    'Business_Interest_Contingent_Beneficiary' => $d->business_contingent_beneficiary ?? 'Test text',
                    'Business_Interest_Special_Gift_Terms_Conditions' => $d->business_terms_conditions ?? 'Test text',
                    'Business_Interest_Allocation' => $asset ? [
                        'Legal_Name_of_Business' => $asset->asset_business_name ?? 'Test text',
                        'How_Is_Your_Interest_In_The_Business_Owned_' => $businessOwned[$asset->asset_business_owned] ?? '',
                        'Which_Creator_Owns_The_Business' => related_creator_name($asset->business_entity_owns, $creator1, $creator2),
                        'Business_Ownership_Percentage' => (float) ($asset->asset_business_ownership ?? 999.99),
                        'Business_Value' => (float) ($asset->asset_business_estimated ?? 999),
                    ] : [
                        'Legal_Name_of_Business' => 'Test text',
                        'How_Is_Your_Interest_In_The_Business_Owned_' => 'estateshield',
                        'Which_Creator_Owns_The_Business' => 'estateshield',
                        'Business_Ownership_Percentage' => 999.99,
                        'Business_Value' => 999,
                    ],
                ];
            })->values()->all();

            // Life Insurance Distribution
            $lifeInsuranceCreator1 = $lifeInsuranceDistributions->where('life_insurance_receiver', 1)->first();
            $allocation_method = [
                'percentage_allocation' => "Percentage Allocation",
                'specific_dollar_allocation' => "Trustee's Discretion",
            ];
            if ($lifeInsuranceCreator1) {
                $data['Life_Insurance_Creator_1'] = $creator1->settlor_name ?? 'Test text';
                $data['Creator_1_Life_Insurance_Allocation_Method'] = $allocation_method[$lifeInsuranceCreator1->insurance_allocation_method] ?? 'NA';

                $receivers = WhoGetInsuranceGiftReceiver::where('who_get_insurance_id', $lifeInsuranceCreator1->id)->get();
                if ($receivers->isNotEmpty()) {
                    $relationship_types = [
                        'spouse' => 'Spouse',
                        'child' => 'Child',
                        'other_beneficiary' => 'Other Beneficiary',
                    ];

                    $data['Life_Insurance_Beneficiary'] = $receivers->map(function ($r) use ($creator1, $relationship_types) {

                        if ($r->relationship_type === 'spouse') {
                            // For spouse, use creator1's spouse_name and set contingent fields to empty
                            return [
                                'Life_Insurance_Beneficary_Name' => $creator1->spouse_name ?? 'Test text',
                                'Life_Insurance_Relationship_To_Creator_1' => $relationship_types['spouse'],
                                'Life_Insurance_Beneficary_Alocation_Percentage' => (float) ($r->gift_amount ?? 999.99),
                                'Life_Insurance_Contingent_Beneficary_Name' => '',
                                'Life_Insurance_Contingent_Beneficary_DOB' => '',
                                'Life_Insurance_Contingent_Beneficary_Special_Terms_Conditions_Creator_1' => 'Test',
                            ];
                        } else {
                            // For child or other_beneficiary
                            $beneficiary = BasicInfoBeneficiar::find($r->beneficiary_id);
                            if ($beneficiary) {
                                return [
                                    'Life_Insurance_Beneficary_Name' => $beneficiary ? $beneficiary->beneficiary_name : 'Test text',
                                    'Life_Insurance_Relationship_To_Creator_1' => $relationship_types[$r->relationship_type] ?? 'Spouse',
                                    'Life_Insurance_Beneficary_Alocation_Percentage' => (float) ($r->gift_amount ?? 999.99),
                                    'Life_Insurance_Contingent_Beneficary_Name' => $r->contingent_beneficiary ?? 'Test text',
                                    'Life_Insurance_Contingent_Beneficary_DOB' => $r->contingent_beneficiary_dob
                                        ? \Carbon\Carbon::parse($r->contingent_beneficiary_dob)->format('Y-m-d\T00:00:00-07:00')
                                        : '2020-01-01T00:00:00-07:00',
                                    'Life_Insurance_Contingent_Beneficary_Special_Terms_Conditions_Creator_1' => 'Test',
                                ];
                            }
                        }
                    })->values()->all();
                } else {
                    $data['Life_Insurance_Beneficiary'] = [
                        [],
                    ];
                }
            } else {
                $data['Life_Insurance_Creator_1'] = 'Test text';
                $data['Creator_1_Life_Insurance_Allocation_Method'] = 'Percentage Allocation';
                $data['Life_Insurance_Beneficiary'] = [
                    [],
                ];
            }


            $lifeInsuranceCreator2 = $lifeInsuranceDistributions->where('life_insurance_receiver', 2)->first();
            if ($lifeInsuranceCreator2) {
                $data['Life_Insurance_Creator_2'] = $creator2->settlor_name ?? 'Test text';
                $data['Creator_2_Life_Insurance_Allocation_Method'] = $allocation_method[$lifeInsuranceCreator2->insurance_allocation_method] ?? '';

                $receivers = WhoGetInsuranceGiftReceiver::where('who_get_insurance_id', $lifeInsuranceCreator2->id)->get();

                if ($receivers->isNotEmpty()) {
                    $relationship_types = [
                        'spouse' => 'Spouse',
                        'child' => 'Child',
                        'other_beneficiary' => 'Other Beneficiary',
                    ];

                    $data['Life_Insurance_Beneficiary_Creator_2'] = $receivers->map(function ($r) use ($creator2, $relationship_types) {
                        if ($r->relationship_type === 'spouse') {
                            return [
                                'Life_Insurance_Beneficary_Name_Creator_2' => $creator2->spouse_name ?? 'Test text',
                                'Life_Insurance_Relationship_To_Creator_2' => $relationship_types['spouse'],
                                'Life_Insurance_Beneficary_Alocation_Percentage_Creator_2' => (float) ($r->gift_amount ?? 999.99),
                                'Life_Insurance_Contingent_Beneficary_Name_Creator_2' => '',
                                'Life_Insurance_Contingent_Beneficary_DOB_Creator_2' => '',
                            ];
                        } else {
                            $beneficiary = BasicInfoBeneficiar::find($r->beneficiary_id);
                            if ($beneficiary) {
                                return [
                                    'Life_Insurance_Beneficary_Name_Creator_2' => $beneficiary ? $beneficiary->beneficiary_name : 'Test text',
                                    'Life_Insurance_Relationship_To_Creator_2' => $relationship_types[$r->relationship_type] ?? 'Spouse',
                                    'Life_Insurance_Beneficary_Alocation_Percentage_Creator_2' => (float) ($r->gift_amount ?? 999.99),
                                    'Life_Insurance_Contingent_Beneficary_Name_Creator_2' => $r->contingent_beneficiary ?? 'Test text',
                                    'Life_Insurance_Contingent_Beneficary_DOB_Creator_2' => $r->contingent_beneficiary_dob
                                        ? \Carbon\Carbon::parse($r->contingent_beneficiary_dob)->format('Y-m-d\T00:00:00-07:00')
                                        : '2020-01-01T00:00:00-07:00',
                                ];
                            }
                        }
                    })->values()->all();
                } else {
                    $data['Life_Insurance_Beneficiary_Creator_2'] = [
                        [],
                    ];
                }
            } else {
                $data['Life_Insurance_Creator_2'] = 'Test text';
                $data['Creator_2_Life_Insurance_Allocation_Method'] = 'Trustees Discretion';
                $data['Life_Insurance_Beneficiary_Creator_2'] = [
                    [],
                ];
            }

            // Financial Assets Allocation
            // $data['Financial_Assets_Allocation'] = $financialDistributions->map(function ($d) use ($financialAssets) {
            $financialDistribution = $financialDistributions->first();
            $allocation_method = [
                'percentage_allocation' => "Percentage Allocation",
                'specific_dollar_allocation' => "Trustee's Discretion",
            ];
            $data['Financial_Assets_Allocation_Method'] = $allocation_method[$financialDistribution->financial_allocation_method] ?? 'NA';
            $receivers = WhoGetAccountGiftReceiver::where('who_get_account_id', $financialDistribution->id)->get();
            if ($receivers->isNotEmpty()) {
                $relationship_types = [
                    'spouse' => 'Spouse',
                    'child' => 'Child',
                    'other_beneficiary' => 'Other Beneficiary',
                ];
                $data['Financial_Assets_Allocation'] = $receivers->map(function ($r) use ($creators, $relationship_types) {

                    if ($r->relationship_type === 'spouse') {
                        return [
                            'Financial_Account_Beneficary_Name' => $creators->find($r->spouse_settlor_id)->spouse_name,
                            'Financial_Account_Beneficiary_Relationship_To_Creator' => $relationship_types[$r->relationship_type] ?? '',
                            'Financial_Account_Beneficary_Alocation_Percentage' => (float) ($r->gift_amount ?? 999.99),
                            'Financial_Account_Contingent_Beneficary_Name' => $r->financial_contingent_beneficiary ?? 'Test text',
                            'Financial_Account_Contingent_Beneficary_DOB' => $r->contingent_beneficiary_dob ? \Carbon\Carbon::parse($r->contingent_beneficiary_dob)->format('Y-m-d\T00:00:00-07:00') : '2020-01-01T00:00:00-07:00',
                            'Financial_Account_Contingent_Beneficary_Special_Terms_Conditions' => $r->financial_terms_conditions ?? 'terms',
                        ];
                    } else {

                        $beneficiary = BasicInfoBeneficiar::find($r->beneficiary_id);
                        return [
                            'Financial_Account_Beneficary_Name' => $beneficiary ? $beneficiary->beneficiary_name : 'Test text',
                            'Financial_Account_Beneficiary_Relationship_To_Creator' => $relationship_types[$r->relationship_type] ?? '',
                            'Financial_Account_Beneficary_Alocation_Percentage' => (float) ($beneficiary->gift_amount ?? 999.99),
                            'Financial_Account_Contingent_Beneficary_Name' => $beneficiary->contingent_beneficiary ?? 'Test text',
                            'Financial_Account_Contingent_Beneficary_DOB' => $beneficiary->contingent_beneficiary_dob
                                ? \Carbon\Carbon::parse($r->contingent_beneficiary_dob)->format('Y-m-d\T00:00:00-07:00')
                                : '2020-01-01T00:00:00-07:00',
                            'Financial_Account_Contingent_Beneficary_Special_Terms_Conditions' => $r->financial_terms_conditions

                        ];
                    }
                })->values()->all() ?: [
                    [],
                ];
            } else {
                [
                    [],
                ];
            }

            // Vehicles Allocation
            $data['Vehicles_Allocation'] = $autoMobileDistributions->map(function ($d) use ($creator1, $creator2) {

                return [
                    'Vehicle_Make_and_Model' => $d->automobile_asset_name ?? 'Test text',
                    'Vehicle_Identification_Number' => $d->vehicle_identification_number ?? 'Test text',
                    'Vehicle_Location' => $d->vehicle_location ?? 'Test text',
                    'Vehicle_Owner' => related_creator_name($d->automobile_owner, $creator1, $creator2) ?? '',
                    'Vehicle_Beneficiary' => $d->automobile_asset_receiver ?? 'Test text',
                    'Vehicle_Contingent_Beneficary_Name' => $d->automobile_asset_contingent_beneficiary ?? 'Test text',
                    'Vehicle_Special_Gift_Terms_Conditions' => $d->automobile_terms_conditions ?? 'Test text',
                ];
            })->values()->all() ?: [
                [
                    'Vehicle_Make_and_Model' => 'Test text',
                    'Vehicle_Identification_Number' => 'Test text',
                    'Vehicle_Location' => 'Test text',
                    'Vehicle_Owner' => 'Test text',
                    'Vehicle_Beneficiary' => 'Test text',
                    'Vehicle_Contingent_Beneficary_Name' => 'Test text',
                    'Vehicle_Special_Gift_Terms_Conditions' => 'Test text',
                ],
            ];


            // Personal Effects Allocation
            $data['Personal_Efects_Allocation'] = $houseHoldDistributions->map(function ($d) use ($creator1, $creator2) {
                return [
                    'Personal_Effect_Description' => $d->household_asset_name ?? 'Test text',
                    'Personal_Effect_Identification_Number' =>  'NA',
                    'Personal_Effect_Location' => 'NA',
                    'Personal_Effect_Owner' => related_creator_name($d->household_owner, $creator1, $creator2) ?? '',
                    'Personal_Effects_Beneficiary' => $d->household_asset_receiver ?? 'Test text',
                    'Personal_Effects_Contingent_Beneficary_Name' => $d->household_asset_contigent_beneficiary ?? 'Test text',
                    'Personal_Effects_Special_Gift_Terms_Conditions' => $d->household_terms_conditions ?? 'Test text',
                ];
            })->values()->all() ?: [
                [
                    'Personal_Effect_Description' => 'Test text',
                    'Personal_Effect_Identification_Number' => 'Test text',
                    'Personal_Effect_Location' => 'Test text',
                    'Personal_Effect_Owner' => 'Test text',
                    'Personal_Effects_Beneficiary' => 'Test text',
                    'Personal_Effects_Contingent_Beneficary_Name' => 'Test text',
                    'Personal_Effects_Special_Gift_Terms_Conditions' => 'Test text',
                ],
            ];
            // Team Build
            $data['Build_Team_estate_roles'] = ['Successor Trust (applicable if this is a trust-based estate plan)', 'Executor (always needed)'];
            if ($trustees->isNotEmpty()) {

                $primaryTrustee = $trustees->where('trusrtee_backup', 'primary')->first();

                $data['Sucessor_Trustee_Name_Primary'] = $primaryTrustee->trusrtee_name ?? 'Test text';
                $data['Sucessor_Trustee_Address_Primary'] = $primaryTrustee->trusrtee_address ?? 'Test text';

                $backupTrustees = $trustees->where('trusrtee_backup', 'backup1')->first();
                if ($backupTrustees) {

                    $data['Sucessor_Trustee_Name_Backup_1'] = $backupTrustees->trusrtee_name ?? 'Test text';
                    $data['Sucessor_Trustee_Address_Backup_1'] = $backupTrustees->trusrtee_address ?? 'Test text';
                }
            } else {
                $data['Sucessor_Trustee_Name_Primary'] = 'Test text';
                $data['Sucessor_Trustee_Address_Primary'] = 'Test text';
                $data['Sucessor_Trustee_Name_Backup_1'] = 'Test text';
                $data['Sucessor_Trustee_Address_Backup_1'] = 'Test text';
            }
            if ($executors->isNotEmpty()) {
                $primaryExecutor = $executors->where('executor_backup', 'primary')->where('sattlor_id', $creator1->id)->first();

                $data['Executor_Name_Primary_Creator_1'] = $primaryExecutor->executor_name ?? 'NA';
                $data['Executor_Address_Primary_Creator_1'] = $primaryExecutor->executor_address ?? 'NA';
                $backupExecutor = $executors->where('executor_backup', 'backup1')->where('sattlor_id', $creator1->id)->first();
                if ($backupExecutor) {
                    $data['Executor_Name_Backup_Creator_1'] = $backupExecutor->executor_name ?? 'NA';
                    $data['Executor_Address_Backup_Creator_1'] = $backupExecutor->executor_address ?? 'NA';
                }
            } else {
                $data['Executor_Name_Primary_Creator_1'] = 'Test text';
                $data['Executor_Address_Primary_Creator_1'] = 'Test text';
                $data['Executor_Name_Backup_Creator_1'] = 'Test text';
                $data['Executor_Address_Backup_Creator_1'] = 'Test text';
            }

            if ($creator2 && $executors->where('sattlor_id', $creator2->id)->isNotEmpty()) {
                $primaryExecutor2 = $executors->where('executor_backup', 'primary')->where('sattlor_id', $creator2->id)->first();
                $data['Executor_Name_Primary_Creator_2'] = $primaryExecutor2->executor_name ?? 'Test text';
                $data['Executor_Address_Primary_Creator_2'] = $primaryExecutor2->executor_address ?? 'Test text';
                $backupExecutor2 = $executors->where('executor_backup', 'backup1')->where('sattlor_id', $creator2->id)->first();
                if ($backupExecutor2) {
                    $data['Executor_Name_Backup_Creator_2'] = $backupExecutor2->executor_name ?? 'Test text';
                    $data['Executor_Address_Backup_Creator_2'] = $backupExecutor2->executor_address ?? 'Test text';
                }
            } else {
                $data['Executor_Name_Primary_Creator_2'] = 'Test text';
                $data['Executor_Address_Primary_Creator_2'] = 'Test text';
                $data['Executor_Name_Backup_Creator_2'] = 'Test text';
                $data['Executor_Address_Backup_Creator_2'] = 'Test text';
            }

            if ($guardians->isNotEmpty()) {
                $primaryGuardian = $guardians->where('guardian_backup', 'primary')->first();
                $data['Guardian_Name_Primary'] = $primaryGuardian->guardian_name ?? 'Test text';
                $data['Guardian_Address_Primary'] = $primaryGuardian->guardian_address ?? 'Test text';
                $backupGuardian = $guardians->where('guardian_backup', 'backup1')->first();
                if ($backupGuardian) {
                    $data['Guardian_Name_Backup_1'] = $backupGuardian->guardian_name ?? 'Test text';
                    $data['Guardian_Address_Backup_1'] = $backupGuardian->guardian_address ?? 'Test text';
                }
            } else {
                $data['Guardian_Name_Primary'] = 'Test text';
                $data['Guardian_Address_Primary'] = 'Test text';
                $data['Guardian_Name_Backup_1'] = 'Test text';
                $data['Guardian_Address_Backup_1'] = 'Test text';
            }
            if ($financialAgents->isNotEmpty()) {
                $primaryFinancialAgent = $financialAgents->where('financial_agent_backup', 'primary')->where('sattlor_id', $creator1->id)->first();

                $data['Financial_Agent_Name_Primary_Creator_1'] = $primaryFinancialAgent->financial_agent_name ?? 'NA';
                $data['Financial_Agent_Address_Primary_Creator_1'] = $primaryFinancialAgent->financial_agent_address ?? 'NA';
                $backupFinancialAgent = $financialAgents->where('financial_agent_backup', 'backup1')->where('sattlor_id', $creator1->id)->first();
                if ($backupFinancialAgent) {
                    $data['Financial_Agent_Name_Backup_Creator_1'] = $backupFinancialAgent->financial_agent_name ?? 'Test text';
                    $data['Financial_Agent_Address_Backup_Creator_1'] = $backupFinancialAgent->financial_agent_address ?? 'Test text';
                }
            } else {
                $data['Financial_Agent_Name_Primary_Creator_1'] = 'Test text';
                $data['Financial_Agent_Address_Primary_Creator_1'] = 'Test text';
                $data['Financial_Agent_Name_Backup_Creator_1'] = 'Test text';
                $data['Financial_Agent_Address_Backup_Creator_1'] = 'Test text';
            }

            if ($creator2 && $financialAgents->where('sattlor_id', $creator2->id)->isNotEmpty()) {
                $primaryFinancialAgent2 = $financialAgents->where('financial_agent_backup', 'primary')->where('sattlor_id', $creator2->id)->first();
                $data['Financial_Agent_Name_Primary_Creator_2'] = $primaryFinancialAgent2->financial_agent_name ?? 'Test text';
                $data['Financial_Agent_Address_Primary_Creator_2'] = $primaryFinancialAgent2->financial_agent_address ?? 'Test text';
                $backupFinancialAgent2 = $financialAgents->where('financial_agent_backup', 'backup1')->where('sattlor_id', $creator2->id)->first();
                if ($backupFinancialAgent2) {
                    $data['Financial_Agent_Name_Backup__Creator_2'] = $backupFinancialAgent2->financial_agent_name ?? 'Test text';
                    $data['Financial_Agent_Address_Backup_Creator_2'] = $backupFinancialAgent2->financial_agent_address ?? 'Test text';
                }
            } else {
                $data['Financial_Agent_Name_Primary_Creator_2'] = 'Test text';
                $data['Financial_Agent_Address_Primary_Creator_2'] = 'Test text';
                $data['Financial_Agent_Name_Backup__Creator_2'] = 'Test text';
                $data['Financial_Agent_Address_Backup_Creator_2'] = 'Test text';
            }

            if ($healthcareAgents->isNotEmpty()) {
                $primaryHealthcareAgent = $healthcareAgents->where('healthcare_agent_backup', 'primary')->where('sattlor_id', $creator1->id)->first();

                $data['Healthcare_Agent_Name_Primary_Creator_1'] = $primaryHealthcareAgent->healthcare_agent_name ?? 'Test text';
                $data['Healthcare_Agent_Address_Primary_Creator_1'] = $primaryHealthcareAgent->healthcare_agent_address ?? 'Test text';
                $data['Healthcare_Agent_Home_Number_Primary_Creator_1'] = $primaryHealthcareAgent->healthcare_agent_telephone ?? 'Test text';
                $data['Healthcare_Agent_Cell_Number_Primary_Creator_1'] = $primaryHealthcareAgent->healthcare_agent_mobile ?? 'Test text';
                $backupHealthcareAgent = $healthcareAgents->where('healthcare_agent_backup', 'backup1')->where('sattlor_id', $creator1->id)->first();

                if ($backupHealthcareAgent) {
                    $data['Healthcare_Agent_Name_Backup__Creator_1'] = $backupHealthcareAgent->healthcare_agent_name ?? 'Test text';
                    $data['Healthcare_Agent_Address_Backup_Creator_1'] = $backupHealthcareAgent->healthcare_agent_address ?? 'Test text';
                    $data['Healthcare_Agent_Home_Number_Backup_Creator_1'] = $backupHealthcareAgent->healthcare_agent_telephone ?? 'Test text';
                    $data['Healthcare_Agent_Cell_Number_Backup_Creator_1'] = $backupHealthcareAgent->healthcare_agent_mobile ?? 'Test text';
                }else{
                 $data['Healthcare_Agent_Name_Backup__Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Address_Backup_Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Home_Number_Backup_Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Cell_Number_Backup_Creator_1'] = 'Test text';
                }
            } else {
                $data['Healthcare_Agent_Name_Primary_Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Address_Primary_Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Home_Number_Primary_Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Cell_Number_Primary_Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Name_Backup__Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Address_Backup_Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Home_Number_Backup_Creator_1'] = 'Test text';
                $data['Healthcare_Agent_Cell_Number_Backup_Creator_1'] = 'Test text';
            }

            if ($creator2 && $healthcareAgents->where('sattlor_id', $creator2->id)->isNotEmpty()) {
                $primaryHealthcareAgent2 = $healthcareAgents->where('healthcare_agent_backup', 'primary')->where('sattlor_id', $creator2->id)->first();
                $data['Healthcare__Agent_Name_Primary_Creator_2'] = $primaryHealthcareAgent2->healthcare_agent_name ?? 'Test text';
                $data['Healthcare__Agent_Address_Primary_Creator_2'] = $primaryHealthcareAgent2->healthcare_agent_address ?? 'Test text';
                $data['Healthcare__Agent_Home_Number_Primary_Creator_2'] = $primaryHealthcareAgent2->healthcare_agent_telephone ?? 'Test text';
                $data['Healthcare__Agent_Cell_Number_Primary_Creator_2'] = $primaryHealthcareAgent2->healthcare_agent_mobile ?? 'Test text';
                $backupHealthcareAgent2 = $healthcareAgents->where('healthcare_agent_backup', 'backup1')->where('sattlor_id', $creator2->id)->skip(1)->first();
                if ($backupHealthcareAgent2) {
                    $data['Healthcare_Agent_Name_Backup__Creator_2'] = $backupHealthcareAgent2->healthcare_agent_name ?? 'Test text';
                    $data['Healthcare__Agent_Address_Backup_Creator_2'] = $backupHealthcareAgent2->healthcare_agent_address ?? 'Test text';
                    $data['Healthcare__Agent_Home_Number_Backup_Creator_2'] = $backupHealthcareAgent2->healthcare_agent_telephone ?? 'Test text';
                    $data['Healthcare__Agent_Cell_Number_Backup_Creator_2'] = $backupHealthcareAgent2->healthcare_agent_mobile ?? 'Test text';
                }else{
                $data['Healthcare_Agent_Name_Backup__Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Address_Backup_Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Home_Number_Backup_Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Cell_Number_Backup_Creator_2'] = 'Test text';
                }
            } else {
                $data['Healthcare__Agent_Name_Primary_Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Address_Primary_Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Home_Number_Primary_Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Cell_Number_Primary_Creator_2'] = 'Test text';
                $data['Healthcare_Agent_Name_Backup__Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Address_Backup_Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Home_Number_Backup_Creator_2'] = 'Test text';
                $data['Healthcare__Agent_Cell_Number_Backup_Creator_2'] = 'Test text';
            }

            // Advance Directives
            $directivesCreator1 = $directives->where('sattlor_id', $creators->first()->id ?? null)->first();

            if ($directivesCreator1) {
                $lifeSustainingMap = [
                    'sustaining_1' => 'DIRECTIVE 1',
                    'sustaining_2' => 'DIRECTIVE 2',
                    'sustaining_3' => 'DIRECTIVE 3',
                ];
                $data['LIFE_SUSTAINING_MEASURES_DIRECTIVE_CREATOR_1'] = $lifeSustainingMap[$directivesCreator1->directives_life_sustaining_measure] ?? 'NA';

                // Number of Days
                $data['Number_of_Days_To_Discountine_Life_Sustaining_Treatment_Creator_1'] = $directivesCreator1->days_life_sustaining_measure ?? '0';

                // RESUSCITATION_DIRECTIVE_Creator_1
                $resuscitationMap = [
                    'resuscitation_1' => 'I WANT to be resuscitated if my heart stops or if I stop breathing.',
                    'resuscitation_2' => 'I DO NOT WANT to be resuscitated if my heart stops or if I stop breathing.',
                ];
                $data['RESUSCITATION_DIRECTIVE_Creator_1'] = $resuscitationMap[$directivesCreator1->directives_resuscitation] ?? 'NA';

                // ORGAN_DONATION_DIRECTIVE_CREATOR_1
                $organDonationMap = [
                    'organ_donation_1' => 'I WANT to donate any organ or tissue that would be of value for transplant. My Agent shall have the power to direct the donation of all or any part of my body for transplant.',
                    'organ_donation_4' => 'I WANT to donate organs or tissue only for the specified purpose(s)',
                    'organ_donation_2' => 'I DO NOT WANT to donate any of my organs or tissues.',
                ];
                $data['ORGAN_DONATION_DIRECTIVE_CREATOR_1'] = $organDonationMap[$directivesCreator1->organ_donation] ?? 'NA';

                // Input fields (unchanged)
                $data['The_Specific_Organ_I_Wish_to_Donate_Creator_1'] = $directivesCreator1->donate_orgin_name ?? 'NA';
                $data['Organ_Donation_Specific_Purpose_Creator_1'] = $directivesCreator1->donate_orgin_purpose ?? 'NA';

                // Conflicts_Directive_Creator_1
                $conflictsMap = [
                    'my_healthcare_agent' => 'My Healthcare Agent',
                    'my_instructions' => 'My Instructions',
                    'my_physician' => 'My Physician',
                ];
                $data['Conflicts_Directive_Creator_1'] = $conflictsMap[$directivesCreator1->directives_conflicts] ?? 'NA';

                // Release_From_Liability_Directive_Creator_1
                $liabilityMap = [
                    0 => 'Do not release my agent from liability',
                    1 => 'Release my agent from liability',
                ];
                $data['Release_From_Liability_Directive_Creator_1'] = $liabilityMap[$directivesCreator1->release_agent_liability] ?? 'NA';

                // DISPOSITION_OF_REMAINS_DIRECTIVE_Creator_1
                $dispositionMap = [
                    1 => 'Burial',
                    2 => 'Cremation',
                    3 => 'Mausoleum',
                ];
                $data['DISPOSITION_OF_REMAINS_DIRECTIVE_Creator_1'] = $dispositionMap[$directivesCreator1->Disposition_burial] ?? 'NA';

                // AUTOPSY_DIRECTIVE_CREATOR_1
                $autopsyMap = [
                    1 => 'I WANT an autopsy under any circumstances',
                    2 => 'I WANT an autopsy if my doctor recommends it',
                    3 => 'I DO NOT WANT an autopsy',
                ];
                $data['AUTOPSY_DIRECTIVE_CREATOR_1'] = $autopsyMap[$directivesCreator1->directives_autopsy] ?? 'NA';
            } else {
                $data['LIFE_SUSTAINING_MEASURES_DIRECTIVE_CREATOR_1'] = 'NA';
                $data['Number_of_Days_To_Discountine_Life_Sustaining_Treatment_Creator_1'] = 'NA';
                $data['RESUSCITATION_DIRECTIVE_Creator_1'] = 'NA';
                $data['ORGAN_DONATION_DIRECTIVE_CREATOR_1'] = 'NA';
                $data['The_Specific_Organ_I_Wish_to_Donate_Creator_1'] = 'NA';
                $data['Organ_Donation_Specific_Purpose_Creator_1'] = 'NA';
                $data['Conflicts_Directive_Creator_1'] = 'NA';
                $data['Release_From_Liability_Directive_Creator_1'] = 'NA';
                $data['DISPOSITION_OF_REMAINS_DIRECTIVE_Creator_1'] = 'NA';
                $data['AUTOPSY_DIRECTIVE_CREATOR_1'] = 'NA';
            }

            $directivesCreator2 = $directives->where('sattlor_id', $creator2->id ?? null)->first();
            if ($directivesCreator2) {
                $lifeSustainingMap = [
                    'sustaining_1' => 'DIRECTIVE 1',
                    'sustaining_2' => 'DIRECTIVE 2',
                    'sustaining_3' => 'DIRECTIVE 3',
                ];
                $data['LIFE_SUSTAINING_MEASURES_DIRECTIVE_CREATOR_2'] = $lifeSustainingMap[$directivesCreator2->directives_life_sustaining_measure] ?? 'NA';

                // Number of Days
                $data['Number_of_Days_To_Discountine_Life_Sustaining_Treatment_Creator_2'] = $directivesCreator2->days_life_sustaining_measure ?? '0';

                // RESUSCITATION_DIRECTIVE_Creator_1
                $resuscitationMap = [
                    'resuscitation_1' => 'I WANT to be resuscitated if my heart stops or if I stop breathing.',
                    'resuscitation_2' => 'I DO NOT WANT to be resuscitated if my heart stops or if I stop breathing.',
                ];
                $data['RESUSCITATION_DIRECTIVE_Creator_2'] = $resuscitationMap[$directivesCreator2->directives_resuscitation] ?? 'NA';

                // ORGAN_DONATION_DIRECTIVE_CREATOR_2
                $organDonationMap = [
                    'organ_donation_1' => 'I WANT to donate any organ or tissue that would be of value for transplant. My Agent shall have the power to direct the donation of all or any part of my body for transplant.',
                    'organ_donation_4' => 'I WANT to donate organs or tissue only for the specified purpose(s)',
                    'organ_donation_2' => 'I DO NOT WANT to donate any of my organs or tissues.',
                ];
                $data['ORGAN_DONATION_DIRECTIVE_CREATOR_2'] = $organDonationMap[$directivesCreator2->organ_donation] ?? 'NA';

                // Input fields (unchanged)
                $data['The_Specific_Organ_I_Wish_to_Donate_Creator_2'] = $directivesCreator2->donate_orgin_name ?? 'NA';
                $data['Organ_Donation_Specific_Purpose_Creator_2'] = $directivesCreator2->donate_orgin_purpose ?? 'NA';
                // Conflicts_Directive_Creator_2
                $conflictsMap = [
                    'my_healthcare_agent' => 'My Healthcare Agent',
                    'my_instructions' => 'My Instructions',
                    'my_physician' => 'My Physician',
                ];
                $data['Conflicts_Directive_Creator_2'] = $conflictsMap[$directivesCreator2->directives_conflicts] ?? 'NA';

                // Release_From_Liability_Directive_Creator_1
                $liabilityMap = [
                    0 => 'Do not release my agent from liability',
                    1 => 'Release my agent from liability',
                ];
                $data['Release_From_Liability_Directive_Creator_2'] = $liabilityMap[$directivesCreator2->release_agent_liability] ?? 'NA';

                // DISPOSITION_OF_REMAINS_DIRECTIVE_Creator_1
                $dispositionMap = [
                    1 => 'Burial',
                    2 => 'Cremation',
                    3 => 'Mausoleum',
                ];
                $data['DISPOSITION_OF_REMAINS_DIRECTIVE_Creator_2'] = $dispositionMap[$directivesCreator2->Disposition_burial] ?? 'NA';

                // AUTOPSY_DIRECTIVE_CREATOR_2
                $autopsyMap = [
                    1 => 'I WANT an autopsy under any circumstances',
                    2 => 'I WANT an autopsy if my doctor recommends it',
                    3 => 'I DO NOT WANT an autopsy',
                ];
                $data['AUTOPSY_DIRECTIVE_CREATOR_2'] = $autopsyMap[$directivesCreator2->directives_autopsy] ?? 'NA';
            } else {
                $data['LIFE_SUSTAINING_MEASURES_DIRECTIVE_CREATOR_2'] = 'NA';
                $data['Number_of_Days_To_Discountine_Life_Sustaining_Treatment_Creator_2'] = '0';
                $data['RESUSCITATION_DIRECTIVE_Creator_2'] = 'NA';
                $data['ORGAN_DONATION_DIRECTIVE_CREATOR_2'] = 'NA';
                $data['The_Specific_Organ_I_Wish_to_Donate_Creator_2'] = 'NA';
                $data['Organ_Donation_Specific_Purpose_Creator_2'] = 'NA';
                $data['Conflicts_Directive_Creator_2'] = 'NA';
                $data['Release_From_Liability_Directive_Creator_2'] = 'NA';
                $data['DISPOSITION_OF_REMAINS_DIRECTIVE_Creator_2'] = 'NA';
                $data['AUTOPSY_DIRECTIVE_CREATOR_2'] = 'NA';
            }
            // Funeral Arrangements
            $data['Funeral_Arrangements_Person_in_charge_Creator_1'] = $directivesCreator1->funeral_arrangements_person ?? 'NA';
            $data['Funeral_Arrangements_Telephone_Number_Creator_1'] = $directivesCreator1->arrangements_person_telephone ?? 'NA';
            $data['Funeral_Arrangements_Address_Creator_1'] = $directivesCreator1->arrangements_person_address ?? 'NA';
            $data['Funeral_Arrangements_Place_of_Service_Creator_1'] = $directivesCreator1->funeral_service_name ?? 'NA';
            $data['Funeral_Arrangements_Location_Address_Creator_1'] = $directivesCreator1->funeral_service_address ?? 'NA';
            $data['Funeral_Arrangements_Pallbearers_Names'] = $directivesCreator1->pallbearers_name ?? 'NA';
            $data['Funeral_Arrangements_Funeral_Speakers_Creator_1'] = $directivesCreator1->funeral_speaker ?? 'NA';
            $data['Funeral_Arrangements_Requested_Readings_Creator_1'] = $directivesCreator1->requested_readings ?? 'NA';
            $data['Funeral_Arrangements_Favorite_Music_Creator_1'] = $directivesCreator1->favorite_music ?? 'NA';
            $data['Funeral_Arrangements_Burial_Wardrobe_Creator_1'] = $directivesCreator1->burial_wardrobe ?? 'NA';
            $data['Funeral_Arrangements_Additional_thoughts_requests_Creator_1'] = $directivesCreator1->directives_additional_througts ?? 'NA';
            if ($directivesCreator2) {
                $data['Funeral_Arrangements_Person_in_charge_Creator_2'] = $directivesCreator2->funeral_arrangements_person ?? 'NA';
                $data['Funeral_Arrangements_Telephone_Number_Creator_2'] = $directivesCreator2->arrangements_person_telephone ?? 'NA';
                $data['Funeral_Arrangements_Address_Creator_2'] = $directivesCreator2->arrangements_person_address ?? 'NA';
                $data['Funeral_Arrangements_Place_of_Service_Creator_2'] = $directivesCreator2->funeral_service_name ?? 'NA';
                $data['Funeral_Arrangements_Location_Address_Creator_2'] = $directivesCreator2->funeral_service_address ?? 'NA';
                $data['Funeral_Arrangements_Pallbearers_Names_2'] = $directivesCreator2->pallbearers_name ?? 'NA';
                $data['Funeral_Arrangements_Funeral_Speakers_Creator_2'] = $directivesCreator2->funeral_speaker ?? 'NA';
                $data['Funeral_Arrangements_Requested_Readings_Creator_2'] = $directivesCreator2->requested_readings ?? 'NA';
                $data['Funeral_Arrangements_Favorite_Music_Creator_2'] = $directivesCreator2->favorite_music ?? 'NA';
                $data['Funeral_Arrangements_Burial_Wardrobe_Creator_2'] = $directivesCreator2->burial_wardrobe ?? 'NA';
                $data['Funeral_Arrangements_Additional_thoughts_requests_Creator_2'] = $directivesCreator2->directives_additional_througts ?? 'NA';
            }
            // dd($data);
            // Step 3: Validate required fields
            // $requiredFields = ['Trust_Name', 'Creator_1_Full_Name'];
            // foreach ($requiredFields as $field) {
            //     if (empty($data[$field])) {
            //         throw new \Exception("Missing required field: $field");
            //     }
            // }

            // Step 4: Prepare payload
            $payload = [
                'variables' => $data,
            ];
            //  dd($payload);

            // Step 5: Send to Gavel API
            try {
                $url = $baseUrl . '/api/documate/v1/interviews/Onboarding_Information_For_API_Call/new';

                $response = Http::withHeaders([
                    'X-Api-Key' => $apiKey,
                    'Accept' => 'application/json',
                ])->post($url, $payload);

                if ($response->successful()) {
                    $responseData = $response->json();
                    $sessionId = $responseData['id'] ?? $responseData['session_id'] ?? null;
                    Log::info('SendToGavel Response', ['response' => $responseData]);
                    return response()->json([
                        'message' => 'Data sent to Gavel successfully',
                        // 'document_id' => $responseData['document_id'] ?? null,
                        'session_id' => $sessionId,
                        'full_response' => $responseData,
                    ]);
                } else {
                    return response()->json([
                        'error' => 'Gavel returned an error',
                        'details' => $response->json(),
                    ], $response->status());
                }
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Request failed',
                    'message' => $e->getMessage(),
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Error sending data to Gavel', ['trustId' => $trustId, 'message' => $e->getMessage()]);
            return response()->json([
                'error' => 'Failed to send data to Gavel: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Retrieve a list of documents from Gavel's API based on a session ID.
     *
     * @param string $sessionId The session ID to fetch documents for.
     * @return \Illuminate\Http\JsonResponse
     */
    public function getGavelDocuments($sessionId)
    {
        ini_set('max_execution_time', 300);

        $baseUrl = config('services.gavel.base_url');
        $apiKey = config('services.gavel.api_key');
        $workflowName = 'Onboarding_Information';
        $url = $baseUrl . "/api/documate/v1/data-manager/workflows/{$workflowName}/session/{$sessionId}/documents";

        try {
            $response = Http::withHeaders([
                'X-Api-Key' => $apiKey,
                'Accept' => 'application/json',
            ])->get($url);
            if ($response->successful()) {
                return response()->json([
                    'message' => 'Document list fetched successfully',
                    'documents' => $response->json(),
                ]);
            } else {
                return response()->json([
                    'error' => 'Gavel returned an error',
                    'details' => $response->json(),
                ], $response->status());
            }
        } catch (\Exception $e) {
            Log::error('Error fetching documents from Gavel', ['session_id' => $sessionId, 'message' => $e->getMessage()]);
            return response()->json([
                'error' => 'Request failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function downloadGavelDocument($id)
    {
        try {
            // Fetch document record
            $document = GavelDocument::findOrFail($id);
            // Parse stored URL to extract parameters
            $parsedUrl = parse_url($document->url);
            $path = $parsedUrl['path'] ?? '';
            parse_str($parsedUrl['query'] ?? '', $queryParams);

            // Extract workflow_id and session_id from path
            preg_match('/workflows\/([^\/]+)\/session\/([^\/]+)/', $path, $matches);
            $workflowId = $matches[1] ?? null;
            $sessionId = $matches[2] ?? null;

            // Extract query parameters
            $fileNumber = $queryParams['file_number'] ?? null;
            $filename = $queryParams['filename'] ?? null;
            $extension = $queryParams['extension'] ?? null;
            if (!$workflowId || !$sessionId || !$fileNumber || !$filename || !$extension) {
                throw new \Exception('Missing required parameters in document URL');
            }

            // Construct correct Gavel API URL
            $baseUrl = config('services.gavel.base_url');
            $url = sprintf(
                '%s/api/documate/v1/data-manager/workflows/%s/session/%s/download-document',
                $baseUrl,
                urlencode($workflowId),
                urlencode($sessionId)
            );
            $query = http_build_query([
                'file_number' => $fileNumber,
                'filename' => $filename,
                'extension' => $extension,
            ]);
            $fullUrl = $url . '?' . $query;

            // Make authenticated request to Gavel
            $response = Http::withHeaders([
                'X-Api-Key' => config('services.gavel.api_key'),
                'Accept' => 'application/octet-stream',
            ])->timeout(30)->get($fullUrl);

            if ($response->successful()) {
                return response($response->body(), 200, [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'Content-Disposition' => 'attachment; filename="' . $document->name . '"',
                ]);
            }

            Log::error('Failed to download Gavel document', [
                'document_id' => $id,
                'status' => $response->status(),
                'url' => $fullUrl,
                'response' => $response->body(),
            ]);
            return response()->json([
                'error' => 'Failed to download document',
                'message' => 'Gavel API request failed: ' . ($response->json()['message'] ?? 'Unknown error'),
            ], $response->status());
        } catch (\Exception $e) {
            Log::error('Error downloading Gavel document', [
                'document_id' => $id,
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'error' => 'Error downloading document',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function GavelDocumentDelete($id)
    {
        try {
            // Fetch document record
            $stage = 3;
            $document = GavelDocument::findOrFail($id);
            $document->delete();
            return redirect()->route('attorney.ckanban.case', [$document->case_id, $stage])->with('info', 'Document deleted successfully ');
        } catch (\Exception $e) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    function GavelDocumentStatus(Request $request)
    {

        try {
            DB::beginTransaction();

            $stage = $request->active_stage;
            $document = GavelDocument::findOrFail($request->document_id);
            $document->current_stage_status = $request->stage_status;
            $document->update();
            $tracking = new GavelDocumentTracking();
            $tracking->stage_status = $request->stage_status;
            $tracking->gavel_document_id = $request->document_id;
            $tracking->action_user_id = Auth::id();
            $tracking->save();
            $message = 'Template successfully advance to next stage';
            if ($request->stage_status == 'sent_for_approval') {

                //Email Notification
                $Clientcase = ClientCase::findOrFail($document->case_id);
                // $template = Templates::where('id',$temp->template_id)->value('title');

                $sendNotification = new SetNotification();
                $useremail = $Clientcase->client->email ?? '';
                // $useremail= 'm.jawadkhan020@gmail.com';
                $assignTo_fname = $Clientcase->client->fname ?? $Clientcase->client->full_name ?? '';
                $assignTo_lname = $Clientcase->client->lname != '' ? ' ' . $Clientcase->client->lname : '';
                $client['assignTo'] = $assignTo_fname . $assignTo_lname;
                // $client['assignBy'] = $assignBy_fname.' '.$assignBy_lname;
                $client['message'] = 'Your attorney has sent an estate planning document for your review and approval. Please
            log into MyEstateShield and review the document at your earliest convenience.';

                $caseId = encrypt($document->case_id);
                $client['url'] = route('client.cases.show', [$caseId, $stage]);
                $client['subject'] = 'Template Approval';

                $sendNotification->TaskNotification($client, $useremail);
                //notification store
                $notification = new Notification([
                    'heading' => 'Template Approval',
                    'message' => ' Your attorney has sent an estate planning document for your review and approval',
                    'user_id' => Auth::id(),
                    'sender_id' => Auth::id(),
                    'is_read' => 0,
                    'channel_name' => "notification",
                    'event_name' => "notificationSent",
                    'receiver_id' => $Clientcase->client_id,
                    'stage' => $stage,
                ]);
                $Clientcase->notifications()->save($notification);
            }

            DB::commit();
            return redirect()->route('attorney.ckanban.case', [$document->case_id, $stage])->with('info', $message);
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    function bulkGavelDocumentStatus(Request $request)
    {

        try {
            DB::beginTransaction();
            $stage = $request->active_stage;
            foreach ($request->gavel_document_ids as $document_id) {
                $document = GavelDocument::findOrFail($document_id);
                $document->current_stage_status = $request->stage_status;
                $document->update();
                $tracking = new GavelDocumentTracking();
                $tracking->gavel_document_id = $document_id;
                $tracking->stage_status = $request->stage_status;
                $tracking->action_user_id = Auth::id();
                $tracking->save();
            }
            $message = 'Selectd templates successfully advance to next stage';
            if ($request->stage_status == 'sent_for_approval') {

                //Email Notification
                $Clientcase = ClientCase::findOrFail($document->case_id);
                // $template = Templates::where('id',$temp->template_id)->value('title');

                $sendNotification = new SetNotification();
                $useremail = $Clientcase->client->email ?? '';
                // $useremail= 'm.jawadkhan020@gmail.com';
                $assignTo_fname = $Clientcase->client->fname ?? $Clientcase->client->full_name ?? '';
                $assignTo_lname = $Clientcase->client->lname != '' ? ' ' . $Clientcase->client->lname : '';
                $client['assignTo'] = $assignTo_fname . $assignTo_lname;
                // $client['assignBy'] = $assignBy_fname.' '.$assignBy_lname;
                $client['message'] = 'Your attorney has sent an estate planning documents for your review and approval. Please
            log into MyEstateShield and review the documents at your earliest convenience.';

                $caseId = encrypt($document->case_id);
                $client['url'] = route('client.cases.show', [$caseId, $stage]);
                $client['subject'] = 'Template Approval';

                $sendNotification->TaskNotification($client, $useremail);
                //notification store
                $notification = new Notification([
                    'heading' => 'Template Approval',
                    'message' => ' Your attorney has sent an estate planning document for your review and approval',
                    'user_id' => Auth::id(),
                    'sender_id' => Auth::id(),
                    'is_read' => 0,
                    'channel_name' => "notification",
                    'event_name' => "notificationSent",
                    'receiver_id' => $Clientcase->client_id,
                    'stage' => $stage,
                ]);
                $Clientcase->notifications()->save($notification);
            }

            DB::commit();
            // return redirect()->route('attorney.ckanban.case', [$document->case_id, $stage])->with('info', $message);
            return response()->json([
                'success' => true,
                'active_stage' => $stage,
                'message' => $message
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            // return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
            return response()->json([
                'success' => false,
                'message' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.'
            ], 500);
        }
    }
    function clientTemplateApprove(Request $request)
    {

        $request->validate([
            'reason' => ['required_if:status,reject'],
        ]);

        try {
            DB::beginTransaction();

            $temp = GavelDocument::findOrFail($request->id);

            $Clientcase = ClientCase::findOrFail($temp->case_id);
            if ($request->status == 'approved') {
                $stage = 7;
                $temp->current_stage_status = 'approved';
                $message = 'Template successfully Approved By Client';
                $email_message = 'A client has accepted the template. Please log into MyEstateShield and generate
                                 the PDF for distribution and electronic signature.';
                $email_subject = 'Template Approved';
            } else {
                $stage = 6;
                $temp->current_stage_status = 'document_drafted';

                $message = 'Template rejected by Client and send back to Document drafted review stage';
                $email_message = 'A client has rejected a template. Please log into MyEstateShield, correct the
                document and resend it to the client for approval at your earliest convenience.';
                $email_subject = 'Template Rejected';
                //create Task
                $task = new Task();
                $task->title = 'Reject Template';
                $task->case_id = $temp->case_id;
                $task->assign_by = Auth::id();
                $task->assign_to = $Clientcase->attorney->id;
                $task->description = $request->reason ?? '';
                $task->task_stage = 4;
                $task->save();
            }
            $temp->client_action = $request->status;
            $temp->update();
            $documentTracking = new GavelDocumentTracking();
            $documentTracking->gavel_document_id = $temp->id;
            $documentTracking->action_user_id = Auth::id();
            $documentTracking->stage_status = $temp->current_stage_status;
            $documentTracking->client_action = $request->status;
            $documentTracking->comment = $request->reason;
            $documentTracking->save();
            //Email Notification
            $sendNotification = new SetNotification();
            $useremail = $Clientcase->attorney->email ?? '';
            // $useremail= 'm.jawadkhan020@gmail.com';
            $assignTo_name = $Clientcase->attorney->full_name ?? '';
            $client['assignTo'] = $assignTo_name ?? '';
            $client['message'] = $email_message;
            $client['url'] = route('attorney.ckanban.case', [$temp->case_id, 7]);
            $client['subject'] = $email_subject;
            $sendNotification->TaskNotification($client, $useremail);
            //notification store
            $notification = new Notification([
                'heading' => 'Template' . $request->status ?? '',
                'message' => $message,
                'user_id' => Auth::id(),
                'sender_id' => Auth::id(),
                'is_read' => 0,
                'channel_name' => "notification",
                'event_name' => "notificationSent",
                'receiver_id' => $Clientcase->attorney_id,
                'stage' => 5,
            ]);
            $Clientcase->notifications()->save($notification);
            DB::commit();
            $caseId = encrypt($temp->case_id);
            return redirect()->route('client.cases.show', [$caseId, $stage])->with('info', $message);
            // dd($temp);
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
}
