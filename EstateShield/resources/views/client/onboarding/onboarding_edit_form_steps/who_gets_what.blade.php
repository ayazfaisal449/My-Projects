<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form action="" id="WhoGetWhatSubmit">
                {{-- <input type="hidden" class="form-control trustInput" value="0" name="trust_id"> --}}
                <input type="hidden" class="form-control" id="trustId" value="{{ $basicInfo->id }}" name="trust_id">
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
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm WhoGetRealEstate">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg whoValidationMessage1"
                        id=""></div>
                    <div class="col-12" id="customFieldsWhoGetRealEstate">
                    </div>
                    @if (sizeof($WhogetRealEstate) > 0)
                        @foreach ($WhogetRealEstate as $realesate)
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Select Realestate Asset<sup
                                                class="text-danger ">*</sup></h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <select id="mySelect"
                                                class="form-control selectpicker realEstatePicker whogetRealEstateValidation"
                                                name="realestate_id[]" required>
                                                <option value="#" disabled>Select Realestate Asset</option>
                                                @foreach ($trustRealEstate as $trustRealEstat)
                                                    <option value="{{ $trustRealEstat->id }}"
                                                        {{ $trustRealEstat->id == $realesate->realestate_id ? 'selected' : '' }}>
                                                        {{ $trustRealEstat->asset_realestate_address ?? '' }} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">% Gifted
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="10">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" min="0" class="form-control"
                                                name="realestate_gift_percentage[]"
                                                value="{{ $realesate->realestate_gift_percentage ?? '' }}"
                                                oninput="realestateGiftValidation(this)"
                                                placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc.">
                                        </div>
                                        <div class="errorMessage text-danger fw-bold"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Who Should Receive it?
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="29">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control NameDataList"
                                                name="realestate_reveiver_name[]"
                                                value="{{ $realesate->realestate_reveiver_name ?? '' }}"
                                                placeholder="Enter full legal name of the recipient"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Receiver DOB
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="29">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control "
                                                name="realestate_reveiver_dob[]" value="{{ $realesate->realestate_reveiver_dob ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="9">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control NameDataList NameDataList"
                                                name="realestate_contingent_beneficiary[]"
                                                placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                                                value="{{ $realesate->realestate_contingent_beneficiary ?? '' }}"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary DOB </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control "
                                                name="realestate_contingent_beneficiary_dob[]" value="{{ $realesate->realestate_contingent_beneficiary_dob ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="11">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <textarea class="form-control" rows="4" name="realestate_terms_conditions[]">{{ $realesate->realestate_terms_conditions ?? '' }}</textarea>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        @endforeach
                    @else
                    @endif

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
                    <div class="col-12" id="customFieldsWhoGetBusiness">
                    </div>
                    @if (sizeof($WhogetBusinessInterest) > 0)
                        @foreach ($WhogetBusinessInterest as $businessintrest)
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Select Business<sup class="text-danger ">*</sup></h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <select id="step2_business_name"
                                                class="form-control selectpicker businessAssetPicker whogetBusinessValidation"
                                                name="business_intrest_id[]" required>
                                                <option value="#" disabled>Select Business</option>
                                                @foreach ($trustBusinessIntrest as $trustBusiness)
                                                    <option value="{{ $trustBusiness->id }}"
                                                        {{ $trustBusiness->id == $businessintrest->business_intrest_id ? 'selected' : '' }}>
                                                        {{ $trustBusiness->asset_business_name ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">% Gifted
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="10">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" min="0" class="form-control"
                                                name="business_gift_percentage[]"
                                                placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc."
                                                value ="{{ $businessintrest->business_gift_percentage ?? '' }}"
                                                oninput="businessGiftValidation(this)">
                                        </div>
                                        <div class="errorMessage text-danger fw-bold"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Who Should Receive it?
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="29">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control NameDataList"
                                                name="business_receiver_name[]"
                                                value ="{{ $businessintrest->business_receiver_name ?? '' }}"
                                                placeholder="Enter full legal name of the recipient"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Receiver DOB </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control whogetRealEstateDisable "
                                                name="business_receiver_dob[]" value="{{ $businessintrest->business_receiver_dob ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="9">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control NameDataList"
                                                name="business_contingent_beneficiary[]"
                                                placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                                                value ="{{ $businessintrest->business_contingent_beneficiary ?? '' }}"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary DOB </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control "
                                                name="business_contingent_beneficiary_dob[]" value="{{ $businessintrest->business_contingent_beneficiary_dob ?? '' }}">
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="11">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <textarea class="form-control" rows="4" name="business_terms_conditions[]">{{ $businessintrest->business_terms_conditions ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else

                    @endif

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Life Insurance </b></p>
                        {{-- <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm WhoGetLifeInsurance">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a> --}}
                    </div>
                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg whoValidationMessage3"
                        id=""></div>
                    <div class="col-12" id="customFieldsWhoGetLifeInsurance">
                    </div>
                    @if (sizeof($WhogetLifeInsurance) > 0)
                        @foreach ($WhogetLifeInsurance as $lifeInsurance)
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Select Insurance Company<sup
                                                class="text-danger ">*</sup></h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <select id="step2_insurance_company"
                                                class="form-control selectpicker insuranceAssetPicker whogetInsuranceValidation"
                                                name="insurance_company_id[]" required>
                                                <option value="#" disabled>Select Insurance Company</option>
                                                @foreach ($trustLifeInsurance as $trustLife)
                                                    <option value="{{ $trustLife->id }}"
                                                        {{ $trustLife->id == $lifeInsurance->insurance_company_id ? 'selected' : '' }}>
                                                        {{ $trustLife->insurance_company_name ?? '' }}</option>
                                                @endforeach
                                                {{-- <option value="all" >Select All</option> --}}
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Who Should Receive it?
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="29">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control NameDataList"
                                                name="life_insurance_receiver[]"
                                                value="{{ $lifeInsurance->life_insurance_receiver ?? '' }}"
                                                placeholder="Enter full legal name of the recipient"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="9">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control NameDataList"
                                                name="insurance_contingent_beneficiary[]"
                                                placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                                                value="{{ $lifeInsurance->insurance_contingent_beneficiary ?? '' }}"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">% Gifted
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="10">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" min="0" class="form-control"
                                                name="insurance_gift_percentage[]"
                                                placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc."
                                                value="{{ $lifeInsurance->insurance_gift_percentage ?? '' }}"
                                                oninput="lifeinsuranceGiftValidation(this)">
                                        </div>
                                        <div class="errorMessage text-danger fw-bold"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="11">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <textarea class="form-control" rows="4" name="insurance_terms_conditions[]">{{ $lifeInsurance->insurance_terms_conditions ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else

                    @endif

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Financial Assets</b> (Bank Account,Brokerage Account,Retirement
                            Account,Annuities etc)</p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm WhoGetFinancialAssets">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="text-danger bolder text-center fw-bold fs-4 errorMsg whoValidationMessage4"
                        id=""></div>
                    <div class="col-12" id="customFieldsWhoGetFinancialAssets">
                    </div>
                    @if (sizeof($WhogetFinancialAsset) > 0)
                        @foreach ($WhogetFinancialAsset as $financialasset)
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Select Financial Institution<sup
                                                class="text-danger ">*</sup></h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <select id="step2_financial_institute"
                                                class="form-control whogetFinancialInstitute financialAssetPicker selectpicker"
                                                name="financial_institute_id[]">
                                                <option value="#" disabled>Select Financial Institution</option>
                                                @foreach ($trustFinancialAssets as $trustFinancial)
                                                    <option value="{{ $trustFinancial->id }}"
                                                        {{ $trustFinancial->id == $financialasset->financial_institute_id ? 'selected' : '' }}>
                                                        {{ $trustFinancial->financial_institute_name ?? '' }}</option>
                                                @endforeach
                                                {{-- <option value="all">Select All</option> --}}
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Who Should Receive it?
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="29">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control NameDataList"
                                                name="financial_assets_receiver[]"
                                                value="{{ $financialasset->financial_assets_receiver ?? '' }}"
                                                placeholder="Enter full legal name of the recipient"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Contingent Beneficiary
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="9">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control NameDataList"
                                                placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                                                value="{{ $financialasset->financial_contigent_beneficiary ?? '' }}"
                                                name="financial_contigent_beneficiary[]" oninput="NameDataList()"
                                                list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">% Gifted
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="10">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" min="0" class="form-control"
                                                value="{{ $financialasset->financial_gift_percentage ?? '' }}"
                                                name="financial_gift_percentage[]"
                                                oninput="financialAssetGiftValidation(this)"
                                                placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc.">
                                        </div>
                                        <div class="errorMessage text-danger fw-bold"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="11">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <textarea class="form-control" rows="4" name="financial_terms_conditions[]">{{ $financialasset->financial_terms_conditions ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else

                    @endif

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
                    @foreach ($WhogetAutoMobile as $Automobile)
                        <div class="col-12">
                            <div class="row">

                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs"> vehicle Make and Model<sup
                                            class="text-danger ">*</sup></h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control" name="automobile_asset_name[]"
                                            value="{{ $Automobile->automobile_asset_name ?? '' }}"
                                            placeholder="Model Year, Make, Model of vehicle " required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">vehicle Identification Number</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control whogetAutoMobilesValidation"
                                            name="vehicle_identification_number[]" value="{{ $Automobile->vehicle_identification_number ?? '' }}"
                                            placeholder="vehicle identification number ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Location</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control whogetAutoMobilesValidation"
                                            name="vehicle_location[]" value="{{ $Automobile->vehicle_location ?? '' }}"  placeholder="vehicle location ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Original Owner</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <label class="form-label">
                                        </label>
                                        <select class="form-control whogetAutoMobilesDisable relative_settlor_select"
                                            name="automobile_owner[]" required>
                                            <option value="#" selected disabled>Select Owner </option>
                                            <option value="1"
                                                {{ $Automobile->automobile_owner == '1' ? 'selected' : '' }}>
                                                {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                            </option>
                                            <option value="2"
                                                {{ $Automobile->automobile_owner == '2' ? 'selected' : '' }}
                                                class="healthcareSattlor2">
                                                {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                            <option value="both" class="healthcareSattlor2"
                                                {{ $Automobile->automobile_owner == 'both' ? 'selected' : '' }}>Both
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Who Should Receive It
                                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                            data-id="29">
                                            <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                        </button>
                                    </h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control NameDataList"
                                            name="automobile_asset_receiver[]"
                                            value="{{ $Automobile->automobile_asset_receiver ?? '' }}"
                                            placeholder="Enter full legal name of the recipient"
                                            oninput="NameDataList()" list="NameDataList">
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
                                        <input type="text" class="form-control NameDataList"
                                            name="automobile_asset_contingent_beneficiary[]"
                                            placeholder="Enter full legal name of the back-up recipient if your first choice dies first"
                                            value="{{ $Automobile->automobile_asset_contingent_beneficiary ?? '' }}"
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
                                        <input type="number" min="0" class="form-control"
                                            name="automobile_asset_gift_percentage[]"
                                            placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc."
                                            value="{{ $Automobile->automobile_asset_gift_percentage ?? '' }}"
                                            oninput="automobilesGiftValidation(this)">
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
                                        <textarea class="form-control" rows="4" name="automobile_terms_conditions[]">{{ $Automobile->automobile_terms_conditions ?? '' }}</textarea>
                                    </div>
                                </div>

                            </div>

                        </div>
                    @endforeach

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
                    @foreach ($WhogetHouseHold as $Household)
                        <div class="col-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Assets Description, Serial #,Location<sup
                                            class="text-danger ">*</sup></h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control whogetFurnitureValidation"
                                            name="household_asset_name[]"
                                            placeholder="e.g. china set located at 123 ABC Drive property"
                                            value="{{ $Household->household_asset_name ?? '' }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Original Owner</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <label class="form-label">
                                        </label>
                                        <select class="form-control whogetFurnitureDisable relative_settlor_select"
                                            name="household_owner[]" required>
                                            <option value="#" disabled>Select Owner </option>
                                            <option value="1"
                                                {{ $Household->household_owner == '1' ? 'selected' : '' }}>
                                                {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                            </option>
                                            <option value="2"
                                                {{ $Household->household_owner == '2' ? 'selected' : '' }}
                                                class="healthcareSattlor2">
                                                {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                            <option value="both" class="healthcareSattlor2"
                                                {{ $Household->household_owner == 'both' ? 'selected' : '' }}>Both
                                            </option>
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
                                            value="{{ $Household->household_asset_receiver ?? '' }}"
                                            placeholder="Enter full legal name of the recipient"
                                            oninput="NameDataList()" list="NameDataList">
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
                                            value="{{ $Household->household_asset_contigent_beneficiary ?? '' }}"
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
                                        <input type="number" min="0"
                                            class="form-control whogetFurnitureDisable"
                                            name="household_asset_gift_percentage[]"
                                            oninput="householdGiftValidation(this)"
                                            placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc."
                                            value="{{ $Household->household_asset_gift_percentage ?? '' }}">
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
                                        <textarea class="form-control whogetFurnitureDisable" rows="4" name="household_terms_conditions[]">{{ $Household->household_terms_conditions ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="button-row d-flex mt-4">
                        <div class="flex-grow-1">
                            <button class=" btn bg-gradient-light mb-0 js-btn-prev" type="button"
                                title="Prev">Prev</button>
                        </div>
                        <button class="btn  btn-primary btn-3d ms-auto  mb-0 me-3  btn-sm  save-only" type="submit"
                        title="Save Only" data-type="2">Save</button>
                        <button class="btn bg-gradient-warning mb-0 me-3 save-exist " type="submit"
                            title="Dashboard" data-type="0">Save & Exit</button>

                        <button class="btn btn-primary btn-3d btn-sm ms-auto ps-3 mb-0  save-next" type="submit"
                            title="Save & Next" data-type="1">Save & Next</button>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- *****----- Step 3 Who get What-----*******-->

<!--Add Real Estate  -->
<script>
    $(document).ready(function() {
        $(".WhoGetRealEstate").click(function() {

            $("#customFieldsWhoGetRealEstate").prepend(`<div class="row">
                <div class="col-md-12 d-flex mt-3">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeWhoTrustAsset btn btn-sm btn-outline-danger" id="customFieldsWhoGetRealEstate" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h6 class="my-0 text-xs">Select Real Estate<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                      <select id="mySelect" class="form-control selectpicker realEstatePicker whogetRealEstateValidation" name="realestate_id[]" required></select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">% Gifted<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="10">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control"
                            name="realestate_gift_percentage[]" oninput="realestateGiftValidation(this)" placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc." >
                    </div>
                    <div class="errorMessage text-danger fw-bold"></div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Who Should Receive it?<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="29">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="realestate_reveiver_name[]" placeholder="Enter full legal name of the recipient" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList">

                           </datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Receiver DOB</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control "
                            name="realestate_reveiver_dob[]" >
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Contingent Beneficiary<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="realestate_contingent_beneficiary[]" placeholder="Enter full legal name of the back-up recipient if your first choice dies first" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                 <div class="col-md-6">
                    <h6 class="my-0 text-xs">Contingent Beneficiary DOB </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control "
                            name="realestate_contingent_beneficiary_dob[]" >
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <textarea class="form-control" rows="4" name="realestate_terms_conditions[]"></textarea>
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
        });
        $(document).on('click', ".removeWhoTrustAsset", function() {

            //open swal model
            // let name = $(this).parent().parent().parent().parent().find('#getWhoTrustName').val();
            let name = 'real estate';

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
                    whoRealestateValidateDropdowns();
                }
            })

            //end swal
        })
    });
</script>
<!--Add Who Get What Business Intrest  -->
<script>
    $(document).ready(function() {


        $(".WhoGetBusinessInterest").click(function() {
            let business_namelist = $('#step2_business_name').html();
            $("#customFieldsWhoGetBusiness").prepend(`<div class="row">
                <div class="col-md-12 d-flex mt-3">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeWhoBusinessAsset btn btn-sm btn-outline-danger" id="customFieldsWhoGetBusiness" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h6 class="my-0 text-xs">Select Business<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <label class="form-label">
                        </label>
                      <select id="step2_business_name" class="form-control selectpicker businessAssetPicker whogetBusinessValidation" name="business_intrest_id[]" required></select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Who Should Receive it?<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="29">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="business_receiver_name[]" placeholder="Enter full legal name of the recipient" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Contingent Beneficiary<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="business_contingent_beneficiary[]"placeholder="Enter full legal name of the back-up recipient if your first choice dies first" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">% Gifted<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="10">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control"
                            name="business_gift_percentage[]" oninput="businessGiftValidation(this)" placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc." >
                    </div>
                    <div class="errorMessage text-danger fw-bold"></div>
                </div>
                 <div class="col-md-6">
                    <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <textarea class="form-control" rows="4" name="business_terms_conditions[]"></textarea>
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
        });
        $(document).on('click', ".removeWhoBusinessAsset", function() {

            //open swal model
            // let name = $(this).parent().parent().parent().parent().find('#getWhoBusinessName').val();
            let name = 'business';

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
                    whoBusinessValidateDropdowns();
                }
            })

            //end swal
        })
    });
</script>

<!--Add Who Get What Life Insurance  -->
<script>
    $(document).ready(function() {

        $(".WhoGetLifeInsurance").click(function() {

            let insurance_company_list = $('#step2_insurance_company').html();
            $("#customFieldsWhoGetLifeInsurance").prepend(`<div class="row">
                <div class="col-md-12 d-flex mt-3">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeWhoInsuranceAsset btn btn-sm btn-outline-danger" id="customFieldsWhoGetLifeInsurance" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h6 class="my-0 text-xs">Select Insurance Company<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                       <select id="step2_insurance_company" class="form-control selectpicker insuranceAssetPicker whogetInsuranceValidation" name="insurance_company_id[]" required></select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Who Should Receive it?<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="29">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="life_insurance_receiver[]" placeholder="Enter full legal name of the recipient" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Contingent Beneficiary<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="insurance_contingent_beneficiary[]" placeholder="Enter full legal name of the back-up recipient if your first choice dies first" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">% Gifted<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="10">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control"
                            name="insurance_gift_percentage[]" oninput="lifeinsuranceGiftValidation(this)" placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc." >
                    </div>
                    <div class="errorMessage text-danger fw-bold"></div>
                </div>
                 <div class="col-md-6">
                    <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <textarea class="form-control" rows="4" name="insurance_terms_conditions[]"></textarea>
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
        });
        $(document).on('click', ".removeWhoInsuranceAsset", function() {

            //open swal model
            // let name = $(this).parent().parent().parent().parent().find('#getWhoInsuranceName').val();
            let name = 'life insurance asset';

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
                    whoInsurancesValidateDropdowns();
                }
            })

            //end swal
        })
    });
</script>
<!--Add Who Get What Financial Assets   -->
<script>
    $(document).ready(function() {

        $(".WhoGetFinancialAssets").click(function() {
            $("#customFieldsWhoGetFinancialAssets").prepend(
                `<div class="row">
                <div class="col-md-12 d-flex mt-3">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeWhoFinancialAsset btn btn-sm btn-outline-danger" id="customFieldsWhoGetFinancialAssets" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h6 class="my-0 text-xs">Select Financial Institute<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                       <select id="step2_financial_institute"  class="form-control whogetFinancialInstitute financialAssetPicker selectpicker" name="financial_institute_id[]"></select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Who Should Receive it?<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="29">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="financial_assets_receiver[]" placeholder="Enter full legal name of the recipient" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList">

                            </datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Contingent Beneficiary<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="financial_contigent_beneficiary[]" placeholder="Enter full legal name of the back-up recipient if your first choice dies first" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">% Gifted<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="10">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control"
                            name="financial_gift_percentage[]"  oninput="financialAssetGiftValidation(this)" placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc." >
                    </div>
                    <div class="errorMessage text-danger fw-bold"></div>
                </div>
                 <div class="col-md-6">
                    <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="11">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <textarea class="form-control" rows="4" name="financial_terms_conditions[]"></textarea>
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
        });
        $(document).on('click', ".removeWhoFinancialAsset", function() {

            //open swal model
            // let name = $(this).parent().parent().parent().parent().find('#getWhoFinancialName').val();
            let name = 'financial asset';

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
                    whoFinancialsValidateDropdowns();
                }
            })

            //end swal
        })
    });
</script>

<!--Add Who Get What Auto Mobiles Assets   -->
<script>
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
                            <datalist id="NameDataList"></datalist>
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
                    <h6 class="my-0 text-xs">Who Should Receive it? <sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="29">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList"
                            name="household_asset_receiver[]" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Contingent Beneficiary<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList" name="household_asset_contigent_beneficiary[]"placeholder="Enter full legal name of the back-up recipient if your first choice dies first" oninput="NameDataList()" list="NameDataList">
                        <datalist id="NameDataList"></datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">% Gifted<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control"  oninput="householdGiftValidation(this)" name="household_asset_gift_percentage[]" placeholder="Enter % of this asset the recipient should receive e.g. 10% or 100% etc."  >
                    </div>
                    <div class="errorMessage text-danger fw-bold"></div>
                </div>
                 <div class="col-md-6">
                    <h6 class="my-0 text-xs">Special Gift Terms/Conditions
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="9">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <textarea class="form-control" rows="4" name="household_terms_conditions[]"></textarea>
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
{{-- <script src="{{ asset('js/whoget-dropdown-validation.js') }}"></script> --}}
<script>

    function estateAssetsDropdown(select, type) {
        select.innerHTML = ''; // Clear the existing options
        let trustId = document.getElementById('trustId').value;

        // Fetch and load new options
        $.ajax({
            method: "get",
            url: "/estate/assets/dropdown/" + type,
            data: { trustId: trustId },
            success: function(data) {
                select.innerHTML = data; // Append the new options to the select element

                // If using a select picker, refresh it
                if ($(select).hasClass('selectpicker')) {
                    $(select).selectpicker('refresh');
                }

                // Focus and open the select element with a slight delay
                setTimeout(function() {
                    $(select).selectpicker('toggle');
                }, 100); // Adjust the delay time as needed
            },
            error: function(xhr, status, error) {
                console.error('Error fetching options:', error);
            }
        });
    }

    // Event listener for the focus event to load options
    document.addEventListener('focusin', function(event) {
        if (event.target.matches('.realEstatePicker')) {
            estateAssetsDropdown(event.target, 1); // Pass the clicked element and type
        }
    });

    // Event delegation for change event to validate
    document.addEventListener('change', function(event) {
        if (event.target.matches('.realEstatePicker')) {
            whoRealestateValidateDropdowns(); // Call the onchange validation function
        }
    });

    // Validation function
    function whoRealestateValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='realestate_id[]']");
        var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
        var selectedValues = [];
        var validationMessage = '';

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
    }

    // function realestateGiftValidation(e) {
    //         var inputValue = $(e).val();
    //         // Validate input value
    //         if (inputValue < 100) {
    //             $(e).parent().next().html('Value must be at least 100');
    //         } else {
    //             $(e).parent().next().html('');
    //         }
    //     }


        //Business
        // Function to load options for business assets
    function businessAssetsDropdown(select, type) {
        console.log('onclick');

        select.innerHTML = ''; // Clear the existing options
        let trustId = document.getElementById('trustId').value;

        // Fetch and load new options
        $.ajax({
            method: "get",
            url: "/estate/assets/dropdown/" + type,
            data: { trustId: trustId },
            success: function(data) {
                select.innerHTML = data; // Append the new options to the select element

                // If using a select picker, refresh it
                if ($(select).hasClass('selectpicker')) {
                    $(select).selectpicker('refresh');
                }

                // Focus and open the select element with a slight delay
                setTimeout(function() {
                    $(select).selectpicker('toggle');
                }, 100); // Adjust the delay time as needed
            },
            error: function(xhr, status, error) {
                console.error('Error fetching options:', error);
            }
        });
    }

    // Event listener for the focus event to load options
    document.addEventListener('focusin', function(event) {
        if (event.target.matches('.businessAssetPicker')) {
            businessAssetsDropdown(event.target, 2); // Pass the clicked element and type
        }
    });

    // Event delegation for change event to validate
    document.addEventListener('change', function(event) {
        if (event.target.matches('.businessAssetPicker')) {
            whoBusinessValidateDropdowns(); // Call the onchange validation function
        }
    });

    // Validation function
    function whoBusinessValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='business_intrest_id[]']");
        var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
        var selectedValues = [];
        var validationMessage = '';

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
    }
    // function businessGiftValidation(e) {
    //         var inputValue = $(e).val();
    //         // Validate input value
    //         if (inputValue < 100) {
    //             $(e).parent().next().html('Value must be at least 100');
    //         } else {
    //             $(e).parent().next().html('');
    //         }
    //     }

        //insurance function
        // Function to load options for insurance assets
    function insuranceAssetsDropdown(select, type) {
        console.log('onclick');

        select.innerHTML = ''; // Clear the existing options
        let trustId = document.getElementById('trustId').value;

        // Fetch and load new options
        $.ajax({
            method: "get",
            url: "/estate/assets/dropdown/" + type,
            data: { trustId: trustId },
            success: function(data) {
                select.innerHTML = data; // Append the new options to the select element

                // If using a select picker, refresh it
                if ($(select).hasClass('selectpicker')) {
                    $(select).selectpicker('refresh');
                }

                // Focus and open the select element with a slight delay
                setTimeout(function() {
                    $(select).selectpicker('toggle');
                }, 100); // Adjust the delay time as needed
            },
            error: function(xhr, status, error) {
                console.error('Error fetching options:', error);
            }
        });
    }

    // Event listener for the focus event to load options
    document.addEventListener('focusin', function(event) {
        if (event.target.matches('.insuranceAssetPicker')) {
            insuranceAssetsDropdown(event.target, 3); // Pass the clicked element and type
        }
    });

    // Event delegation for change event to validate
    document.addEventListener('change', function(event) {
        if (event.target.matches('.insuranceAssetPicker')) {
            whoInsurancesValidateDropdowns(); // Call the onchange validation function
        }
    });

    // Validation function
    function whoInsurancesValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='insurance_company_id[]']");
        var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected insurance company is already chosen in another dropdown.';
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
    }
    // function lifeinsuranceGiftValidation(e) {
    //         var inputValue = $(e).val();
    //         // Validate input value
    //         if (inputValue < 100) {
    //             $(e).parent().next().html('Value must be at least 100');
    //         } else {
    //             $(e).parent().next().html('');
    //         }
    //     }

        //financial functions
        // Function to load options for financial assets
    function financialAssetsDropdown(select, type) {
        console.log('onclick');

        select.innerHTML = ''; // Clear the existing options
        let trustId = document.getElementById('trustId').value;

        // Fetch and load new options
        $.ajax({
            method: "get",
            url: "/estate/assets/dropdown/" + type,
            data: { trustId: trustId },
            success: function(data) {
                select.innerHTML = data; // Append the new options to the select element

                // If using a select picker, refresh it
                if ($(select).hasClass('selectpicker')) {
                    $(select).selectpicker('refresh');
                }

                // Focus and open the select element with a slight delay
                setTimeout(function() {
                    $(select).selectpicker('toggle');
                }, 100); // Adjust the delay time as needed
            },
            error: function(xhr, status, error) {
                console.error('Error fetching options:', error);
            }
        });
    }

    // Event listener for the focus event to load options
    document.addEventListener('focusin', function(event) {
        if (event.target.matches('.financialAssetPicker')) {
            financialAssetsDropdown(event.target, 4); // Pass the clicked element and type
        }
    });

    // Event delegation for change event to validate
    document.addEventListener('change', function(event) {
        if (event.target.matches('.financialAssetPicker')) {
            whoFinancialsValidateDropdowns(); // Call the onchange validation function
        }
    });

    // Validation function
    function whoFinancialsValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='financial_institute_id[]']");
        var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected financial institution is already chosen in another dropdown.';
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
    }
    // function financialAssetGiftValidation(e) {
    //         var inputValue = $(e).val();
    //         // Validate input value
    //         if (inputValue < 100) {
    //             $(e).parent().next().html('Value must be at least 100');
    //         } else {
    //             $(e).parent().next().html('');
    //         }
    //     }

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
