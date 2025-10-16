<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Rules\numericCheck;
use Illuminate\Http\Request;
use App\Models\OnboardingBasicInformation;
use App\Models\BasicInfoCreator;
use App\Models\BasicInfoBeneficiar;
use App\Models\TrustRealEstate;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustLifeInsurance;
use App\Models\TrustFinancialAssets;

use App\Models\WhogetRealEstate;
use App\Models\WhogetBusinessInterest;
use App\Models\WhogetLifeInsurance;
use App\Models\WhogetFinancialAsset;
use App\Models\WhogetAutoMobile;
use App\Models\WhogetHouseHold;

use App\Models\TeamTrustee;
use App\Models\TeamExecutor;
use App\Models\TeamGuardian;
use App\Models\TeamHealthcareAgent;
use App\Models\TeamFinancialAgent;

use App\Models\AdvanceMedicalDirectives;
use App\Models\Liabilities;
use App\Models\PromotionalEmail;
use App\Models\SpacialConsideration;
use App\Models\SpacialConsiderationDynamic;

use App\Models\User;
use App\Models\WhoGetAccountGiftReceiver;
use App\Models\WhoGetInsuranceGiftReceiver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use function PHPUnit\Framework\isEmpty;

class OnboardingProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function basicInformationStore(Request $request)
    {
        $request->validate([
            'trust_name' => 'required|string|max:255',
            'settlor_name' => 'required|array',
            'settlor_name.*' => 'required|string|max:255',

            ]);

        try {

            $basic_info_id = $request->trust_id;
            DB::beginTransaction();
            // dd($basic_info_id);
            // if (isset($request->trust_id)) {
            //     DB::transaction(function () use ($basic_info_id) {
            //         BasicInfoBeneficiar::where('basic_info_id', $basic_info_id)->delete();
            //         BasicInfoCreator::where('basic_info_id', $basic_info_id)->delete();
            //     });
            // }
            $data = $request->all();


            $checkTrust =OnboardingBasicInformation::where('user_id',$request->user_id)->first();
            if ($checkTrust) {
                  //updating
                  $checkTrust->update($data);
                  $basic_info_id = $checkTrust->id;

            }else{
                $basicinfo = OnboardingBasicInformation::create($data);
                $basic_info_id = $basicinfo->id;

            }
            // adding process
            if ($request->adding && $basic_info_id == 0) { // basic_info_id is 0 then it means that basic information adding first time


                $basicInfoCreators = [];
                foreach ($data['settlor_name'] as $key => $settlor_name) {
                    $settlor_dob = $data['settlor_dob'][$key] ?? null;
                    $settlor_taxID = $data['settlor_taxID'][$key] ?? null;
                    $settlor_email = $data['settlor_email'][$key] ?? null;
                    $monthly_income = $data['monthly_income'][$key] ?? null;
                    $monthly_retirement_saving = $data['monthly_retirement_saving'][$key] ?? null;
                    $monthly_other_saving = $data['monthly_other_saving'][$key] ?? null;
                    $settlor_maritalStatus = $data['settlor_maritalStatus'][$key] ?? null;
                    $spouse_name = $data['spouse_name'][$key] ?? null;
                    $spouse_dob = $data['spouse_dob'][$key] ?? null;

                    $basicInfoCreators[] = [
                        'settlor_name' => $settlor_name,
                        'settlor_dob' => $settlor_dob,
                        'settlor_taxID' => $settlor_taxID,
                        'settlor_email' => $settlor_email,
                        'monthly_income' => $monthly_income,
                        'monthly_retirement_saving' => $monthly_retirement_saving,
                        'monthly_other_saving' => $monthly_other_saving,
                        'settlor_maritalStatus' => $settlor_maritalStatus,
                        'spouse_name' => $spouse_name,
                        'spouse_dob' => $spouse_dob,
                        'basic_info_id' => $basicinfo->id,
                    ];
                }

                BasicInfoCreator::insert($basicInfoCreators);
            } else {


                $basicInfoCreators = [];

                foreach ($data['settlor_name'] as $key => $settlor_name) {
                    $settlor_id = $data['settlor_id'][$key] ?? null;

                    $basicInfoCreators[] = [
                        'id' => $settlor_id,
                        'settlor_name' => $settlor_name,
                        'settlor_dob' => $data['settlor_dob'][$key] ?? null,
                        'settlor_taxID' => $data['settlor_taxID'][$key] ?? null,
                        'settlor_email' => $data['settlor_email'][$key] ?? null,
                        'monthly_income' => $data['monthly_income'][$key] ?? null,
                        'monthly_retirement_saving' => $data['monthly_retirement_saving'][$key] ?? null,
                        'monthly_other_saving' => $data['monthly_other_saving'][$key] ?? null,
                        'settlor_maritalStatus' => $data['settlor_maritalStatus'][$key] ?? null,
                        'spouse_name' => $data['spouse_name'][$key] ?? null,
                        'spouse_dob' => $data['spouse_dob'][$key] ?? null,
                        'basic_info_id' => $basic_info_id,
                    ];
                }

                // Insert new settlors and update existing ones based on 'settlor_id'
                foreach ($basicInfoCreators as $creator) {
                    BasicInfoCreator::updateOrInsert(
                        ['id' => $creator['id']],
                        $creator
                    );
                }
            }
            $existingBasicInfo = OnboardingBasicInformation::find($basic_info_id);

            if ($existingBasicInfo) {
                // Get old beneficiary IDs before deletion
                $oldBeneficiaryIds = [
                    1 => $existingBasicInfo->beneficiaries()->orderBy('id')->pluck('id')->toArray(),
                    2 => $existingBasicInfo->beneficiaries2()->orderBy('id')->pluck('id')->toArray()
                ];


                // Delete existing beneficiaries
                $existingBasicInfo->beneficiaries()->delete();
                $existingBasicInfo->beneficiaries2()->delete();
            }

            $newBeneficiaryMappings = [];

            // Process Type 1 Beneficiaries
            if (!empty($data['beneficiary_name'])) {
                $type1Beneficiaries = [];
                foreach ($data['beneficiary_name'] as $key => $beneficiary_name) {
                    if (!empty($beneficiary_name)) {
                        $type1Beneficiaries[] = [
                            'beneficiary_name' => $beneficiary_name,
                            'beneficiary_dob' => $data['beneficiary_dob'][$key] ?? null,
                            'beneficiary_taxID' => $data['beneficiary_taxID'][$key] ?? null,
                            'relative_to_settlor' => $data['relative_to_settlor'][$key] ?? null,
                            'relative_which_settlor' => $data['relative_which_settlor'][$key] ?? null,
                            'minor' => $data['minor'][$key] ?? false,
                            'special_needs' => $data['special_needs'][$key] ?? false,
                            'basic_info_id' => $basic_info_id,
                            'type' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                if (!empty($type1Beneficiaries)) {
                    BasicInfoBeneficiar::insert($type1Beneficiaries);

                    // Get new IDs for type 1 beneficiaries
                    $newType1Ids = BasicInfoBeneficiar::where('basic_info_id', $basic_info_id)
                        ->where('type', 1)
                        ->orderBy('id')
                        ->pluck('id')
                        ->toArray();

                    // Create mapping for type 1
                    foreach ($oldBeneficiaryIds[1] as $index => $oldId) {
                        if (isset($newType1Ids[$index])) {
                            $newBeneficiaryMappings[$oldId] = $newType1Ids[$index];
                        }
                    }
                }
            }

            // Process Type 2 (Descendant) Beneficiaries
            if (!empty($data['descendant_beneficiary_name'])) {
                $type2Beneficiaries = [];
                foreach ($data['descendant_beneficiary_name'] as $key => $descendant_beneficiary_name) {
                    if (!empty($descendant_beneficiary_name)) {
                        $type2Beneficiaries[] = [
                            'beneficiary_name' => $descendant_beneficiary_name,
                            'beneficiary_dob' => $data['descendant_beneficiary_dob'][$key] ?? null,
                            'beneficiary_taxID' => $data['descendant_beneficiary_taxID'][$key] ?? null,
                            'relative_to_settlor' => $data['descendant_relative_to_settlor'][$key] ?? null,
                            'relative_which_settlor' => $data['descendant_relative_which_settlor'][$key] ?? null,
                            'minor' => $data['descendant_minor'][$key] ?? false,
                            'special_needs' => $data['descendant_special_needs'][$key] ?? false,
                            'basic_info_id' => $basic_info_id,
                            'type' => 2,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                if (!empty($type2Beneficiaries)) {
                    BasicInfoBeneficiar::insert($type2Beneficiaries);

                    // Get new IDs for type 2 beneficiaries
                    $newType2Ids = BasicInfoBeneficiar::where('basic_info_id', $basic_info_id)
                        ->where('type', 2)
                        ->orderBy('id')
                        ->pluck('id')
                        ->toArray();

                    // Create mapping for type 2
                    foreach ($oldBeneficiaryIds[2] as $index => $oldId) {
                        if (isset($newType2Ids[$index])) {
                            $newBeneficiaryMappings[$oldId] = $newType2Ids[$index];
                        }
                    }
                }
            }

            // Step 5: Update Related Records
            if (!empty($newBeneficiaryMappings)) {

                foreach ($newBeneficiaryMappings as $oldId => $newId) {
                    WhoGetInsuranceGiftReceiver::where('beneficiary_id', $oldId)
                        ->update(['beneficiary_id' => $newId]);
                }
                foreach ($newBeneficiaryMappings as $oldId => $newId) {
                    WhoGetAccountGiftReceiver::where('beneficiary_id', $oldId)
                        ->update(['beneficiary_id' => $newId]);
                }
            }

            $checkSattlor2 = BasicInfoCreator::where('basic_info_id', $basic_info_id)->count();
            if ($request->adding) {
                $user = User::find($request->user_id);
                $user->onboarding_completed_steps = 1;
                $user->save();
            }

            DB::commit();

            return response()->json([
                'success' => 'Basic Information Store Successfully',
                'basic_info_id' => $basic_info_id,
                'checksattlor' => $checkSattlor2

            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function trustAssetsStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'realestate_estimated.*' => ['', new numericCheck],
            'asset_business_estimated.*' => ['', new numericCheck],
            'insurance_death_benefit.*' => ['', new numericCheck],
            'asset_finance_estimated.*' => ['', new numericCheck],
        ]);
        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all(),
                'message' => 'Please add numeric values.'
            ], 422); // Set 422 status code for validation errors
        }


        try {

        $trustId = $request->trust_id;
        // if ($request->adding && $trustId != 0) {
        //     DB::transaction(function () use ($trustId) {
        //         TrustRealEstate::where('trust_id', $trustId)->delete();
        //         TrustBusinessIntrest::where('trust_id', $trustId)->delete();
        //         TrustLifeInsurance::where('trust_id', $trustId)->delete();
        //         TrustFinancialAssets::where('trust_id', $trustId)->delete();
        //     });
        // }
        DB::beginTransaction();
        $userId = OnboardingBasicInformation::where('id', $trustId)->value('user_id');
        $basicInfo = OnboardingBasicInformation::findOrFail($trustId);

        $data = $request->all();
        if (!empty($data['asset_realestate_address'])) {
            $data['realestate_asset_type'] = array_values($data['realestate_asset_type']);
            $data['realestate_probate'] = array_values($data['realestate_probate']);
            $data['asset_realestate_address'] = array_values($data['asset_realestate_address']);
            $data['realestate_id_number'] = array_values($data['realestate_id_number']);
            $data['realestate_property_owned'] = array_values($data['realestate_property_owned']);
            $data['realestate_entity_owned'] = array_values($data['realestate_entity_owned']);
            $data['realestate_estimated'] = array_values($data['realestate_estimated']);
            $data['realestate_ownership_percentage'] = array_values($data['realestate_ownership_percentage']);
            $data['asset_real_estate_id'] = array_values($data['asset_real_estate_id'] ?? []);
            $trustRealEstates = [];

            foreach ($data['asset_realestate_address'] as $key => $asset_realestate_address) {

                $asset_type = isset($data['realestate_asset_type'][$key]) ? $data['realestate_asset_type'][$key] : null;
                $probate = isset($data['realestate_probate'][$key]) ? $data['realestate_probate'][$key] : null;

                if ($asset_realestate_address != null) {

                    $asset_real_estate_id = $data['asset_real_estate_id'][$key] ?? null;
                    $trustRealEstates[] = [
                        'asset_realestate_address' => $asset_realestate_address,
                        'realestate_id_number' => $data['realestate_id_number'][$key] ?? null,
                        'realestate_property_owned' => $data['realestate_property_owned'][$key] ?? null,
                        'realestate_entity_owned' => $data['realestate_entity_owned'][$key] ?? null,
                        'realestate_estimated' => str_replace(',', '', $data['realestate_estimated'][$key] ?? null),
                        'realestate_ownership_percentage' => $data['realestate_ownership_percentage'][$key] ?? null,
                        'realestate_asset_type' => $asset_type,
                        'realestate_probate' => $probate,
                        'user_id' => $userId,
                        'trust_id' => $trustId,
                        'asset_unique_id' => $data['asset_unique_id'][$key] ?? null,
                    ];
                }

                // Insert new settlors and update existing ones based on 'settlor_id'

            }

            foreach ($trustRealEstates as $realEstate) {
                // Attempt to find the existing record
                $existingRecord = TrustRealEstate::where('asset_unique_id', $realEstate['asset_unique_id'])->first();

                if (!$existingRecord) {
                    // Insert the new record since it doesn't exist
                    TrustRealEstate::create($realEstate);

                    // Create a new entry in WhogetRealEstate
                    $realestatedata = new WhogetRealEstate();
                    $realestatedata->user_id = $userId;
                    $realestatedata->trust_id = $trustId;
                    $realestatedata->save();
                } else {

                    // Update the existing record
                    $existingRecord->update($realEstate);
                }
            }
        }

        if (!empty($data['asset_business_name'])) {

              // Normalize the indices of the arrays to ensure they have sequential keys
            $data['asset_business_name'] = array_values($data['asset_business_name']);
            $data['asset_business_owned'] = array_values($data['asset_business_owned']);
            $data['asset_business_ownership'] = array_values($data['asset_business_ownership']);
            $data['business_entity_owns'] = array_values($data['business_entity_owns']?? []);
            $data['asset_business_estimated'] = array_values($data['asset_business_estimated']);
            $data['business_asset_type'] = array_values($data['business_asset_type']);
            $data['assets_business_probate'] = array_values($data['assets_business_probate']);
            $data['business_unique_id'] = array_values($data['business_unique_id']);
            $data['asset_business_id'] = array_values($data['asset_business_id'] ?? []);

            $trustBusinessIntrests = [];
            foreach ($data['asset_business_name'] as $key => $asset_business_name) {

                if ($asset_business_name != null) {
                    $asset_business_id = $data['asset_business_id'][$key] ?? null;

                    $trustBusinessIntrests[] = [
                        'business_unique_id' => $data['business_unique_id'][$key] ?? null,
                        'asset_business_name' => $asset_business_name,
                        'asset_business_owned' => $data['asset_business_owned'][$key] ?? null,
                        'asset_business_ownership' => $data['asset_business_ownership'][$key] ?? null,
                        'business_entity_owns' => $data['business_entity_owns'][$key] ?? null,
                        'asset_business_estimated' => str_replace(',', '', $data['asset_business_estimated'][$key] ?? null),
                        'business_asset_type' => $data['business_asset_type'][$key] ?? null,
                        'assets_business_probate' => $data['assets_business_probate'][$key] ?? '0',
                        'user_id' => $userId,
                        'trust_id' => $trustId,
                    ];
                }
            }

            foreach ($trustBusinessIntrests as $businessEstate) {

                // Attempt to find the existing record
                $existingRecord = TrustBusinessIntrest::where('business_unique_id', $businessEstate['business_unique_id'])->first();

                if (!$existingRecord) {
                    // Insert the new record since it doesn't exist
                    TrustBusinessIntrest::create($businessEstate);

                    // Create a new entry in WhogetRealEstate
                    $businessdata = new WhogetBusinessInterest();
                    $businessdata->user_id = $userId;
                    $businessdata->trust_id = $trustId;
                    $businessdata->save();
                } else {
                    // Update the existing record
                    $existingRecord->update($businessEstate);
                }
            }
        }

        if (!empty($data['insurance_company_name'])) {
             // Normalize the indices of the arrays to ensure they have sequential keys
            $data['insurance_company_name'] = array_values($data['insurance_company_name']);
            $data['insurance_beneficiary_type'] = array_values($data['insurance_beneficiary_type']);
            $data['insurance_policy_number'] = array_values($data['insurance_policy_number']);
            $data['insurance_death_benefit'] = array_values($data['insurance_death_benefit']);
            // $data['insurance_policy_owner'] = array_values($data['insurance_policy_owner'])?? null;
            $data['insurance_insured_person'] = array_values($data['insurance_insured_person']);
            // $data['who_life_insured'] = array_values($data['who_life_insured']);
            $data['insurance_entity_owns'] = array_values($data['insurance_entity_owns']?? []);
            $data['lifeinsurance_asset_type'] = array_values($data['lifeinsurance_asset_type']?? []);
            $data['life_insurance_probate'] = array_values($data['life_insurance_probate']);
            $data['insurance_unique_id'] = array_values($data['insurance_unique_id']);
            $data['insurance_id'] = array_values($data['insurance_id'] ?? []);
            $trustLifeInsurances = [];
            foreach ($data['insurance_company_name'] as $key => $insurance_company_name) {

                if ($insurance_company_name != null) {
                    $insurance_id = $data['insurance_id'][$key] ?? null;

                    $trustLifeInsurances[] = [
                        'insurance_unique_id' => $data['insurance_unique_id'][$key] ?? null,
                        'insurance_company_name' => $insurance_company_name,
                        'insurance_beneficiary_type' => $data['insurance_beneficiary_type'][$key] ?? null,
                        'insurance_policy_number' => $data['insurance_policy_number'][$key] ?? null,
                        'insurance_death_benefit' => str_replace(',', '', $data['insurance_death_benefit'][$key] ?? null),
                        'insurance_policy_owner' => $data['insurance_policy_owner'][$key] ?? null,
                        'insurance_insured_person' => $data['insurance_insured_person'][$key] ?? null,
                        'who_life_insured' => $data['who_life_insured'][$key] ?? null,
                        'insurance_entity_owns' => $data['insurance_entity_owns'][$key] ?? null,
                        'lifeinsurance_asset_type' => $data['lifeinsurance_asset_type'][$key] ?? null,
                        'life_insurance_probate' => $data['life_insurance_probate'][$key] ?? '0',
                        'user_id' => $userId,
                        'trust_id' => $trustId,
                    ];
                }
            }
            foreach ($trustLifeInsurances as $insurancesEstate) {

                 // Attempt to find the existing record
                 $existingRecord = TrustLifeInsurance::where('insurance_unique_id', $insurancesEstate['insurance_unique_id'])->first();

                 if (!$existingRecord) {
                     // Insert the new record since it doesn't exist
                    $assetTrustData= TrustLifeInsurance::create($insurancesEstate);

                     // Create a new entry in WhogetRealEstate
                     $lifeInsuranceData = new WhogetLifeInsurance();
                     $lifeInsuranceData->user_id = $userId;
                     $lifeInsuranceData->trust_id = $trustId;
                     $lifeInsuranceData->original_owner = $assetTrustData->insurance_entity_owns;
                     $lifeInsuranceData->save();
                 } else {
                     // Update the existing record
                     $existingRecord->update($insurancesEstate);
                 }
            }
        }

        if (!empty($data['financial_institute_name'])) {

              // Normalize the indices of the arrays to ensure they have sequential keys
            $data['financial_institute_name'] = array_values($data['financial_institute_name']);
            $data['financial_account_type'] = array_values($data['financial_account_type']);
            $data['financial_account_number'] = array_values($data['financial_account_number']);
            $data['financial_account_beneficiary'] = array_values($data['financial_account_beneficiary']);
            $data['asset_finance_estimated'] = array_values($data['asset_finance_estimated']);
            $data['financial_entity_owns'] = array_values($data['financial_entity_owns']?? []);
            $data['financial_asset_type'] = array_values($data['financial_asset_type']?? []);
            $data['assets_finance_probate'] = array_values($data['assets_finance_probate']);
            $data['financial_unique_id'] = array_values($data['financial_unique_id']);
            $data['financial_asset_id'] = array_values($data['financial_asset_id'] ?? []);
            $trustFinancialAssets = [];
            foreach ($data['financial_institute_name'] as $key => $financial_institute_name) {

                if ($financial_institute_name != null) {
                    $financial_asset_id = $data['financial_asset_id'][$key] ?? null;

                    $trustFinancialAssets[] = [
                        'financial_unique_id' => $data['financial_unique_id'][$key] ?? null,
                        'financial_institute_name' => $financial_institute_name,
                        'financial_account_type' => $data['financial_account_type'][$key] ?? null,
                        'financial_account_number' => $data['financial_account_number'][$key] ?? null,
                        'financial_account_beneficiary' => $data['financial_account_beneficiary'][$key] ?? null,
                        'asset_finance_estimated' => str_replace(',', '', $data['asset_finance_estimated'][$key] ?? null),
                        'financial_entity_owns' => $data['financial_entity_owns'][$key] ?? null,
                        'financial_asset_type' => $data['financial_asset_type'][$key] ?? null,
                        'assets_finance_probate' => $data['assets_finance_probate'][$key] ?? '0',
                        'user_id' => $userId,
                        'trust_id' => $trustId,
                    ];
                }
            }
            foreach ($trustFinancialAssets as $financialEstate) {

                 // Attempt to find the existing record
                 $existingRecord = TrustFinancialAssets::where('financial_unique_id', $financialEstate['financial_unique_id'])->first();

                 if (!$existingRecord) {
                     // Insert the new record since it doesn't exist
                   $assetFinancialData=  TrustFinancialAssets::create($financialEstate);

                     // Create a new entry in WhogetRealEstate
                     $financialData = new WhogetFinancialAsset();
                     $financialData->user_id = $userId;
                     $financialData->trust_id = $trustId;
                     $financialData->trust_id = $assetFinancialData->financial_entity_owns;
                     $financialData->save();
                 } else {
                     // Update the existing record
                     $existingRecord->update($financialEstate);
                 }
            }
        }

        if ($request->adding && ((!empty($data['asset_realestate_address'])) || (!empty($data['asset_business_name'])) || (!empty($data['insurance_company_name'])) || (!empty($data['financial_institute_name'])))) {
            $user = User::find($userId);
            $user->onboarding_completed_steps = 2;
            $user->save();
        }
        DB::commit();
    //realestate partial view
        $estateEssates = TrustRealEstate::where('user_id',$userId)->latest()->get();
        $whogetRealEstates = WhogetRealEstate::where('user_id',$userId)->whereNotNull('realestate_id')->latest()->get();

        if ($whogetRealEstates->isEmpty()) {
            $whogetRealEstates = WhogetRealEstate::where('user_id',$userId)->whereNull('realestate_id')->first() ? [WhogetRealEstate::where('user_id',$userId)->whereNull('realestate_id')->first()] : [];
        }

        $realEstateDropdown = view('common.real-estate-dropdown', compact('estateEssates', 'whogetRealEstates'))->render();
           //Business partial view
          $businessAssets = TrustBusinessIntrest::where('user_id',$userId)->latest()->get();
          $whogetBusinessAssets = WhogetBusinessInterest::where('user_id',$userId)->whereNotNull('business_intrest_id')->latest()->get();

          if ($whogetBusinessAssets->isEmpty()) {
              $whogetBusinessAssets = WhogetBusinessInterest::where('user_id',$userId)->whereNull('business_intrest_id')->first() ? [WhogetBusinessInterest::where('user_id',$userId)->whereNull('business_intrest_id')->first()] : [];
          }

          $businessDropdown = view('common.business-assets-dropdown', compact('businessAssets', 'whogetBusinessAssets'))->render();
            //Life Insurance partial view
        $lifeInsurance = TrustLifeInsurance::where('user_id',$userId)->latest()->get();
        $WhogetLifeInsurances = WhogetLifeInsurance::where('user_id',$userId)->whereNotNull('insurance_company_id')->latest()->get();

        if ($WhogetLifeInsurances->isEmpty()) {
            $WhogetLifeInsurances = WhogetLifeInsurance::where('user_id',$userId)->whereNull('insurance_company_id')->first() ? [WhogetLifeInsurance::where('user_id',$userId)->whereNull('insurance_company_id')->first()] : [];
        }

        $lifeInsuranceDropdown = view('common.insurance-assets-dropdown', compact('lifeInsurance', 'WhogetLifeInsurances'))->render();
          //financial partial view
          $financialAssets = TrustFinancialAssets::where('user_id',$userId)->latest()->get();
          $whogetFinancialAssets = WhogetFinancialAsset::where('user_id',$userId)->whereNotNull('financial_institute_id')->latest()->get();

          if ($whogetFinancialAssets->isEmpty()) {
              $whogetFinancialAssets = WhogetFinancialAsset::where('user_id',$userId)->whereNull('financial_institute_id')->first() ? [WhogetFinancialAsset::where('user_id',$userId)->whereNull('financial_institute_id')->first()] : [];
          }

          $financialDropdown = view('common.financial-assets-dropdown', compact('financialAssets', 'whogetFinancialAssets'))->render();

        //   if (!$request->adding)
        //   {

            $WhogetHouseHold = WhogetHouseHold::where('user_id',$userId)->get();
            $WhogetAutoMobile = WhogetAutoMobile::where('user_id',$userId)->get();
            $WhogetHouseHoldList = view('common.house-hold-assets', compact('WhogetHouseHold','basicInfo'))->render();
            $WhogetAutoMobileList = view('common.auto-mobile-assets', compact('WhogetAutoMobile','basicInfo'))->render();

        //   }

        return response()->json([
            'realestate_assets' => $realEstateDropdown,
            'trust_business_name' => $businessDropdown,
            'insurance_company_name' => $lifeInsuranceDropdown,
            'financial_institute_name' => $financialDropdown,
            'house_hold_list' => $WhogetHouseHoldList,
            'auto_mobile_list' => $WhogetAutoMobileList,
            'success' => 'Trust Assets Store Successfully'
        ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function liabilitiesStore(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'mortgages_outstanding_balance.*' => ['', new numericCheck],
            'student_outstanding_balance.*' => ['', new numericCheck],
            'vehicle_outstanding_balance.*' => ['', new numericCheck],
            'personal_outstanding_balance.*' => ['', new numericCheck],
            'credit_outstanding_balance.*' => ['', new numericCheck],
            'other_liability_outstanding_balance.*' => ['', new numericCheck],
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }


        try {

            $trustId = $request->trust_id;
            // if ($request->adding && $trustId != 0) {
            DB::transaction(function () use ($trustId) {
                Liabilities::where('trust_id', $trustId)->delete();
            });
            // }
            DB::beginTransaction();
            $userId = OnboardingBasicInformation::where('id', $trustId)->value('user_id');

            $data = $request->all();

            if (!empty($data['mortgages_name'])) {
                $mortgagesLiabilities = [];
                foreach ($data['mortgages_name'] as $key => $mortgages_name) {

                    if ($mortgages_name != null) {
                        $mortgagesLiabilities = [
                            'name' => $mortgages_name,
                            'loan_owned' => $data['mortgages_loan_owned'][$key] ?? null,
                            'address' => $data['mortgages_address'][$key] ?? null,
                            'telephone' => $data['mortgages_telephone'][$key] ?? null,
                            'account_number' => $data['mortgages_account_number'][$key] ?? null,
                            'outstanding_balance' => str_replace(',', '', $data['mortgages_outstanding_balance'][$key] ?? null),
                            'monthly_payment' => $data['mortgages_monthly_payment'][$key] ?? null,
                            'payoff_date' => $data['mortgages_payoff_date'][$key] ?? null,
                            'type' => 'mortgages',
                            'user_id' => $userId,
                            'trust_id' => $trustId,
                        ];
                        Liabilities::create($mortgagesLiabilities);
                    }
                }
            }
            if (!empty($data['student_name'])) {
                $studentLoanLiabilities = [];
                foreach ($data['student_name'] as $key => $student_name) {

                    if ($student_name != null) {
                        $studentLoanLiabilities = [
                            'name' => $student_name,
                            'loan_owned' => $data['student_loan_owned'][$key] ?? null,
                            'address' => $data['student_address'][$key] ?? null,
                            'telephone' => $data['student_telephone'][$key] ?? null,
                            'account_number' => $data['student_account_number'][$key] ?? null,
                            'outstanding_balance' => str_replace(',', '', $data['student_outstanding_balance'][$key] ?? null),
                            'monthly_payment' => $data['student_monthly_payment'][$key] ?? null,
                            'payoff_date' => $data['student_payoff_date'][$key] ?? null,
                            'type' => 'student_loan',
                            'user_id' => $userId,
                            'trust_id' => $trustId,
                        ];
                        Liabilities::create($studentLoanLiabilities);
                    }
                }
            }
            if (!empty($data['vehicle_name'])) {
                $vehicleLoanLiabilities = [];
                foreach ($data['vehicle_name'] as $key => $vehicle_name) {

                    if ($vehicle_name != null) {
                        $vehicleLoanLiabilities = [
                            'name' => $vehicle_name,
                            'loan_owned' => $data['vehicle_loan_owned'][$key] ?? null,
                            'address' => $data['vehicle_address'][$key] ?? null,
                            'telephone' => $data['vehicle_telephone'][$key] ?? null,
                            'account_number' => $data['vehicle_account_number'][$key] ?? null,
                            'outstanding_balance' => str_replace(',', '', $data['vehicle_outstanding_balance'][$key] ?? null),
                            'monthly_payment' => $data['vehicle_monthly_payment'][$key] ?? null,
                            'payoff_date' => $data['vehicle_payoff_date'][$key] ?? null,
                            'type' => 'vehicle_loan',
                            'user_id' => $userId,
                            'trust_id' => $trustId,
                        ];
                        Liabilities::create($vehicleLoanLiabilities);
                    }
                }
            }
            if (!empty($data['personal_name'])) {
                $personalLoanLiabilities = [];
                foreach ($data['personal_name'] as $key => $personal_name) {

                    if ($personal_name != null) {
                        $personalLoanLiabilities = [
                            'name' => $personal_name,
                            'loan_owned' => $data['personal_loan_owned'][$key] ?? null,
                            'address' => $data['personal_address'][$key] ?? null,
                            'telephone' => $data['personal_telephone'][$key] ?? null,
                            'account_number' => $data['personal_account_number'][$key] ?? null,
                            'outstanding_balance' => str_replace(',', '', $data['personal_outstanding_balance'][$key] ?? null),
                            'monthly_payment' => $data['personal_monthly_payment'][$key] ?? null,
                            'payoff_date' => $data['personal_payoff_date'][$key] ?? null,
                            'type' => 'personal_loan',
                            'user_id' => $userId,
                            'trust_id' => $trustId,
                        ];
                        Liabilities::create($personalLoanLiabilities);
                    }
                }
            }
            if (!empty($data['credit_name'])) {
                $creditLiabilities = [];
                foreach ($data['credit_name'] as $key => $credit_name) {

                    if ($credit_name != null) {
                        $creditLiabilities = [
                            'name' => $credit_name,
                            'loan_owned' => $data['credit_card_loan_owned'][$key] ?? null,
                            'address' => $data['credit_address'][$key] ?? null,
                            'telephone' => $data['credit_telephone'][$key] ?? null,
                            'account_number' => $data['credit_account_number'][$key] ?? null,
                            'outstanding_balance' => str_replace(',', '', $data['credit_outstanding_balance'][$key] ?? null),
                            'monthly_payment' => $data['credit_monthly_payment'][$key] ?? null,
                            'payoff_date' => $data['credit_payoff_date'][$key] ?? null,
                            'type' => 'credit_card',
                            'user_id' => $userId,
                            'trust_id' => $trustId,
                        ];
                        Liabilities::create($creditLiabilities);
                    }
                }
            }
            if (!empty($data['other_liability_name'])) {
                $otherLiabilities = [];
                foreach ($data['other_liability_name'] as $key => $other_liability_name) {

                    if ($other_liability_name != null) {
                        $otherLiabilities = [
                            'name' => $other_liability_name,
                            'loan_owned' => $data['other_loan_owned'][$key] ?? null,
                            'address' => $data['other_liability_address'][$key] ?? null,
                            'telephone' => $data['other_liability_telephone'][$key] ?? null,
                            'account_number' => $data['other_liability_account_number'][$key] ?? null,
                            'outstanding_balance' => str_replace(',', '', $data['other_liability_outstanding_balance'][$key] ?? null),
                            'monthly_payment' => $data['other_liability_monthly_payment'][$key] ?? null,
                            'payoff_date' => $data['other_liability_payoff_date'][$key] ?? null,
                            'type' => 'other_liability',
                            'user_id' => $userId,
                            'trust_id' => $trustId,
                        ];
                        Liabilities::create($otherLiabilities);
                    }
                }
            }

            if ($request->adding) {
                $user = User::find($userId);
                $user->onboarding_completed_steps = 3;
                $user->save();
            }
            DB::commit();

            return response()->json([
                'success' => 'Liabilities Store Successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function whoGetWhatStore(Request $request)
    {

        try {

            $trustId = $request->trust_id;

            // if (!isset($request->adding)) {
            DB::transaction(function () use ($trustId) {
                WhogetRealEstate::where('trust_id', $trustId)->delete();
                WhogetBusinessInterest::where('trust_id', $trustId)->delete();
                WhogetLifeInsurance::where('trust_id', $trustId)->delete();
                WhoGetInsuranceGiftReceiver::where('trust_id', $trustId)->delete();
                WhoGetAccountGiftReceiver::where('trust_id', $trustId)->delete();
                WhogetFinancialAsset::where('trust_id', $trustId)->delete();
                WhogetAutoMobile::where('trust_id', $trustId)->delete();
                WhogetHouseHold::where('trust_id', $trustId)->delete();
            });
            // }
            DB::beginTransaction();
            $data = $request->all();

            // dd($data);
            $userId = OnboardingBasicInformation::where('id', $trustId)->value('user_id');

            $checkSattlor2 = BasicInfoCreator::where('basic_info_id', $trustId)->count();
            $WhogetRealEstates = [];
            if (isset($data['realestate_id'])) {


                foreach ($data['realestate_id'] as $key => $realestate_id) {

                    if ($realestate_id != null && $realestate_id != 'value') {

                        $WhogetRealEstates['realestate_id'] = $realestate_id;
                        $WhogetRealEstates['realestate_reveiver_name'] = $data['realestate_reveiver_name'][$key] ?? null;
                        $WhogetRealEstates['realestate_reveiver_dob'] = $data['realestate_reveiver_dob'][$key] ?? null;
                        $WhogetRealEstates['realestate_contingent_beneficiary'] = $data['realestate_contingent_beneficiary'][$key] ?? null;
                        $WhogetRealEstates['realestate_contingent_beneficiary_dob'] = $data['realestate_contingent_beneficiary_dob'][$key] ?? null;
                        $WhogetRealEstates['realestate_gift_percentage'] = $data['realestate_gift_percentage'][$key] ?? null;
                        $WhogetRealEstates['realestate_terms_conditions'] = $data['realestate_terms_conditions'][$key] ?? null;
                        $WhogetRealEstates['user_id'] = $userId;
                        $WhogetRealEstates['trust_id'] = $trustId;

                        $realestatedata = WhogetRealEstate::create($WhogetRealEstates);
                    }
                }
            }


            $WhogetBusinessInterests = [];
            if (isset($data['business_intrest_id'])) {
                foreach ($data['business_intrest_id'] as $key => $business_intrest_id) {

                    if ($business_intrest_id != null && $business_intrest_id != 'value') {

                        $WhogetBusinessInterests['business_intrest_id'] = $business_intrest_id;
                        $WhogetBusinessInterests['business_receiver_name'] = $data['business_receiver_name'][$key] ?? null;
                        $WhogetBusinessInterests['business_contingent_beneficiary'] = $data['business_contingent_beneficiary'][$key] ?? null;
                        $WhogetBusinessInterests['business_receiver_dob'] = $data['business_receiver_dob'][$key] ?? null;
                        $WhogetBusinessInterests['business_contingent_beneficiary_dob'] = $data['business_contingent_beneficiary_dob'][$key] ?? null;
                        $WhogetBusinessInterests['business_gift_percentage'] = $data['business_gift_percentage'][$key] ?? null;
                        $WhogetBusinessInterests['business_terms_conditions'] = $data['business_terms_conditions'][$key] ?? null;
                        $WhogetBusinessInterests['user_id'] = $userId;;
                        $WhogetBusinessInterests['trust_id'] = $trustId;

                        WhogetBusinessInterest::create($WhogetBusinessInterests);
                    }
                }
            }

            $WhogetLifeInsurances = [];
            $WhogetLifeInsuranceReceivers = [];
            if (isset($data['insurance_allocation_method'])) {
                foreach ($data['insurance_allocation_method'] as $key => $insurance_allocation_method) {

                    if ($insurance_allocation_method != null && $insurance_allocation_method != 'value') {

                        $WhogetLifeInsurances['insurance_company_id'] = $data['insurance_company_id'][$key] ?? null;
                        $WhogetLifeInsurances['life_insurance_receiver'] = $key==0?1:2;
                        $WhogetLifeInsurances['insurance_contingent_beneficiary'] = $data['insurance_contingent_beneficiary'][$key] ?? null;
                        $WhogetLifeInsurances['insurance_gift_percentage'] = $data['insurance_gift_percentage'][$key] ?? null;
                        $WhogetLifeInsurances['insurance_terms_conditions'] = $data['insurance_terms_conditions'][$key] ?? null;
                        $WhogetLifeInsurances['insurance_allocation_method'] = $insurance_allocation_method;
                        $WhogetLifeInsurances['insurance_trustee_discretion'] = $data['insurance_trustee_discretion'][$key] ?? null;
                        $WhogetLifeInsurances['user_id'] = $userId;;
                        $WhogetLifeInsurances['trust_id'] = $trustId;

                      $insuranceData=  WhogetLifeInsurance::create($WhogetLifeInsurances);
                        //store gift receiver information
                        //settlor 1 gifts
                      if ($key ==0) {


                        if (isset($data['gift_amount_1'])) {
                            foreach ($data['gift_amount_1'] as $key => $gift_amount) {
                                    $WhogetLifeInsuranceReceivers['who_get_insurance_id'] = $insuranceData->id;
                                    $WhogetLifeInsuranceReceivers['beneficiary_id'] = $data['beneficiary_id_1'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['contingent_beneficiary'] = $data['contingent_beneficiary_name_1'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['contingent_beneficiary_dob'] = $data['contingent_beneficiary_dob_1'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['spouse_settlor_id'] = $data['spouse_settlor_id_1'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['relationship_type'] = $data['relationship_type_1'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['relative_settlor'] = $data['relative_settlor_1'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['gift_amount'] = $gift_amount;
                                    $WhogetLifeInsuranceReceivers['allocationMethod'] = $insuranceData->insurance_allocation_method;
                                    $WhogetLifeInsuranceReceivers['trust_id'] = $trustId;

                                    WhoGetInsuranceGiftReceiver::create($WhogetLifeInsuranceReceivers);
                            }

                        }
                    }
                     //settlor 2 gifts
                    else if ($key ==1){
                        if (isset($data['gift_amount_2'])) {
                            foreach ($data['gift_amount_2'] as $key => $gift_amount) {
                                    $WhogetLifeInsuranceReceivers['who_get_insurance_id'] = $insuranceData->id;
                                    $WhogetLifeInsuranceReceivers['beneficiary_id'] = $data['beneficiary_id_2'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['contingent_beneficiary'] = $data['contingent_beneficiary_name_2'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['contingent_beneficiary_dob'] = $data['contingent_beneficiary_dob_2'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['spouse_settlor_id'] = $data['spouse_settlor_id_2'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['relationship_type'] = $data['relationship_type_2'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['relative_settlor'] = $data['relative_settlor_2'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['gift_amount'] = $gift_amount;
                                    $WhogetLifeInsuranceReceivers['allocationMethod'] = $insuranceData->insurance_allocation_method;
                                    $WhogetLifeInsuranceReceivers['trust_id'] = $trustId;

                                    WhoGetInsuranceGiftReceiver::create($WhogetLifeInsuranceReceivers);
                            }

                        }

                    }

                    }
                }
            }

            $WhogetFinancialAssets = [];

            if (isset($data['financial_allocation_method'])) {
                foreach ($data['financial_allocation_method'] as $key => $financial_allocation_method) {

                    if ($financial_allocation_method != null && $financial_allocation_method != 'value') {

                        $WhogetFinancialAssets['financial_institute_id'] = $data['financial_institute_id'][$key] ?? null;
                        $WhogetFinancialAssets['financial_assets_receiver'] = $key==0?1:2;;
                        $WhogetFinancialAssets['financial_contigent_beneficiary'] = $data['financial_contigent_beneficiary'][$key] ?? null;
                        $WhogetFinancialAssets['financial_gift_percentage'] = $data['financial_gift_percentage'][$key] ?? null;
                        $WhogetFinancialAssets['financial_terms_conditions'] = $data['financial_terms_conditions'][$key] ?? null;
                        $WhogetFinancialAssets['financial_allocation_method'] = $financial_allocation_method;
                        $WhogetFinancialAssets['financial_trustee_discretion'] = $data['account_trustee_discretion']?? null;
                        $WhogetFinancialAssets['user_id'] = $userId;
                        $WhogetFinancialAssets['trust_id'] = $trustId;

                       $accountData= WhogetFinancialAsset::create($WhogetFinancialAssets);

                        //store gift receiver information

                        if (isset($data['account_gift_amount'])) {
                            foreach ($data['account_gift_amount'] as $key => $gift_amount) {
                                    $WhogetLifeInsuranceReceivers['who_get_account_id'] = $accountData->id;
                                    $WhogetLifeInsuranceReceivers['beneficiary_id'] = $data['account_beneficiary_id'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['contingent_beneficiary'] = $data['contingent_beneficiary_name'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['contingent_beneficiary_dob'] = $data['contingent_beneficiary_dob'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['spouse_settlor_id'] = $data['account_spouse_settlor_id'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['relationship_type'] = $data['account_relationship_type'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['relative_settlor'] = $data['account_relative_settlor'][$key] ?? null;
                                    $WhogetLifeInsuranceReceivers['gift_amount'] = $gift_amount;
                                    $WhogetLifeInsuranceReceivers['allocationMethod'] = $accountData->financial_allocation_method;
                                    $WhogetLifeInsuranceReceivers['trust_id'] = $trustId;

                                    WhoGetAccountGiftReceiver::create($WhogetLifeInsuranceReceivers);
                            }

                        }
                    }
                }
            }
            if (!empty($data['automobile_asset_name'])) {
                $WhogetAutoMobiles = [];
                foreach ($data['automobile_asset_name'] as $key => $automobile_asset_name) {

                    if ($automobile_asset_name != null) {

                        $WhogetAutoMobiles['automobile_asset_name'] = $automobile_asset_name;
                        $WhogetAutoMobiles['vehicle_identification_number'] = $data['vehicle_identification_number'][$key] ?? null;
                        $WhogetAutoMobiles['vehicle_location'] = $data['vehicle_location'][$key] ?? null;
                        // $WhogetAutoMobiles['vehicle_Serial_number'] = $data['vehicle_Serial_number'][$key] ?? null;
                        $WhogetAutoMobiles['automobile_owner'] = $data['automobile_owner'][$key] ?? null;
                        $WhogetAutoMobiles['automobile_asset_receiver'] = $data['automobile_asset_receiver'][$key] ?? null;
                        $WhogetAutoMobiles['automobile_asset_contingent_beneficiary'] = $data['automobile_asset_contingent_beneficiary'][$key] ?? null;
                        $WhogetAutoMobiles['automobile_asset_gift_percentage'] = $data['automobile_asset_gift_percentage'][$key] ?? null;
                        $WhogetAutoMobiles['automobile_terms_conditions'] = $data['automobile_terms_conditions'][$key] ?? null;
                        $WhogetAutoMobiles['user_id'] = $userId;
                        $WhogetAutoMobiles['trust_id'] = $trustId;

                        WhogetAutoMobile::create($WhogetAutoMobiles);
                    }
                }
            }

            if (!empty($data['household_asset_name'])) {
                $WhogetHouseHolds = [];
                foreach ($data['household_asset_name'] as $key => $household_asset_name) {

                    if ($household_asset_name != null) {
                        $WhogetHouseHolds['household_asset_name'] = $household_asset_name;
                        $WhogetHouseHolds['household_owner'] = $data['household_owner'][$key] ?? null;
                        $WhogetHouseHolds['household_asset_receiver'] = $data['household_asset_receiver'][$key] ?? null;
                        $WhogetHouseHolds['household_asset_contigent_beneficiary'] = $data['household_asset_contigent_beneficiary'][$key] ?? null;
                        $WhogetHouseHolds['household_asset_gift_percentage'] = $data['household_asset_gift_percentage'][$key] ?? null;
                        $WhogetHouseHolds['household_terms_conditions'] = $data['household_terms_conditions'][$key] ?? null;
                        $WhogetHouseHolds['user_id'] = $userId;
                        $WhogetHouseHolds['trust_id'] = $trustId;

                        WhogetHouseHold::create($WhogetHouseHolds);
                    }
                }
            }

            if ($request->adding) {
                $user = User::find($userId);
                $user->onboarding_completed_steps = 4;
                $user->save();
            }
            DB::commit();
            return response()->json([

                'success' => 'Who Get What Store Successfully',
                'checksattlor' => $checkSattlor2
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function TeamBuildStore(Request $request)
    {
        //  dd($request->all());
        try {
            $trustId  = $request->trust_id;
            if (isset($request->trust_id)) {
                DB::transaction(function () use ($trustId) {
                    TeamTrustee::where('trust_id', $trustId)->delete();
                    TeamExecutor::where('trust_id', $trustId)->delete();
                    TeamGuardian::where('trust_id', $trustId)->delete();
                    TeamHealthcareAgent::where('trust_id', $trustId)->delete();
                    TeamFinancialAgent::where('trust_id', $trustId)->delete();
                });
            }
            //   dd($request->all());
            DB::beginTransaction();
            $data = $request->all();
            $userId = OnboardingBasicInformation::where('id', $trustId)->value('user_id');
            $settlorId = BasicInfoCreator::where('basic_info_id', $trustId)->pluck('id');
            $TeamTrustees = [];
            foreach ($data['trusrtee_name'] as $key => $trusrtee_name) {
                // if($trusrtee_name != null){
                $TeamTrustees['trusrtee_name'] = $trusrtee_name;
                $TeamTrustees['trusrtee_address'] = $data['trusrtee_address'][$key] ?? null;
                $TeamTrustees['trusrtee_responsibility'] = $data['trusrtee_responsibility'][$key] ?? null;
                $TeamTrustees['trusrtee_financial_intelligence'] = $data['trusrtee_financial_intelligence'][$key] ?? null;
                $TeamTrustees['trusrtee_professional_expertise'] = $data['trusrtee_professional_expertise'][$key] ?? null;
                $TeamTrustees['trusrtee_future_availability'] = $data['trusrtee_future_availability'][$key] ?? null;
                $TeamTrustees['trusrtee_family_conflict'] = $data['trusrtee_family_conflict'][$key] ?? null;
                $TeamTrustees['trusrtee_cost'] = $data['trusrtee_cost'][$key] ?? null;
                $TeamTrustees['financial_standing'] = $data['financial_standing'][$key] ?? null;
                $TeamTrustees['trusrtee_avg'] = $data['trusrtee_avg'][$key] ?? null;
                $TeamTrustees['trusrtee_backup'] = $data['trusrtee_backup'][$key] ?? null;
                $TeamTrustees['trusrtee_rank'] = $data['trusrtee_rank'][$key] ?? null;
                $TeamTrustees['trusrtee_terms_conditions'] = $data['trusrtee_terms_conditions'][$key] ?? null;
                $TeamTrustees['trusrtee_additional_criteria'] = $data['trusrtee_additional_criteria'][$key] ?? null;
                $TeamTrustees['user_id'] = $userId;
                $TeamTrustees['trust_id'] = $trustId;
                $Trusteesdata = TeamTrustee::create($TeamTrustees);
                // }
            }



            $TeamExecutors = [];
            foreach ($data['executor_name'] as $key => $executor_name) {
                // if($executor_name != null){
                $TeamExecutors['executor_name'] = $executor_name;
                $TeamExecutors['executor_address'] = $data['executor_address'][$key] ?? null;
                $TeamExecutors['executor_health_availability'] = $data['executor_health_availability'][$key] ?? null;
                $TeamExecutors['executor_schedule'] = $data['executor_schedule'][$key] ?? null;
                $TeamExecutors['executor_location'] = $data['executor_location'][$key] ?? null;
                $TeamExecutors['executor_objectivity'] = $data['executor_objectivity'][$key] ?? null;
                $TeamExecutors['executor_my_heart'] = $data['executor_my_heart'][$key] ?? null;
                $TeamExecutors['executor_experties'] = $data['executor_experties'][$key] ?? null;
                $TeamExecutors['executor_decision_making'] = $data['executor_decision_making'][$key] ?? null;
                $TeamExecutors['executor_avg'] = $data['executor_avg'][$key] ?? null;
                $TeamExecutors['executor_backup'] = $data['executor_backup'][$key] ?? null;
                $TeamExecutors['executor_rank'] = $data['executor_rank'][$key] ?? null;
                $TeamExecutors['executor_terms_conditions'] = $data['executor_terms_conditions'][$key] ?? null;
                $TeamExecutors['executor_additional_criteria'] = $data['executor_additional_criteria'][$key] ?? null;
                $TeamExecutors['user_id'] = $userId;
                $TeamExecutors['trust_id'] = $trustId;
                $TeamExecutors['sattlor_id'] = $settlorId[0];
                TeamExecutor::create($TeamExecutors);
                // }
            }

            //executor 2
            if ($settlorId->count() > 1) {
                if ($request->has('executor2_name') && count($data['executor2_name']) > 0) {
                    $TeamExecutors2 = [];
                    foreach ($data['executor2_name'] as $key => $executor2_name) {
                        // if($executor_name != null){
                        $TeamExecutors2['executor_name'] = $executor2_name;
                        $TeamExecutors2['executor_address'] = $data['executor2_address'][$key] ?? null;
                        $TeamExecutors2['executor_health_availability'] = $data['executor2_health_availability'][$key] ?? null;
                        $TeamExecutors2['executor_schedule'] = $data['executor2_schedule'][$key] ?? null;
                        $TeamExecutors2['executor_location'] = $data['executor2_location'][$key] ?? null;
                        $TeamExecutors2['executor_objectivity'] = $data['executor2_objectivity'][$key] ?? null;
                        $TeamExecutors2['executor_my_heart'] = $data['executor2_my_heart'][$key] ?? null;
                        $TeamExecutors2['executor_experties'] = $data['executor2_experties'][$key] ?? null;
                        $TeamExecutors2['executor_decision_making'] = $data['executor2_decision_making'][$key] ?? null;
                        $TeamExecutors2['executor_avg'] = $data['executor2_avg'][$key] ?? null;
                        $TeamExecutors2['executor_backup'] = $data['executor2_backup'][$key] ?? null;
                        $TeamExecutors2['executor_rank'] = $data['executor2_rank'][$key] ?? null;
                        $TeamExecutors2['executor_terms_conditions'] = $data['executor2_terms_conditions'][$key] ?? null;
                        $TeamExecutors2['executor_additional_criteria'] = $data['executor2_additional_criteria'][$key] ?? null;
                        $TeamExecutors2['user_id'] = $userId;
                        $TeamExecutors2['trust_id'] = $trustId;
                        $TeamExecutors2['sattlor_id'] = $settlorId[1];
                        TeamExecutor::create($TeamExecutors2);
                        // }
                    }
                }
            }
            $TeamGuardians = [];
            foreach ($data['guardian_name'] as $key => $guardian_name) {
                // if($guardian_name != null){
                $TeamGuardians['guardian_name'] = $guardian_name;
                $TeamGuardians['guardian_address'] = $data['guardian_address'][$key] ?? null;
                $TeamGuardians['guardian_child_love'] = $data['guardian_child_love'][$key] ?? null;
                $TeamGuardians['guardian_lifestyle'] = $data['guardian_lifestyle'][$key] ?? null;
                $TeamGuardians['guardian_health'] = $data['guardian_health'][$key] ?? null;
                $TeamGuardians['guardian_environment'] = $data['guardian_environment'][$key] ?? null;
                $TeamGuardians['guardian_trustworthiness'] = $data['guardian_trustworthiness'][$key] ?? null;
                $TeamGuardians['guardian_location'] = $data['guardian_location'][$key] ?? null;
                $TeamGuardians['guardian_attention'] = $data['guardian_attention'][$key] ?? null;
                $TeamGuardians['guardian_rolemodel'] = $data['guardian_rolemodel'][$key] ?? null;
                $TeamGuardians['guardian_love'] = $data['guardian_love'][$key] ?? null;
                $TeamGuardians['guardian_avg'] = $data['guardian_avg'][$key] ?? null;
                $TeamGuardians['guardian_backup'] = $data['guardian_backup'][$key] ?? null;
                $TeamGuardians['guardian_rank'] = $data['guardian_rank'][$key] ?? null;
                $TeamGuardians['guardian_terms_conditions'] = $data['guardian_terms_conditions'][$key] ?? null;
                $TeamGuardians['guardian_additional_criteria'] = $data['guardian_additional_criteria'][$key] ?? null;
                $TeamGuardians['user_id'] = $userId;
                $TeamGuardians['trust_id'] = $trustId;
                TeamGuardian::create($TeamGuardians);
                // }
            }

            $TeamHealthcareAgents = [];
            foreach ($data['healthcare_agent_name'] as $key => $healthcare_agent_name) {
                // if($healthcare_agent_name != null){
                $TeamHealthcareAgents['healthcare_agent_name'] = $healthcare_agent_name;
                $TeamHealthcareAgents['healthcare_agent_address'] = $data['healthcare_agent_address'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_telephone'] = $data['healthcare_agent_telephone'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_mobile'] = $data['healthcare_agent_mobile'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_objectivity'] = $data['healthcare_agent_objectivity'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_carry_wishes'] = $data['healthcare_agent_carry_wishes'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_conflict_interest'] = $data['healthcare_agent_conflict_interest'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_well_being'] = $data['healthcare_agent_well_being'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_trustworthiness'] = $data['healthcare_agent_trustworthiness'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_other'] = $data['healthcare_agent_other'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_rolemodel'] = $data['healthcare_agent_rolemodel'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_avg'] = $data['healthcare_agent_avg'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_agent_backup'] = $data['healthcare_agent_backup'][$key] ?? null;;
                $TeamHealthcareAgents['healthcare_agent_rank'] = $data['healthcare_agent_rank'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_terms_conditions'] = $data['healthcare_terms_conditions'][$key] ?? null;
                $TeamHealthcareAgents['healthcare_additional_criteria'] = $data['healthcare_additional_criteria'][$key] ?? null;
                $TeamHealthcareAgents['user_id'] = $userId;
                $TeamHealthcareAgents['trust_id'] = $trustId;
                $TeamHealthcareAgents['sattlor_id'] = $settlorId[0];
                TeamHealthcareAgent::create($TeamHealthcareAgents);
                // }
            }
            //healthcare Agent 2
            if ($settlorId->count() > 1) {
                if ($request->has('healthcare_agent_name2') && count($data['healthcare_agent_name2']) > 0) {
                    $TeamHealthcareAgents2 = [];
                    foreach ($data['healthcare_agent_name2'] as $key => $healthcare_agent_name2) {
                        // if($healthcare_agent_name2 != null){
                        $TeamHealthcareAgents2['healthcare_agent_name'] = $healthcare_agent_name2;
                        $TeamHealthcareAgents2['healthcare_agent_address'] = $data['healthcare_agent_address2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_telephone'] = $data['healthcare_agent_telephone2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_mobile'] = $data['healthcare_agent_mobile2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_objectivity'] = $data['healthcare_agent_objectivity2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_carry_wishes'] = $data['healthcare_agent_carry_wishes2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_conflict_interest'] = $data['healthcare_agent_conflict_interest2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_well_being'] = $data['healthcare_agent_well_being2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_trustworthiness'] = $data['healthcare_agent_trustworthiness2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_other'] = $data['healthcare_agent_other2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_rolemodel'] = $data['healthcare_agent_rolemodel2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_avg'] = $data['healthcare_agent_avg2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_agent_backup'] = $data['healthcare_agent_backup2'][$key] ?? null;;
                        $TeamHealthcareAgents2['healthcare_agent_rank'] = $data['healthcare_agent_rank2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_terms_conditions'] = $data['healthcare_terms_conditions2'][$key] ?? null;
                        $TeamHealthcareAgents2['healthcare_additional_criteria'] = $data['healthcare_additional_criteria2'][$key] ?? null;
                        $TeamHealthcareAgents2['user_id'] = $userId;
                        $TeamHealthcareAgents2['trust_id'] = $trustId;
                        $TeamHealthcareAgents2['sattlor_id'] = $settlorId[1];
                        TeamHealthcareAgent::create($TeamHealthcareAgents2);
                        // }
                    }
                }
            }

            $TeamFinancialAgents = [];
            foreach ($data['financial_agent_name'] as $key => $financial_agent_name) {

                // if($financial_agent_name != null){

                $TeamFinancialAgents['financial_agent_name'] = $financial_agent_name;
                $TeamFinancialAgents['financial_agent_address'] = $data['financial_agent_address'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_availability'] = $data['financial_agent_availability'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_schedule'] = $data['financial_agent_schedule'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_location'] = $data['financial_agent_location'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_decision_making'] = $data['financial_agent_decision_making'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_expertise'] = $data['financial_agent_expertise'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_trustworthiness'] = $data['financial_agent_trustworthiness'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_other'] = $data['financial_agent_other'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_rolemodel'] = $data['financial_agent_rolemodel'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_avg'] = $data['financial_agent_avg'][$key] ?? null;;
                $TeamFinancialAgents['financial_agent_backup'] = $data['financial_agent_backup'][$key] ?? null;
                $TeamFinancialAgents['financial_agent_rank'] = $data['financial_agent_rank'][$key] ?? null;
                $TeamFinancialAgents['financial_terms_conditions'] = $data['financial_terms_conditions'][$key] ?? null;
                $TeamFinancialAgents['financial_additional_criteria'] = $data['financial_additional_criteria'][$key] ?? null;
                $TeamFinancialAgents['user_id'] = $userId;
                $TeamFinancialAgents['trust_id'] = $trustId;
                $TeamFinancialAgents['sattlor_id'] = $settlorId[0];
                $TeamFinancialAgentdata = TeamFinancialAgent::create($TeamFinancialAgents);
                // }
            }

            //Financial egents for  sattlor 2
            if ($settlorId->count() > 1) {

                if ($request->has('financial_agent_name2') && count($data['financial_agent_name2']) > 0) {

                    $TeamFinancialAgents2 = [];
                    foreach ($data['financial_agent_name2'] as $key => $financial_agent_name2) {
                        // if($financial_agent_name2 != null){
                        $TeamFinancialAgents2['financial_agent_name'] = $financial_agent_name2;
                        $TeamFinancialAgents2['financial_agent_address'] = $data['financial_agent_address2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_availability'] = $data['financial_agent_availability2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_schedule'] = $data['financial_agent_schedule2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_location'] = $data['financial_agent_location2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_decision_making'] = $data['financial_agent_decision_making2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_expertise'] = $data['financial_agent_expertise2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_trustworthiness'] = $data['financial_agent_trustworthiness2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_other'] = $data['financial_agent_other2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_rolemodel'] = $data['financial_agent_rolemodel2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_avg'] = $data['financial_agent_avg2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_backup'] = $data['financial_agent_backup2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_agent_rank'] = $data['financial_agent_rank2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_terms_conditions'] = $data['financial_terms_conditions2'][$key] ?? null;
                        $TeamFinancialAgents2['financial_additional_criteria'] = $data['financial_additional_criteria2'][$key] ?? null;
                        $TeamFinancialAgents2['user_id'] = $userId;
                        $TeamFinancialAgents2['trust_id'] = $trustId;
                        $TeamFinancialAgents2['sattlor_id'] = $settlorId[1];
                        $TeamFinancialAgentdata = TeamFinancialAgent::create($TeamFinancialAgents2);
                        // }
                    }
                }
            }
            //dd($Trusteesdata);
            if ($request->adding) {
                // dd('dsfsd');
                $user = User::find($userId);
                $user->onboarding_completed_steps = 5;
                $user->save();
            }
            DB::commit();
            return response()->json(['success' => 'Team Build Created Successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function advanceDirectivesStore(Request $request)
    {
        try {
            $trustId = $request->trust_id;
            if (isset($request->trust_id)) {
                DB::transaction(function () use ($trustId) {
                    AdvanceMedicalDirectives::where('trust_id', $trustId)->delete();
                });
            }
            //   dd($request->all());

            $userId = OnboardingBasicInformation::where('id', $trustId)->value('user_id');
            DB::beginTransaction();
            AdvanceMedicalDirectives::where('user_id', Auth::id())->delete();
            $input = $request->all();
            $settlorId = BasicInfoCreator::where('basic_info_id', $trustId)->pluck('id');
            // dd($settlorId[1]);
            $input['user_id'] =  $userId;
            $input['trust_id'] = $trustId;
            $input['sattlor_id'] = $settlorId[0];
            AdvanceMedicalDirectives::create($input);

            if ($settlorId->count() > 1) {
                $sattlor2 = new AdvanceMedicalDirectives();
                $sattlor2->directives_life_sustaining_measure = $request->directives_life_sustaining_measure2 ?? NULL;
                $sattlor2->days_life_sustaining_measure = $request->days_life_sustaining_measure2 ?? NULL;
                $sattlor2->directives_resuscitation = $request->directives_resuscitation2 ?? NULL;
                $sattlor2->organ_donation = $request->organ_donation2 ?? NULL;
                $sattlor2->donate_orgin_name = $request->donate_orgin_name2 ?? NULL;
                $sattlor2->donate_orgin_purpose = $request->donate_orgin_purpose2 ?? NULL;
                $sattlor2->directives_conflicts = $request->directives_conflicts2 ?? NULL;
                $sattlor2->release_agent_liability = $request->release_agent_liability2 ?? NULL;
                $sattlor2->Disposition_burial = $request->Disposition_burial2 ?? NULL;
                // $sattlor2->Disposition_cremation = $request->Disposition_cremation2 ?? NULL;
                // $sattlor2->Disposition_mausolem = $request->Disposition_mausolem2 ?? NULL;
                $sattlor2->directives_autopsy = $request->directives_autopsy2 ?? NULL;
                $sattlor2->funeral_arrangements_person = $request->funeral_arrangements_person2 ?? NULL;
                $sattlor2->arrangements_person_telephone = $request->arrangements_person_telephone2 ?? NULL;
                $sattlor2->arrangements_person_address = $request->arrangements_person_address2 ?? NULL;
                $sattlor2->funeral_service_name = $request->funeral_service_name2 ?? NULL;
                $sattlor2->funeral_service_address = $request->funeral_service_address2 ?? NULL;
                $sattlor2->pallbearers_name = $request->pallbearers_name2 ?? NULL;
                $sattlor2->funeral_speaker = $request->funeral_speaker2 ?? NULL;
                $sattlor2->requested_readings = $request->requested_readings2 ?? NULL;
                $sattlor2->favorite_music = $request->favorite_music2 ?? NULL;
                $sattlor2->burial_wardrobe = $request->burial_wardrobe2 ?? NULL;
                $sattlor2->directives_additional_througts = $request->directives_additional_througts2 ?? NULL;
                $sattlor2->user_id = $userId;;
                $sattlor2->trust_id = $trustId;
                $sattlor2->sattlor_id = $settlorId[1];
                $sattlor2->save();
            }
            if ($request->adding) {
                $user = User::find($userId);
                $user->onboarding_completed_steps = 6;
                $user->save();
            }
            DB::commit();
            return response()->json(['success' => 'Advance Medical Directives Successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function spacialConsiderationStore(Request $request)
    {

        try {
            //   dd($request->all());
            DB::beginTransaction();
            $trustId = $request->trust_id;
            // dd($trustId);
            $userId = OnboardingBasicInformation::where('id', $trustId)->value('user_id');
            $existingconsideration = SpacialConsideration::where('trust_id', $trustId)->first();
            if ($existingconsideration) {

                $existingconsideration->dynamicConsideration()->delete();
                $existingconsideration->delete();
            }
            $input = $request->all();
            $input['user_id'] = $userId;
            $input['trust_id'] = $trustId;
            $consideration = SpacialConsideration::create($input);
            if ($request->adding) {
                $user = User::find($userId);
                $user->onboarding_completed_steps = 7;
                $user->save();
            }
            DB::commit();
            return response()->json(['success' => 'Onboarding process completed successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }

    function clientInfo(Request $request)
    {
        set_time_limit(180);
        //step 1
        $basicInfo = OnboardingBasicInformation::where('user_id', Auth::id())->first();
   if ($basicInfo) {


        $settlorId = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->pluck('id');

        $checksettlor2 = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->count();

        //step 2
        $trustRealEstate = TrustRealEstate::where('trust_id', $basicInfo->id)->latest()->get();
        $trustBusinessIntrest = TrustBusinessIntrest::where('trust_id', $basicInfo->id)->latest()->get();
        $trustLifeInsurance = TrustLifeInsurance::where('trust_id', $basicInfo->id)->latest()->get();
        $trustFinancialAssets = TrustFinancialAssets::where('trust_id', $basicInfo->id)->latest()->get();

        //step 3
        $liabilities = Liabilities::where('trust_id', $basicInfo->id)->get();
        //step 4
        $WhogetRealEstate = WhogetRealEstate::where('trust_id', $basicInfo->id)->get();
        $WhogetBusinessInterest = WhogetBusinessInterest::where('trust_id', $basicInfo->id)->get();
        $WhogetLifeInsurance = WhogetLifeInsurance::where('trust_id', $basicInfo->id)->get();
        $WhogetFinancialAsset = WhogetFinancialAsset::where('trust_id', $basicInfo->id)->get();
            //new
            $whoGetInsuranceSettlor1 = WhogetLifeInsurance::where('trust_id', $basicInfo->id)
            ->where('life_insurance_receiver', '1')
            ->first();
            $whoGetInsuranceSettlor2 = WhogetLifeInsurance::where('trust_id', $basicInfo->id)
            ->where('life_insurance_receiver', '2')
            ->first();
            $InsuranceSpouseGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
            ->where('spouse_settlor_id', $basicInfo->creators[0]->id)
            ->first();
            if (isset($basicInfo->creators[1])) {
             $InsuranceSpouseGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
             ->where('spouse_settlor_id', $basicInfo->creators[1]->id)
             ->first();
         }else{
             $InsuranceSpouseGiftSettlor2 = null;
         }
         $InsuranceChildGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
         ->where('who_get_insurance_id', $whoGetInsuranceSettlor1?->id)->where('relationship_type','child')
         ->get();
         $InsuranceChildGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
         ->where('who_get_insurance_id', $whoGetInsuranceSettlor2?->id)->where('relationship_type','child')
         ->get();
         $InsuranceBeneficiaryGiftSettlor1 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
         ->where('who_get_insurance_id', $whoGetInsuranceSettlor1?->id)->where('relationship_type','other_beneficiary')
         ->get();
         $InsuranceBeneficiaryGiftSettlor2 = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
         ->where('who_get_insurance_id', $whoGetInsuranceSettlor2?->id)->where('relationship_type','other_beneficiary')
         ->get();

         //accounts
         $whoGetAccounts = WhogetFinancialAsset::where('trust_id', $basicInfo->id)
         // ->where('life_insurance_receiver', '1')
         ->first();
         $AccountsSpouseGifts = WhoGetAccountGiftReceiver::where('trust_id', $basicInfo->id)
         ->where('relationship_type', 'spouse')
         ->get();
         $AccountsChildGifts = WhoGetAccountGiftReceiver::where('trust_id', $basicInfo->id)
          ->where('relationship_type','child')
         ->get();
         $AccountsBeneficiaryGifts = WhoGetInsuranceGiftReceiver::where('trust_id', $basicInfo->id)
         ->where('relationship_type','other_beneficiary')
         ->get();
            //end new
        $WhogetHouseHold = WhogetHouseHold::where('trust_id', $basicInfo->id)->get();
        $WhogetAutoMobile = WhogetAutoMobile::where('trust_id', $basicInfo->id)->get();
        //step 5
        $teamTrustee = TeamTrustee::where('user_id', Auth::id())->get()->toArray();
        //   dd($teamTrustee);
        //Executor  for Sattlor 1
        $teamExecutor = TeamExecutor::where('user_id', Auth::id())->where('sattlor_id', $settlorId[0])->get()->toArray();
        //Health care Agent for Sattlor 2
        if (isset($settlorId[1])) {
            $teamExecutor2 = TeamExecutor::where('user_id', Auth::id())->where('sattlor_id', $settlorId[1])->get()->toArray();
        } else {
            $teamExecutor2 = null;
        }

        $teamGuardian = TeamGuardian::where('user_id', Auth::id())->get()->toArray();
        //Health care Agent for Sattlor 1
        $teamHealthcareAgent = TeamHealthcareAgent::where('user_id', Auth::id())->where('sattlor_id', $settlorId[0])->get()->toArray();
        //Health care Agent for Sattlor 2
        if (isset($settlorId[1])) {
            $teamHealthcareAgent2 = TeamHealthcareAgent::where('user_id', Auth::id())->where('sattlor_id', $settlorId[1])->get()->toArray();
        } else {
            $teamHealthcareAgent2 = null;
        }

        //Financial Agent for Sattlor 1
        $teamFinancialAgent = TeamFinancialAgent::where('user_id', Auth::id())->where('sattlor_id', $settlorId[0])->get()->toArray();
        //Financial Agent for Sattlor 2
        if (isset($settlorId[1])) {
            $teamFinancialAgent2 = TeamFinancialAgent::where('user_id', Auth::id())->where('sattlor_id', $settlorId[1])->get()->toArray();
        } else {
            $teamFinancialAgent2 = null;
        }
        //step 6
        //sattlor 1 data
        $advancedirectives = AdvanceMedicalDirectives::where('user_id', Auth::id())->where('sattlor_id', $settlorId[0])->first();
        //sattlor 2 data
        if (isset($settlorId[1])) {
            $advancedirectives2 = AdvanceMedicalDirectives::where('user_id', Auth::id())->where('sattlor_id', $settlorId[1])->first();
        } else {
            $advancedirectives2 = null;
        }
        //step 6
        $consideration = SpacialConsideration::where('user_id', Auth::id())->first();
    }else{
        $checksettlor2 = null;
        $basicInfo = null;
        $trustRealEstate = null;
        $trustBusinessIntrest = null;
        $trustLifeInsurance = null;
        $trustFinancialAssets = null;
        $liabilities = null;
        $WhogetRealEstate = null;
        $WhogetBusinessInterest = null;
        $WhogetLifeInsurance = null;
        $WhogetFinancialAsset = null;

        $whoGetInsuranceSettlor1="";
        $whoGetInsuranceSettlor2="";
        $InsuranceSpouseGiftSettlor1="";
        $InsuranceSpouseGiftSettlor2="";
        $InsuranceChildGiftSettlor1="";
        $InsuranceChildGiftSettlor2="";
        $InsuranceBeneficiaryGiftSettlor1="";
        $InsuranceBeneficiaryGiftSettlor2="";
        $whoGetAccounts ="";
        $AccountsSpouseGifts ="";
        $AccountsChildGifts ="";
        $AccountsBeneficiaryGifts ="";

        $WhogetHouseHold = null;
        $WhogetAutoMobile = null;
        $teamTrustee = null;
        $teamExecutor = null;
        $teamExecutor2 = null;
        $teamGuardian = null;
        $teamHealthcareAgent = null;
        $teamHealthcareAgent2 = null;
        $teamFinancialAgent = null;
        $teamFinancialAgent2 = null;
        $advancedirectives = null;
        $advancedirectives2 = null;
        $consideration = null;
}
        //dd($WhogetBusinessInterest);
        return view(
            'client.onboarding.editProcess',
            compact(
                'checksettlor2',
                'basicInfo',
                'trustRealEstate',
                'trustBusinessIntrest',
                'trustLifeInsurance',
                'trustFinancialAssets',
                'liabilities',
                'WhogetRealEstate',
                'WhogetBusinessInterest',
                'WhogetLifeInsurance',
                'WhogetFinancialAsset',
                'whoGetInsuranceSettlor1',
                'whoGetInsuranceSettlor2',
                'InsuranceSpouseGiftSettlor1',
                'InsuranceSpouseGiftSettlor2',
                'InsuranceChildGiftSettlor1',
                'InsuranceChildGiftSettlor2',
                'InsuranceBeneficiaryGiftSettlor1',
                'InsuranceBeneficiaryGiftSettlor2',
                'whoGetAccounts',
                'AccountsSpouseGifts',
                'AccountsChildGifts',
                'AccountsBeneficiaryGifts',

                'WhogetHouseHold',
                'WhogetAutoMobile',
                'teamTrustee',
                'teamExecutor',
                'teamExecutor2',
                'teamGuardian',
                'teamHealthcareAgent',
                'teamHealthcareAgent2',
                'teamFinancialAgent',
                'teamFinancialAgent2',
                'advancedirectives',
                'advancedirectives2',
                'consideration'
            )
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function trustAssetStore(Request $request)
    {
        $outstandingBalanceRule = [new NumericCheck];

        $validator = Validator::make($request->all(), [
            'realestate_estimated' => $outstandingBalanceRule,
            'asset_business_estimated' => $outstandingBalanceRule,
            'insurance_death_benefit' => $outstandingBalanceRule,
            'asset_finance_estimated' => $outstandingBalanceRule,
            'outstanding_balance' => $outstandingBalanceRule,
        ]);
        if ($validator->fails()) {
            return back()->with('error', 'Validation Error' . $validator->messages());
        }

        try {

            $data = $request->all();

            // The user is not current login Id its CLinet id associated with Trust Id
            $data['trust_id']  = OnboardingBasicInformation::where('user_id', $request->user_id)->value('id');
          $user = User ::where('id', $request->user_id)->first();
            if ($request->ownershep_type == 1) {
                $data['realestate_estimated'] = str_replace(',', '', $data['realestate_estimated']);
                TrustRealEstate::create($data);
            }
            if ($request->ownershep_type == 2) {
                $data['asset_business_estimated'] = str_replace(',', '', $data['asset_business_estimated']);
                TrustBusinessIntrest::create($data);
            }
            if ($request->ownershep_type == 3) {
                $data['insurance_death_benefit'] = str_replace(',', '', $data['insurance_death_benefit']);
                TrustLifeInsurance::create($data);
            }
            if ($request->ownershep_type == 4) {

                $data['asset_finance_estimated'] = str_replace(',', '', $data['asset_finance_estimated']);
                TrustFinancialAssets::create($data);
            }
            if($user->onboarding_completed_steps<2){
              $user->onboarding_completed_steps = 2;
              $user->save();
            }
            if ($request->ownershep_type == 5) {
                $data['type'] = $data['liability_type'];
                $data['outstanding_balance'] = str_replace(',', '', $data['outstanding_balance']);
                Liabilities::create($data);
                if($user->onboarding_completed_steps<3){
                  $user->onboarding_completed_steps = 3;
                  $user->save();
                }
                return back()->with('info', 'Liabilities  Store Successfully!!');
            }
            return back()->with('info', 'Asset  Store Successfully!!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    function trustAssetEdit($id, $type)
    {

        try {
            $checkType = $type;

            $data = null;
            $basicInfo =null;
            if ($checkType == 1) {
                $data = TrustRealEstate::find($id);
                $basicInfo = OnboardingBasicInformation::findOrFail($data->trust_id);
            }
            if ($checkType == 2) {
                $data = TrustBusinessIntrest::find($id);
                $basicInfo = OnboardingBasicInformation::findOrFail($data->trust_id);
            }
            if ($checkType == 3) {
                $data = TrustLifeInsurance::find($id);
                $basicInfo = OnboardingBasicInformation::findOrFail($data->trust_id);
            }
            if ($checkType == 4) {
                $data = TrustFinancialAssets::find($id);
                $basicInfo = OnboardingBasicInformation::findOrFail($data->trust_id);
            }
            if ($checkType == 5) {
                $data = Liabilities::find($id);
            }
            return view('common.edit_trust_asset', compact('checkType', 'data','basicInfo'))->render();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    public function trustAssetUpdate(Request $request)
    {

        $outstandingBalanceRule = [new NumericCheck];

        $validator = Validator::make($request->all(), [
            'realestate_estimated' => $outstandingBalanceRule,
            'asset_business_estimated' => $outstandingBalanceRule,
            'insurance_death_benefit' => $outstandingBalanceRule,
            'asset_finance_estimated' => $outstandingBalanceRule,
            'outstanding_balance' => $outstandingBalanceRule,
        ]);
        if ($validator->fails()) {
            return back()->with('error', 'Validation Error' . $validator->messages());
        }

        try {

            $data = $request->all();      // The user is not current login Id its CLinet id associated with Trust Id


            if ($request->ownershep_type == 1) {
                $data['realestate_estimated'] = str_replace(',', '', $data['realestate_estimated']);
                $admin = TrustRealEstate::findOrFail($request->id);
                $admin->update($data);
            }
            if ($request->ownershep_type == 2) {
                $data['asset_business_estimated'] = str_replace(',', '', $data['asset_business_estimated']);
                $admin = TrustBusinessIntrest::findOrFail($request->id);
                $admin->update($data);
            }
            if ($request->ownershep_type == 3) {
                $data['insurance_death_benefit'] = str_replace(',', '', $data['insurance_death_benefit']);

                $admin = TrustLifeInsurance::findOrFail($request->id);
                $admin->update($data);
            }
            if ($request->ownershep_type == 4) {

                $data['asset_finance_estimated'] = str_replace(',', '', $data['asset_finance_estimated']);
                $admin = TrustFinancialAssets::findOrFail($request->id);
                $admin->update($data);
            }
            if ($request->ownershep_type == 5) {

                $data['type'] = $data['liability_type'];
                $data['outstanding_balance'] = str_replace(',', '', $data['outstanding_balance']);
                $admin = Liabilities::findOrFail($request->id);
                $admin->update($data);
                return back()->with('info', 'Liabilities Updated Successfully!!');
            }
            return back()->with('info', 'Asset Updated Successfully!!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    function trustAssetview($id, $type)
    {
        try {
            $checkType = $type;
            $data = null;
            $basicInfo = null;
            if ($checkType == 1) {
                $data = TrustRealEstate::find($id);
                $basicInfo = OnboardingBasicInformation::findOrFail($data->trust_id);
            }
            if ($checkType == 2) {
                $data = TrustBusinessIntrest::find($id);
                $basicInfo = OnboardingBasicInformation::findOrFail($data->trust_id);
            }
            if ($checkType == 3) {
                $data = TrustLifeInsurance::find($id);
                $basicInfo = OnboardingBasicInformation::findOrFail($data->trust_id);
            }
            if ($checkType == 4) {
                $data = TrustFinancialAssets::find($id);
                $basicInfo = OnboardingBasicInformation::findOrFail($data->trust_id);
            }
            if ($checkType == 5) {
                $data = Liabilities::find($id);
            }
            return view('common.view_trust_asset', compact('checkType', 'data','basicInfo'))->render();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');

        }
    }

    function trustAssetDelete($id, $type)
    {
        try {
            $checkType = $type;

            if ($checkType == 1) {
                TrustRealEstate::find($id)->delete();
            }
            if ($checkType == 2) {

                $data = TrustBusinessIntrest::find($id)->delete();
            }
            if ($checkType == 3) {
                $data = TrustLifeInsurance::find($id)->delete();
            }
            if ($checkType == 4) {
                $data = TrustFinancialAssets::find($id)->delete();
            }
            if ($checkType == 5) {
                Liabilities::find($id)->delete();
                return back()->with('info', 'Liabilities Deleted Successfully!!');
            }
            return back()->with('info', 'Asset Deleted Successfully!!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    function trustAssetDeleteAjax($id, $type)
    {
        try {
            $checkType = $type;

            if ($checkType == 1) {
                TrustRealEstate::find($id)->delete();
            }
            if ($checkType == 2) {

                $data = TrustBusinessIntrest::find($id)->delete();
            }
            if ($checkType == 3) {
                $data = TrustLifeInsurance::find($id)->delete();
            }
            if ($checkType == 4) {
                $data = TrustFinancialAssets::find($id)->delete();
            }


            return response()->json(['message' => 'Asset Deleted Succesfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Some Thing Went Wrong'], 500);
        }
    }

    function liabilitiesDeleteAjax($id)
    {
        try {

            Liabilities::findOrFail($id)->delete();



            return response()->json(['message' => 'Liability Deleted Succesfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Some Thing Went Wrong'], 500);
        }
    }

    public function banificiaryDelete(Request $request, $id)
    {

        if ($request->ajax()) {
            try {
                DB::beginTransaction();

                $feedback = BasicInfoBeneficiar::findOrFail($id);
                $feedback->delete();

                DB::commit();

                return response()->json(['message' => 'Beneficiary Deleted Succesfully'], 200);
            } catch (\Exception $e) {
                DB::rollBack();

                return response()->json(['error' => 'Some Thing Went Wrong'], 500);
            }
        } else {
            // Handle non-AJAX requests here if needed
            return back()->with('error', 'invalid request');
        }
    }

    public function SettlorDelete(Request $request, $id)
    {

        if ($request->ajax()) {
            try {
                DB::beginTransaction();

                $feedback = BasicInfoCreator::findOrFail($id);
                if ($feedback) {
                    DB::transaction(function () use ($id) {
                        AdvanceMedicalDirectives::where('sattlor_id', $id)->delete();
                        TeamExecutor::where('sattlor_id', $id)->delete();
                        TeamFinancialAgent::where('sattlor_id', $id)->delete();
                        TeamHealthcareAgent::where('sattlor_id', $id)->delete();
                    });

                    $feedback->delete();
                    DB::commit();
                    return response()->json(['success' => 'Settlor Deleted Succesfully!']);
                } else {
                    return response()->json(['error' => 'Some Thing Went Wrong'], 500);
                }
            } catch (\Exception $e) {
                DB::rollBack();

                return response()->json(['error' => 'Some Thing Went Wrong'], 500);
            }
        } else {
            // Handle non-AJAX requests here if needed
            return back()->with('error', 'invalid request');
        }
    }
    function promotionalStore(Request $request)
    {

        try {

            $data = $request->all();
            if (!$request->user_id) {
                $data['temp_id'] = Str::uuid();
            }

            $check = PromotionalEmail::where('email', $request->email)->first();
            if (empty($check)) {
                PromotionalEmail::create($data);
            }
            return response()->json(['success' => 'Email store successfully!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }
    function promotionalDelete(Request $request, $id)
    {

        try {


            $check = PromotionalEmail::findOrFail($id);
            $check->delete();
            return back()->with('info', 'Promotional email successfully deleted');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }
    function selectedRealEstateStore(Request $request)
    {
        try{
        // Find the record to be updated
        $realestatedata = WhogetRealEstate::findOrFail($request->whogetwhatID);

        // Check if the new selected_id already exists in the database
        if ($request->selected_id) {
            // Find the old record with the selected_id, if any
            $existingRecord = WhogetRealEstate::where('realestate_id', $request->selected_id)->update([
                'realestate_id' => null
            ]);
        }

        // Update the current record with the new selected_id
        $realestatedata->realestate_id = $request->selected_id;
        $realestatedata->save(); // Alternatively, $realestatedata->update(); can also be used

        // Return a JSON response indicating success
        return response()->json(['success' => 'Data successfully updated!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }

    }
    function selectedBusinessStore(Request $request)
    {
        try{
        // Find the record to be updated
        $realestatedata = WhogetBusinessInterest::findOrFail($request->whogetwhatID);

        // Check if the new selected_id already exists in the database
        if ($request->selected_id) {
            // Find the old record with the selected_id, if any
            $existingRecord = WhogetBusinessInterest::where('business_intrest_id', $request->selected_id)->update([
                'business_intrest_id' => null
            ]);
        }

        // Update the current record with the new selected_id
        $realestatedata->business_intrest_id = $request->selected_id;
        $realestatedata->save(); // Alternatively, $realestatedata->update(); can also be used

        // Return a JSON response indicating success
        return response()->json(['success' => 'Data successfully updated!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }

    }
    function selectedInsuranceStore(Request $request)
    {
        try{
        // Find the record to be updated
        $realestatedata = WhogetLifeInsurance::findOrFail($request->whogetwhatID);

        // Check if the new selected_id already exists in the database
        if ($request->selected_id) {
            // Find the old record with the selected_id, if any
            $existingRecord = WhogetLifeInsurance::where('insurance_company_id', $request->selected_id)->update([
                'insurance_company_id' => null
            ]);
        }

        // Update the current record with the new selected_id
        $realestatedata->insurance_company_id = $request->selected_id;
        $realestatedata->save(); // Alternatively, $realestatedata->update(); can also be used

        // Return a JSON response indicating success
        return response()->json(['success' => 'Data successfully updated!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }

    }
    function selectedFinancialStore(Request $request)
    {
        try{
        // Find the record to be updated
        $realestatedata = WhogetFinancialAsset::findOrFail($request->whogetwhatID);

        // Check if the new selected_id already exists in the database
        if ($request->selected_id) {
            // Find the old record with the selected_id, if any
            $existingRecord = WhogetFinancialAsset::where('financial_institute_id', $request->selected_id)->update([
                'financial_institute_id' => null
            ]);
        }

        // Update the current record with the new selected_id
        $realestatedata->financial_institute_id = $request->selected_id;
        $realestatedata->save(); // Alternatively, $realestatedata->update(); can also be used

        // Return a JSON response indicating success
        return response()->json(['success' => 'Data successfully updated!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }

    }
    function whogetRealestateUpdate(Request $request)
    {
        try{
            // dd($request->all());
        // Find the record to be updated
        $realestatedata = WhogetRealEstate::findOrFail($request->whogetwhatID);

        $realestatedata[$request->fieldName] = $request->value;
        $realestatedata->save();

        // Return a JSON response indicating success
        return response()->json(['success' => 'Data successfully updated!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }

    }
    function whogetBusinessUpdate(Request $request)
    {
        try{
            // dd($request->all());
        // Find the record to be updated
        $realestatedata = WhogetBusinessInterest::findOrFail($request->whogetwhatID);

        $realestatedata[$request->fieldName] = $request->value;
        $realestatedata->save();

        // Return a JSON response indicating success
        return response()->json(['success' => 'Data successfully updated!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }

    }
    function whogetInsuranceUpdate(Request $request)
    {
        try{
            //  dd($request->all());
        // Find the record to be updated
        $realestatedata = WhogetLifeInsurance::findOrFail($request->whogetwhatID);

        $realestatedata[$request->fieldName] = $request->value;
        $realestatedata->save();

        // Return a JSON response indicating success
        return response()->json(['success' => 'Data successfully updated!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }

    }
    function whogetFinancialUpdate(Request $request)
    {
        try{
            // dd($request->all());
        // Find the record to be updated
        $realestatedata = WhogetFinancialAsset::findOrFail($request->whogetwhatID);

        $realestatedata[$request->fieldName] = $request->value;
        $realestatedata->save();

        // Return a JSON response indicating success
        return response()->json(['success' => 'Data successfully updated!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }

    }

    function whoGetDropdowns(Request $request)
    {

        $trustId = $request->trust_id;
       $basicinfo = OnboardingBasicInformation::findOrFail($trustId);
        if ($request->type==1) {

        $estateEssates = TrustRealEstate::where('user_id',$basicinfo->user_id)->latest()->get();
        $checkWhoGet = WhogetRealEstate::where('user_id',$basicinfo->user_id)->latest()->get();

        $difference = $estateEssates->count() - $checkWhoGet->count();
        if ($difference > 0) {
            $realestatedata = new WhogetRealEstate();
            $realestatedata->user_id = $basicinfo->user_id;
            $realestatedata->trust_id = $trustId;
            $realestatedata->save();
        }
        $whogetRealEstates = [WhogetRealEstate::where('user_id',$basicinfo->user_id)->whereNull('realestate_id')->first()];

        // $whogetRealEstates = WhogetRealEstate::where('user_id',$basicinfo->user_id)->where('realestate_id', null)->first();
        return view('common.real-estate-dropdown', compact('estateEssates', 'whogetRealEstates'))->render();
    }elseif($request->type==2){

        $businessAssets = TrustBusinessIntrest::where('user_id',$basicinfo->user_id)->latest()->get();
        $checkWhoGetBusiness = WhogetBusinessInterest::where('user_id',$basicinfo->user_id)->latest()->get();

        $difference = $businessAssets->count() - $checkWhoGetBusiness->count();
        if ($difference > 0) {
            $realestatedata = new WhogetBusinessInterest();
            $realestatedata->user_id = $basicinfo->user_id;
            $realestatedata->trust_id = $trustId;
            $realestatedata->save();
        }
        $whogetBusinessAssets = [WhogetBusinessInterest::where('user_id',$basicinfo->user_id)->whereNull('business_intrest_id')->first()];
        // $whogetBusinessAssets = WhogetRealEstate::where('user_id',$basicinfo->user_id)->where('realestate_id', null)->first();
        return view('common.business-assets-dropdown', compact('businessAssets', 'whogetBusinessAssets'))->render();

    }
    elseif($request->type==3){

        $lifeInsurance = TrustLifeInsurance::where('user_id',$basicinfo->user_id)->latest()->get();
        $checkWhoGetInsurance = WhogetLifeInsurance::where('user_id',$basicinfo->user_id)->latest()->get();

        $difference = $lifeInsurance->count() - $checkWhoGetInsurance->count();
        if ($difference > 0) {
            $realestatedata = new WhogetLifeInsurance();
            $realestatedata->user_id = $basicinfo->user_id;
            $realestatedata->trust_id = $trustId;
            $realestatedata->save();
        }
        $WhogetLifeInsurances = [WhogetLifeInsurance::where('user_id',$basicinfo->user_id)->whereNull('insurance_company_id')->first()];
        // $WhogetLifeInsurances = WhogetRealEstate::where('user_id',$basicinfo->user_id)->where('realestate_id', null)->first();
        return view('common.insurance-assets-dropdown', compact('lifeInsurance', 'WhogetLifeInsurances'))->render();

    }
    elseif($request->type==4){

        $financialAssets = TrustFinancialAssets::where('user_id',$basicinfo->user_id)->latest()->get();
        $checkWhoGetFinancial = WhogetFinancialAsset::where('user_id',$basicinfo->user_id)->latest()->get();

        $difference = $financialAssets->count() - $checkWhoGetFinancial->count();
        if ($difference > 0) {
            $realestatedata = new WhogetFinancialAsset();
            $realestatedata->user_id = $basicinfo->user_id;
            $realestatedata->trust_id = $trustId;
            $realestatedata->save();
        }
        $whogetFinancialAssets = [WhogetFinancialAsset::where('user_id',$basicinfo->user_id)->whereNull('financial_institute_id')->first()];
        // $whogetFinancialAssets = WhogetRealEstate::where('user_id',$basicinfo->user_id)->where('realestate_id', null)->first();
        return view('common.financial-assets-dropdown', compact('financialAssets', 'whogetFinancialAssets'))->render();

    }
    }

    function whoGetAllDropdowns(Request $request)
    {
        $trustId = $request->trust_id;
        $basicInfo = OnboardingBasicInformation::findOrFail($trustId);
        //realestate partial view
        $estateEssates = TrustRealEstate::where('user_id',$basicInfo->user_id)->latest()->get();
        $whogetRealEstates = WhogetRealEstate::where('user_id',$basicInfo->user_id)->whereNotNull('realestate_id')->latest()->get();

        if ($whogetRealEstates->isEmpty()) {
            $whogetRealEstates = WhogetRealEstate::where('user_id',$basicInfo->user_id)->whereNull('realestate_id')->first() ? [WhogetRealEstate::where('user_id',$basicInfo->user_id)->whereNull('realestate_id')->first()] : [];
        }

        $realEstateDropdown = view('common.real-estate-dropdown', compact('estateEssates', 'whogetRealEstates'))->render();
           //Business partial view
          $businessAssets = TrustBusinessIntrest::where('user_id',$basicInfo->user_id)->latest()->get();
          $whogetBusinessAssets = WhogetBusinessInterest::where('user_id',$basicInfo->user_id)->whereNotNull('business_intrest_id')->latest()->get();

          if ($whogetBusinessAssets->isEmpty()) {
              $whogetBusinessAssets = WhogetBusinessInterest::where('user_id',$basicInfo->user_id)->whereNull('business_intrest_id')->first() ? [WhogetBusinessInterest::where('user_id',$basicInfo->user_id)->whereNull('business_intrest_id')->first()] : [];
          }

          $businessDropdown = view('common.business-assets-dropdown', compact('businessAssets', 'whogetBusinessAssets'))->render();
            //Life Insurance partial view
        $lifeInsurance = TrustLifeInsurance::where('user_id',$basicInfo->user_id)->latest()->get();
        $WhogetLifeInsurances = WhogetLifeInsurance::where('user_id',$basicInfo->user_id)->whereNotNull('insurance_company_id')->latest()->get();

        if ($WhogetLifeInsurances->isEmpty()) {
            $WhogetLifeInsurances = WhogetLifeInsurance::where('user_id',$basicInfo->user_id)->whereNull('insurance_company_id')->first() ? [WhogetLifeInsurance::where('user_id',$basicInfo->user_id)->whereNull('insurance_company_id')->first()] : [];
        }

        $lifeInsuranceDropdown = view('common.insurance-assets-dropdown', compact('lifeInsurance', 'WhogetLifeInsurances'))->render();
          //financial partial view
          $financialAssets = TrustFinancialAssets::where('user_id',$basicInfo->user_id)->latest()->get();
          $whogetFinancialAssets = WhogetFinancialAsset::where('user_id',$basicInfo->user_id)->whereNotNull('financial_institute_id')->latest()->get();

          if ($whogetFinancialAssets->isEmpty()) {
              $whogetFinancialAssets = WhogetFinancialAsset::where('user_id',$basicInfo->user_id)->whereNull('financial_institute_id')->first() ? [WhogetFinancialAsset::where('user_id',$basicInfo->user_id)->whereNull('financial_institute_id')->first()] : [];
          }

          $financialDropdown = view('common.financial-assets-dropdown', compact('financialAssets', 'whogetFinancialAssets'))->render();
          $WhogetHouseHold = WhogetHouseHold::where('user_id',$basicInfo->user_id)->get();
            $WhogetAutoMobile = WhogetAutoMobile::where('user_id',$basicInfo->user_id)->get();
            $WhogetHouseHoldList = view('common.house-hold-assets', compact('WhogetHouseHold','basicInfo'))->render();
            $WhogetAutoMobileList = view('common.auto-mobile-assets', compact('WhogetAutoMobile','basicInfo'))->render();
// dd($WhogetAutoMobile);
        return response()->json([
            'realestate_assets' => $realEstateDropdown,
            'trust_business_name' => $businessDropdown,
            'insurance_company_name' => $lifeInsuranceDropdown,
            'financial_institute_name' => $financialDropdown,
            'house_hold_list' => $WhogetHouseHoldList,
            'auto_mobile_list' => $WhogetAutoMobileList,
            'success' => ' Who Get What Successfully'
        ]);
    }

    function insuranceAllocation(Request $request)
    {
        $creator = $request->creator;
        $basicInfo = OnboardingBasicInformation::findOrFail($request->id);
        $settlorId = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->pluck('id');
        $allocationMethod = $request->method;
        if ($request->creator ==1) {
            $spouse = BasicInfoCreator::select('id','settlor_name','spouse_name','spouse_dob')->where('basic_info_id',$basicInfo->id)->where('settlor_maritalStatus','Married')
            ->where('id', $settlorId[0])->first();
            $children = BasicInfoBeneficiar::where('basic_info_id',$basicInfo->id)->where('relative_to_settlor',1)
            ->whereIn('relative_which_settlor', [1, 'both'])->get();
            $other_beneficiaries = BasicInfoBeneficiar::where('basic_info_id',$basicInfo->id)->where('relative_to_settlor',4)
            ->whereIn('relative_which_settlor', [1, 'both'])->get();
        }else{

            if (isset($settlorId[1])) {
            $spouse = BasicInfoCreator::select('id','settlor_name','spouse_name','spouse_dob')->where('basic_info_id',$basicInfo->id)->where('settlor_maritalStatus','Married')
            ->where('id', $settlorId[1])->first();
            $children = BasicInfoBeneficiar::where('basic_info_id',$basicInfo->id)->where('relative_to_settlor',1)
            ->whereIn('relative_which_settlor', [2, 'both'])->get();
            $other_beneficiaries = BasicInfoBeneficiar::where('basic_info_id',$basicInfo->id)->where('relative_to_settlor',4)
            ->whereIn('relative_which_settlor', [2, 'both'])->get();
            }else{
                $spouse = null;
                $children = null;
                $other_beneficiaries = null;
            }
        }
        return view('common.insurance-allocation', compact('basicInfo', 'allocationMethod','children','other_beneficiaries','spouse','creator'))->render();

    }
    function accountAllocation(Request $request)
    {
        $creator = $request->creator;
        $basicInfo = OnboardingBasicInformation::findOrFail($request->id);
        $settlorId = BasicInfoCreator::where('basic_info_id', $basicInfo->id)->pluck('id');
        $allocationMethod = $request->method;

            $spouses = BasicInfoCreator::select('id','settlor_name','spouse_name','spouse_dob')->where('basic_info_id',$basicInfo->id)->where('settlor_maritalStatus','Married')
            ->get();
            $children = BasicInfoBeneficiar::where('basic_info_id',$basicInfo->id)->where('relative_to_settlor',1)
            ->get();
            $other_beneficiaries = BasicInfoBeneficiar::where('basic_info_id',$basicInfo->id)->where('relative_to_settlor',4)
            ->get();

        return view('common.financial-accounts-allocation', compact('basicInfo', 'allocationMethod','children','other_beneficiaries','spouses','creator'))->render();

    }
    function whoGetNewBeneficiaryForm(Request $request)
    {

        $data = $request->all();
        return view('common.add-who-get-new-beneficiary',compact('data'))->render();
    }

    function whoGetNewBeneficiary(Request $request)
    {
        // try{
             $data = $request->all();
             $data['beneficiary_type'] = 'specific';
             $data['type'] = $request->type??1;
             $data['special_needs'] = $request->special_needs??1;
             $data['minor'] = $request->minor??1;
             $beneficiary =BasicInfoBeneficiar::create($data);

             return response()->json([
                'status' => 'success', // Add the 'status' key
                'message' => 'Data successfully updated!',
                'data' => $beneficiary
            ]);
        // } catch (\Exception $e) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.',
        //         'error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.'
        //     ], 500);
        // }

    }
    function estateAssetsCount(Request $request,$email)
    {
        $user = User::where('email',$email)->first();
        $realesate = TrustRealEstate::where('user_id',$user->id)->get();
        $businessesate = TrustBusinessIntrest::where('user_id',$user->id)->get();
        $insuranceesate = TrustLifeInsurance::where('user_id',$user->id)->get();
        $financialesate = TrustFinancialAssets::where('user_id',$user->id)->get();
        dd('Real estate',$realesate,'businessesate',$businessesate,'insurancees',$insuranceesate,'financialesate',$financialesate);

    }
    function LiabilityCount(Request $request,$email)
    {
    $user = User::where('email',$email)->first();
    $liabilities = Liabilities::where('user_id',$user->id)->get();
    dd('Liabilities Count: ',$liabilities);
    }
}
