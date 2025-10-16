
<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title font-weight-normal" id="exampleModalLabel">{{$checkType == 5 ? 'View Liabilities' : 'View Asset'}}</h5>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
            @if ($checkType == 1)

            <div class="col-12 ">
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Physical Address<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control realestateAddress"
                            name="asset_realestate_address" value="{{ $data->asset_realestate_address }}" readonly>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">How is property owned<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">

                        <select id="" class="form-control"
                            name="realestate_property_owned" onchange="propertyOwnership(this)" >
                            <option value="#" selected disabled>{{ $data->realestate_property_owned == 1? 'Community Property with Survivorship Rights'
                                : ($data->realestate_property_owned == 3 ? 'Individual/Sole ownership': ($data->realestate_property_owned == 4 ? 'Joint Ownership'
                                 : ($data->realestate_property_owned == 6 ? 'Tenancy In Common'
                               : ($data->realestate_property_owned == 7? 'Tenants by Entirety' : ($data->realestate_property_owned == 8 ? 'Trust': 'NA')))))}}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Property ID Number</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text"  class="form-control realestateDisable"
                            name="realestate_id_number" value="{{ $data->realestate_id_number }}" readonly>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Who/What Entity Owns It<sup class="text-danger ">*</sup></h6>
                    {{-- <div class="input-group input-group-outline">
                        <input type="text" class="form-control "
                            name="realestate_entity_owned"  value="{{ $data->realestate_entity_owned }}" readonly>
                    </div> --}}
                    <select class="form-control realestateDisable relative_settlor_select "
                        name="realestate_entity_owned[]" disabled readonly>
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
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Estimate Value</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control estimateValue"
                            name="realestate_estimated"  value="${{ number_format($data->realestate_estimated) ?? '0' }}" readonly>
                    </div>
                </div>
                <div class="row mb-2">
                    <h6 class="my-0 text-xs">Asset Type</h6>
                    <div class="input-group input-group-outline mb-3">

                        <select id="" class="form-control"
                            name="realestate_asset_type">
                            <option value="1" disabled selected>Trust Asset </option>
                        </select>
                    </div>
                </div>
                <p class="pt-4"><span>Subject to probate?</span>
                    <label class="account_typeYes @if($data-> realestate_probate ==0)  d-none @endif ">
                        <input type="radio" name="realestate_probate" checked value="1" id="account_typeYes"
                            class="ms-5 me-2 probateType" />Yes
                    </label>
                    <label class="account_typeNo @if($data-> realestate_probate ==1)  d-none @endif">
                        <input type="radio" name="realestate_probate" checked value="0" id="account_typeNo"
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
                        <input type="text" class="form-control businessName" value="{{ $data->asset_business_name??'' }}" name="asset_business_name"
                            required readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">How Is Your Interest In The Business Owned</h6>
                    <div class="input-group input-group-outline mb-3">
                        <select id="" class="form-control"
                            name="asset_business_owned" onchange="businessOwned(this)">
                            <option value="#" selected disabled>{{ $data->asset_business_owned == 1? 'By a Corporation '
                                : ($data->asset_business_owned == 2 ? 'By an Individual': ($data->asset_business_owned == 3 ? 'By a Limited Liability Company'
                                 : ($data->asset_business_owned == 4 ? 'Joint Ownership'
                               : ($data->asset_business_owned == 5? 'By a Trust' : 'NA'))))}}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>
                    {{-- <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control businessNameValidation"
                            name="business_entity_owns" value="{{ $data->business_entity_owns??'' }}" readonly>
                    </div> --}}
                    <div class="input-group input-group-outline mb-3">
                        <label class="form-label">
                        </label>
                        <select
                            class="form-control businessNameValidation relative_settlor_select "
                            name="business_entity_owns" disabled readonly>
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
                            name="asset_business_ownership" value="{{ $data->asset_business_ownership??'' }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Estimated Value</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" min="0"
                            class="form-control probateCalculate estimateValue"
                            name="asset_business_estimated" value="${{ number_format($data->asset_business_estimated) ?? '0' }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Asset Type</h6>
                    <div class="input-group input-group-outline mb-3">

                        <select id="" class="form-control"
                            name="business_asset_type">
                            {{-- <option value="#" selected disabled>Select Asset Type</option> --}}
                            <option value="1" selected>Trust Asset </option>
                            {{-- <option value="2">Non-Trust Asset</option> --}}
                        </select>
                    </div>
                </div>
                <div class="row">
                    <p class="pt-4"><span>Subject to probate?</span>
                        <label class="@if($data-> assets_business_probate ==0)  d-none @endif  account_typeYes">
                            <input type="radio" name="assets_business_probate" checked value="1"
                                id="account_typeYes" class="ms-5 me-2 probateType" />Yes
                        </label>
                        <label class="@if($data-> assets_business_probate ==1)  d-none @endif  account_typeNo">
                            <input type="radio" name="assets_business_probate" checked value="0"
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
                            name="insurance_company_name" value="{{$data->insurance_company_name??''}}" required readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Type of Beneficiary</h6>
                    <div class="input-group input-group-outline mb-3">
                        <label class="form-label"> </label>
                        <select class="form-control" name="insurance_beneficiary_type"
                            onchange="beneficiaryType(this)">
                            <option value="#" selected disabled>{{ $data->insurance_beneficiary_type == 1? 'Life insurance lists you, your estate, or has no one listed as the beneficiary '
                                : ($data->insurance_beneficiary_type == 2 ? 'Life insurance that lists someone else, other than you, as the beneficiary'
                                 : ($data->insurance_beneficiary_type == 3 ? 'Life insurance that lists a trust/business as the beneficiary'
                               : 'NA'))}}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <h6 class="my-0 text-xs">Policy Number</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control"
                            name="insurance_policy_number"  value="{{$data->insurance_policy_number??''}}" readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Death Benefit</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" min="0"
                            class="form-control probateCalculate estimateValue"
                            name="insurance_death_benefit"  value="${{ number_format($data->insurance_death_benefit) ?? '0' }}"  readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Who's Life Is Insured</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control insuranceCompanyDisable"
                            name="who_life_insured"  value="{{ $data->who_life_insured??'' }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>
                    {{-- <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control insuranceCompanyDisable"
                            name="insurance_entity_owns" value="{{ $data->insurance_entity_owns??'' }}" readonly>
                    </div> --}}
                    <div class="input-group input-group-outline mb-3">
                        <label class="form-label">
                        </label>
                        <select
                            class="form-control insuranceCompanyDisable relative_settlor_select "
                            name="insurance_entity_owns" disabled readonly>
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
                        <input type="text" class="form-control insuranceCompanyDisable" readonly name="insurance_policy_owner" value="{{ $data->insurance_policy_owner??'' }}">
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Name of Person Who Is Insured</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" min="0" class="form-control insuranceCompanyDisable"
                            name="insurance_insured_person" value="{{ $data->insurance_insured_person??'' }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Asset Type</h6>
                    <div class="input-group input-group-outline mb-3">

                        <select id="" class="form-control"
                            name="lifeinsurance_asset_type">
                            <option value="2" selected>Non-Trust Asset</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <p class="pt-4"><span>Subject to probate?</span>
                        <label class="@if($data-> life_insurance_probate ==0)  d-none @endif account_typeYes">
                            <input type="radio" name="life_insurance_probate" checked value="1"
                                id="account_typeYes" class="ms-5 me-2 probateType" />Yes
                        </label>
                        <label class="@if($data-> life_insurance_probate ==1)  d-none @endif account_typeNo">
                            <input type="radio" name="life_insurance_probate" checked value="0"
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
                            name="financial_institute_name" value="{{ $data->financial_institute_name??'' }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Type of Account</h6>
                    <div class="input-group input-group-outline mb-3">
                        <label class="form-label"></label>
                        <select class="form-control" onchange="accoountType(this)"
                            name="financial_account_type">
                            <option value="#" selected disabled>{{ $data->financial_account_type == 2? 'Account with payable on death or transfer on death beneficiaries'
                                : ($data->financial_account_type == 3 ? 'Individual': ($data->financial_account_type == 4 ? 'Investment/Retirement Account with beneficiaries'
                                 : ($data->financial_account_type == 5 ? 'Investment/Retirement Account without beneficiaries'
                               : ($data->financial_account_type == 6? 'Joint Account' : 'NA'))))}}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>

                    <div class="input-group input-group-outline mb-3">
                        <label class="form-label">
                        </label>
                        <select
                            class="form-control financialInstituteDisable relative_settlor_select "
                            name="financial_entity_owns[]"  disabled readonly>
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
                        <input type="text" class="form-control"
                            name="financial_account_number" value="{{ $data->financial_account_number??'' }}" required readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Estimated Value</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" min="0"
                            class="form-control probateCalculate estimateValue"
                            name="asset_finance_estimated" value="${{ number_format($data->asset_finance_estimated) ?? '0' }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <h6 class="my-0 text-xs">Asset Type</h6>
                    <div class="input-group input-group-outline mb-3">
                        <select id="" class="form-control auto_asset_type"
                            name="financial_asset_type">
                            <option value="#" selected disabled>{{ $data->financial_asset_type == 1? 'Trust Asset'
                                : ($data->financial_asset_type == 2 ? 'Non-Trust Asset' : 'NA')}}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <p class="pt-4"><span>Subject to probate?</span>
                        <label class=" account_typeYes @if($data-> assets_finance_probate ==0)  d-none @endif">
                            <input type="radio" name="assets_finance_probate" checked value="1"
                                id="account_typeYes" class="ms-5 me-2 probateType" />Yes
                        </label>
                        <label class="account_typeNo @if($data-> assets_finance_probate ==1)  d-none @endif">
                            <input type="radio" name="assets_finance_probate" checked value="0"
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
                          <select class="form-control"
                              name="liability_type" required >
                              <option  disabled>Select Liability Type</option>
                              <option  selected disabled>{{ $data->type??'' }} </option>
                          </select>
                      </div>
                  </div>
                  <div class="row">
                      <h6 class="my-0 text-xs">Lender Name</h6>
                      <div class="input-group input-group-outline mb-3">
                          <input type="text" class="form-control mortgagesLender" value="{{$data->name??''  }}" name="name" required readonly>
                      </div>
                  </div>
                  <div class="row">
                      <h6 class="my-0 text-xs">Lender Address</h6>
                      <div class="input-group input-group-outline mb-3">
                          <input type="text" class="form-control mortgagesLenderDisable"
                              name="address"  value="{{ $data->address??'' }}" readonly>
                      </div>
                  </div>
                  <div class="row">
                      <h6 class="my-0 text-xs">Lender Telephone </h6>
                      <div class="input-group input-group-outline mb-3">
                          <input type="text" class="form-control mortgagesLenderDisable"
                              name="telephone"  value="{{ $data->telephone??'' }}" readonly>
                      </div>
                  </div>
                  <div class="row">
                      <h6 class="my-0 text-xs">Account Number</h6>
                      <div class="input-group input-group-outline mb-3">
                          <input type="text" class="form-control  mortgagesLenderDisable"
                              name="account_number" value="{{ $data->account_number }}" readonly>
                      </div>
                  </div>
                  <div class="row">
                      <h6 class="my-0 text-xs">Outstanding balance </h6>
                      <div class="input-group input-group-outline mb-3">
                          <input type="text" class="form-control estimateLiability liabilityCalculate  mortgagesLenderDisable"
                              name="outstanding_balance" value="{{ $data->outstanding_balance??'' }}" readonly>
                      </div>
                  </div>
                  <div class="row">
                      <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                      <div class="input-group input-group-outline mb-3">
                          <input type="text" class="form-control  mortgagesLenderDisable"
                              name="monthly_payment" value="{{ $data->monthly_payment??'' }}" readonly>
                      </div>
                  </div>
                  <div class="row">
                      <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                      <div class="input-group input-group-outline mb-3">
                          <input type="date" class="form-control  mortgagesLenderDisable"
                              name="payoff_date" value="{{ $data->payoff_date }}" readonly>
                      </div>
                  </div>

              </div>
              @endif
    </div>
</div>
