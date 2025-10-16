<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title font-weight-normal" id="exampleModalLabel">
            {{ $checkType == 5 ? 'Edit Liabilities' : 'Edit Asset' }}</h5>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <form action="{{ route('update.trust.assets') }}" method="POST">
            @csrf
            <input type="hidden" value="{{ $data->id }}" name="id">
            <input type="hidden" value="{{ $checkType }}" name="ownershep_type">
            @if ($checkType == 1)
                <div class="col-12 ">
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">Physical Address<sup class="text-danger ">*</sup></h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control realestateAddress" name="asset_realestate_address"
                                value="{{ $data->asset_realestate_address ?? '' }}" required>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">How is property owned<sup class="text-danger ">*</sup></h6>
                        <div class="input-group input-group-outline mb-3">

                            <select id="" class="form-control" name="realestate_property_owned"
                                onchange="propertyOwnership(this)">
                                <option value="#" disabled>How is property owned</option>
                                <option value="1" {{ $data->realestate_property_owned == '1' ? 'selected' : '' }}>
                                    Community Property with Survivorship Rights </option>
                                <option value="3" {{ $data->realestate_property_owned == '3' ? 'selected' : '' }}>
                                    Individual/Sole ownership </option>
                                <option value="4" {{ $data->realestate_property_owned == '4' ? 'selected' : '' }}>
                                    Joint Ownership </option>
                                <option value="6" {{ $data->realestate_property_owned == '6' ? 'selected' : '' }}>
                                    Tenancy In Common</option>
                                <option value="7" {{ $data->realestate_property_owned == '7' ? 'selected' : '' }}>
                                    Tenants by Entirety </option>
                                <option value="8" {{ $data->realestate_property_owned == '8' ? 'selected' : '' }}>
                                    Trust</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">Property ID Number</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control realestateDisable" name="realestate_id_number"
                                value="{{ $data->realestate_id_number ?? '' }}">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">Who/What Entity Owns It<sup class="text-danger ">*</sup></h6>
                        {{-- <div class="input-group input-group-outline">
                            <input type="text" class="form-control "
                                name="realestate_entity_owned" value="{{ $data->realestate_entity_owned??'' }}">
                        </div> --}}
                        <div class="input-group input-group-outline mb-3">
                            <label class="form-label">
                            </label>
                            <select class="form-control realestateDisable relative_settlor_select "
                                name="realestate_entity_owned[]" required
                                id="relativeSettlorSelectRealEstate">
                                <option value="#" disabled>Select Owner </option>
                                <option value="1"
                                    {{ $data->realestate_entity_owned == '1' ? 'selected' : '' }}>
                                    {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                </option>
                                <option value="2"
                                    {{ $data->realestate_entity_owned == '2' ? 'selected' : '' }}
                                    class="healthcareSattlor2">
                                    {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                <option value="both" class="healthcareSattlor2"
                                    {{ $data->realestate_entity_owned == 'both' ? 'selected' : '' }}>
                                    Both
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">Estimate Value</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control estimateValue" name="realestate_estimated"
                                value="{{ $data->realestate_estimated ?? '' }}">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <h6 class="my-0 text-xs">Asset Type</h6>
                        <div class="input-group input-group-outline mb-3">

                            <select id="" class="form-control" name="realestate_asset_type">
                                <option value="1" selected>Trust Asset </option>
                            </select>
                        </div>
                    </div>
                    <p class="pt-4"><span>Subject to probate?</span>
                        <label class="account_typeYes @if ($data->life_insurance_probate == 0) d-none @endif">
                            <input type="radio" name="realestate_probate" value="1" id="account_typeYes"
                                class="ms-5 me-2 probateType" />Yes
                        </label>
                        <label class="account_typeNo @if ($data->life_insurance_probate == 1) d-none @endif">
                            <input type="radio" name="realestate_probate" value="0" id="account_typeNo"
                                class="ms-2 me-3 probateType" />No
                        </label>
                    </p>
                </div>
            @endif
            @if ($checkType == 2)
                <!--Business Assets-->
                <div class="col-12 ">
                    <div class="row">
                        <h6 class="my-0 text-xs">Name of Business<sup class="text-danger ">*</sup></h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control businessName" name="asset_business_name"
                                value="{{ $data->asset_business_name ?? '' }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">How Is Your Interest In The Business Owned</h6>
                        <div class="input-group input-group-outline mb-3">
                            <select id="" class="form-control" name="asset_business_owned"
                                onchange="businessOwned(this)">
                                <option value="#" disabled>How Is Your Interest In The Business Owned
                                </option>
                                <option value="1" {{ $data->asset_business_owned == '1' ? 'selected' : '' }}>By a
                                    Corporation </option>
                                <option value="2" {{ $data->asset_business_owned == '2' ? 'selected' : '' }}>By an
                                    Individual</option>
                                <option value="3" {{ $data->asset_business_owned == '3' ? 'selected' : '' }}>By a
                                    Limited Liability Company</option>
                                <option value="4" {{ $data->asset_business_owned == '4' ? 'selected' : '' }}> Joint
                                    Ownership</option>
                                <option value="5" {{ $data->asset_business_owned == '5' ? 'selected' : '' }}>By a
                                    Trust</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>

                        <div class="input-group input-group-outline mb-3">
                            <label class="form-label">
                            </label>
                            <select
                                class="form-control businessNameValidation relative_settlor_select "
                                name="business_entity_owns" required
                                id="relativeSettlorSelectBusiness">
                                <option value="#" selected disabled>Select Owner </option>
                                <option value="1"
                                    {{ $data->business_entity_owns == '1' ? 'selected' : '' }}>
                                    {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                </option>
                                <option value="2"
                                    {{ $data->business_entity_owns == '2' ? 'selected' : '' }}
                                    class="healthcareSattlor2">
                                    {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                <option value="both" class="healthcareSattlor2"
                                    {{ $data->business_entity_owns == 'both' ? 'selected' : '' }}>
                                    Both
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">% Ownership</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="number" min="0" class="form-control"
                                name="asset_business_ownership" value="{{ $data->asset_business_ownership ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Estimated Value</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" min="0" class="form-control probateCalculate estimateValue"
                                name="asset_business_estimated" value="{{ $data->asset_business_estimated ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Asset Type</h6>
                        <div class="input-group input-group-outline mb-3">

                            <select id="" class="form-control" name="business_asset_type">
                                {{-- <option value="#" selected disabled>Select Asset Type</option> --}}
                                <option value="1" selected>Trust Asset </option>
                                {{-- <option value="2">Non-Trust Asset</option> --}}
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <p class="pt-4"><span>Subject to probate?</span>
                            <label class="@if ($data->assets_business_probate == 0) d-none @endif account_typeYes">
                                <input type="radio" name="assets_business_probate" value="1"
                                    id="account_typeYes" class="ms-5 me-2 probateType" />Yes
                            </label>
                            <label class="@if ($data->assets_business_probate == 1) d-none @endif account_typeNo">
                                <input type="radio" name="assets_business_probate" value="0"
                                    id="account_typeNo" class="ms-2 me-3 probateType" />No
                            </label>
                        </p>
                    </div>

                </div>
            @endif
            @if ($checkType == 3)
                <!--Life Insurance Assets-->
                <div class=" ">
                    <div class="row">
                        <h6 class="my-0 text-xs">Insurance Company<sup class="text-danger ">*</sup></h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control insuranceCompanyName"
                                name="insurance_company_name" value="{{ $data->insurance_company_name ?? '' }}"
                                required>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Type of Beneficiary</h6>
                        <div class="input-group input-group-outline mb-3">
                            <label class="form-label"> </label>
                            <select class="form-control" name="insurance_beneficiary_type"
                                onchange="beneficiaryType(this)">
                                <option value="#" disabled>Type of Beneficiary</option>
                                <option value="1" {{ $data->insurance_beneficiary_type == '1' ? 'selected' : '' }}>
                                    Life insurance lists you, your estate, or has no one listed
                                    as
                                    the beneficiary</option>
                                <option value="2" {{ $data->insurance_beneficiary_type == '2' ? 'selected' : '' }}>
                                    Life insurance that lists someone else, other than you, as
                                    the
                                    beneficiary</option>
                                <option value="3" {{ $data->insurance_beneficiary_type == '3' ? 'selected' : '' }}>
                                    Life insurance that lists a trust/business as the
                                    beneficiary
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <h6 class="my-0 text-xs">Policy Number</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" name="insurance_policy_number"
                                value="{{ $data->insurance_policy_number ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Death Benefit</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" min="0" class="form-control probateCalculate estimateValue"
                                name="insurance_death_benefit" value="{{ $data->insurance_death_benefit ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Who's Life Is Insured</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control insuranceCompanyDisable"
                                name="who_life_insured" value="{{ $data->who_life_insured ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>
                        {{-- <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control insuranceCompanyDisable"
                                name="insurance_entity_owns" value="{{ $data->insurance_entity_owns ?? '' }}">
                        </div> --}}
                        <div class="input-group input-group-outline mb-3">
                            <label class="form-label">
                            </label>
                            <select
                                class="form-control insuranceCompanyDisable relative_settlor_select "
                                name="insurance_entity_owns" required id="relativeSettlorInsurance">
                                <option value="1"
                                    {{ $data->insurance_entity_owns == '1' ? 'selected' : '' }}>
                                    {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                </option>
                                <option value="2"
                                    {{ $data->insurance_entity_owns == '2' ? 'selected' : '' }}
                                    class="healthcareSattlor2">
                                    {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                <option value="both" class="healthcareSattlor2"
                                    {{ $data->insurance_entity_owns == 'both' ? 'selected' : '' }}>
                                    Both
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Policy Owner</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control insuranceCompanyDisable"
                                name="insurance_policy_owner" value="{{ $data->insurance_policy_owner ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Name of Person Who Is Insured</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" min="0" class="form-control insuranceCompanyDisable"
                                name="insurance_insured_person" value="{{ $data->insurance_insured_person ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Asset Type</h6>
                        <div class="input-group input-group-outline mb-3">

                            <select id="" class="form-control" name="lifeinsurance_asset_type">
                                <option value="2" selected>Non-Trust Asset</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <p class="pt-4"><span>Subject to probate?</span>
                            <label class="@if ($data->life_insurance_probate == 0) d-none @endif account_typeYes">
                                <input type="radio" name="life_insurance_probate" value="1"
                                    id="account_typeYes" class="ms-5 me-2 probateType" />Yes
                            </label>
                            <label class="@if ($data->life_insurance_probate == 1) d-none @endif account_typeNo">
                                <input type="radio" name="life_insurance_probate" value="0"
                                    id="account_typeNo" class="ms-2 me-3 probateType" />No
                            </label>
                        </p>
                    </div>
                </div>
            @endif
            @if ($checkType == 4)
                <!--Financial Assets -->
                <div class="">
                    <div class="row">
                        <h6 class="my-0 text-xs">Name Of Financial Institution<sup class="text-danger ">*</sup>
                        </h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control financialInstitute"
                                name="financial_institute_name" value="{{ $data->financial_institute_name ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Type of Account</h6>
                        <div class="input-group input-group-outline mb-3">
                            <label class="form-label"></label>
                            <select class="form-control" onchange="accoountType(this)" name="financial_account_type">
                                <option disabled>Type of Account</option>
                                <option value="2">Account with payable on death or transfer on death
                                    beneficiaries
                                </option>
                                <option value="3" {{ $data->financial_account_type == '3' ? 'selected' : '' }}>
                                    Individual</option>
                                <option value="4" {{ $data->financial_account_type == '4' ? 'selected' : '' }}>
                                    Investment/Retirement Account with beneficiaries</option>
                                <option value="5" {{ $data->financial_account_type == '5' ? 'selected' : '' }}>
                                    Investment/Retirement Account without beneficiaries</option>
                                <option value="6" {{ $data->financial_account_type == '6' ? 'selected' : '' }}>
                                    Joint Account</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>
                        {{-- <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control financialInstituteDisable"
                                name="financial_entity_owns" value="{{ $data->financial_entity_owns ?? '' }}">
                        </div> --}}
                        <div class="input-group input-group-outline mb-3">
                            <label class="form-label">
                            </label>
                            <select
                                class="form-control financialInstituteDisable relative_settlor_select "
                                name="financial_entity_owns[]" required id="relativeSettlorFinancial">
                                <option value="#" selected disabled>Select Owner </option>
                                <option value="1"
                                    {{ $data->financial_entity_owns == '1' ? 'selected' : '' }}>
                                    {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                </option>
                                <option value="2"
                                    {{ $data->financial_entity_owns == '2' ? 'selected' : '' }}
                                    class="healthcareSattlor2">
                                    {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                <option value="both" class="healthcareSattlor2"
                                    {{ $data->financial_entity_owns == 'both' ? 'selected' : '' }}>
                                    Both
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Account Number</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" name="financial_account_number"
                                value="{{ $data->financial_account_number ?? '' }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Estimated Value</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" min="0" class="form-control probateCalculate estimateValue"
                                name="asset_finance_estimated" value="{{ $data->asset_finance_estimated ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Asset Type</h6>
                        <div class="input-group input-group-outline mb-3">
                            <select id="" class="form-control auto_asset_type" name="financial_asset_type">
                                <option value="#" disabled>Select Asset Type</option>
                                <option value="1" class=" @if ($data->life_insurance_probate == 2) d-none @endif"
                                    {{ $data->financial_asset_type == '1' ? 'selected' : '' }}>Trust Asset </option>
                                <option value="2" class="@if ($data->life_insurance_probate == 1) d-none @endif"
                                    {{ $data->financial_asset_type == '1' ? 'selected' : '' }}>Non-Trust Asset</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <p class="pt-4"><span>Subject to probate?</span>
                            <label class=" account_typeYes @if ($data->assets_finance_probate == 0) d-none @endif">
                                <input type="radio" name="assets_finance_probate" value="1"
                                    id="account_typeYes" class="ms-5 me-2 probateType" />Yes
                            </label>
                            <label class="account_typeNo @if ($data->assets_finance_probate == 1) d-none @endif">
                                <input type="radio" name="assets_finance_probate" value="0"
                                    id="account_typeNo" class="ms-2 me-3 probateType" />No
                            </label>
                        </p>
                    </div>

                </div>
            @endif
            <!--Liabilities-->
            @if ($checkType == 5)
                <div class="">
                    <div class="row">
                        <h6 class="my-0 text-xs">Liability Type<sup class="text-danger ">*</sup></h6>
                        <div class="input-group input-group-outline mb-3">
                            <label class="form-label"></label>
                            <select class="form-control" name="liability_type" required>
                                <option disabled>Select Liability Type</option>
                                <option value="mortgages" {{ $data->type == 'mortgages' ? 'selected' : '' }}>Mortgages
                                </option>
                                <option value="student_loan" {{ $data->type == 'student_loan' ? 'selected' : '' }}>
                                    Student Loan</option>
                                <option value="vehicle_loan" {{ $data->type == 'vehicle_loan' ? 'selected' : '' }}>
                                    Vehicle Loan</option>
                                <option value="personal_loan" {{ $data->type == 'personal_loan' ? 'selected' : '' }}>
                                    Personal Loan</option>
                                <option value="credit_card" {{ $data->type == 'credit_card' ? 'selected' : '' }}>Credit
                                    Card</option>
                                <option value="other_liability"
                                    {{ $data->type == 'other_liability' ? 'selected' : '' }}>Other Liability</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Lender Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control mortgagesLender" value="{{ $data->name ?? '' }}"
                                name="name" required>
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Lender Address</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control mortgagesLenderDisable" name="address"
                                value="{{ $data->address ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Lender Telephone </h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control mortgagesLenderDisable" name="telephone"
                                value="{{ $data->telephone ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Account Number</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control  mortgagesLenderDisable" name="account_number"
                                value="{{ $data->account_number }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Outstanding balance </h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text"
                                class="form-control estimateLiability liabilityCalculate  mortgagesLenderDisable"
                                name="outstanding_balance" value="{{ $data->outstanding_balance ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control  mortgagesLenderDisable" name="monthly_payment"
                                value="{{ $data->monthly_payment ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control  mortgagesLenderDisable" name="payoff_date"
                                value="{{ $data->payoff_date }}">
                        </div>
                    </div>

                </div>
            @endif
            <div class="modal-footer ">
                <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;" data-bs-dismiss="modal"
                    aria-label="Close" class="btn btn-sm py-2  btn_base_color text-white">Submit</button>
            </div>
        </form>
    </div>
</div>
