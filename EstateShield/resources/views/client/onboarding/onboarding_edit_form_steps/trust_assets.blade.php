<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form action="" id="TrustAssetsSubmit">
                {{-- <input type="hidden" class="form-control trustInput" value="0" name="trust_id"> --}}
                <input type="hidden" class="form-control" id="addingInput" value="{{ $basicInfo->id }}" name="trust_id">
                <div class="row mt-3">
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Purpose:</b></p>
                        <p>To gain a holistic view of the current assets that would be included
                            in your estate, their values and probate status.</p>
                    </div>
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Background:</b></p>
                        <p>When planning your estate, you need to start by having a clear
                            picture of your property. It is important to take into account
                            whether property is probate property or non-probate property. This
                            determines whether you control the distribution of your assets or if
                            a court will.
                            <br><br>
                            Consult with your estate attorney on how best to protect your
                            assets and control their distribution. In some cases, using
                            beneficiary designations is appropriate and in others,
                            retitling the assets in the name of a trust would be
                            appropriate, among other measures. Consult with your
                            attorney to determine what is best for your particular
                            circumstances.
                        </p>
                    </div>
                    <div class="col-12">
                        <p class="mb-1 navycolor"><b>Instruction:</b></p>
                        <p>List your assets below. Depending on the type of ownership of each
                            asset, you will learn whether it is generally subject to probate
                            court or not. Consult with your estate attorney on the appropriate
                            legal measures to protect your assets and control their
                            distribution.</p>
                    </div>

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>

                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Real Estate</b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="18">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>
                        <a href="javascript:;" class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm RealEstate">
                            <i class="material-icons t position-relative text-lg">add</i> Add More
                        </a>
                    </div>
                    <div class="col-12" id="customFieldsRealEstate">
                    </div>
                    @if ($trustRealEstate)
                        <div class="col-12">

                            @foreach ($trustRealEstate as $key => $realestate)
                                <input type="hidden" class="form-control" name="asset_unique_id[]"
                                    value="{{ $realestate->asset_unique_id ?? '\Illuminate\Support\Str::random(4) . rand(100000, 999999)' }}"
                                    readonly>
                                <div class="row probate-set">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Physical Address<sup class="text-danger ">*</sup></h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="hidden" value="{{ $realestate->id ?? '' }}"
                                                name="asset_real_estate_id[]">
                                            <input type="text" class="form-control usersAddressList"
                                                value="{{ $realestate->asset_realestate_address ?? '' }}"
                                                name="asset_realestate_address[]"
                                                placeholder="Street Address, City, State, Zip Code" required
                                                oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                            <datalist id="backupUsersAddressList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">How is property owned

                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="19">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">

                                            <select id="" class="form-control probateType"
                                                name="realestate_property_owned[]" onchange="propertyOwnership(this)">
                                                <option value="#" disabled>How is property owned</option>
                                                <option value="1"
                                                    {{ $realestate->realestate_property_owned == '1' ? 'selected' : '' }}>
                                                    Community Property with Survivorship Rights </option>
                                                <option value="3"
                                                    {{ $realestate->realestate_property_owned == '3' ? 'selected' : '' }}>
                                                    Individual/Sole ownership </option>
                                                <option value="4"
                                                    {{ $realestate->realestate_property_owned == '4' ? 'selected' : '' }}>
                                                    Joint Ownership </option>
                                                <option value="6"
                                                    {{ $realestate->realestate_property_owned == '6' ? 'selected' : '' }}>
                                                    Tenancy In Common</option>
                                                <option value="7"
                                                    {{ $realestate->realestate_property_owned == '7' ? 'selected' : '' }}>
                                                    Tenants by Entirety </option>
                                                <option value="8"
                                                    {{ $realestate->realestate_property_owned == '8' ? 'selected' : '' }}>
                                                    Trust</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Property ID Number
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="21">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" value="{{ $realestate->realestate_id_number ?? '' }}"
                                                class="form-control realestateDisable" name="realestate_id_number[]"
                                                placeholder="Enter Property Tax ID Number">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Which Creator Owns It

                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="40">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label">
                                            </label>
                                            <select class="form-control realestateDisable relative_settlor_select "
                                                name="realestate_entity_owned[]" required
                                                id="relativeSettlorSelectRealEstate">
                                                <option value="#" selected disabled>Select Owner </option>
                                                <option value="1"
                                                    {{ $realestate->realestate_entity_owned == '1' ? 'selected' : '' }}>
                                                    {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                </option>
                                                <option value="2"
                                                    {{ $realestate->realestate_entity_owned == '2' ? 'selected' : '' }}
                                                    class="healthcareSattlor2">
                                                    {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                <option value="both" class="healthcareSattlor2"
                                                    {{ $realestate->realestate_entity_owned == 'both' ? 'selected' : '' }}>
                                                    Both
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Estimate Value

                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="20">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" min="0"
                                                class="form-control probateCalculate estimateValue"
                                                value="{{ is_numeric($realestate->realestate_estimated) ? number_format($realestate->realestate_estimated, 2) : '' }}"
                                                name="realestate_estimated[]"
                                                placeholder="Enter numerical values only">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">% Ownership

                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                                data-id="25">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number"
                                                class="form-control probateCalculate estimateValue realestateDisable"
                                                name="realestate_ownership_percentage[]" value="{{$realestate->realestate_ownership_percentage??''  }}" placeholder="Enter the % of the real estate John Doe Owns">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Asset Type</h6>
                                            <div class="input-group input-group-outline mb-3">

                                                <p class="pt-4"><span>Asset Type?</span>
                                                    <label
                                                        class="propertyAssetTrust {{ $realestate->realestate_asset_type == '1' ? '' : 'd-none' }}">
                                                        <input type="radio"
                                                            name="realestate_asset_type[{{ $key }}]"
                                                            value="1" class="ms-5 me-2 d-none "
                                                            id="trustPropertyAsset"
                                                            {{ $realestate->realestate_asset_type == '1' ? 'checked' : '' }} />Trust
                                                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                            id="" data-id="7">
                                                            <i class="fa fa-question-circle fs-5"
                                                                aria-hidden="true"></i>
                                                        </button>
                                                    </label>
                                                    <label
                                                        class="propertyAssetNontrust {{ $realestate->realestate_asset_type == '2' ? '' : 'd-none' }}">
                                                        <input type="radio"
                                                            name="realestate_asset_type[{{ $key }}]"
                                                            value="2" class="ms-2 me-3 d-none "
                                                            id="NontrustPropertyAsset"
                                                            {{ $realestate->realestate_asset_type == '2' ? 'checked' : '' }} />Non-Trust
                                                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                            id="" data-id="8">
                                                            <i class="fa fa-question-circle fs-5"
                                                                aria-hidden="true"></i>
                                                        </button>
                                                    </label>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="pt-4"><span>Subject to probate?
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="6">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                                <label
                                                    class="account_typeYes  {{ $realestate->realestate_probate == '1' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        {{ $realestate->realestate_probate == '1' ? 'checked' : '' }}
                                                        name="realestate_probate[{{ $key }}]" value="1"
                                                        id="account_typeYes"
                                                        class="d-none ms-5 me-2 probateType" />Yes
                                                </label>
                                                <label
                                                    class="account_typeNo {{ $realestate->realestate_probate == '0' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        {{ $realestate->realestate_probate == '0' ? 'checked' : '' }}
                                                        name="realestate_probate[{{ $key }}]" value="0"
                                                        id ="account_typeNo" class="d-none ms-2 me-3 probateType" />No
                                                </label>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <div class=" ms-auto my-auto  me-3" style="border: none;">

                                            <a href="javascript:void(0)"
                                                class="deleteAsset btn btn-sm btn-outline-danger"
                                                onclick="deleteAssets({{ $realestate->id }}, 1, this)">
                                                <i
                                                    class="material-icons text-danger position-relative text-lg">delete</i>
                                                Delete</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>



                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Business Interest</b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm BusinessInterest">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12" id="customFieldsBusinessInterest">
                    </div>
                    @if ($trustBusinessIntrest)
                        <div class="col-12">
                            @foreach ($trustBusinessIntrest as $key => $businessintrest)
                                <input type="hidden" class="form-control" name="business_unique_id[]"
                                    value="{{ $businessintrest->business_unique_id ?? '\Illuminate\Support\Str::random(4) . rand(100000, 999999)' }}"
                                    readonly>
                                <div class="row probate-set">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Name of Business<sup class="text-danger ">*</sup>
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="22">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="hidden" value="{{ $businessintrest->id ?? '' }}"
                                                name="asset_business_id[]">
                                            <input type="text" class="form-control BusinessDataList"
                                                value="{{ $businessintrest->asset_business_name ?? '' }}"
                                                name="asset_business_name[]" placeholder="e.g. ABC Sales, LLC"
                                                required oninput="BusinessDataList()" list="BusinessDataList">
                                            <datalist id="BusinessDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">How Is Your Interest In The Business Owned
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="23">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <select id="" class="form-control probateType"
                                                name="asset_business_owned[]" onchange="businessOwned(this)">
                                                <option value="#" selected disabled>How Is Your Interest In The
                                                    Business Owned</option>
                                                <option value="1"
                                                    {{ $businessintrest->asset_business_owned == '1' ? 'selected' : '' }}>
                                                    By a Corporation </option>
                                                <option value="2"
                                                    {{ $businessintrest->asset_business_owned == '2' ? 'selected' : '' }}>
                                                    By an Individual or Sole Proprietor</option>
                                                <option value="3"
                                                    {{ $businessintrest->asset_business_owned == '3' ? 'selected' : '' }}>
                                                    By a Limited Liability Company</option>
                                                <option value="4"
                                                    {{ $businessintrest->asset_business_owned == '4' ? 'selected' : '' }}>
                                                    Joint Ownership or Partnership</option>
                                                <option value="5"
                                                    {{ $businessintrest->asset_business_owned == '5' ? 'selected' : '' }}>
                                                    By a Trust</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Which Creator Owns It

                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="24">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        {{-- <div class="input-group input-group-outline mb-3">
                                            <input type="text"
                                                class="form-control whogetBusinessDisable NameDataList"
                                                name="business_entity_owns[]"
                                                value ="{{ $businessintrest->business_entity_owns ?? '' }}"
                                                placeholder="e.g. John Doe, John Doe & Jane Doe, Doe Trust, Doe Parent Company"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div> --}}
                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label">
                                            </label>
                                            <select
                                                class="form-control businessNameValidation relative_settlor_select "
                                                name="business_entity_owns[]" required
                                                id="relativeSettlorSelectBusiness">
                                                <option value="#" selected disabled>Select Owner </option>
                                                <option value="1"
                                                    {{ $businessintrest->business_entity_owns == '1' ? 'selected' : '' }}>
                                                    {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                </option>
                                                <option value="2"
                                                    {{ $businessintrest->business_entity_owns == '2' ? 'selected' : '' }}
                                                    class="healthcareSattlor2">
                                                    {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                <option value="both" class="healthcareSattlor2"
                                                    {{ $businessintrest->business_entity_owns == 'both' ? 'selected' : '' }}>
                                                    Both
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">% Ownership
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="25">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" min="0" class="form-control"
                                                value="{{ $businessintrest->asset_business_ownership ?? '' }}"
                                                name="asset_business_ownership[]"
                                                placeholder="Enter the % of the business John Doe Owns" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Estimated Value
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id=""data-id="26">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" min="0"
                                                class="form-control probateCalculate estimateValue"
                                                   value="{{ is_numeric($businessintrest->asset_business_estimated) ? number_format($businessintrest->asset_business_estimated, 2) : '' }}"
                                                name="asset_business_estimated[]"
                                                placeholder="Enter numerical values only">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="pt-4"><span>Asset Type?</span>
                                                <label
                                                    class="BusinessTrustAsset {{ $businessintrest->business_asset_type == '1' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        name="business_asset_type[{{ $key }}]"
                                                        value="1" class="ms-5 me-2 d-none "
                                                        id="trustBusinessAsset"
                                                        {{ $businessintrest->business_asset_type == '1' ? 'checked' : '' }} />Trust
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="7">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </label>
                                                <label
                                                    class="BusinessNonTrustAsset {{ $businessintrest->business_asset_type == '2' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        name="business_asset_type[{{ $key }}]"
                                                        value="2" class="ms-2 me-3 d-none  "
                                                        id="NontrustBusinessAsset"
                                                        {{ $businessintrest->business_asset_type == '2' ? 'checked' : '' }} />Non-Trust
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="8">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="pt-4"><span>Subject to probate?
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="6">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                                <label
                                                    class=" account_typeYes {{ $businessintrest->assets_business_probate == '1' ? '' : 'd-none' }} ">
                                                    <input type="radio"
                                                        {{ $businessintrest->assets_business_probate == '1' ? 'checked' : '' }}
                                                        name="assets_business_probate[{{ $key }}]"
                                                        value="1" id="account_typeYes"
                                                        class="ms-5 me-2 d-none probateType" />Yes
                                                </label>
                                                <label
                                                    class="account_typeNo {{ $businessintrest->assets_business_probate == '0' ? '' : 'd-none' }} ">
                                                    <input type="radio"
                                                        {{ $businessintrest->assets_business_probate == '0' ? 'checked' : '' }}
                                                        name="assets_business_probate[{{ $key }}]"
                                                        value="0" id="account_typeNo"
                                                        class="ms-2 me-3 d-none probateType" />No
                                                </label>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <div class=" ms-auto my-auto  me-3" style="border: none;">

                                            <a href="javascript:void(0)"
                                                class="deleteAsset btn btn-sm btn-outline-danger"
                                                onclick="deleteAssets({{ $businessintrest->id }}, 2, this)">
                                                <i
                                                    class="material-icons text-danger position-relative text-lg">delete</i>
                                                Delete</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>

                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Life Insurance </b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm LifeInsurance">
                            <i class="material-icons t position-relative text-lg">add</i> Add More
                        </a>
                    </div>
                    <div class="col-12" id="customFieldsLifeInsurance">
                    </div>
                    @if ($trustLifeInsurance)
                        <div class="col-12">
                            @foreach ($trustLifeInsurance as $key => $lifeinsurance)
                                <input type="hidden" class="form-control" name="insurance_unique_id[]"
                                    value="{{ $lifeinsurance->insurance_unique_id ?? '\Illuminate\Support\Str::random(4) . rand(100000, 999999)' }}"
                                    readonly>
                                <div class="row probate-set">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Insurance Company<sup class="text-danger ">*</sup>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="hidden" value="{{ $lifeinsurance->id ?? '' }}"
                                                name="insurance_id[]">
                                            <input type="text" class="form-control InsuranceCompanyDataList"
                                                value="{{ $lifeinsurance->insurance_company_name ?? '' }}"
                                                name="insurance_company_name[]" placeholder="e.g. ABC Insurance Co."
                                                oninput="InsuranceCompanyDataList()" list="InsuranceCompanyDataList">
                                            <datalist id="InsuranceCompanyDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Type of Beneficiary
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="41">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>

                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label"> </label>
                                            <select class="form-control probateType"
                                                name="insurance_beneficiary_type[]" onchange="beneficiaryType(this)">
                                                <option value="#" disabled>Type of Beneficiary</option>
                                                <option value="1"
                                                    {{ $lifeinsurance->insurance_beneficiary_type == '1' ? 'selected' : '' }}>
                                                    Life insurance with you or your estate as the beneficiary</option>
                                                <option value="2"
                                                    {{ $lifeinsurance->insurance_beneficiary_type == '2' ? 'selected' : '' }}>
                                                    Life insurance that lists someone else, other than you, as the
                                                    beneficiary</option>
                                                <option value="3"
                                                    {{ $lifeinsurance->insurance_beneficiary_type == '3' ? 'selected' : '' }}>
                                                    Life insurance that lists a trust/business as the beneficiary
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Policy Number</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control"
                                                value="{{ $lifeinsurance->insurance_policy_number ?? '' }}"
                                                name="insurance_policy_number[]" placeholder="e.g. 123456-789">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Death Benefit

                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id=""data-id="42">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>

                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" min="0"
                                                class="form-control probateCalculate estimateValue"
                                                 value="{{ is_numeric($lifeinsurance->insurance_death_benefit) ? number_format($lifeinsurance->insurance_death_benefit, 2) : '' }}"
                                                name="insurance_death_benefit[]"
                                                placeholder="Enter amount of insurance coverage">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Which Creator Owns It
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="27">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        {{-- <div class="input-group input-group-outline mb-3">
                                            <input type="text"
                                                class="form-control whogetInsuranceDisable NameDataList"
                                                name="insurance_entity_owns[]"
                                                placeholder="Enter First Middle Last name"
                                                value="{{ $lifeinsurance->insurance_entity_owns ?? '' }}"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div> --}}
                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label">
                                            </label>
                                            <select
                                                class="form-control insuranceCompanyDisable relative_settlor_select "
                                                name="insurance_entity_owns[]" required id="relativeSettlorInsurance">
                                                <option value="#" selected disabled>Select Owner </option>
                                                <option value="1"
                                                    {{ $lifeinsurance->insurance_entity_owns == '1' ? 'selected' : '' }}>
                                                    {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                </option>
                                                <option value="2"
                                                    {{ $lifeinsurance->insurance_entity_owns == '2' ? 'selected' : '' }}
                                                    class="healthcareSattlor2">
                                                    {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                <option value="both" class="healthcareSattlor2"
                                                    {{ $lifeinsurance->insurance_entity_owns == 'both' ? 'selected' : '' }}>
                                                    Both
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Name of Person Who Is Insured
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id="" data-id="28">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" min="0"
                                                value="{{ $lifeinsurance->insurance_insured_person ?? '' }}"
                                                class="form-control insuranceCompanyDisable NameDataList"
                                                name="insurance_insured_person[]"
                                                placeholder="Enter First Middle Last name" oninput="NameDataList()"
                                                list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="pt-4"><span>Asset Type?</span>
                                                <label
                                                    class="insuranceTrustAsset {{ $lifeinsurance->lifeinsurance_asset_type == '1' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        name="lifeinsurance_asset_type[{{ $key }}]"
                                                        value="1" class="ms-5 me-2 d-none  "
                                                        id="trustInsuranceAsset"
                                                        {{ $lifeinsurance->lifeinsurance_asset_type == '1' ? 'checked' : '' }} />Trust
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="7">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </label>
                                                <label
                                                    class="insuranceNonTrustAsset {{ $lifeinsurance->lifeinsurance_asset_type == '2' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        name="lifeinsurance_asset_type[{{ $key }}]"
                                                        value="2" class="ms-2 me-3 d-none  "
                                                        id="NontrustInsuranceAsset"
                                                        {{ $lifeinsurance->lifeinsurance_asset_type == '2' ? 'checked' : '' }} />Non-Trust
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="8">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="pt-4"><span>Subject to probate?
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="6">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                                <label
                                                    class=" account_typeYes {{ $lifeinsurance->life_insurance_probate == '1' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        {{ $lifeinsurance->life_insurance_probate == '1' ? 'checked' : '' }}
                                                        name="life_insurance_probate[{{ $key }}]"
                                                        value="1" id="account_typeYes"
                                                        class="d-none ms-5 me-2 probateType" />Yes
                                                </label>
                                                <label
                                                    class=" account_typeNo {{ $lifeinsurance->life_insurance_probate == '0' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        {{ $lifeinsurance->life_insurance_probate == '0' ? 'checked' : '' }}
                                                        name="life_insurance_probate[{{ $key }}]"
                                                        value="0" id="account_typeNo"
                                                        class="d-none ms-2 me-3 probateType" />No
                                                </label>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <div class=" ms-auto my-auto  me-3" style="border: none;">

                                            <a href="javascript:void(0)"
                                                class="deleteAsset btn btn-sm btn-outline-danger"
                                                onclick="deleteAssets({{ $lifeinsurance->id }}, 3, this)">
                                                <i
                                                    class="material-icons text-danger position-relative text-lg">delete</i>
                                                Delete</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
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
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm FinancialAssets">
                            <i class="material-icons t position-relative text-lg">add</i> Add More
                        </a>
                    </div>
                    <div class="col-12" id="customFieldsFinancialAssets">
                    </div>
                    @if ($trustFinancialAssets)
                        <div class="col-12">
                            @foreach ($trustFinancialAssets as $key => $financialAssets)
                                <input type="hidden" class="form-control" name="financial_unique_id[]"
                                    value="{{ $financialAssets->financial_unique_id ?? '\Illuminate\Support\Str::random(4) . rand(100000, 999999)' }}"
                                    readonly>
                                <div class="row probate-set">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Name Of Financial Institution<sup
                                                class="text-danger ">*</sup></h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="hidden" value="{{ $financialAssets->id ?? '' }}"
                                                name="financial_asset_id[]">
                                            <input type="text" class="form-control bankNameDataList"
                                                value="{{ $financialAssets->financial_institute_name ?? '' }}"
                                                name="financial_institute_name[]" placeholder="e.g. ABC Bank" required
                                                oninput="bankNameDataList()" list="bankNameDataList">
                                            <datalist id="bankNameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Type of Account</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label"></label>
                                            <select class="form-control probateType" onchange="accoountType(this)"
                                                name="financial_account_type[]">
                                                <option disabled>Type of Account</option>
                                                <option value="2"
                                                    {{ $financialAssets->financial_account_type == '2' ? 'selected' : '' }}>
                                                    Account with payable on death or transfer on death beneficiaries
                                                </option>
                                                <option value="3"
                                                    {{ $financialAssets->financial_account_type == '3' ? 'selected' : '' }}>
                                                    Individual</option>
                                                <option value="4"
                                                    {{ $financialAssets->financial_account_type == '4' ? 'selected' : '' }}>
                                                    Investment/Retirement Account with beneficiaries</option>
                                                <option value="5"
                                                    {{ $financialAssets->financial_account_type == '5' ? 'selected' : '' }}>
                                                    Investment/Retirement Account without beneficiaries</option>
                                                <option value="6"
                                                    {{ $financialAssets->financial_account_type == '6' ? 'selected' : '' }}>
                                                    Joint Account</option>
                                                <option value="7"
                                                    {{ $financialAssets->financial_account_type == '7' ? 'selected' : '' }}>
                                                    Account owned by a trust or a business that is owned by a trust
                                                </option>
                                                <option value="8"
                                                    {{ $financialAssets->financial_account_type == '8' ? 'selected' : '' }}>
                                                    Account owned by a business that is NOT owned by a trust</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Which Creator Owns It
                                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                id=""data-id="43">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                        </h6>

                                        {{-- <div class="input-group input-group-outline mb-3">
                                            <input type="text"
                                                class="form-control whogetFinancialDisable NameDataList"
                                                name="financial_entity_owns[]"
                                                placeholder="Enter First Middle Last name(s) of accountholder"
                                                value="{{ $financialAssets->financial_entity_owns ?? '' }}"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>

                                        </div> --}}
                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label">
                                            </label>
                                            <select
                                                class="form-control financialInstituteDisable relative_settlor_select "
                                                name="financial_entity_owns[]" required id="relativeSettlorFinancial">
                                                <option value="#" selected disabled>Select Owner </option>
                                                <option value="1"
                                                    {{ $financialAssets->financial_entity_owns == '1' ? 'selected' : '' }}>
                                                    {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                </option>
                                                <option value="2"
                                                    {{ $financialAssets->financial_entity_owns == '2' ? 'selected' : '' }}
                                                    class="healthcareSattlor2">
                                                    {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                <option value="both" class="healthcareSattlor2"
                                                    {{ $financialAssets->financial_entity_owns == 'both' ? 'selected' : '' }}>
                                                    Both
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Estimated Value</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" min="0"
                                                class="form-control probateCalculate estimateValue"
                                                value="{{ is_numeric($financialAssets->asset_finance_estimated) ? number_format($financialAssets->asset_finance_estimated, 2) : '' }}"
                                                name="asset_finance_estimated[]"
                                                placeholder="Enter numerical values only">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Account Number</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control"
                                                name="financial_account_number[]"
                                                value="{{ $financialAssets->financial_account_number ?? '' }}"
                                                placeholder="e.g. 123456-789">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Account Beneficiary </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text"
                                                class="form-control financialInstituteDisable NameDataList"
                                                name="financial_account_beneficiary[]"
                                                placeholder="Enter First Middle Last name"
                                                value="{{ $financialAssets->financial_account_beneficiary ?? '' }}"
                                                oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="pt-4"><span>Asset Type?</span>
                                                <label
                                                    class="financialTrustAsset {{ $financialAssets->financial_asset_type == '1' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        name="financial_asset_type[{{ $key }}]"
                                                        value="1" class="ms-5 me-2 d-none" id="financialtypeYes"
                                                        {{ $financialAssets->financial_asset_type == '1' ? 'checked' : '' }} />Trust
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="7">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </label>
                                                <label
                                                    class="financialNonTrustAsset {{ $financialAssets->financial_asset_type == '2' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        name="financial_asset_type[{{ $key }}]"
                                                        value="2" class="ms-2 me-3 d-none" id="financialtypeNo"
                                                        {{ $financialAssets->financial_asset_type == '2' ? 'checked' : '' }} />Non-Trust
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="8">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="pt-4"><span>Subject to probate?
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="6">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                                <label
                                                    class=" account_typeYes {{ $financialAssets->assets_finance_probate == '1' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        {{ $financialAssets->assets_finance_probate == '1' ? 'checked' : '' }}
                                                        name="assets_finance_probate[{{ $key }}]"
                                                        value="1" id="account_typeYes"
                                                        class="ms-5 d-none me-2 probateType" />Yes
                                                </label>
                                                <label
                                                    class="account_typeNo {{ $financialAssets->assets_finance_probate == '0' ? '' : 'd-none' }}">
                                                    <input type="radio"
                                                        {{ $financialAssets->assets_finance_probate == '0' ? 'checked' : '' }}
                                                        name="assets_finance_probate[{{ $key }}]"
                                                        value="0" id="account_typeNo"
                                                        class="ms-2 d-none me-3 probateType" />No
                                                </label>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <div class=" ms-auto my-auto  me-3" style="border: none;">

                                            <a href="javascript:void(0)"
                                                class="deleteAsset btn btn-sm btn-outline-danger"
                                                onclick="deleteAssets({{ $financialAssets->id }}, 4, this)">
                                                <i
                                                    class="material-icons text-danger position-relative text-lg">delete</i>
                                                Delete</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12">
                        <h5 class="text-center navycolor">Summary Of My Estate</h5>
                        <div class="row">
                            <div class="col-md-8 col-lg-7">
                                <p>Consult with your estate attorney on how best to protect your
                                    assets and control their distribution. In some cases, using
                                    beneficiary designations is appropriate and in others,
                                    retitling the assets in the name of a trust would be
                                    appropriate, among other measures. Consult with your
                                    attorney to determine what is best for your particular
                                    circumstances.</p>
                                <div class="col-12">
                                    <p class="text-center  px-5">
                                        <hr style="border-top: dotted 2px;" />
                                    </p>
                                </div>
                                <h5 class="text-center navycolor">Estate Assets</h5>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <p>Probate Assets</p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="probateAssets">$0.00</b></p>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <p>Non-Probate Assets</p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="nonProbateAssets">$0.000</b></p>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p><b>Total Estate Assets</b></p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="totalEstateAssets">$0.000</b></p>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-lg-5">
                                <div class="card">
                                    <div class="row">
                                        <div class="col-12 text-start">
                                            <div class="chart">
                                                <canvas id="pie-chart1" class="chart-canvas" height="200"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-12 text-center my-auto">
                                            <span class="badge badge-md badge-dot me-4 d-block text-center">
                                                <i style="background-color:#d7df23"></i>
                                                <span class="text-dark text-xs">Probate
                                                    Assets</span>
                                            </span>
                                            <span class="badge badge-md badge-dot  d-block text-center">
                                                <i style="background-color:#00acc1"></i>
                                                <span class="text-dark text-xs">Non-Probate
                                                    Assets</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="button-row d-flex mt-4">
                        <div class="flex-grow-1">
                            <button class=" btn bg-gradient-light mb-0 js-btn-prev" type="button"
                                title="Prev">Prev</button>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('backend/assets/js/plugins/chartjs.min.js') }}"></script>

<script>
    //Real Assets  probate auto select
    function propertyOwnership(val) {

        var data = $(val).val();
        if (data == 6 || data == 3) {

            $(val).parent().parent().parent().find('.account_typeNo').addClass('d-none');
            $(val).parent().parent().parent().find('.account_typeYes').removeClass('d-none');
            $(val).parent().parent().parent().find('#account_typeNo').prop('checked', false);
            $(val).parent().parent().parent().find('#account_typeYes').prop('checked', true);

        } else {
            $(val).parent().parent().parent().find('.account_typeYes').addClass('d-none');
            $(val).parent().parent().parent().find('.account_typeNo').removeClass('d-none');
            $(val).parent().parent().parent().find('#account_typeNo').prop('checked', true);
            $(val).parent().parent().parent().find('#account_typeYes').prop('checked', false);
        }
        //asset type trust asset or non trust asset show hide
        if (data == 8) {
            // Hide 'Trust Asset' option
            $(val).parent().parent().parent().find('.propertyAssetTrust').removeClass('d-none');
            $(val).parent().parent().parent().find('#NontrustPropertyAsset').prop('checked', false);
            $(val).parent().parent().parent().find('#trustPropertyAsset').prop('checked', true);
            $(val).parent().parent().parent().find('.propertyAssetNontrust').addClass('d-none');

        } else {
            $(val).parent().parent().parent().find('.propertyAssetNontrust').removeClass('d-none');
            $(val).parent().parent().parent().find('#trustPropertyAsset').prop('checked', false);
            $(val).parent().parent().parent().find('#NontrustPropertyAsset').prop('checked', true);
            $(val).parent().parent().parent().find('.propertyAssetTrust').addClass('d-none');

        }

    }
    //Business Interests probate auto select
    function businessOwned(val) {

        var data = $(val).val();
        if (data == 2) {

            $(val).parent().parent().parent().find('.account_typeNo').addClass('d-none');
            $(val).parent().parent().parent().find('.account_typeYes').removeClass('d-none');
            $(val).parent().parent().parent().find('#account_typeYes').prop('checked', true);

        } else {
            $(val).parent().parent().parent().find('.account_typeYes').addClass('d-none');
            $(val).parent().parent().parent().find('.account_typeNo').removeClass('d-none');
            $(val).parent().parent().parent().find('#account_typeNo').prop('checked', true);
        }

        if (data == 5) {
            // Show 'Trust Asset' option
            $(val).parent().parent().parent().find('.BusinessTrustAsset').removeClass('d-none');
            $(val).parent().parent().parent().find('#trustBusinessAsset').prop('checked', true);
            $(val).parent().parent().parent().find('.BusinessNonTrustAsset').addClass('d-none');

        } else {
            $(val).parent().parent().parent().find('.BusinessNonTrustAsset').removeClass('d-none');
            $(val).parent().parent().parent().find('#NontrustBusinessAsset').prop('checked', true);
            $(val).parent().parent().parent().find('.BusinessTrustAsset').addClass('d-none');

        }

    }
    //Life Insurance probate auto select
    function beneficiaryType(val) {

        var data = $(val).val();
        if (data == 1) {

            $(val).parent().parent().parent().find('.account_typeNo').addClass('d-none');
            $(val).parent().parent().parent().find('.account_typeYes').removeClass('d-none');
            $(val).parent().parent().parent().find('#account_typeYes').prop('checked', true);

        } else {
            $(val).parent().parent().parent().find('.account_typeYes').addClass('d-none');
            $(val).parent().parent().parent().find('.account_typeNo').removeClass('d-none');
            $(val).parent().parent().parent().find('#account_typeNo').prop('checked', true);
        }

        if (data == 3) {
            // Show 'Trust Asset' option
            $(val).parent().parent().parent().find('.insuranceTrustAsset').removeClass('d-none');
            $(val).parent().parent().parent().find('#trustInsuranceAsset').prop('checked', true);
            $(val).parent().parent().parent().find('.insuranceNonTrustAsset').addClass('d-none');

        } else {
            $(val).parent().parent().parent().find('.insuranceNonTrustAsset').removeClass('d-none');
            $(val).parent().parent().parent().find('#NontrustInsuranceAsset').prop('checked', true);
            $(val).parent().parent().parent().find('.insuranceTrustAsset').addClass('d-none');
        }

    }
    //Financial Assets  probate auto select
    function accoountType(val) {

        var data = $(val).val();
        if (data == 2 || data == 4 || data == 6 || data == 7) {
            $(val).parent().parent().parent().find('.account_typeYes').addClass('d-none');
            $(val).parent().parent().parent().find('.account_typeNo').removeClass('d-none');
            $(val).parent().parent().parent().find('#account_typeNo').prop('checked', true);

        } else {
            $(val).parent().parent().parent().find('.account_typeNo').addClass('d-none');
            $(val).parent().parent().parent().find('.account_typeYes').removeClass('d-none');
            $(val).parent().parent().parent().find('#account_typeYes').prop('checked', true);

        }
        if (data == 2 || data == 3 || data == 4 || data == 5 || data == 6 || data == 8) {
            // Hide 'Trust Asset' option
            $(val).parent().parent().parent().find('.financialTrustAsset').addClass('d-none');
            $(val).parent().parent().parent().find('.financialNonTrustAsset').removeClass('d-none');
            $(val).parent().parent().parent().find('#financialtypeNo').prop('checked', true);


        } else {

            $(val).parent().parent().parent().find('.financialTrustAsset').removeClass('d-none');
            $(val).parent().parent().parent().find('.financialNonTrustAsset').addClass('d-none');
            $(val).parent().parent().parent().find('#financialtypeYes').prop('checked', true);
        }
    }
</script>

<!--Chart JS -->
<script>
    var ctx4 = document.getElementById("pie-chart1").getContext("2d");

    var chart = new Chart(ctx4, {
        type: "pie",
        data: {
            labels: ['Probate Assets', 'Non-Probate Assets'],
            datasets: [{
                label: "Projects",
                weight: 9,
                cutout: 0,
                tension: 0.9,
                pointRadius: 2,
                borderWidth: 2,
                backgroundColor: ['#d7df23', '#00acc1'],
                data: [0, 0], // Initial placeholders, will be updated later
                fill: false
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                y: {
                    grid: {
                        drawBorder: false,
                        display: false,
                        drawOnChartArea: false,
                        drawTicks: false,
                    },
                    ticks: {
                        display: false
                    }
                },
                x: {
                    grid: {
                        drawBorder: false,
                        display: false,
                        drawOnChartArea: false,
                        drawTicks: false,
                    },
                    ticks: {
                        display: false,
                    }
                },
            },
        },
    });
</script>

<script>
    $(document).ready(function() {
        dynamicCalculate();
        $(document).on('change', '.probateCalculate', function() {
            dynamicCalculate();
        });

        $(document).on('change', '.probateType', function() {
            dynamicCalculate();
        });

        function dynamicCalculate() {
            let probateAssetsTotal = 0;
            let nonProbateAssetsTotal = 0;

            // Find the parent container that holds both the input field and the corresponding radio button
            // Iterate through each set of inputs and calculate the corresponding probate and non-probate assets
            $('.probate-set').each(function(index) {
                let container = $(this);
                let estimatedValueString = container.find('.probateCalculate').val().replace(/,/g,
                    ''); // Remove commas and convert to string
                let estimatedValue = parseFloat(
                    estimatedValueString); // Convert to floating-point number
                console.log(estimatedValue + "  obi");

                let isProbate = container.find('.probateType:checked').val() ===
                    "1"; // Check the radio button within the container
                //alert(isProbate)
                if (!isNaN(estimatedValue)) { // Check if it's a valid number
                    if (isProbate) {
                        probateAssetsTotal += estimatedValue;
                    } else {
                        nonProbateAssetsTotal += estimatedValue;
                    }
                }
            });

            // Update Chart JS data with the new calculated values
            chart.data.datasets[0].data = [probateAssetsTotal, nonProbateAssetsTotal];
            chart.update();

            let probateAssetsField = $('#probateAssets');
            let nonProbateAssetsField = $('#nonProbateAssets');
            let totalEstateAssetsField = $('#totalEstateAssets');

            probateAssetsField.text('$' + probateAssetsTotal
                .toLocaleString()); // Format as comma-separated value
            nonProbateAssetsField.text('$' + nonProbateAssetsTotal
                .toLocaleString()); // Format as comma-separated value

            const totalEstateAssets = probateAssetsTotal + nonProbateAssetsTotal;
            totalEstateAssetsField.text('$' + totalEstateAssets
                .toLocaleString()); // Format as comma-separated value
        }
    });
</script>

<!-- *****----- Step 2 Trust Assets-----*******-->

<!--Add Real Estate Assets -->
<script>
    $(document).ready(function() {
        let count = '{{ $trustRealEstate->count() }}';
        $(".RealEstate").click(function() {
            let uniqueValue = generateUniqueValue();
            $("#customFieldsRealEstate").prepend(`<div class="row  probate-set">
                <input type="hidden" class="form-control" name="asset_unique_id[]" value="${uniqueValue}" readonly>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Physical Address<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control usersAddressList" id="getTrustName" name="asset_realestate_address[]" oninput="backupUsersAddressList()" list="backupUsersAddressList" placeholder="Street Address, City, State, Zip Code" required>
                        <datalist id="backupUsersAddressList">

</datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">How is property owned
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="19">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <select  class="form-control" name="realestate_property_owned[]" onchange="propertyOwnership(this)" >
                            <option value="#" selected disabled>How is property owned</option>
                            <option value="1">Community Property with Survivorship Rights </option>
                            <option value="3">Individual/Sole ownership </option>
                            <option value="4"> Joint Ownership</option>
                            <option value="6">Tenancy In Common</option>
                            <option value="7">Tenants by Entirety</option>
                            <option value="8">Trust</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                <h6 class="my-0 text-xs">Property ID Number
                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="21">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                    </h6>
                <div class="input-group input-group-outline mb-3">
                    <input type="text" class="form-control realestateDisable"
                        name="realestate_id_number[]" placeholder="Enter Property Tax ID Number">
                </div>
            </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Which Creator Owns It
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="40">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                        <div class="input-group input-group-outline mb-3">
                        <label class="form-label">
                        </label>
                        <select class="form-control realestateDisable relative_settlor_select "
                            name="realestate_entity_owned[]" required id="relativeSettlorSelectRealEstate">
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Estimate Value
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="20">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" onkeyup="estimateValuekeyup(this)" min="0" class="form-control probateCalculate estimateValue" name="realestate_estimated[]" placeholder="Enter numerical values only">
                    </div>
                </div>
                    <div class="col-md-6">
                                <h6 class="my-0 text-xs">% Ownership

                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                        data-id="25">
                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="number"
                                        class="form-control probateCalculate estimateValue realestateDisable"
                                        name="realestate_ownership_percentage[]" placeholder="Enter the % of the real estate John Doe Owns">
                                </div>
                            </div>
                <div class="row">
                <div class="col-md-6">
                    <p class="pt-4"><span>Asset Type?</span>
                            <label class="propertyAssetTrust d-none">
                                <input type="radio" name="realestate_asset_type[${count}]" value="1"
                                    class="ms-5 me-2 d-none " id="trustPropertyAsset"/>Trust
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="7">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                            </label>
                            <label class="propertyAssetNontrust d-none">
                                <input type="radio" name="realestate_asset_type[${count}]" value="2"
                                    class="ms-2 me-3 d-none " id="NontrustPropertyAsset" />Non-Trust
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="8">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                            </label>
                        </p>
                </div>
                <div class="col-md-6">
                    <p class="pt-4"><span>Subject to probate?
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="6">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                        </span>
                        <label class="d-none account_typeYes">
                            <input type="radio" name="realestate_probate[${count}]" value="1" id="account_typeYes" class="d-none ms-5 me-2 probateType" />Yes
                        </label>
                        <label class="d-none account_typeNo">
                            <input type="radio" name="realestate_probate[${count}]" value="0" id="account_typeNo" class="d-none ms-2 me-3 probateType" />No
                        </label>
                    </p>
                </div>
            </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeTrustAsset btn btn-sm btn-outline-danger" id="customFieldsRealEstate" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`);
            count++;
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

            function generateUniqueValue() {
                return "unique-" + Date.now() + "-" + Math.floor(Math.random() * 1000);

            }
        });
        $(document).on('click', ".removeTrustAsset", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getTrustName').val();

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
<!--Add Business Interest-->
<script>
    $(document).ready(function() {
        let countbusiness = '{{ $trustBusinessIntrest->count() }}';
        $(".BusinessInterest").click(function() {
            let uniqueValue = generateUniqueValue();
            $("#customFieldsBusinessInterest").prepend(`<div class="row  probate-set">
                 <input type="hidden" class="form-control" name="business_unique_id[]" value="${uniqueValue}" readonly>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Name of Business<sup class="text-danger ">*</sup>
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="22">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control BusinessDataList" id="getBusinessName" name="asset_business_name[]" placeholder="e.g. ABC Sales, LLC" required
                          oninput="BusinessDataList()" list="BusinessDataList">
                                        <datalist id="BusinessDataList">

                                        </datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">How Is Your Interest In The Business Owned
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="23">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <select class="form-control" name="asset_business_owned[]" onchange="businessOwned(this)">
                            <option value="#" selected disabled>How Is Your Interest In The Business Owned</option>
                            <option value="1">By a Corporation </option>
                            <option value="2">By an Individual or Sole Proprietor</option>
                            <option value="3">By a Limited Liability Company</option>
                            <option value="4"> Joint Ownership or Partnership</option>
                            <option value="5">By a Trust</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Which Creator Owns It
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="24">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                           <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control businessNameValidation relative_settlor_select "
                                        name="business_entity_owns[]" required id="relativeSettlorSelectBusiness">
                                    </select>
                                </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">% Ownership
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="25">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="number" min="0" class="form-control" name="asset_business_ownership[]" placeholder="Enter the % of the business John Doe Owns">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Estimated Value
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""data-id="26">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                      </button>
                        </h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" onkeyup="estimateValuekeyup(this)" min="0" class="form-control probateCalculate estimateValue" name="asset_business_estimated[]" placeholder="Enter numerical values only">
                    </div>
                </div>
                <div class="row">
                <div class="col-md-6">
                            <p class="pt-4"><span>Asset Type?</span>
                                <label class="BusinessTrustAsset d-none">
                                    <input type="radio" name="business_asset_type[${countbusiness}]" value="1"
                                        class="ms-5 me-2  d-none " id="trustBusinessAsset" />Trust
                                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="7">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                </label>
                                <label class="BusinessNonTrustAsset d-none">
                                    <input type="radio" name="business_asset_type[${countbusiness}]" value="2"
                                        class="ms-2 me-3 d-none " id="NontrustBusinessAsset" />Non-Trust
                                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="8">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                                </label>
                            </p>
                    </div>
                <div class="col-md-6">
                    <p class="pt-4"><span>Subject to probate?
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="6">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                        </span>
                        <label class="d-none account_typeYes">
                            <input type="radio" name="assets_business_probate[${countbusiness}]" value="1" id="account_typeYes" class="d-none  ms-5 me-2 probateType" />Yes
                        </label>
                        <label class="d-none account_typeNo">
                            <input type="radio" name="assets_business_probate[${countbusiness}]" value="0" id="account_typeNo" class="d-none ms-2 me-3 probateType" />No
                        </label>
                    </p>
                </div>
            </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
    <a  href="javascript:;" class="removeBusinessAsset btn btn-sm btn-outline-danger" id="customFieldsBusinessInterest" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`);
            countbusiness++;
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

            function generateUniqueValue() {
                return "unique-" + Date.now() + "-" + Math.floor(Math.random() * 1000);

            }
        });
        $(document).on('click', ".removeBusinessAsset", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getBusinessName').val();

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

<!--Add Life Insurance-->
<script>
    $(document).ready(function() {
        let countinsurance = '{{ $trustLifeInsurance->count() }}';
        $(".LifeInsurance").click(function() {
            let uniqueValue = generateUniqueValue();

            $("#customFieldsLifeInsurance").prepend(`<div class="row  probate-set">
                 <input type="hidden" class="form-control" name="insurance_unique_id[]" value="${uniqueValue}" readonly>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Insurance Company<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control InsuranceCompanyDataList" id="getInsuranceName" name="insurance_company_name[]" placeholder="e.g. ABC Insurance Co." required
                          oninput="InsuranceCompanyDataList()" list="InsuranceCompanyDataList" >
                                        <datalist id="InsuranceCompanyDataList">

                                        </datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Type of Beneficiary
                     <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                    data-id="41">
                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                        </h6>

                    <div class="input-group input-group-outline mb-3">
                        <select class="form-control" name="insurance_beneficiary_type[]" onchange="beneficiaryType(this)">
                           <option value="#" selected disabled>Type of Beneficiary</option>
                            <option value="1">Life insurance with you or your estate as the beneficiary</option>
                            <option value="2">Life insurance that lists someone else, other than you, as the beneficiary</option>
                             <option value="3">Life insurance that lists a trust/business as the beneficiary </option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Policy Number</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control" name="insurance_policy_number[]" placeholder="e.g. 123456-789">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Death Benefit
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="42">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                        </h6>

                    <div class="input-group input-group-outline mb-3">
                        <input type="text" onkeyup="estimateValuekeyup(this)" min="0" class="form-control probateCalculate estimateValue" name="insurance_death_benefit[]" placeholder="Enter amount of insurance coverage">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Which Creator Owns It
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""data-id="27">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                         </button>
                        </h6>
                         <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control insuranceCompanyDisable relative_settlor_select "
                                        name="insurance_entity_owns[]" required id="relativeSettlorInsurance">
                                    </select>
                                </div>
                </div>
                    <div class="col-md-6">
                        <h6 class="my-0 text-xs">Name of Person Who Is Insured
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="28">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                            </h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" min="0" class="form-control insuranceCompanyDisable NameDataList"
                                name="insurance_insured_person[]" placeholder="Enter First Middle Last name"
                                oninput="NameDataList()"
                                                list="NameDataList">
                                <datalist id="NameDataList">

</datalist>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <p class="pt-4"><span>Asset Type?</span>
                            <label class="insuranceTrustAsset d-none">
                                <input type="radio" name="lifeinsurance_asset_type[${countinsurance}]" value="1"
                                    class="ms-5 me-2  d-none " id="trustInsuranceAsset" />Trust
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="7">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                            </label>
                            <label class="insuranceNonTrustAsset d-none">
                                <input type="radio" name="lifeinsurance_asset_type[${countinsurance}]" value="2"
                                    class="ms-2 me-3 d-none " id="NontrustInsuranceAsset" />Non-Trust
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="8">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                            </label>
                        </p>
                    </div>
                <div class="col-md-6">
                    <p class="pt-4"><span>Subject to probate?
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="6">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                        </span>
                        <label class="d-none account_typeYes">
                            <input type="radio" name="life_insurance_probate[${countinsurance}]" value="1" id="account_typeYes" class="d-none  ms-5 me-2 probateType" />Yes
                        </label>
                        <label class="d-none account_typeNo">
                            <input type="radio" name="life_insurance_probate[${countinsurance}]" value="0" id="account_typeNo" class="d-none ms-2 me-3 probateType" />No
                        </label>
                    </p>
                </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeInsuranceAsset btn btn-sm btn-outline-danger" id="customFieldsLifeInsurance" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`);
            countinsurance++;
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

            function generateUniqueValue() {
                return "unique-" + Date.now() + "-" + Math.floor(Math.random() * 1000);

            }
        });
        $(document).on('click', ".removeInsuranceAsset", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getInsuranceName').val();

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
<!--Add Financial Assets -->
<script>
    $(document).ready(function() {
        let countfinancial = '{{ $trustFinancialAssets->count() }}';
        $(".FinancialAssets").click(function() {
            let uniqueValue = generateUniqueValue();
            $("#customFieldsFinancialAssets").prepend(`<div class="row  probate-set">
                <input type="hidden" class="form-control" name="financial_unique_id[]" value="${uniqueValue}" readonly>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Name Of Financial Institution<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control bankNameDataList" id="getFinancialName" name="financial_institute_name[]" placeholder="e.g. ABC Bank" required
                        oninput="bankNameDataList()" list="bankNameDataList">
                        <datalist id="bankNameDataList">
                        </datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Type of Account</h6>
                    <div class="input-group input-group-outline mb-3">
                        <select class="form-control" onchange="accoountType(this)" name="financial_account_type[]" >
                            <option selected disabled>Type of Account</option>
                            <option value="2">Account with payable on death or transfer on death beneficiaries</option>
                            <option value="3">Individual</option>
                            <option value="4">Investment/Retirement Account with beneficiaries</option>
                            <option value="5">Investment/Retirement Account without beneficiaries</option>
                            <option value="6">Joint Account</option>
                            <option value="7" >Account owned by a trust or a business that is owned by a trust</option>
                            <option value="8" >Account owned by a business that is NOT owned by a trust</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Which Creator Owns It
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""data-id="43">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                    </button>
                        </h6>

                       <div class="input-group input-group-outline mb-3">
                        <label class="form-label">
                        </label>
                        <select class="form-control financialInstituteDisable relative_settlor_select "
                            name="financial_entity_owns[]" required id="relativeSettlorFinancial">
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Estimated Value</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" onkeyup="estimateValuekeyup(this)" min="0" class="form-control probateCalculate estimateValue" name="asset_finance_estimated[]" placeholder="Enter numerical values only">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Account Number</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control" name="financial_account_number[]" placeholder="e.g. 123456-789">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Account Beneficiary</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control NameDataList" name="financial_account_beneficiary[]" placeholder="Enter First Middle Last name"
                        oninput="NameDataList()" list="NameDataList" >
                        <datalist id="NameDataList">

                                    </datalist>
                    </div>
                </div>
                <div class="row">
                <div class="col-md-6">
                    <p class="pt-4"><span>Asset Type?</span>
                            <label class="financialTrustAsset d-none">
                                <input type="radio" name="financial_asset_type[${countfinancial}]" value="1"
                                    class="ms-5 me-2 d-none  " id="financialtypeYes"  />Trust
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="7">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                            </label>
                            <label class="financialNonTrustAsset d-none">
                                <input type="radio" name="financial_asset_type[${countfinancial}]" value="2"
                                    class="ms-2 me-3 d-none " id="financialtypeNo"   />Non-Trust
                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="8">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                            </label>
                        </p>
                </div>
                <div class="col-md-6">
                    <p class="pt-4"><span>Subject to probate?
                        <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="6">
                                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                            </button>
                        </span>
                        <label class="account_typeYes d-none">
                            <input type="radio" name="assets_finance_probate[${countfinancial}]" value="1" id="account_typeYes" class="d-none  ms-5 me-2 probateType" />Yes
                        </label>
                        <label class="account_typeNo d-none">
                            <input type="radio" name="assets_finance_probate[${countfinancial}]" value="0" id="account_typeNo" class="d-none ms-2 me-3 probateType" />No
                        </label>
                    </p>
                </div>
            </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeFinancialAsset btn btn-sm btn-outline-danger" id="customFieldsFinancialAssets" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`);
            countfinancial++;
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

            function generateUniqueValue() {
                return "unique-" + Date.now() + "-" + Math.floor(Math.random() * 1000);

            }
        });
        $(document).on('click', ".removeFinancialAsset", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getFinancialName').val();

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

<script>
    function updateTextView(_obj) {

        var num = getNumber(_obj.val());
        if (num == 0) {
            _obj.val('');
        } else {
            _obj.val(num.toLocaleString());
        }
    }

    function getNumber(_str) {
        var arr = _str.split('');
        var out = new Array();
        for (var cnt = 0; cnt < arr.length; cnt++) {
            if (isNaN(arr[cnt]) == false) {
                out.push(arr[cnt]);
            }
        }
        return Number(out.join(''));
    }
    $(document).ready(function() {
        $('.estimateValue').on('keyup', function() {
            updateTextView($(this));
        });
    });

    function estimateValuekeyup(obj) {
        updateTextView($(obj));
    }
</script>
<script>


    $(document).on('click',
        '#relativeSettlorSelectRealEstate, #relativeSettlorSelectBusiness,#relativeSettlorInsurance,#relativeSettlorFinancial',
        function() {
            onAppendPopulateSettlorNames();
        });

</script>
