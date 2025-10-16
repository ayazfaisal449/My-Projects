<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form action="" id="BasicInfoSubmit">
                <input type="hidden" name="user_id" id="" value="{{ Auth::id() }}">
                <div class="row mt-3">

                    <div class="col-12">
                        <p class="navycolor"><b>What would you like to name your trust?</b></p>
                    </div>
                    <div class="col-12">
                        <h6 class="my-0 text-xs">Trust Name<sup class="text-danger ">*</sup>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="1">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </h6>
                        <div class="input-group input-group-outline mb-3">
                            {{-- <input type="hidden" class="form-control trustInput" value="0" name="trust_id"> --}}
                            <input type="hidden" class="form-control" value="{{ $basicInfo->id }}" name="trust_id">
                            <input type="text" class="form-control" name="trust_name"  id="trust_name"
                                value="{{ $basicInfo->trust_name ?? '' }}"
                                placeholder="e.g. John & Mary Smith Trust, Smith Family Trust or ABC Trust">
                        </div>
                        <span class="fs-6 fw-bold  invalid-feedback" id="trust_name_error" style="display:none;"></span>

                    </div>
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>About the Creator(s) of this Will or Trust
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="2">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                </button>
                            </b></p>

                        <a href="javascript:;"
                            class="ms-auto my-auto @if (sizeof($basicInfo->creators) > 1) AfterDeleteSettlor d-none @endif  me-3  px-1  addCreator btn btn-primary btn-3d btn-sm"><i
                                class="material-icons  position-relative text-lg">add</i>
                            Is there a Co-Creator of this Trust?
                        </a>

                    </div>
                    <div class="col-12">
                        <input type="hidden" class="form-control" value="{{ $basicInfo->creators[0]->id }}"
                            name="settlor_id[]">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Creator's Full Name<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control settlorDynamicNames NameDataList" id="settlor1NameText"
                                        value="{{ $basicInfo->creators[0]->settlor_name ?? '' }}" name="settlor_name[]"
                                        oninput="NameDataList()" list="NameDataList"
                                        placeholder="Enter First Middle Last name" >
                                        <span class="fs-6 fw-bold  invalid-feedback settlor_name_error" style="display:none;"></span>
                                    <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Date Of Birth</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control"
                                        value="{{ $basicInfo->creators[0]->settlor_dob ?? '' }}" name="settlor_dob[]">
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <h6 class="my-0 text-xs">SS / Tax ID</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control"
                                        value="{{ $basicInfo->creators[0]->settlor_taxID ?? '' }}"
                                        name="settlor_taxID[]" placeholder="XXX-XX-XXXX" >
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Mailing Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control usersAddressList"
                                        value="{{ $basicInfo->creators[0]->settlor_email ?? '' }}"
                                        name="settlor_email[]" oninput="backupUsersAddressList()"
                                        list="backupUsersAddressList"
                                        placeholder="Street Address, City, State, Zip Code">
                                    <datalist id="backupUsersAddressList">

                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Monthly Income <small>(Optional)</small></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" placeholder="4000"
                                        value="{{ $basicInfo->creators[0]->monthly_income ?? '' }}"
                                        name="monthly_income[]">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Monthly Savings For Retirement <small>(Optional)</small></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" placeholder="1000"
                                        value="{{ $basicInfo->creators[0]->monthly_retirement_saving ?? '' }}"
                                        name="monthly_retirement_saving[]">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Monthly Savings For Purposes Other Than Retirement <small>(Optional)</small></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" placeholder="400"
                                        value="{{ $basicInfo->creators[0]->monthly_other_saving ?? '' }}"
                                        name="monthly_other_saving[]">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Marital Status</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <select class="form-control" name="settlor_maritalStatus[]"
                                        onchange="marriedStatus(this,1)">
                                        <option value="" disabled selected>Marital Status</option>
                                        <option
                                            value="Single"{{ $basicInfo->creators[0]->settlor_maritalStatus == 'Single' ? 'selected' : '' }}>
                                            Single</option>
                                        <option value="Married"
                                            {{ $basicInfo->creators[0]->settlor_maritalStatus == 'Married' ? 'selected' : '' }}>
                                            Married</option>
                                        <option value="Divorced"
                                            {{ $basicInfo->creators[0]->settlor_maritalStatus == 'Divorced' ? 'selected' : '' }}>
                                            Divorced</option>
                                    </select>
                                </div>
                            </div>
                            <div
                                class="col-md-6  spouse1 {{ $basicInfo->creators[0]->settlor_maritalStatus != 'Married' ? 'd-none' : '' }}">
                                <h6 class="my-0 text-xs">Spouse Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control NameDataList"
                                        value="{{ $basicInfo->creators[0]->spouse_name ?? '' }}" name="spouse_name[]"
                                        placeholder="Enter First Middle Last name" oninput="NameDataList()"
                                        list="NameDataList">
                                    <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                            <div
                                class="col-md-6  spouse1 {{ $basicInfo->creators[0]->settlor_maritalStatus != 'Married' ? 'd-none' : '' }}">
                                <h6 class="my-0 text-xs">Spouse DOB</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control"
                                        value="{{ $basicInfo->creators[0]->spouse_dob ?? '' }}" name="spouse_dob[]"
                                        placeholder="Enter DOB">
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (sizeof($basicInfo->creators) > 1)
                        <div class="col-12">
                            <input type="hidden" class="form-control" value="{{ $basicInfo->creators[1]->id }}"
                                name="settlor_id[]">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Co-Creator Full Name (if applicable)<sup
                                            class="text-danger ">*</sup></h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control settlorDynamicNames NameDataList"
                                            value="{{ $basicInfo->creators[1]->settlor_name ?? '' }}" id="settlor2NameText"
                                            name="settlor_name[]" oninput="NameDataList()" list="NameDataList"
                                            placeholder="Enter First Middle Last name">
                                        <datalist id="NameDataList">

                                        </datalist>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Date Of Birth</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" class="form-control"
                                            value="{{ $basicInfo->creators[1]->settlor_dob ?? '' }}"
                                            name="settlor_dob[]">
                                    </div>
                                </div>
                                {{-- <div class="col-md-6">
                                    <h6 class="my-0 text-xs">SS / Tax ID</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control"
                                            value="{{ $basicInfo->creators[1]->settlor_taxID ?? '' }}"
                                            name="settlor_taxID[]" placeholder="XXX-XX-XXXX" >
                                    </div>
                                </div> --}}
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Mailing Address</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control usersAddressList"
                                            value="{{ $basicInfo->creators[1]->settlor_email ?? '' }}"
                                            name="settlor_email[]" oninput="backupUsersAddressList()"
                                            list="backupUsersAddressList"
                                            placeholder="Street Address, City, State, Zip Code">
                                        <datalist id="backupUsersAddressList">

                                        </datalist>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Monthly Income <small>(Optional)</small></h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control" placeholder="4000"
                                            value="{{ $basicInfo->creators[1]->monthly_income ?? '' }}"
                                            name="monthly_income[]">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Monthly Savings For Retirement <small>(Optional)</small></h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control" placeholder="1000"
                                            value="{{ $basicInfo->creators[1]->monthly_retirement_saving ?? '' }}"
                                            name="monthly_retirement_saving[]">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Monthly Savings For Purposes Other Than Retirement <small>(Optional)</small></h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control" placeholder="400"
                                            value="{{ $basicInfo->creators[1]->monthly_other_saving ?? '' }}"
                                            name="monthly_other_saving[]">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Marital Status</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <select class="form-control" name="settlor_maritalStatus[]"
                                            onchange="marriedStatus(this,2)">
                                            <option value="" disabled selected>Marital Status</option>
                                            <option
                                                value="Single"{{ $basicInfo->creators[1]->settlor_maritalStatus == 'Single' ? 'selected' : '' }}>
                                                Single</option>
                                            <option value="Married"
                                                {{ $basicInfo->creators[1]->settlor_maritalStatus == 'Married' ? 'selected' : '' }}>
                                                Married</option>
                                            <option value="Divorced"
                                                {{ $basicInfo->creators[1]->settlor_maritalStatus == 'Divorced' ? 'selected' : '' }}>
                                                Divorced</option>
                                        </select>
                                    </div>
                                </div>
                                <div
                                    class="col-md-6  spouse2 {{ $basicInfo->creators[1]->settlor_maritalStatus != 'Married' ? 'd-none' : '' }} ">
                                    <h6 class="my-0 text-xs">Spouse Name</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" class="form-control NameDataList"
                                            value="{{ $basicInfo->creators[1]->spouse_name ?? '' }}"
                                            name="spouse_name[]" placeholder="Enter First Middle Last name"
                                            oninput="NameDataList()" list="NameDataList">
                                        <datalist id="NameDataList">

                                        </datalist>
                                    </div>
                                </div>
                                <div
                                    class="col-md-6  spouse2 {{ $basicInfo->creators[1]->settlor_maritalStatus != 'Married' ? 'd-none' : '' }} ">
                                    <h6 class="my-0 text-xs">Spouse DOB</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" class="form-control"
                                            value="{{ $basicInfo->creators[1]->spouse_dob ?? '' }}"
                                            name="spouse_dob[]" placeholder="Enter DOB">
                                    </div>
                                </div>

                                <div class="col-md-6 d-flex">
                                    <div class=" ms-auto my-auto  me-3" style="border: none;">
                                        <a href="javascript:void(0)"
                                            class="deleter removeCreator btn btn-sm btn-outline-danger "
                                            data-id="{{ $basicInfo->creators[1]->id }}"
                                            data-name ="{{ $basicInfo->creators[1]->settlor_name ?? 'NA' }}"><i
                                                class="material-icons  text-danger position-relative text-lg">delete</i>Don't
                                            Have A Co-Creator</a>
                                    </div>
                                </div>

                            </div>

                        </div>
                    @endif
                    <div class="col-12" id="customFieldsCreator">
                    </div>

                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>List Your Residuary Beneficiaries</b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="3">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm addBeneficiaries">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</i>
                        </a>
                    </div>
                    <div class="col-12" id="customFieldsBeneficiaries">
                    </div>
                    <div class="col-12">

                        @foreach ($basicInfo->beneficiaries as $key => $beneficiary)
                            @if ($beneficiary->type == 1 && $beneficiary->beneficiary_type == 'general')
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Beneficiary's Full Name<sup
                                                class="text-danger ">*</sup>
                                        </h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" value="{{ $beneficiary->beneficiary_name ?? '' }}"
                                                class="form-control BeneficiaryName NameDataList"
                                                name="beneficiary_name[]" placeholder="Enter First Middle Last name"
                                                required oninput="NameDataList()" list="NameDataList">
                                            <datalist id="NameDataList">

                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Date Of Birth</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" value="{{ $beneficiary->beneficiary_dob ?? '' }}"
                                                class="form-control BeneficiaryDisable" name="beneficiary_dob[]">
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-6">
                                    <h6 class="my-0 text-xs">SS / Tax ID</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" value="{{ $beneficiary->beneficiary_taxID ?? '' }}"
                                            class="form-control BeneficiaryDisable" name="beneficiary_taxID[]" placeholder="XXX-XX-XXXX" >
                                    </div>
                                </div> --}}
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Beneficiary's Relationship To The Creator(s)</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <select class="form-control BeneficiaryDisable"
                                                name="relative_to_settlor[]">
                                                <option value="#" disabled selected>Beneficiary's Relationship To
                                                    The Creator(s)</option>
                                                <option value="1"
                                                    {{ $beneficiary->relative_to_settlor == '1' ? 'selected' : '' }}>
                                                    Child
                                                </option>
                                                <option value="2"
                                                    {{ $beneficiary->relative_to_settlor == '2' ? 'selected' : '' }}>
                                                    Relative
                                                </option>
                                                <option value="3"
                                                    {{ $beneficiary->relative_to_settlor == '3' ? 'selected' : '' }}>
                                                    Organization
                                                </option>
                                                <option value="4"
                                                    {{ $beneficiary->relative_to_settlor == '4' ? 'selected' : '' }}>
                                                    Other
                                                    Beneficiary</option>
                                                <option value="5"
                                                    {{ $beneficiary->relative_to_settlor == '5' ? 'selected' : '' }}>
                                                    Spouse
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="my-0 text-xs">Which Creator Is This Beneficiary Related To?</h6>
                                        <div class="input-group input-group-outline mb-3">
                                            <select class="form-control relative_settlor_select BeneficiaryDisable"
                                                name="relative_which_settlor[]">
                                                <option value="#" disabled selected>Which Creator Is This
                                                    Beneficiary Related To?
                                                </option>
                                                <option value="1"
                                                    {{ $beneficiary->relative_which_settlor == '1' ? 'selected' : '' }}>
                                                    Creator:{{ $basicInfo->creators[0]->settlor_name ?? 'NA' }}
                                                </option>
                                                <option value="2"
                                                    {{ $beneficiary->relative_which_settlor == '2' ? 'selected' : '' }}>
                                                    Co-Creator: {{ $basicInfo->creators[1]->settlor_name ?? 'NA' }}
                                                </option>
                                                <option value="both"
                                                    {{ $beneficiary->relative_which_settlor == 'both' ? 'selected' : '' }}>
                                                    Both
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p><span><b> Special Needs?</b>
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="4">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                                <label>
                                                    <input type="radio" name="special_needs[{{ $key }}]"
                                                        value="1"
                                                        {{ $beneficiary->special_needs == '1' ? 'checked' : '' }}
                                                        class="ms-5 me-2" />Yes
                                                </label>
                                                <label>
                                                    <input type="radio" name="special_needs[{{ $key }}]"
                                                        value="0"
                                                        {{ $beneficiary->special_needs == '0' ? 'checked' : '' }}
                                                        class="ms-2 me-3" />No
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col-md-12">
                                            <p><span><b> Minor?</b>
                                                    <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                        id="" data-id="5">
                                                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                                <label>
                                                    <input type="radio" name="minor[{{ $key }}]"
                                                        value="1"
                                                        {{ $beneficiary->minor == '1' ? 'checked' : '' }}
                                                        class="ms-5 me-2" />Yes
                                                </label>
                                                <label>
                                                    <input type="radio" name="minor[{{ $key }}]"
                                                        value="0"
                                                        {{ $beneficiary->minor == '0' ? 'checked' : '' }}
                                                        class="ms-2 me-3" />No
                                                </label>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <div class=" ms-auto my-auto  me-3" style="border: none;">
                                            <a href="javascript:void(0)"
                                                class="delete removequestion btn btn-sm btn-outline-danger "
                                                data-id="{{ $beneficiary->id }}"
                                                data-name ="{{ $beneficiary->beneficiary_name ?? 'NA' }}"><i
                                                    class="material-icons position-relative text-lg">delete</i>
                                                Delete</a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                    </div>


                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>List Beneficiaries If Your Descendants Fail To Survive</b>
                            <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                data-id="17">
                                <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                            </button>
                        </p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm addDescendantBeneficiaries">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</i>
                        </a>
                    </div>
                    <div class="col-12" id="customFieldsDescendantBeneficiaries">
                    </div>
                    <div class="col-12">

                        @foreach ($basicInfo->beneficiaries2 as $key => $beneficiary)
                        @if ($beneficiary->beneficiary_type == 'general')
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Beneficiary's Full Name<sup class="text-danger ">*</sup>
                                    </h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" value="{{ $beneficiary->beneficiary_name ?? '' }}"
                                            class="form-control DescendantBeneficiaryName NameDataList"
                                            name="descendant_beneficiary_name[]" oninput="NameDataList()"
                                            list="NameDataList" placeholder="Enter First Middle Last name" required>
                                        <datalist id="NameDataList">

                                        </datalist>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Date Of Birth</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" value="{{ $beneficiary->beneficiary_dob ?? '' }}"
                                            class="form-control DescendantBeneficiaryDisable"
                                            name="descendant_beneficiary_dob[]">
                                    </div>
                                </div>
                                {{-- <div class="col-md-6">
                                    <h6 class="my-0 text-xs">SS / Tax ID</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" value="{{ $beneficiary->beneficiary_taxID ?? '' }}"
                                            class="form-control DescendantBeneficiaryDisable" name="descendant_beneficiary_taxID[]" placeholder="XXX-XX-XXXX" >
                                    </div>
                                </div> --}}
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Beneficiary's Relationship To The Creator(s)</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <select class="form-control DescendantBeneficiaryDisable"
                                            name="descendant_relative_to_settlor[]">
                                            <option value="#" disabled selected>Beneficiary's Relationship To The
                                                Creator(s)</option>
                                            <option value="1"
                                                {{ $beneficiary->relative_to_settlor == '1' ? 'selected' : '' }}>Child
                                            </option>
                                            <option value="2"
                                                {{ $beneficiary->relative_to_settlor == '2' ? 'selected' : '' }}>
                                                Relative
                                            </option>
                                            <option value="3"
                                                {{ $beneficiary->relative_to_settlor == '3' ? 'selected' : '' }}>
                                                Organization
                                            </option>
                                            <option value="4"
                                                {{ $beneficiary->relative_to_settlor == '4' ? 'selected' : '' }}>Other
                                                Beneficiary</option>
                                            <option value="5"
                                                {{ $beneficiary->relative_to_settlor == '5' ? 'selected' : '' }}>Spouse
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="my-0 text-xs">Which Creator Is This Beneficiary Related To?</h6>
                                    <div class="input-group input-group-outline mb-3">
                                        <select
                                            class="form-control relative_settlor_select DescendantBeneficiaryDisable"
                                            name="descendant_relative_which_settlor[]">
                                            <option value="#" disabled selected>Which Creator Is This Beneficiary
                                                Related To?
                                            </option>
                                            <option value="1"
                                                {{ $beneficiary->relative_which_settlor == '1' ? 'selected' : '' }}>
                                                Creator: {{ $basicInfo->creators[0]->settlor_name ?? 'NA' }}
                                            </option>
                                            <option value="2"
                                                {{ $beneficiary->relative_which_settlor == '2' ? 'selected' : '' }}>
                                                Co-Creator: {{ $basicInfo->creators[1]->settlor_name ?? 'NA' }}
                                            </option>
                                            <option value="both"
                                                {{ $beneficiary->relative_which_settlor == 'both' ? 'selected' : '' }}>
                                                Both
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <p><span><b> Special Needs?</b>
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="4">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </span>
                                            <label>
                                                <input type="radio"
                                                    name="descendant_special_needs[{{ $key }}]"
                                                    value="1"
                                                    {{ $beneficiary->special_needs == '1' ? 'checked' : '' }}
                                                    class="ms-5 me-2" />Yes
                                            </label>
                                            <label>
                                                <input type="radio"
                                                    name="descendant_special_needs[{{ $key }}]"
                                                    value="0"
                                                    {{ $beneficiary->special_needs == '0' ? 'checked' : '' }}
                                                    class="ms-2 me-3" />No
                                            </label>
                                        </p>
                                    </div>
                                    <div class="col-md-12">
                                        <p><span><b> Minor?</b>
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="5">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </span>
                                            <label>
                                                <input type="radio" name="descendant_minor[{{ $key }}]"
                                                    value="1" {{ $beneficiary->minor == '1' ? 'checked' : '' }}
                                                    class="ms-5 me-2" />Yes
                                            </label>
                                            <label>
                                                <input type="radio" name="descendant_minor[{{ $key }}]"
                                                    value="0" {{ $beneficiary->minor == '0' ? 'checked' : '' }}
                                                    class="ms-2 me-3" />No
                                            </label>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex">
                                    <div class=" ms-auto my-auto  me-3" style="border: none;">
                                        <a href="javascript:void(0)"
                                            class="delete removequestion btn btn-sm btn-outline-danger "
                                            data-id="{{ $beneficiary->id }}"
                                            data-name ="{{ $beneficiary->beneficiary_name ?? 'NA' }}"><i
                                                class="material-icons text-danger position-relative text-lg">delete</i>
                                            Delete</a>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach

                    </div>

                </div>
                <div class="button-row d-flex justify-content-end mt-4">
                    <div>
                        <button class="btn  btn-primary btn-3d ms-auto  mb-0 me-3  btn-sm  save-only" type="submit"
                        title="Save Only" data-type="2">Save</button>
                    </div>
                    <div>
                        <button class="btn bg-gradient-warning  btn-sm mb-0 me-3 save-exist " type="submit"
                            title="Dashboard" data-type="0">Save & Exit</button>
                    </div>
                    <div>
                        <button class="btn btn-primary btn-3d  ms-auto mb-0  btn-sm  save-next" type="submit"
                            title="Save & Next" data-type="1">Save & Next</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!------------Step 1----------------->
<script>
    //Spouse Name
    function marriedStatus(val, type) {

        var data = $(val).val().trim(); // Get trimmed value

        if (type == 1) { //for creator 1
            if (data === 'Married') {
                $('.spouse1').removeClass('d-none');
            } else {
                $('.spouse1').addClass('d-none'); // Corrected method name to addClass
            }
        } else { // for creator 2
            if (data === 'Married') {
                $('.spouse2').removeClass('d-none');
            } else {
                $('.spouse2').addClass('d-none'); // Corrected method name to addClass
            }
        }
    }
</script>
<!--Add  Creators-->
<script>
    $(document).ready(function() {
        let settlorCount = 1;
        $(".addCreator").click(function() {
            // if (settlorCount <= 1) {
            $("#customFieldsCreator").prepend(`<div class="row mt-3">
                    <div class="col-md-6">
                    <h6 class="my-0 text-xs">Co-Creator Full Name (if applicable)<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control settlorDynamicNames NameDataList" id="getSettlorName" name="settlor_name[]" oninput="NameDataList()" list="NameDataList" placeholder="Enter First Middle Last name">
                           <span class="fs-6 fw-bold  invalid-feedback settlor_name_error" style="display:none;"></span>
                        <datalist id="NameDataList">

</datalist>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Date Of Birth</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control" name="settlor_dob[]" >
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Mailing Address</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control usersAddressList"
                            name="settlor_email[]" oninput="backupUsersAddressList()" list="backupUsersAddressList" placeholder="Street Address, City, State, Zip Code">
                            <datalist id="backupUsersAddressList">

</datalist>
                    </div>
                </div>
                <div class="col-md-6">
                   <h6 class="my-0 text-xs">Monthly Income <small>(Optional)</small></h6>
                    <div class="input-group input-group-outline mb-3">
                     <input type="text" class="form-control" placeholder="4000" name="monthly_income[]">
                   </div>
               </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Monthly Savings For Retirement <small>(Optional)</small></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control" placeholder="1000" name="monthly_retirement_saving[]">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Monthly Savings For Purposes Other Than Retirement <small>(Optional)</small></h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="text" class="form-control" placeholder="400" name="monthly_other_saving[]">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Marital Status</h6>
                    <div class="input-group input-group-outline mb-3">
                        <select class="form-control" name="settlor_maritalStatus[]" onchange="marriedStatus(this,2)">
                            <option value="Single" selected>Single</option>
                            <option value="Married">Married</option>
                            <option value="Divorced">Divorced</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6  spouse2 d-none">
                        <h6 class="my-0 text-xs">Spouse Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control NameDataList" name="spouse_name[]" placeholder="Enter First Middle Last name" oninput="NameDataList()" list="NameDataList">
                            <datalist id="NameDataList"></datalist>
                        </div>
                    </div>
                <div class="col-md-6  spouse2 d-none">
                        <h6 class="my-0 text-xs">Spouse DOB</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control" name="spouse_dob[]" placeholder="Enter DOB">
                        </div>
                    </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                     <a  href="javascript:;" class="remCF btn btn-sm btn-outline-danger" id="customFieldsCreator" name="customFieldName[]">

                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Don't Have A Co-Creator
                          </a>
                        </div>
                      </div>
                  </div>`);
            settlorCount++;
             $('.addCreator').addClass('d-none');
             $('.settlor2data').removeClass('d-none')
            var settlorInputs = document.querySelectorAll('.settlorDynamicNames');
            settlorInputs.forEach(function(input) {
                input.addEventListener('input', populateSettlorNames);
            });

            // } else {

            //     toastr.warning('You can Select only ' + settlorCount + ' Creators', 'Warning');
            // }


        });

        $(document).on('click', ".remCF", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getSettlorName').val();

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
                     $('.addCreator').removeClass('d-none')
                     $('.settlor2data').addClass('d-none')
                    populateSettlorNames();
                }
            })

            //end swal


            //  settlorCount--;
        })


    });
</script>
<!--Add Beneficiaries-->
<script>
    $(document).ready(function() {

        var key = '{{ $basicInfo->beneficiaries->count() }}';
        $(".addBeneficiaries").click(function() {

            $("#customFieldsBeneficiaries").prepend(`<div class="row">
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary's Full Name<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline mb-3">
                    <input type="text" class="form-control NameDataList" id="getBeneficiary" name="beneficiary_name[]" oninput="NameDataList()" list="NameDataList" placeholder="Enter First Middle Last name" required>
                    <datalist id="NameDataList">

</datalist>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="my-0 text-xs">Date Of Birth</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control" name="beneficiary_dob[]">
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary's Relationship To The Creator(s)</h6>
                <div class="input-group input-group-outline mb-3">
                    <select class="form-control" name="relative_to_settlor[]">
                        <option value="#" disabled selected>Beneficiary's Relationship To The Creator(s)</option>
                        <option value="1">Child</option>
                        <option value="2">Relative</option>
                        <option value="3">Organization</option>
                        <option value="4">Other Beneficiary</option>
                        <option value="5">Spouse</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="my-0 text-xs">Which Creator Is This Beneficiary Related To?</h6>
                <div class="input-group input-group-outline mb-3">
                    <select class="form-control relative_settlor_select" name="relative_which_settlor[]">

                    </select>
                </div>
            </div>
            <div class="row">
                        <div class="col-md-12">
                            <p><span><b> Special Needs?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="4">
                            <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                        </button>
                                </span>
                                <label>
                                    <input type="radio" name="special_needs[${key}]" value="1" checked
                                        class="ms-5 me-2" />Yes
                                </label>
                                <label>
                                    <input type="radio" name="special_needs[${key}]" value="0" class="ms-2 me-3" />No
                                </label>
                            </p>
                        </div>
                        <div class="col-md-12">
                            <p><span><b> Minor?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="5">
                            <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                        </button>
                                </span>
                                <label>
                                    <input type="radio" name="minor[${key}]" value="1" checked class="ms-5 me-2" />Yes
                                </label>
                                <label>
                                    <input type="radio" name="minor[${key}]" value="0" class="ms-2 me-3" />No
                                </label>
                            </p>
                        </div>
                    </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
    <a  href="javascript:;" class="removeBeneficiary btn btn-sm btn-outline-danger" id="customFieldsBeneficiaries" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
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

            key++;
            onAppendPopulateSettlorNames();
        });

        $(document).on('click', ".removeBeneficiary", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getBeneficiary').val();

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
<!--Add Descendant Beneficiaries-->
<script>
    $(document).ready(function() {

        var key = '{{ $basicInfo->beneficiaries2->count() }}';
        $(".addDescendantBeneficiaries").click(function() {


            $("#customFieldsDescendantBeneficiaries").prepend(`<div class="row">
                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary's Full Name<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline mb-3">
                    <input type="text" class="form-control NameDataList" id="getDescendantBeneficiary" name="descendant_beneficiary_name[]" oninput="NameDataList()" list="NameDataList" placeholder="Enter First Middle Last name" required>
                    <datalist id="NameDataList">

</datalist>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="my-0 text-xs">Date Of Birth</h6>
                    <div class="input-group input-group-outline mb-3">
                        <input type="date" class="form-control" name="descendant_beneficiary_dob[]">
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="my-0 text-xs">Beneficiary's Relationship To The Creator(s)</h6>
                <div class="input-group input-group-outline mb-3">
                    <select class="form-control" name="descendant_relative_to_settlor[]">
                        <option value="#" disabled selected>Beneficiary's Relationship To The Creator(s)</option>
                        <option value="1">Child</option>
                        <option value="2">Relative</option>
                        <option value="3">Organization</option>
                        <option value="4">Other Beneficiary</option>
                        <option value="5">Spouse</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="my-0 text-xs">Which Creator Is This Beneficiary Related To?</h6>
                <div class="input-group input-group-outline mb-3">
                    <select class="form-control relative_settlor_select" name="descendant_relative_which_settlor[]">

                    </select>
                </div>
            </div>
            <div class="row">
                        <div class="col-md-12">
                            <p><span><b> Special Needs?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="4">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                                </span>
                                <label>
                                    <input type="radio" name="descendant_special_needs[${key}]" value="1" checked
                                        class="ms-5 me-2" />Yes
                                </label>
                                <label>
                                    <input type="radio" name="descendant_special_needs[${key}]" value="0" class="ms-2 me-3" />No
                                </label>
                            </p>
                        </div>
                        <div class="col-md-12">
                            <p><span><b> Minor?</b>
                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id="" data-id="5">
                        <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                    </button>
                                </span>
                                <label>
                                    <input type="radio" name="descendant_minor[${key}]" value="1" checked class="ms-5 me-2" />Yes
                                </label>
                                <label>
                                    <input type="radio" name="descendant_minor[${key}]" value="0" class="ms-2 me-3" />No
                                </label>
                            </p>
                        </div>
                    </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                     <a href="javascript:;" class="remDescendantBeneficiary btn btn-sm btn-outline-danger" id="customFieldsDescendantBeneficiaries" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`)
            key++;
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

        $(document).on('click', ".remDescendantBeneficiary", function() {

            //open swal model
            let name = $(this).parent().parent().parent().parent().find('#getDescendantBeneficiary')
                .val();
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


            //  settlorCount--;
        })
    });
</script>
<script>
    function SettlorNameText(){
    settlor1Name = $('#settlor1NameText').val();
    settlor2Name = $('#settlor2NameText').val();
    $('.dynamicSettlor1Name').text(settlor1Name);
    $('.dynamicSettlor2Name').text(settlor2Name);
}
</script>

<script>
    function populateSettlorNames() {
        const settlorInputs = document.getElementsByClassName('settlorDynamicNames');
        const relativeSelects = document.getElementsByClassName('relative_settlor_select');

        // Iterate over each select element with the class 'relative_settlor_select'
        for (let j = 0; j < relativeSelects.length; j++) {
            const relativeSelect = relativeSelects[j];
            // Clear existing options
            relativeSelect.innerHTML = '<option value="#" disabled selected>Select Owner</option>';

            // Populate options with settlor names
            for (let i = 0; i < settlorInputs.length; i++) {
                const settlor = settlorInputs[i];
                const option = document.createElement('option');
                option.value = i + 1;
                // Assign settlor value to settlor1Name or settlor2Name based on the value of i
                if (i === 0) {

                    settlor1Name = settlor.value;
                    $('.dynamicSettlor1Name').text(settlor1Name)

                } else if (i === 1) {

                    settlor2Name = settlor.value;
                    $('.dynamicSettlor2Name').text(settlor2Name)

                }
                if (i == 0) {
                    option.textContent =  settlor.value;
                    relativeSelect.appendChild(option);
                } else if (i > 0) {
                    option.textContent =  settlor.value;
                    relativeSelect.appendChild(option);
                    const option1 = document.createElement('option');
                    option1.value = 'both';
                    option1.textContent = 'both';
                    relativeSelect.appendChild(option1);
                }
            }
        }
    }

    // Call the function initially
    // document.addEventListener('DOMContentLoaded', populateSettlorNames);

    // Add event listeners to settlor name inputs to update options whenever the value changes
    var settlorInputs = document.querySelectorAll('.settlorDynamicNames');
    settlorInputs.forEach(function(input) {
        input.addEventListener('input', populateSettlorNames);
    });
</script>
<script>
    function onAppendPopulateSettlorNames() {
        const settlorInputs = document.getElementsByClassName('settlorDynamicNames');
        const relativeSelects = document.getElementsByClassName('relative_settlor_select');

        // Iterate over each select element with the class 'relative_settlor_select'
        for (let j = 0; j < relativeSelects.length; j++) {
            const relativeSelect = relativeSelects[j];
            // Check if "Select Owner" option is already present
            let selectCreatorOptionExists = false;
            for (let k = 0; k < relativeSelect.options.length; k++) {
                if (relativeSelect.options[k].value === "#") {
                    selectCreatorOptionExists = true;
                    break;
                }
            }
            // If "Select Owner" option is not present, add it
            if (!selectCreatorOptionExists) {
                const defaultOption = document.createElement('option');
                defaultOption.value = "#";
                defaultOption.disabled = true;
                defaultOption.selected = true;
                defaultOption.textContent = "Select Owner";
                relativeSelect.appendChild(defaultOption);
            }

            // Populate options with settlor names
            for (let i = 0; i < settlorInputs.length; i++) {
                const settlor = settlorInputs[i];
                const option = document.createElement('option');
                option.value = i + 1;
                // Assign settlor value to settlor1Name or settlor2Name based on the value of i
                if (i === 0) {
                    settlor1Name = settlor.value;
                    $('.dynamicSettlor1Name').text(settlor1Name);
                } else if (i === 1) {
                    settlor2Name = settlor.value;
                    $('.dynamicSettlor2Name').text(settlor2Name);
                }
                if (i == 0) {
                    option.textContent =  settlor.value;
                } else if (i > 0) {
                    option.textContent =  settlor.value;
                }
                // Check if the option is already present
                let optionExists = false;
                for (let k = 0; k < relativeSelect.options.length; k++) {
                    if (relativeSelect.options[k].value == option.value) {
                        optionExists = true;
                        break;
                    }
                }
                if (!optionExists) {
                    relativeSelect.appendChild(option);
                }
            }
  //check settlor lenght
  if(settlorInputs.length > 1)
            {
            // Check if the "both" option is already present
            let bothOptionExists = false;
            for (let k = 0; k < relativeSelect.options.length; k++) {
                if (relativeSelect.options[k].value === "both") {
                    bothOptionExists = true;
                    break;
                }
            }
            // If the "both" option is not present, add it
            if (!bothOptionExists) {
                const optionBoth = document.createElement('option');
                optionBoth.value = 'both';
                optionBoth.textContent = 'both';
                relativeSelect.appendChild(optionBoth);
            }
        }
        }
    }
</script>

<!-------------Data List ------------------>
<script>
    // whatEntityOwn ?
    function NameDataList() {
        // Get all input values
        let enteredValues = $('.NameDataList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#NameDataList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#NameDataList').append('<option value="' + value + '"></option>');
        });
    }

    // user address list
    function backupUsersAddressList() {
        // Get all input values
        let enteredValues = $('.usersAddressList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#backupUsersAddressList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#backupUsersAddressList').append('<option value="' + value + '"></option>');
        });
    }
    // user telephone number list
    function backupUsersTelephoneList() {
        // Get all input values
        let enteredValues = $('.usersTelephoneList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#backupUsersTelephoneList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#backupUsersTelephoneList').append('<option value="' + value + '"></option>');
        });
    }
    // user Mobile number list
    function backupUsersMobileList() {
        // Get all input values
        let enteredValues = $('.usersMobileList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#backupUsersMobileList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#backupUsersMobileList').append('<option value="' + value + '"></option>');
        });
    }


    //Business Data List ?
    function BusinessDataList() {
        // Get all input values
        let enteredValues = $('.BusinessDataList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#BusinessDataList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#BusinessDataList').append('<option value="' + value + '"></option>');
        });
    }
    //Insurance Company Data List ?
    function InsuranceCompanyDataList() {
        // Get all input values
        let enteredValues = $('.InsuranceCompanyDataList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#InsuranceCompanyDataList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#InsuranceCompanyDataList').append('<option value="' + value + '"></option>');
        });
    }
    //Bank Datalist
    function bankNameDataList() {
        // Get all input values
        let enteredValues = $('.bankNameDataList').map(function() {
            return $(this).val();
        }).get();

        // Remove duplicates and empty values
        enteredValues = [...new Set(enteredValues)].filter(value => value);

        // Clear the current options
        $('#bankNameDataList').empty();

        // Add new options from the enteredValues array
        enteredValues.forEach(function(value) {
            $('#bankNameDataList').append('<option value="' + value + '"></option>');
        });
    }
</script>
