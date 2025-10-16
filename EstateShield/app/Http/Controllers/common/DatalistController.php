<?php

namespace App\Http\Controllers\common;

use App\Http\Controllers\Controller;
use App\Models\BasicInfoCreator;
use App\Models\TeamExecutor;
use App\Models\TeamFinancialAgent;
use App\Models\TeamGuardian;
use App\Models\TeamHealthcareAgent;
use App\Models\TeamTrustee;
use App\Models\TrustBusinessIntrest;
use App\Models\TrustFinancialAssets;
use App\Models\TrustLifeInsurance;
use App\Models\TrustRealEstate;
use App\Models\WhogetAutoMobile;
use App\Models\WhogetBusinessInterest;
use App\Models\WhogetFinancialAsset;
use App\Models\WhogetHouseHold;
use App\Models\WhogetLifeInsurance;
use App\Models\WhogetRealEstate;
use Illuminate\Http\Request;

class DatalistController extends Controller
{
    function spouseNames()
    {
        $names = BasicInfoCreator::select('spouse_name')->where('spouse_name', '!=', null)->groupBy('spouse_name')->pluck('spouse_name');
        return response()->json($names);
    }
    function whatEntityOwn(Request $request)
    {
        $type = $request->type;
        if ($type == 1) {
            $names = TrustRealEstate::select('realestate_entity_owned')->where('realestate_entity_owned', '!=', null)->groupBy('realestate_entity_owned')->pluck('realestate_entity_owned');
        }
        if ($type == 2) {
            $names = TrustBusinessIntrest::select('business_entity_owns')->where('business_entity_owns', '!=', null)->groupBy('business_entity_owns')->pluck('business_entity_owns');
        }
        if ($type == 3) {
            $names = TrustLifeInsurance::select('insurance_entity_owns')->where('insurance_entity_owns', '!=', null)->groupBy('insurance_entity_owns')->pluck('insurance_entity_owns');
        }
        if ($type == 4) {
            $names = TrustFinancialAssets::select('financial_entity_owns')->where('financial_entity_owns', '!=', null)->groupBy('financial_entity_owns')->pluck('financial_entity_owns');
        }

        return response()->json($names);
    }

    function whoShouldReceived(Request $request)
    {
        $type = $request->type;
        if ($type == 1) {
            $names = WhogetRealEstate::select('realestate_reveiver_name')->where('realestate_reveiver_name', '!=', null)->groupBy('realestate_reveiver_name')->pluck('realestate_reveiver_name');
        }
        if ($type == 2) {
            $names = WhogetBusinessInterest::select('business_receiver_name')->where('business_receiver_name', '!=', null)->groupBy('business_receiver_name')->pluck('business_receiver_name');
        }
        if ($type == 3) {
            $names = WhogetLifeInsurance::select('life_insurance_receiver')->where('life_insurance_receiver', '!=', null)->groupBy('life_insurance_receiver')->pluck('life_insurance_receiver');
        }
        if ($type == 4) {
            $names = WhogetFinancialAsset::select('financial_assets_receiver')->where('financial_assets_receiver', '!=', null)->groupBy('financial_assets_receiver')->pluck('financial_assets_receiver');
        }
        if ($type == 5) {
            $names = WhogetAutoMobile::select('automobile_asset_receiver')->where('automobile_asset_receiver', '!=', null)->groupBy('automobile_asset_receiver')->pluck('automobile_asset_receiver');
        }
        if ($type == 6) {
            $names = WhogetHouseHold::select('household_asset_receiver')->where('household_asset_receiver', '!=', null)->groupBy('household_asset_receiver')->pluck('household_asset_receiver');
        }

        return response()->json($names);
    }
    function contingentBeneficiary(Request $request)
    {
        $type = $request->type;
        if ($type == 1) {
            $names = WhogetRealEstate::select('realestate_contingent_beneficiary')->where('realestate_contingent_beneficiary', '!=', null)->groupBy('realestate_contingent_beneficiary')->pluck('realestate_contingent_beneficiary');
        }
        if ($type == 2) {
            $names = WhogetBusinessInterest::select('business_contingent_beneficiary')->where('business_contingent_beneficiary', '!=', null)->groupBy('business_contingent_beneficiary')->pluck('business_contingent_beneficiary');
        }
        if ($type == 3) {
            $names = WhogetLifeInsurance::select('insurance_contingent_beneficiary')->where('insurance_contingent_beneficiary', '!=', null)->groupBy('insurance_contingent_beneficiary')->pluck('insurance_contingent_beneficiary');
        }
        if ($type == 4) {
            $names = WhogetFinancialAsset::select('financial_contigent_beneficiary')->where('financial_contigent_beneficiary', '!=', null)->groupBy('financial_contigent_beneficiary')->pluck('financial_contigent_beneficiary');
        }
        if ($type == 5) {
            $names = WhogetAutoMobile::select('automobile_asset_contingent_beneficiary')->where('automobile_asset_contingent_beneficiary', '!=', null)->groupBy('automobile_asset_contingent_beneficiary')->pluck('automobile_asset_contingent_beneficiary');
        }
        if ($type == 6) {
            $names = WhogetHouseHold::select('household_asset_contigent_beneficiary')->where('household_asset_contigent_beneficiary', '!=', null)->groupBy('household_asset_contigent_beneficiary')->pluck('household_asset_contigent_beneficiary');
        }

        return response()->json($names);
    }

    function recentlyTrusteesList(Request $request)
    {
        $type = $request->type;
        if ($type == 1) {
            $names = TeamTrustee::select('trusrtee_name')->where('trusrtee_name', '!=', null)->groupBy('trusrtee_name')->pluck('trusrtee_name');
        }
        if ($type == 2) {
            $names = TeamTrustee::select('trusrtee_address')->where('trusrtee_address', '!=', null)->groupBy('trusrtee_address')->pluck('trusrtee_address');
        }

        return response()->json($names);
    }
    function recentlyExecutorList(Request $request)
    {
        $type = $request->type;
        if ($type == 1) {
            $names = TeamExecutor::select('executor_name')->where('executor_name', '!=', null)->groupBy('executor_name')->pluck('executor_name');
        }
        if ($type == 2) {
            $names = TeamExecutor::select('executor_address')->where('executor_address', '!=', null)->groupBy('executor_address')->pluck('executor_address');
        }

        return response()->json($names);
    }
    function recentlyGuardianList(Request $request)
    {
        $type = $request->type;
        if ($type == 1) {
            $names = TeamGuardian::select('guardian_name')->where('guardian_name', '!=', null)->groupBy('guardian_name')->pluck('guardian_name');
        }
        if ($type == 2) {
            $names = TeamGuardian::select('guardian_address')->where('guardian_address', '!=', null)->groupBy('guardian_address')->pluck('guardian_address');
        }

        return response()->json($names);
    }
    function recentlyHealthCareAgentList(Request $request)
    {
        $type = $request->type;
        if ($type == 1) {
            $names = TeamHealthcareAgent::select('healthcare_agent_name')->where('healthcare_agent_name', '!=', null)->groupBy('healthcare_agent_name')->pluck('healthcare_agent_name');
        }
        if ($type == 2) {
            $names = TeamHealthcareAgent::select('healthcare_agent_address')->where('healthcare_agent_address', '!=', null)->groupBy('healthcare_agent_address')->pluck('healthcare_agent_address');
        }
        if ($type == 3) {
            $names = TeamHealthcareAgent::select('healthcare_agent_telephone')->where('healthcare_agent_telephone', '!=', null)->groupBy('healthcare_agent_telephone')->pluck('healthcare_agent_telephone');
        }
        if ($type == 4) {
            $names = TeamHealthcareAgent::select('healthcare_agent_mobile')->where('healthcare_agent_mobile', '!=', null)->groupBy('healthcare_agent_mobile')->pluck('healthcare_agent_mobile');
        }

        return response()->json($names);
    }
    function recentlyFinancialAgentList(Request $request)
    {
        $type = $request->type;
        if ($type == 1) {
            $names = TeamFinancialAgent::select('financial_agent_name')->where('financial_agent_name', '!=', null)->groupBy('financial_agent_name')->pluck('financial_agent_name');
        }
        if ($type == 2) {
            $names = TeamFinancialAgent::select('financial_agent_address')->where('financial_agent_address', '!=', null)->groupBy('financial_agent_address')->pluck('financial_agent_address');
        }


        return response()->json($names);
    }

}
