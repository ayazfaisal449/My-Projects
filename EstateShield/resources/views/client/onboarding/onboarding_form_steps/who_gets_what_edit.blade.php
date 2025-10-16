{{-- <style>
     @keyframes zoomInOut {
      0% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.1);
      }
      100% {
        transform: scale(1);
      }
    }

   .errorMessage {
      animation: zoomInOut 1.5s infinite;
    }
</style> --}}
<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form action="" id="WhoGetWhatSubmit">
                @if (isset($basicInfo))
                <input type="hidden" class="form-control " id="trustId" value="{{ $basicInfo->id }}" name="trust_id">
                @else
                <input type="hidden" name="adding" value="adding" readonly>
                <input type="hidden" class="form-control trustInputId trustInput" value="0" id="trustId" name="trust_id">
                @endif
                <div class="row mt-3">
                    <div class="col-12">

                        <p class="mb-1 navycolor"><b>Purpose:</b></p>
                        <p>To intentionally decide how your property should be distributed at
                            your passing</p>
                    </div>
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Background:</b></p>
                        <p>An estate plan allows you to determine who your property should pass
                            to when you die.</p>

                    </div>
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Instructions:</b></p>
                        <p>For all your belongings, state who should get what by indicating the
                            % of it they should receive.</p>
                    </div>

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Real Estate</b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto me-3 btn btn-primary btn-3d btn-sm WhoGetRealEstate">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg whoValidationMessage1"
                        id=""></div>
                    <div class="col-12 who-gets-what">
                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Business Interest</b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm WhoGetBusinessInterest">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg whoValidationMessage2"
                        id=""></div>
                    {{-- <div class="col-12" id="customFieldsWhoGetBusiness">
                    </div> --}}
                    <div class="col-12 who-gets-what-business">
                    </div>

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Life Insurance </b></p>
                    </div>
                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg whoValidationMessage3"
                        id=""></div>
                    <div class="col-12">
                        <div class="row">
                            {{-- <div class="col-md-12 d-flex mt-3">
                                <div class=" ms-auto my-auto  me-3" style="border: none;">
                                    <a href="javascript:;"
                                        class="removeWhoInsuranceAsset btn btn-sm btn-outline-danger"
                                        id="customFieldsWhoGetLifeInsurance" name="customFieldName[]">
                                        <i class="material-icons text-danger position-relative text-lg">delete</i>
                                        Delete
                                    </a>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <h6 class="my-0 "> Select How To Allocate <b class="dynamicSettlor1Name"></b> Life Insurance Proceeds </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label"></label>
                                    <select class="form-control lifeInsuranceUpdate whogetInsuranceValidation"
                                        name="insurance_allocation_method[]"
                                        onchange="insuranceAllocationMethod(this,1)" required>
                                        <option value="" disabled selected>Select allocation method</option>
                                        <option value="percentage_allocation" {{$whoGetInsuranceSettlor1?->insurance_allocation_method=='percentage_allocation'?'selected':''  }}>Percentage Allocation</option>
                                        <option value="specific_dollar_allocation" {{$whoGetInsuranceSettlor1?->insurance_allocation_method=='specific_dollar_allocation'?'selected':''  }}>Specific Dollar Allocation</option>
                                        {{-- <option value="trustee_discretion" {{$whoGetInsuranceSettlor1?->insurance_allocation_method=='trustee_discretion'?'selected':''  }}>Trustee's Discretion</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="insuranceAllocationDate"></div>
                            <div class="creator1DynamicInsuranceData">
                                @include('common.insurance-allocation-edit-creator1')
                            </div>

                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <textarea class="form-control whogetInsuranceDisable lifeInsuranceUpdate" rows="4" name="insurance_terms_conditions[]" >{{ $whoGetInsuranceSettlor1->insurance_terms_conditions??'' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (isset($basicInfo->creators[1]))


                    <div class="col-12 healthcareSattlor2 mt-4" >
                        <div class="row">
                            {{-- <div class="col-md-12 d-flex mt-3">
                                <div class=" ms-auto my-auto  me-3" style="border: none;">
                                    <a href="javascript:;"
                                        class="removeWhoInsuranceAsset btn btn-sm btn-outline-danger"
                                        id="customFieldsWhoGetLifeInsurance" name="customFieldName[]">
                                        <i class="material-icons text-danger position-relative text-lg">delete</i>
                                        Delete
                                    </a>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <h6 class="my-0 "> Select How To Allocate <b class="dynamicSettlor2Name"></b> Life Insurance Proceeds </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label"></label>
                                    <select class="form-control lifeInsuranceUpdate whogetInsuranceValidation"
                                        name="insurance_allocation_method[]"
                                        onchange="insuranceAllocationMethod(this,2)" required>
                                        <option value="" disabled selected>Select allocation method</option>
                                        <option value="percentage_allocation"{{$whoGetInsuranceSettlor2?->insurance_allocation_method=='percentage_allocation'?'selected':''  }} >Percentage Allocation</option>
                                        <option value="specific_dollar_allocation" {{$whoGetInsuranceSettlor2?->insurance_allocation_method=='specific_dollar_allocation'?'selected':''  }}>Specific Dollar Allocation</option>
                                        {{-- <option value="trustee_discretion" {{$whoGetInsuranceSettlor2?->insurance_allocation_method=='trustee_discretion'?'selected':''  }}>Trustee's Discretion</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="insuranceAllocationDate"></div>
                            <div class="creator2DynamicInsuranceData">
                                @include('common.insurance-allocation-edit-creator2')
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <textarea class="form-control whogetInsuranceDisable lifeInsuranceUpdate" rows="4" name="insurance_terms_conditions[]" >{{$whoGetInsuranceSettlor2->insurance_terms_conditions??''  }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Financial Assets</b> (Bank Account,Brokerage Account,Retirement
                            Account,Annuities etc)</p>
                        {{-- <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm WhoGetFinancialAssets">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a> --}}
                    </div>
                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg whoValidationMessage4"
                        id=""></div>

                    {{-- <div class="col-12 who-gets-what-financial">
                    </div> --}}
                    <div class="col-12">
                        <div class="row">
                            {{-- <div class="col-md-12 d-flex mt-3">
                                <div class=" ms-auto my-auto  me-3" style="border: none;">
                                    <a href="javascript:;"
                                        class="removeWhoFinancialAsset btn btn-sm btn-outline-danger"
                                        id="customFieldsWhoGetFinancialAssets" name="customFieldName[]">
                                        <i class="material-icons text-danger position-relative text-lg">delete</i>
                                        Delete
                                    </a>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs"> Select How To Allocate Financial Accounts </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label"></label>
                                    <select class="form-control lifeInsuranceUpdate whogetInsuranceValidation"
                                        name="financial_allocation_method[]"
                                        onchange="accountAllocationMethod(this,1)" required>
                                        <option value="" disabled selected>Select allocation method</option>
                                        <option value="percentage_allocation"{{$whoGetAccounts?->financial_allocation_method =='percentage_allocation'?'selected':''  }} >Percentage Allocation</option>
                                        <option value="specific_dollar_allocation" {{$whoGetAccounts?->financial_allocation_method =='specific_dollar_allocation'?'selected':''  }}>Specific Dollar Allocation</option>
                                        {{-- <option value="trustee_discretion" {{$whoGetAccounts?->financial_allocation_method =='trustee_discretion'?'selected':''  }}>Trustee's Discretion</option> --}}
                                    </select>
                                </div>
                            </div>

                            <div class="accountAllocationDate"></div>
                            <div class="DynamicAccountsData">
                                @include('common.financial-accounts-allocation-edit')
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <textarea class="form-control financialAssetUpdate" rows="4" name="financial_terms_conditions[]"   >{{$whoGetAccounts->financial_terms_conditions??''  }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-12 healthcareSattlor2" >
                        <div class="row">
                            <div class="col-md-12 d-flex mt-3">
                                <div class=" ms-auto my-auto  me-3" style="border: none;">
                                    <a href="javascript:;"
                                        class="removeWhoFinancialAsset btn btn-sm btn-outline-danger"
                                        id="customFieldsWhoGetFinancialAssets" name="customFieldName[]">
                                        <i class="material-icons text-danger position-relative text-lg">delete</i>
                                        Delete
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs"><b class="dynamicSettlor2Name"></b> Select How To Allocate <b class="dynamicSettlor1Name"></b> Financial Accounts Proceeds </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label"></label>
                                    <select class="form-control lifeInsuranceUpdate whogetInsuranceValidation"
                                        name="financial_allocation_method[]"
                                        onchange="accountAllocationMethod(this,2)" required>
                                        <option value="" disabled selected>Select allocation method</option>
                                        <option value="percentage_allocation" >Percentage Allocation</option>
                                        <option value="specific_dollar_allocation" >Specific Dollar Allocation</option>
                                        <option value="trustee_discretion" >Trustee's Discretion</option>
                                    </select>
                                </div>
                            </div>
                            <div class="accountAllocationDate"></div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <textarea class="form-control financialAssetUpdate" rows="4" name="financial_terms_conditions[]" ></textarea>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Automobiles</b>
                        </p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm WhoGetAutoMobiles">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12" id="customFieldsWhoGetAutoMobiles">
                    </div>
                    @if (isset($basicInfo) && $basicInfo->client->onboarding_completed_steps > '3')
                    <div class="col-12 who-gets-what-auto-mobile">
                    </div>
                    @else
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-12 d-flex mt-3">
                                <div class=" ms-auto my-auto  me-3" style="border: none;">
                                    <a href="javascript:;"
                                        class="removeWhoAutoMobileAsset btn btn-sm btn-outline-danger"
                                        id="customFieldsWhoGetAutoMobiles" name="customFieldName[]">
                                        <i class="material-icons text-danger position-relative text-lg">delete</i>
                                        Delete
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Vehicle Make and Model</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control whogetAutoMobilesValidation"
                                        name="automobile_asset_name[]"
                                        placeholder="Model Year, Make, Model of vehicle ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Vehicle Identification Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control whogetAutoMobilesValidation"
                                        name="vehicle_identification_number[]"
                                        placeholder="vehicle identification number ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Location</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control whogetAutoMobilesValidation"
                                        name="vehicle_location[]"  placeholder="vehicle location ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Original Owner</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control whogetAutoMobilesDisable relative_settlor_select "
                                        name="automobile_owner[]" required id="relativeSettlorSelect">
                                        {{-- <option value="#" selected disabled>Select Settlor </option>
                                        <option value="1">Settlor 1 </option>
                                        <option value="2" class="healthcareSattlor2">Settlor 2</option>
                                        <option value="both" class="healthcareSattlor2">Both</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Who Should Receive it?
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="29">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control whogetAutoMobilesDisable NameDataList"
                                        name="automobile_asset_receiver[]"
                                        placeholder="Enter full legal name of the recipient" oninput="NameDataList()"
                                        list="NameDataList">
                                    <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Contingent Beneficiary
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control whogetAutoMobilesDisable NameDataList"
                                        name="automobile_asset_contingent_beneficiary[]"
                                        placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                                        oninput="NameDataList()" list="NameDataList">
                                    <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <h6 class="my-0 text-xs">% Gifted
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="10">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="number" min="0"
                                        class="form-control whogetAutoMobilesDisable"
                                        name="automobile_asset_gift_percentage[]"
                                        oninput="automobilesGiftValidation(this)"
                                        placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc.">
                                </div>
                                <div class="errorMessage text-danger fw-bold"></div>
                            </div> --}}
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <textarea class="form-control whogetAutoMobilesDisable" rows="4" name="automobile_terms_conditions[]"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Furniture & Household item & Personal effect & Special gifts</b>
                        </p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm WhoGetFurnitureHousehold ">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12" id="customFieldsWhoGetFurnitureHousehold">
                    </div>
                    @if (isset($basicInfo) && $basicInfo->client->onboarding_completed_steps > '3')
                    <div class="col-12 who-gets-what-house-hold">
                    </div>
                    @else
                    <div class="col-12 ">
                        <div class="row">
                            <div class="col-md-12 d-flex mt-3">
                                <div class=" ms-auto my-auto  me-3" style="border: none;">
                                    <a href="javascript:;"
                                        class="removeWhoHouseHoldAsset btn btn-sm btn-outline-danger"
                                        id="customFieldsWhoGetFinancialAssets" name="customFieldName[]">
                                        <i class="material-icons text-danger position-relative text-lg">delete</i>
                                        Delete
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Assets Description, Serial #,Location</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control whogetFurnitureValidation"
                                        name="household_asset_name[]"
                                        placeholder="e.g. china set located at 123 ABC Drive property">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Original Owner</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control whogetFurnitureDisable relative_settlor_select"
                                        name="household_owner[]" required  id="relativeSettlorSelect2">
                                        {{-- <option value="#" selected disabled>Select Settlor </option>
                                        <option value="1">Settlor 1 </option>
                                        <option value="2" class="healthcareSattlor2">Settlor 2</option>
                                        <option value="both" class="healthcareSattlor2">Both</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Who Should Receive it?
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="29">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control whogetFurnitureDisable NameDataList"
                                        name="household_asset_receiver[]"
                                        placeholder="Enter full legal name of the recipient" oninput="NameDataList()"
                                        list="NameDataList">
                                    <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Contingent Beneficiary
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control whogetFurnitureDisable NameDataList"
                                        name="household_asset_contigent_beneficiary[]"
                                        placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                                        oninput="NameDataList()" list="NameDataList">
                                    <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">% Gifted
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="10">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="number" min="0" class="form-control whogetFurnitureDisable"
                                        name="household_asset_gift_percentage[]"
                                        oninput="householdGiftValidation(this)"
                                        placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc.">
                                </div>
                                <div class="errorMessage text-danger fw-bold"></div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <textarea class="form-control whogetFurnitureDisable" rows="4" name="household_terms_conditions[]"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                     @endif
                    <div class="button-row d-flex mt-4">

                        <div class="flex-grow-1">
                            @role('Client')
                                <button class=" btn bg-gradient-light mb-0 js-btn-prev" type="button"
                                    title="Prev">Prev</button>
                            @endrole
                        </div>
                        <button class="btn  btn-primary btn-3d ms-auto  mb-0 me-3  btn-sm  save-only" type="submit"
                        title="Save Only" data-type="2">Save</button>
                        <button class="btn bg-gradient-warning btn-sm mb-0 me-3 save-exist " type="submit"
                            title="Dashboard" data-type="0">Save & Exit</button>

                        <button class="btn btn-primary btn-3d  ms-auto ps-3 mb-0  btn-sm  save-next" type="submit"
                            title="Save & Next" data-type="1">Save & Next</button>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="newBeneficiary" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
  aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Beneficiary</h5>
            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form id="newBeneficiaryForm" >
                @csrf
                <input type="hidden"  name="type" value="1">
                <input type="hidden" id="basic_id" name="basic_info_id">
                <input type="hidden" id="beneficiary_type" name="relative_to_settlor">
                <input type="hidden" id="relative_settlor" name="relative_which_settlor">
                <div class="row mb-2">
                 <h6 class="my-0 text-xs">Beneficiary's Full Name</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control BeneficiaryName NameDataList"
                            name="beneficiary_name" oninput="NameDataList()"
                            list="NameDataList" placeholder="Enter First Middle Last name">
                            <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Date Of Birth</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control DescendantBeneficiaryDisable"
                            name="beneficiary_dob" required>
                    </div>
                </div>
                    <div class="row mb-2">
                        <p><span><b> Special Needs?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                    id="" data-id="4">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </span>
                            <label>
                                <input type="radio" name="special_needs" value="1"
                                    checked class="ms-5 me-2" />Yes
                            </label>
                            <label>
                                <input type="radio" name="special_needs" value="0"
                                    class="ms-2 me-3" />No
                            </label>
                        </p>
                    </div>
                    <div class="row mb-2">
                        <p><span><b> Minor?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                    id="" data-id="5">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </span>
                            <label>
                                <input type="radio" name="minor" value="1" checked
                                    class="ms-5 me-2" />Yes
                            </label>
                            <label>
                                <input type="radio" name="minor" value="0"
                                    class="ms-2 me-3" />No
                            </label>
                        </p>
                    </div>
                <div class="modal-footer ">
                    <button type="submit" style="margin-bottom:0px ; margin-top: 4px;"
                        class="btn btn-sm py-2  btn_base_color text-white;submitButton">Submit</button>
                </div>
            </form>
        </div>
    </div>
 </div>
</div>
<div class="modal fade" id="newAccountBeneficiary" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Beneficiary</h5>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="newAccountBeneficiaryForm">
                    @csrf
                    <input type="hidden" name="type" value="1">
                    <input type="hidden" id="account_basic_id" name="basic_info_id">
                    <input type="hidden" id="account_beneficiary_type" name="relative_to_settlor">
                    <input type="hidden" id="account_relative_settlor" name="relative_which_settlor" value="both">
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">Beneficiary's Full Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control BeneficiaryName NameDataList"
                                name="beneficiary_name" oninput="NameDataList()" list="NameDataList"
                                placeholder="Enter First Middle Last name">
                            <datalist id="NameDataList"></datalist>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">Date Of Birth</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control DescendantBeneficiaryDisable"
                                name="beneficiary_dob" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <p><span><b> Special Needs?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="4">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </span>
                            <label>
                                <input type="radio" name="special_needs" value="1" checked
                                    class="ms-5 me-2" />Yes
                            </label>
                            <label>
                                <input type="radio" name="special_needs" value="0" class="ms-2 me-3" />No
                            </label>
                        </p>
                    </div>
                    <div class="row mb-2">
                        <p><span><b> Minor?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="5">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </span>
                            <label>
                                <input type="radio" name="minor" value="1" checked class="ms-5 me-2" />Yes
                            </label>
                            <label>
                                <input type="radio" name="minor" value="0" class="ms-2 me-3" />No
                            </label>
                        </p>
                    </div>
                    <div class="modal-footer ">
                        <button type="submit" style="margin-bottom:0px ; margin-top: 4px;"
                            class="btn btn-sm py-2  btn_base_color text-white;submitButton">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- *****----- Step 3 Who get What-----*******-->

<!--Add Real Estate  -->
<script>
    $(document).on('click', '.WhoGetRealEstate', function() {
        var $this = $(this);
        let trustId = $('#trustId').val();
        $.ajax({
            type: 'get',
            url: "{{ route('who.get.dropdowns') }}",
            data: {
                trust_id: trustId,
                type: '1'
            },
            success: function(result) {
                console.log(result);
                $(".who-gets-what").prepend(result);
            },
            error: function(error) {
                //   console.log('asd');
                // console.log(error);
            }
        });


    });
</script>
<!--Add Who Get What Business Intrest  -->
<script>
    $(document).on('click', '.WhoGetBusinessInterest', function() {
        var $this = $(this);
        let trustId = $('#trustId').val();
        $.ajax({
            type: 'get',
            url: "{{ route('who.get.dropdowns') }}",
            data: {
                trust_id: trustId,
                type: '2'
            },
            success: function(result) {
                console.log(result);
                $(".who-gets-what-business").prepend(result);
            },
            error: function(error) {
                //   console.log('asd');
                // console.log(error);
            }
        });


    });
</script>

<!--Add Who Get What Life Insurance  -->
<script>
    $(document).on('click', '.WhoGetLifeInsurance', function() {
        var $this = $(this);
        let trustId = $('#trustId').val();
        $.ajax({
            type: 'get',
            url: "{{ route('who.get.dropdowns') }}",
            data: {
                trust_id: trustId,
                type: '3'
            },
            success: function(result) {
                console.log(result);
                $(".who-gets-what-lifeincurance").prepend(result);
            },
            error: function(error) {
                //   console.log('asd');
                // console.log(error);
            }
        });


    });
</script>
<!--Add Who Get What Financial Assets   -->
<script>
    $(document).on('click', '.WhoGetFinancialAssets', function() {
        var $this = $(this);
        let trustId = $('#trustId').val();
        $.ajax({
            type: 'get',
            url: "{{ route('who.get.dropdowns') }}",
            data: {
                trust_id: trustId,
                type: '4'
            },
            success: function(result) {
                console.log(result);
                $(".who-gets-what-financial").prepend(result);
            },
            error: function(error) {
                //   console.log('asd');
                // console.log(error);
            }
        });


    });

</script>

<!--Add Who Get What Auto Mobiles Assets   -->
<script>
    // populateSettlorNames();
    $(document).ready(function() {

        $(".WhoGetAutoMobiles").click(function() {
            $("#customFieldsWhoGetAutoMobiles").prepend(`<div class="row">
                <div class="col-md-12 d-flex mt-3">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeWhoAutoMobileAsset btn btn-sm btn-outline-danger" id="customFieldsWhoGetAutoMobiles" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h6 class="my-0 text-xs">Automobile Make and Model<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control"
                            name="automobile_asset_name[]" placeholder="Model Year, Make, Model of vehicle " required>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Automobile Identification Number</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control whogetAutoMobilesValidation"
                            name="vehicle_identification_number[]"
                            placeholder="vehicle identification number ">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Location</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control whogetAutoMobilesValidation"
                            name="vehicle_location[]"  placeholder="vehicle location ">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Original Owner</h6>
                    <div class="input-group input-group-outline mb-3">
                        <label class="form-label">
                        </label>
                        <select class="form-control whogetAutoMobilesDisable relative_settlor_select" name="automobile_owner[]" required>

                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Who Should Receive it?
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="29">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="automobile_asset_receiver[]" placeholder="Enter full legal name of the recipient" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList">

                </datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Contingent Beneficiary
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="automobile_asset_contingent_beneficiary[]" placeholder="Enter full legal name of the back-up recipient if your first choice dies first"  oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList">

                      </datalist>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="11">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <textarea class="form-control" rows="4" name="automobile_terms_conditions[]"></textarea>
                    </div>
                </div>
                  </div>`);
            $('.hoverButton').on('click', function() {
                var id = $(this).data('id');

                var url = "{{ route('common.tooltip.view', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    type: 'get',
                    url: url,
                    success: function(result) {
                        console.log(result);
                        $('#tooltipModal').modal('show');
                        $("#tooltipmodalbody").html(result);
                    },
                    error: function(error) {
                        //   console.log('asd');
                        // console.log(error);
                    }
                });

            });
            onAppendPopulateSettlorNames();
        });
        $(document).on('click', ".removeWhoAutoMobileAsset", function() {

            //open swal model
            // let name = $(this).parent().parent().parent().parent().find('#getWhoAutoMobileName').val();
            let name = 'auto mobile asset';

            let clickedElement = $(this); // Store reference to the clicked element
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                        confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                        cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                    },
                    buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.value) {

                    $(this).parent().parent().parent().remove();
                }
            })

            //end swal
        })
    });
</script>

<!--Add Who Get What Household Assets   -->
<script>
    $(document).ready(function() {

        $(".WhoGetFurnitureHousehold").click(function() {

            $("#customFieldsWhoGetFurnitureHousehold").prepend(`<div class="row">
                <div class="col-md-12 d-flex mt-3">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a href="javascript:;" class="removeWhoHouseHoldAsset btn btn-sm btn-outline-danger" id="customFieldsWhoGetFinancialAssets" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h6 class="my-0 text-xs">Assets Description, Serial #,Location<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control"
                            name="household_asset_name[]" placeholder="e.g. china set located at 123 ABC Drive property" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Original Owner</h6>
                    <div class="input-group input-group-outline mb-3">
                        <label class="form-label">
                        </label>
                        <select  class="form-control whogetFurnitureDisable relative_settlor_select" name="household_owner[]" required>

                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Who Should Receive it?
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="29">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="household_asset_receiver[]" placeholder="Enter full legal name of the recipient" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList">
                        </datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Contingent Beneficiary
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList" name="household_asset_contigent_beneficiary[]"placeholder="Enter full legal name of the back-up recipient if your first choice dies first"  oninput="NameDataList()" list="NameDataList">
                        <datalist id="NameDataList">

                        </datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">% Gifted
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="10">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control" oninput="householdGiftValidation(this)" name="household_asset_gift_percentage[]" placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc." >
                    </div>
                    <div class="errorMessage text-danger fw-bold "></div>
                </div>
                 <div class="col-md-6">
                    <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="11">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <textarea class="form-control" rows="4" name="household_terms_conditions[]"></textarea>
                    </div>
                </div>
                  </div>`);
            // $('.hoverButton').hover(function() {
            $('.hoverButton').on('click', function() {
                var id = $(this).data('id');

                var url = "{{ route('common.tooltip.view', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    type: 'get',
                    url: url,
                    success: function(result) {
                        console.log(result);
                        $('#tooltipModal').modal('show');
                        $("#tooltipmodalbody").html(result);
                    },
                    error: function(error) {
                        //   console.log('asd');
                        // console.log(error);
                    }
                });

            }, function() {
                $('#tooltipModal').modal('hide');
            });
            onAppendPopulateSettlorNames();
        });
        $(document).on('click', ".removeWhoHouseHoldAsset", function() {

            //open swal model
            // let name = $(this).parent().parent().parent().parent().find('#getHouseHoldName').val();
            let name = 'house hold item';

            let clickedElement = $(this); // Store reference to the clicked element
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                        confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                        cancelButton: 'btn btn-outline-danger ms-3'    // Define your custom class for the cancel button
                    },
                    buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.value) {

                    $(this).parent().parent().parent().remove();
                }
            })

            //end swal
        })
    });
</script>
<script></script>
{{-- <script src="{{ asset('js/whoget-dropdown-validation.js') }}"></script> --}}
<script>
    // // Validation function
    // function whoRealestateValidateDropdowns(this) {
    $(document).on('change', '.realEstatePicker', function() {
        var dropdowns = document.querySelectorAll("select[name='realestate_id[]']");
        var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
        var selectedValues = [];
        var validationMessage = '';
        let trustId = document.getElementById('trustId').value;
        let whogetwhatID = $(this).data('id');
        let selected_id = $(this).val();
        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected property is already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (selectedValues.length < optionCount) {
            validationMessage = 'Not all real estate properties listed in dropdown are selected.';
        }

        var validationDiv = document.querySelector('.whoValidationMessage1');
        validationDiv.innerHTML = validationMessage;

        $.ajax({
            method: "get",
            url: "{{ route('selected.realestate.store') }}",
            data: {
                whogetwhatID: whogetwhatID,
                trustId: trustId,
                selected_id: selected_id,
            },
            success: function(data) {
                console.success('updated');
            },
            error: function(xhr, status, error) {
                console.error('Error fetching options:', error);
            }
        });
    });

    $(document).on('keyup', '.realEstateUpdate', function() {
        // alert();
        // Get the value from the input field
        console.log($(this))
        var value = $(this).val(); // Value from the input
        var whogetwhatID = $(this).data('id');
        var fieldName = $(this).data('field-name');
        console.log(fieldName)

        // Perform AJAX request
        $.ajax({
            method: "GET", // Use GET or POST depending on your requirement
            url: "{{ route('whoget.realestate.update') }}", // Replace with your route
            data: {
                whogetwhatID: whogetwhatID,
                fieldName: fieldName,
                value: value
            },
            success: function(data) {
                // Handle successful response here
                console.log('Data successfully updated:', data);
            },
            error: function(xhr, status, error) {
                console.error('Error updating data:', error);
            }
        });
    });



    // function realestateGiftValidation(e) {
    //     var inputValue = $(e).val();
    //     // Validate input value
    //     if (inputValue < 100) {
    //         $(e).parent().next().html('Value must be at least 100');
    //     } else {
    //         $(e).parent().next().html('');
    //     }
    // }


    //Business
    // Function to load options for business assets
    $(document).on('change', '.businessAssetPicker', function() {
        var dropdowns = document.querySelectorAll("select[name='business_intrest_id[]']");
        var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
        var selectedValues = [];
        var validationMessage = '';
        let trustId = document.getElementById('trustId').value;
        let whogetwhatID = $(this).data('id');
        let selected_id = $(this).val();

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected business is already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (selectedValues.length < optionCount) {
            validationMessage = 'Not all Business listed in dropdown are selected.';
        }

        var validationDiv = document.querySelector('.whoValidationMessage2');
        validationDiv.innerHTML = validationMessage;

        $.ajax({
            method: "get",
            url: "{{ route('selected.business.store') }}",
            data: {
                whogetwhatID: whogetwhatID,
                trustId: trustId,
                selected_id: selected_id,
            },
            success: function(data) {
                console.log('selected updated');

            },
            error: function(xhr, status, error) {
                console.error('Error fetching options:', error);
            }
        });
    });

    $(document).on('keyup', '.businessAssetUpdate', function() {
        // alert();
        // Get the value from the input field
        console.log($(this))
        var value = $(this).val(); // Value from the input
        var whogetwhatID = $(this).data('id');
        var fieldName = $(this).data('field-name');

        // Perform AJAX request
        $.ajax({
            method: "GET", // Use GET or POST depending on your requirement
            url: "{{ route('whoget.business.update') }}", // Replace with your route
            data: {
                whogetwhatID: whogetwhatID,
                fieldName: fieldName,
                value: value
            },
            success: function(data) {
                // Handle successful response here
                console.log('Data successfully updated:', data);
            },
            error: function(xhr, status, error) {
                console.error('Error updating data:', error);
            }
        });
    });


    // function businessGiftValidation(e) {
    //     var inputValue = $(e).val();
    //     // Validate input value
    //     if (inputValue < 100) {
    //         $(e).parent().next().html('Value must be at least 100');
    //     } else {
    //         $(e).parent().next().html('');
    //     }
    // }

    //insurance function
    $(document).on('change', '.insuranceAssetPicker', function() {
        var dropdowns = document.querySelectorAll("select[name='insurance_company_id[]']");
        var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
        var selectedValues = [];
        var validationMessage = '';
        let trustId = document.getElementById('trustId').value;
        let whogetwhatID = $(this).data('id');
        let selected_id = $(this).val();
        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage =
                        'Selected insurance company is already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (selectedValues.length < optionCount) {
            validationMessage = 'Not all insurance companies listed in dropdown are selected.';
        }

        var validationDiv = document.querySelector('.whoValidationMessage3');
        validationDiv.innerHTML = validationMessage;
        $.ajax({
            method: "get",
            url: "{{ route('selected.insurance.store') }}",
            data: {
                whogetwhatID: whogetwhatID,
                trustId: trustId,
                selected_id: selected_id,
            },
            success: function(data) {
                console.log('Data successfully updated:');

            },
            error: function(xhr, status, error) {
                console.error('Error fetching options:', error);
            }
        });
    });
    $(document).on('keyup', '.lifeInsuranceUpdate', function() {
        // alert();
        // Get the value from the input field
        console.log($(this))
        var value = $(this).val(); // Value from the input
        var whogetwhatID = $(this).data('id');
        var fieldName = $(this).data('field-name');

        // Perform AJAX request
        $.ajax({
            method: "GET", // Use GET or POST depending on your requirement
            url: "{{ route('whoget.insurance.update') }}", // Replace with your route
            data: {
                whogetwhatID: whogetwhatID,
                fieldName: fieldName,
                value: value
            },
            success: function(data) {
                // Handle successful response here
                console.log('Data successfully updated:', data);
            },
            error: function(xhr, status, error) {
                console.error('Error updating data:', error);
            }
        });
    });

    // function lifeinsuranceGiftValidation(e) {
    //     var inputValue = $(e).val();
    //     // Validate input value
    //     if (inputValue < 100) {
    //         $(e).parent().next().html('Value must be at least 100');
    //     } else {
    //         $(e).parent().next().html('');
    //     }
    // }

    //financial functions
    $(document).on('change', '.financialAssetPicker', function() {
        var dropdowns = document.querySelectorAll("select[name='financial_institute_id[]']");
        var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
        var selectedValues = [];
        var validationMessage = '';
        let trustId = document.getElementById('trustId').value;
        let whogetwhatID = $(this).data('id');
        let selected_id = $(this).val();
        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage =
                        'Selected financial institution is already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (selectedValues.length < optionCount) {
            validationMessage = 'Not all financial institutions listed in the dropdown have been selected.';
        }

        var validationDiv = document.querySelector('.whoValidationMessage4');
        validationDiv.innerHTML = validationMessage;
        $.ajax({
            method: "get",
            url: "{{ route('selected.financial.store') }}",
            data: {
                whogetwhatID: whogetwhatID,
                trustId: trustId,
                selected_id: selected_id,
            },
            success: function(data) {
                console.log('Data successfully updated:');

            },
            error: function(xhr, status, error) {
                console.error('Error fetching options:', error);
            }
        });
    });
    $(document).on('keyup', '.financialAssetUpdate', function() {
        // alert();
        // Get the value from the input field
        console.log($(this))
        var value = $(this).val(); // Value from the input
        var whogetwhatID = $(this).data('id');
        var fieldName = $(this).data('field-name');

        // Perform AJAX request
        $.ajax({
            method: "GET", // Use GET or POST depending on your requirement
            url: "{{ route('whoget.financial.update') }}", // Replace with your route
            data: {
                whogetwhatID: whogetwhatID,
                fieldName: fieldName,
                value: value
            },
            success: function(data) {
                // Handle successful response here
                console.log('Data successfully updated:', data);
            },
            error: function(xhr, status, error) {
                console.error('Error updating data:', error);
            }
        });
    });


    // function financialAssetGiftValidation(e) {
    //     var inputValue = $(e).val();
    //     // Validate input value
    //     if (inputValue < 100) {
    //         $(e).parent().next().html('Value must be at least 100');
    //     } else {
    //         $(e).parent().next().html('');
    //     }
    // }

    //who get Automobiles validation
    // function automobilesGiftValidation(e) {
    //     var inputValue = $(e).val();
    //     // Validate input value
    //     if (inputValue < 100) {
    //         $(e).parent().next().html('Value must be at least 100');
    //     } else {
    //         $(e).parent().next().html('');
    //     }
    // }
    //who get Household validation
    // function householdGiftValidation(e) {
    //     var inputValue = $(e).val();
    //     // Validate input value
    //     if (inputValue < 100) {
    //         $(e).parent().next().html('Value must be at least 100');
    //     } else {
    //         $(e).parent().next().html('');
    //     }
    // }
</script>
<script>
    var count = 0;

    $(document).on('click', '#relativeSettlorSelect, #relativeSettlorSelect2', function() {
        // if (count == 0) {
            onAppendPopulateSettlorNames();
        // }
        // count++;
    });
</script>
<script>
    function insuranceAllocationMethod(event,creator) {

    let allocationMethod = event.value;
    let trustId = null;

    const trustElements = document.getElementsByName('trust_id');

    // Loop through the elements
    for (const element of trustElements) {
        const value = element.value.trim(); // Get the value and remove extra spaces
        if (!isNaN(value) && Number.isInteger(Number(value))) { // Check if it's an integer
            trustId = Number(value); // Assign the value to trustId
            break; // Exit the loop
        }
    }

    // Find the closest `.insuranceAllocationDate` relative to the triggering select element
    const container = $(event).closest('.col-md-6').next('.insuranceAllocationDate');

    var url = "{{ route('common.insurance.allocation.data') }}";
    $.ajax({
        type: 'get',
        url: url,
        data: {
            id: trustId,
            method: allocationMethod,
            creator: creator,
        },
        success: function (result) {

            if (creator ==1) {
                $('.creator1DynamicInsuranceData').html('');

            }else if(creator ==2){
                $('.creator2DynamicInsuranceData').html('');
            }
            // Update only the relevant container

            container.html(result);
        },
        error: function (error) {
            console.error(error);
        },
    });
}
    function accountAllocationMethod(event,creator) {


    let allocationMethod = event.value;
    let trustId = null;

    const trustElements = document.getElementsByName('trust_id');

    // Loop through the elements
    for (const element of trustElements) {
        const value = element.value.trim(); // Get the value and remove extra spaces
        if (!isNaN(value) && Number.isInteger(Number(value))) { // Check if it's an integer
            trustId = Number(value); // Assign the value to trustId
            break; // Exit the loop
        }
    }

    // Find the closest `.accountAllocationDate` relative to the triggering select element
    const container = $(event).closest('.col-md-6').next('.accountAllocationDate');

    var url = "{{ route('common.account.allocation.data') }}";
    $.ajax({
        type: 'get',
        url: url,
        data: {
            id: trustId,
            method: allocationMethod,
            creator: creator,
        },
        success: function (result) {

            // $('.DynamicAccountsData').addClass('d-none');
            $('.DynamicAccountsData').html('');
            container.html(result);
        },
        error: function (error) {
            console.error(error);
        },
    });
}

</script>
<script>
    $(document).ready(function() {
        let allocationMethodText =
            "{{ $whoGetInsuranceSettlor1?->insurance_allocation_method == 'percentage_allocation' ? '% Gift' : 'Gift Amount' }}";
        $(".addOtherBeneficiaries").click(function() {
            $("#customFieldsOtherContingentBeneficiaries").prepend(`<div class="row otherData">
                <div class="col-md-12 d-flex mt-3">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a href="javascript:;" class="removeInsuranceOtherBeneficiaries btn btn-sm btn-outline-danger" >
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary Name</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control"
                            name="other_beneficiary_name[]" placeholder="Name " required>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">${allocationMethodText}</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control" name="other_beneficiary_gift[]"
                            placeholder="Enter ${allocationMethodText} " required>
                    </div>
                </div>
                  </div>`);

        });

        //remove other beneficiaries
        $(document).on('click', ".removeInsuranceOtherBeneficiaries", function() {
            let name = 'Beneficiary';
            let clickedElement = $(this);
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                    confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                    cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
                },
                buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.isConfirmed) {
                    clickedElement.closest('.otherData').remove();
                }
            });

            //end swal
        })

        //remove children
        $(document).on('click', ".removeInsuranceChild", function() {
            let name = 'Child';
            let clickedElement = $(this);
            Swal.fire({
                title: 'Are you sure',
                text: "You want to delete this " + name,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'cancel',
                confirmButtonText: 'yes',
                customClass: {
                    confirmButton: 'btn btn-primary', // Define your custom class for the confirm button
                    cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
                },
                buttonsStyling: false
            }).then((result) => {
                console.log(result);
                if (result.isConfirmed) {
                    clickedElement.closest('.childData').remove();
                }
            });

            //end swal
        })
    });
</script>
<script>

    function addNewBeneficiary(event, beneficiary_type, relative_which_settlor) {
        const trustIdValue = document.querySelector('input[name="trust_id"]').value;
        $('#basic_id').val(trustIdValue);
        $('#beneficiary_type').val(beneficiary_type);
        $('#relative_settlor').val(relative_which_settlor);
        $('#newBeneficiary').modal('show');
    };
    $(document).ready(function() {
        $('#newBeneficiaryForm').on('submit', function(e) {
            var $button = $('button[type="submit"]');
            e.preventDefault(); // prevent form from submitting the traditional way

            // $button.html($button.data('loading-text')).prop('disabled', true);
            // Clear previous errors
            $('input, select').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            let formData = $(this).serialize(); // serialize the form data

            $.ajax({
                url: "{{ route('whoget.add.new.beneficiary')}}", // your route here
                type: "POST",
                data: formData,
                success: function(response) {

                    // $button.html('Submit').prop('disabled', false);

                    if (response.status === 'success') {
                        toastr.info('beneficiary added successfully!'); // show success message
                        $('#newBeneficiary').modal('hide');
                        $('#newBeneficiary').find('input, select, textarea').val('');
                        console.log(response.data);

                        const beneficiaryName = response.data.beneficiary_name;
                        const beneficiaryId = response.data.id;
                        const beneficiary = response.data.relative_to_settlor;
                        let beneficiaryType = null;

                        if (beneficiary === '1') {

                            beneficiaryType = 'child';
                        } else {

                            beneficiaryType = 'other_beneficiary';
                        }

                        const beneficiaryRelativeSettlor = response.data.relative_which_settlor;
                        const allocationMethod = '{{ $whoGetInsuranceSettlor1?->insurance_allocation_method }}'; // Ensure this is passed correctly

                        const newHtml = `
                        <input type="hidden" name="spouse_settlor_id_${beneficiaryRelativeSettlor}[]">
                        <input type="hidden" name="beneficiary_id_${beneficiaryRelativeSettlor}[]" value="${beneficiaryId}">
                        <input type="hidden" name="relationship_type_${beneficiaryRelativeSettlor}[]" value="${beneficiaryType}">
                        <input type="hidden" name="relative_settlor_${beneficiaryRelativeSettlor}[]" value="${beneficiaryRelativeSettlor}">
                        <div class="row childData">

                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" name="beneficiary_name_${beneficiaryRelativeSettlor}[]" value="${beneficiaryName}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <h6 class="my-0 text-xs">
                                    ${allocationMethod === 'percentage_allocation' ? '% Gift' : 'Gift Amount'}
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="number" class="form-control whogetAutoMobilesValidation"
                                        name="gift_amount_${beneficiaryRelativeSettlor}[]"
                                        placeholder="Enter ${allocationMethod === 'percentage_allocation' ? '% Gift' : 'Gift Amount'}">
                                </div>
                            </div>
                             <div class="col-md-2 d-flex">
                                <div class="ms-auto my-auto me-3" style="border: none;">
                                    <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                        <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                                    </a>
                                </div>
                            </div>
                            ${
                                beneficiaryType === 'other_beneficiary'
                                    ? `
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control"
                                                name="contingent_beneficiary_name_${beneficiaryRelativeSettlor}[]" placeholder="Name " required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">DOB</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control"
                                                name="contingent_beneficiary_dob_${beneficiaryRelativeSettlor}[]" placeholder="DOB " required>
                                        </div>
                                    </div>`
                                    : `
                                    <input type="hidden" class="form-control"
                                        name="contingent_beneficiary_name_${beneficiaryRelativeSettlor}[]">
                                    <input type="hidden" class="form-control"
                                        name="contingent_beneficiary_dob_${beneficiaryRelativeSettlor}[]">
                                    `
                            }
                        </div>
                    `;


                        // Append the new HTML to the #newChild div
                        if (beneficiary === '1' && beneficiaryRelativeSettlor ==='1') {
                        $('#newChild').append(newHtml);
                        }
                        else if (beneficiary === '1' && beneficiaryRelativeSettlor ==='2') {

                        $('#newChild2').append(newHtml);

                        }
                        else if(beneficiary === '4' && beneficiaryRelativeSettlor ==='1'){

                        $('#newOtherBeneficiary').append(newHtml);
                        }
                        else if(beneficiary === '4' && beneficiaryRelativeSettlor ==='2'){

                         $('#newOtherBeneficiary2').append(newHtml);
                        }
                        } else if (response.status === 'error') {

                        toastr.error(response.message)
                    }
                },
                error: function(response) {
                    if (response.status == 422) {

                        const message = response.responseJSON?.message || 'An error occurred.';
                        $('.exist-name-error').text(message);
                            }
                    // $button.html('Submit').prop('disabled', false);
                    let errors = response.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        let input = $('[name="' + field + '"]');
                        input.addClass('is-invalid');
                        $.each(messages, function(index, message) {
                            input.after('<div class="invalid-feedback">' +
                                message + '</div>');
                        });
                    });
                }
            });
        });
     });
</script>

<!---Account--------->
<script>
    function addNewAccuntBeneficiary(event, beneficiary_type, relative_which_settlor) {
        const trustIdValue = document.querySelector('input[name="trust_id"]').value;
        $('#account_basic_id').val(trustIdValue);
        $('#account_beneficiary_type').val(beneficiary_type);
        $('#account_relative_settlor').val(relative_which_settlor);
        $('#newAccountBeneficiary').modal('show');
    };
    $(document).ready(function() {
        $('#newAccountBeneficiaryForm').on('submit', function(e) {
            var $button = $('button[type="submit"]');
            e.preventDefault(); // prevent form from submitting the traditional way

            // $button.html($button.data('loading-text')).prop('disabled', true);
            // Clear previous errors
            $('input, select').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            let formData = $(this).serialize(); // serialize the form data

            $.ajax({
                url: "{{ route('whoget.add.new.beneficiary') }}", // your route here
                type: "POST",
                data: formData,
                success: function(response) {

                    // $button.html('Submit').prop('disabled', false);

                    if (response.status === 'success') {
                        toastr.info(
                        'beneficiary added successfully!'); // show success message
                        $('#newAccountBeneficiary').modal('hide');
                        $('#newAccountBeneficiary').find('input, select, textarea').val('');
                        console.log(response.data);

                        const beneficiaryName = response.data.beneficiary_name;
                        const beneficiaryId = response.data.id;
                        const beneficiary = response.data.relative_to_settlor;
                        let beneficiaryType = null;

                        if (beneficiary === '1') {

                            beneficiaryType = 'child';
                        } else {

                            beneficiaryType = 'other_beneficiary';
                        }

                        const beneficiaryRelativeSettlor = response.data
                            .relative_which_settlor;
                        const whoGetAccounts =
                        '{{ $whoGetAccounts }}'; // Ensure this is passed correctly

                        const newHtml = `
                            <input type="hidden" name="account_spouse_settlor_id[]">
                            <input type="hidden" name="account_beneficiary_id[]" value="${beneficiaryId}">
                            <input type="hidden" name="account_relationship_type[]" value="${beneficiaryType}">
                            <input type="hidden" name="account_relative_settlor[]" value="${beneficiaryRelativeSettlor}">
                            <div class="row childData">

                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Name</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control" name="account_beneficiary_name[]" value="${beneficiaryName}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="my-0 text-xs">
                                        ${whoGetAccounts === 'percentage_allocation' ? '% Gift' : 'Gift Amount'}
                                    </h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="number" class="form-control whogetAutoMobilesValidation"
                                            name="account_gift_amount[]"
                                            placeholder="Enter ${whoGetAccounts === 'percentage_allocation' ? '% Gift' : 'Gift Amount'}">
                                    </div>
                                </div>
                                 <div class="col-md-2 d-flex">
                                    <div class="ms-auto my-auto me-3" style="border: none;">
                                        <a href="javascript:;" class="removeInsuranceChild btn btn-sm btn-outline-danger">
                                            <i class="material-icons text-danger position-relative text-lg">delete</i> Delete
                                        </a>
                                    </div>
                                </div>
                                 ${
                                beneficiaryType === 'other_beneficiary'
                                    ? `
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control"
                                                name="account_contingent_beneficiary_name[]" placeholder="Name " required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">DOB</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control"
                                                name="account_contingent_beneficiary_dob[]" placeholder="DOB " required>
                                        </div>
                                    </div>`
                                    : `
                                    <input type="hidden" class="form-control"
                                        name="account_contingent_beneficiary_name[]">
                                    <input type="hidden" class="form-control"
                                        name="account_contingent_beneficiary_dob[]">
                                    `
                            }
                            </div>
                        `;

                        // Append the new HTML to the #newChild div
                        if (beneficiary === '1') {
                            $('#accountNewChild').append(newHtml);
                        }
                        // else if (beneficiary === '1' && beneficiaryRelativeSettlor ==='2') {

                        // $('#newChild2').append(newHtml);

                        // }
                        else if (beneficiary === '4') {

                            $('#accountNewOtherBeneficiary').append(newHtml);
                        }
                        // else if(beneficiary === '4' && beneficiaryRelativeSettlor ==='2'){

                        //  $('#newOtherBeneficiary2').append(newHtml);
                        // }
                    } else if (response.status === 'error') {

                        toastr.error(response.message)
                    }
                },
                error: function(response) {
                    if (response.status == 422) {

                        const message = response.responseJSON?.message ||
                            'An error occurred.';
                        $('.exist-name-error').text(message);
                    }
                    // $button.html('Submit').prop('disabled', false);
                    let errors = response.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        let input = $('[name="' + field + '"]');
                        input.addClass('is-invalid');
                        $.each(messages, function(index, message) {
                            input.after('<div class="invalid-feedback">' +
                                message + '</div>');
                        });
                    });
                }
            });
        });
    });
</script>
<script>
    SettlorNameText()
</script>
