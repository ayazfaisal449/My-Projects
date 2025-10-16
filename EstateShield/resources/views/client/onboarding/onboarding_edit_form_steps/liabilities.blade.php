<div class="card">
    <div class="card-body">
        <div class="multisteps-form__content">
            <form action="" id="LiabilitiesSubmit">
                <input type="hidden" class="form-control" value="{{ $basicInfo->id }}" name="trust_id">
                <div class="row mt-3">
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Mortgages</b></p>
                        <a href="javascript:;" class="ms-auto my-auto  me-3  btn btn-primary btn-3d btn-sm Mortgages">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>

                    </div>
                    <div class="col-12" id="customFieldsMortgages">
                    </div>
                    @if ($liabilities)
                        <div class="col-12">
                            @foreach ($liabilities as $liability)
                                @if ($liability->type == 'mortgages')
                                    <div class="row liability-set" id="mortgagesLabel">
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Name</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control mortgagesLender NameDataList"
                                                    name="mortgages_name[]" placeholder=" e.g. ABC Bank"
                                                    value="{{ $liability->name ?? '' }}" oninput="NameDataList()"
                                                    list="NameDataList">
                                                <datalist id="NameDataList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Who Owns This Debt?
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="75">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="form-label">
                                                </label>
                                                <select class="form-control realestateDisable relative_settlor_select "
                                                    name="mortgages_loan_owned[]" required
                                                    id="mortgagesLoanRelativeSettlor">
                                                    <option value="#" selected disabled>Select Owner </option>
                                                    <option value="1"
                                                        {{ $liability->loan_owned == '1' ? 'selected' : '' }}>
                                                        {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                    </option>
                                                    <option value="2"
                                                        {{ $liability->loan_owned == '2' ? 'selected' : '' }}
                                                        class="healthcareSattlor2">
                                                        {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                    <option value="both" class="healthcareSattlor2"
                                                        {{ $liability->loan_owned == 'both' ? 'selected' : '' }}>
                                                        Both
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Address</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control mortgagesLenderDisable usersAddressList"
                                                    name="mortgages_address[]"
                                                    placeholder="Street Address, City, State, Zip Code"
                                                    value="{{ $liability->address ?? '' }}"
                                                    oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                <datalist id="backupUsersAddressList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Telephone </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control mortgagesLenderDisable usersTelephoneList"
                                                    name="mortgages_telephone[]" placeholder="(123)345-6789"
                                                    value="{{ $liability->telephone ?? '' }}"
                                                    oninput="backupUsersTelephoneList()"
                                                    list="backupUsersTelephoneList">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Account Number</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control  mortgagesLenderDisable"
                                                    name="mortgages_account_number[]" placeholder="123456-789"
                                                    value="{{ $liability->account_number ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Outstanding balance </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control estimateLiability liabilityCalculate  mortgagesLenderDisable"
                                                    name="mortgages_outstanding_balance[]"
                                                    placeholder="Enter numeric values only"
                                                     value="{{ is_numeric($liability->outstanding_balance) ? number_format($liability->outstanding_balance, 2) : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control  mortgagesLenderDisable"
                                                    name="mortgages_monthly_payment[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ $liability->monthly_payment ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="date" class="form-control  mortgagesLenderDisable"
                                                    name="mortgages_payoff_date[]"
                                                    value="{{ $liability->payoff_date ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-flex">
                                            <div class=" ms-auto my-auto  me-3" style="border: none;">

                                                <a href="javascript:void(0)"
                                                    class="deleteAsset btn btn-sm btn-outline-danger"
                                                    onclick="deleteLiabilities({{ $liability->id }}, this)"><i
                                                        class="material-icons text-danger position-relative text-lg">delete</i>
                                                    Delete</a></a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Student Loans</b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm studentLoans">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12" id="customFieldsStudentLoans">
                    </div>
                    @if ($liabilities)
                        <div class="col-12">
                            @foreach ($liabilities as $liability)
                                @if ($liability->type == 'student_loan')
                                    <div class="row liability-set" id="StudentLabel">
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Name</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control studentLender NameDataList"
                                                    name="student_name[]" placeholder=" e.g. ABC Bank"
                                                    value="{{ $liability->name ?? '' }}" oninput="NameDataList()"
                                                    list="NameDataList">
                                                <datalist id="NameDataList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Who Owns This Debt?
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="75">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="form-label">
                                                </label>
                                                <select class="form-control realestateDisable relative_settlor_select "
                                                    name="student_loan_owned[]" required
                                                    id="studentLoanRelativeSettlor">
                                                    <option value="#" selected disabled>Select Owner </option>
                                                    <option value="1"
                                                        {{ $liability->loan_owned == '1' ? 'selected' : '' }}>
                                                        {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                    </option>
                                                    <option value="2"
                                                        {{ $liability->loan_owned == '2' ? 'selected' : '' }}
                                                        class="healthcareSattlor2">
                                                        {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                    <option value="both" class="healthcareSattlor2"
                                                        {{ $liability->loan_owned == 'both' ? 'selected' : '' }}>
                                                        Both
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Address</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control StudentLenderDisable usersAddressList"
                                                    name="student_address[]"
                                                    placeholder="Street Address, City, State, Zip Code"
                                                    value="{{ $liability->address ?? '' }}"
                                                    oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                <datalist id="backupUsersAddressList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Telephone </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control StudentLenderDisable usersTelephoneList"
                                                    name="student_telephone[]" placeholder="(123)345-6789"
                                                    value="{{ $liability->telephone ?? '' }}"
                                                    oninput="backupUsersTelephoneList()"
                                                    list="backupUsersTelephoneList">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Account Number</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control  StudentLenderDisable"
                                                    name="student_account_number[]" placeholder="123456-789"
                                                    value="{{ $liability->account_number ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Outstanding balance </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control estimateLiability liabilityCalculate  StudentLenderDisable"
                                                    name="student_outstanding_balance[]"
                                                    placeholder="Enter numeric values only"
                                                     value="{{ is_numeric($liability->outstanding_balance) ? number_format($liability->outstanding_balance, 2) : '' }}"
                                                    >
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control  StudentLenderDisable"
                                                    name="student_monthly_payment[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ $liability->monthly_payment ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="date" class="form-control   StudentLenderDisable"
                                                    name="student_payoff_date[]"
                                                    value="{{ $liability->payoff_date ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-flex">
                                            <div class=" ms-auto my-auto  me-3" style="border: none;">

                                                <a href="javascript:void(0)"
                                                    class="deleteAsset btn btn-sm btn-outline-danger"
                                                    onclick="deleteLiabilities({{ $liability->id }}, this)"><i
                                                        class="material-icons text-danger position-relative text-lg">delete</i>
                                                    Delete</a></a>
                                            </div>
                                        </div>

                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Vehicle Loans </b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm vehicleLoans">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12" id="customFieldsVehicleLoans">
                    </div>
                    @if ($liabilities)
                        <div class="col-12">
                            @foreach ($liabilities as $liability)
                                @if ($liability->type == 'vehicle_loan')
                                    <div class="row liability-set" id="vehicleLabel">
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Name</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control vehicleLoansLender NameDataList"
                                                    name="vehicle_name[]" placeholder=" e.g. ABC Bank"
                                                    value="{{ $liability->name ?? '' }}" oninput="NameDataList()"
                                                    list="NameDataList">
                                                <datalist id="NameDataList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Who Owns This Debt?
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="75">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="form-label">
                                                </label>
                                                <select class="form-control realestateDisable relative_settlor_select "
                                                    name="vehicle_loan_owned[]" required
                                                    id="vehicleLoanRelativeSettlor">
                                                    <option value="#" selected disabled>Select Owner </option>
                                                    <option value="1"
                                                        {{ $liability->loan_owned == '1' ? 'selected' : '' }}>
                                                        {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                    </option>
                                                    <option value="2"
                                                        {{ $liability->loan_owned == '2' ? 'selected' : '' }}
                                                        class="healthcareSattlor2">
                                                        {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                    <option value="both" class="healthcareSattlor2"
                                                        {{ $liability->loan_owned == 'both' ? 'selected' : '' }}>
                                                        Both
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Address</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control vehicleLoansDisable usersAddressList"
                                                    name="vehicle_address[]"
                                                    placeholder="Street Address, City, State, Zip Code"
                                                    value="{{ $liability->address ?? '' }}"
                                                    oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                <datalist id="backupUsersAddressList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Telephone </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control vehicleLoansDisable usersTelephoneList"
                                                    name="vehicle_telephone[]" placeholder="(123)345-6789"
                                                    value="{{ $liability->telephone ?? '' }}"
                                                    oninput="backupUsersTelephoneList()"
                                                    list="backupUsersTelephoneList">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Account Number</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control  vehicleLoansDisable"
                                                    name="vehicle_account_number[]" placeholder="123456-789"
                                                    value="{{ $liability->account_number ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Outstanding balance </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control estimateLiability liabilityCalculate  vehicleLoansDisable"
                                                    name="vehicle_outstanding_balance[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ is_numeric($liability->outstanding_balance) ? number_format($liability->outstanding_balance, 2) : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control  vehicleLoansDisable"
                                                    name="vehicle_monthly_payment[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ $liability->monthly_payment ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="date" class="form-control  vehicleLoansDisable"
                                                    name="vehicle_payoff_date[]"
                                                    value="{{ $liability->payoff_date ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-flex">
                                            <div class=" ms-auto my-auto  me-3" style="border: none;">

                                                <a href="javascript:void(0)"
                                                    class="deleteAsset btn btn-sm btn-outline-danger"
                                                    onclick="deleteLiabilities({{ $liability->id }}, this)"><i
                                                        class="material-icons text-danger position-relative text-lg">delete</i>
                                                    Delete</a></a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Personal Loans </b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm PersonalLoans">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12" id="customFieldsPersonalLoans">
                    </div>
                    @if ($liabilities)
                        <div class="col-12">
                            @foreach ($liabilities as $liability)
                                @if ($liability->type == 'personal_loan')
                                    <div class="row liability-set" id="personalLabel">
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Name</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control personalLoansLender NameDataList"
                                                    name="personal_name[]" placeholder=" e.g. ABC Bank"
                                                    value="{{ $liability->name ?? '' }}" oninput="NameDataList()"
                                                    list="NameDataList">
                                                <datalist id="NameDataList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Who Owns This Debt?
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="75">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="form-label">
                                                </label>
                                                <select class="form-control realestateDisable relative_settlor_select "
                                                    name="personal_loan_owned[]" required
                                                    id="personalLoanRelativeSettlor">
                                                    <option value="#" selected disabled>Select Owner </option>
                                                    <option value="1"
                                                        {{ $liability->loan_owned == '1' ? 'selected' : '' }}>
                                                        {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                    </option>
                                                    <option value="2"
                                                        {{ $liability->loan_owned == '2' ? 'selected' : '' }}
                                                        class="healthcareSattlor2">
                                                        {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                    <option value="both" class="healthcareSattlor2"
                                                        {{ $liability->loan_owned == 'both' ? 'selected' : '' }}>
                                                        Both
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Address</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control personalLoansDisable usersAddressList"
                                                    name="personal_address[]"
                                                    placeholder="Street Address, City, State, Zip Code"
                                                    value="{{ $liability->address ?? '' }}"
                                                    oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                <datalist id="backupUsersAddressList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Telephone </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control personalLoansDisable usersTelephoneList"
                                                    name="personal_telephone[]" placeholder="(123)345-6789"
                                                    value="{{ $liability->telephone ?? '' }}"
                                                    oninput="backupUsersTelephoneList()"
                                                    list="backupUsersTelephoneList">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Account Number</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control personalLoansDisable"
                                                    name="personal_account_number[]" placeholder="123456-789"
                                                    value="{{ $liability->account_number ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Outstanding balance </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control estimateLiability liabilityCalculate personalLoansDisable"
                                                    name="personal_outstanding_balance[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ is_numeric($liability->outstanding_balance) ? number_format($liability->outstanding_balance, 2) : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control personalLoansDisable"
                                                    name="personal_monthly_payment[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ $liability->monthly_payment ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="date" class="form-control   personalLoansDisable"
                                                    name="personal_payoff_date[]"
                                                    value="{{ $liability->payoff_date ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b>Credit Cards </b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm creditCards">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12" id="customFieldsCreditCards">
                    </div>
                    @if ($liabilities)
                        <div class="col-12">
                            @foreach ($liabilities as $liability)
                                @if ($liability->type == 'credit_card')
                                    <div class="row liability-set" id="creditCardsLabel">
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Name</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control creditCardsLender NameDataList"
                                                    name="credit_name[]" placeholder=" e.g. ABC Bank"
                                                    value="{{ $liability->name ?? '' }}" oninput="NameDataList()"
                                                    list="NameDataList">
                                                <datalist id="NameDataList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Who Owns This Debt?
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="75">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="form-label">
                                                </label>
                                                <select class="form-control realestateDisable relative_settlor_select "
                                                    name="credit_card_loan_owned[]" required
                                                    id="creditCardLoanRelativeSettlor">
                                                    <option value="#" selected disabled>Select Owner </option>
                                                    <option value="1"
                                                        {{ $liability->loan_owned == '1' ? 'selected' : '' }}>
                                                        {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                    </option>
                                                    <option value="2"
                                                        {{ $liability->loan_owned == '2' ? 'selected' : '' }}
                                                        class="healthcareSattlor2">
                                                        {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                    <option value="both" class="healthcareSattlor2"
                                                        {{ $liability->loan_owned == 'both' ? 'selected' : '' }}>
                                                        Both
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Address</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control creditCardsDisable usersAddressList"
                                                    name="credit_address[]"
                                                    placeholder="Street Address, City, State, Zip Code"
                                                    value="{{ $liability->address ?? '' }}"
                                                    oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                <datalist id="backupUsersAddressList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Telephone </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control creditCardsDisable usersTelephoneList"
                                                    name="credit_telephone[]" placeholder="(123)345-6789"
                                                    value="{{ $liability->telephone ?? '' }}"
                                                    oninput="backupUsersTelephoneList()"
                                                    list="backupUsersTelephoneList">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Account Number</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control creditCardsDisable"
                                                    name="credit_account_number[]" placeholder="123456-789"
                                                    value="{{ $liability->account_number ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Outstanding balance </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control estimateLiability liabilityCalculate creditCardsDisable"
                                                    name="credit_outstanding_balance[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ is_numeric($liability->outstanding_balance) ? number_format($liability->outstanding_balance, 2) : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control creditCardsDisable"
                                                    name="credit_monthly_payment[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ $liability->monthly_payment ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="date" class="form-control   creditCardsDisable"
                                                    name="credit_payoff_date[]"
                                                    value="{{ $liability->payoff_date ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-flex">
                                            <div class=" ms-auto my-auto  me-3" style="border: none;">

                                                <a href="javascript:void(0)"
                                                    class="deleteAsset btn btn-sm btn-outline-danger"
                                                    onclick="deleteLiabilities({{ $liability->id }}, this)"><i
                                                        class="material-icons text-danger position-relative text-lg">delete</i>
                                                    Delete</a></a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12 d-flex">
                        <p class="navycolor"><b> Other Liabilities </b></p>
                        <a href="javascript:;"
                            class="ms-auto my-auto  me-3 btn btn-primary btn-3d btn-sm otherLiabilities">
                            <i class="material-icons t position-relative text-lg">add</i> Add More</a>
                    </div>
                    <div class="col-12" id="customFieldsOtherLiabilities">
                    </div>
                    @if ($liabilities)
                        <div class="col-12">
                            @foreach ($liabilities as $liability)
                                @if ($liability->type == 'other_liability')
                                    <div class="row liability-set" id="otherLiabilitiesLabel">
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Name</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control otherLiabilitiesLender NameDataList"
                                                    name="other_liability_name[]" placeholder=" e.g. ABC Bank"
                                                    value="{{ $liability->name ?? '' }}" oninput="NameDataList()"
                                                    list="NameDataList">
                                                <datalist id="NameDataList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Who Owns This Debt?
                                                <button type="button" class="btn  m-0 p-0 btn-sm hoverButton"
                                                    id="" data-id="75">
                                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                                </button>
                                            </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="form-label">
                                                </label>
                                                <select class="form-control realestateDisable relative_settlor_select "
                                                    name="other_loan_owned[]" required id="OtherLoanRelativeSettlor">
                                                    <option value="#" selected disabled>Select Owner </option>
                                                    <option value="1"
                                                        {{ $liability->loan_owned == '1' ? 'selected' : '' }}>
                                                        {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                                    </option>
                                                    <option value="2"
                                                        {{ $liability->loan_owned == '2' ? 'selected' : '' }}
                                                        class="healthcareSattlor2">
                                                        {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}</option>
                                                    <option value="both" class="healthcareSattlor2"
                                                        {{ $liability->loan_owned == 'both' ? 'selected' : '' }}>
                                                        Both
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Address</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control otherLiabilitiesDisable usersAddressList"
                                                    name="other_liability_address[]"
                                                    placeholder="Street Address, City, State, Zip Code"
                                                    value="{{ $liability->address ?? '' }}"
                                                    oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                                <datalist id="backupUsersAddressList">

                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Lender Telephone </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control otherLiabilitiesDisable usersTelephoneList"
                                                    name="other_liability_telephone[]" placeholder="(123)345-6789"
                                                    value="{{ $liability->telephone ?? '' }}"
                                                    oninput="backupUsersTelephoneList()"
                                                    list="backupUsersTelephoneList">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Account Number</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control otherLiabilitiesDisable"
                                                    name="other_liability_account_number[]" placeholder="123456-789"
                                                    value="{{ $liability->account_number ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Outstanding balance </h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text"
                                                    class="form-control estimateLiability liabilityCalculate otherLiabilitiesDisable"
                                                    name="other_liability_outstanding_balance[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ is_numeric($liability->outstanding_balance) ? number_format($liability->outstanding_balance, 2) : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control otherLiabilitiesDisable"
                                                    name="other_liability_monthly_payment[]"
                                                    placeholder="Enter numeric values only"
                                                    value="{{ $liability->monthly_payment ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="date" class="form-control otherLiabilitiesDisable"
                                                    name="other_liability_payoff_date[]"
                                                    value="{{ $liability->payoff_date ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-flex">
                                            <div class=" ms-auto my-auto  me-3" style="border: none;">

                                                <a href="javascript:void(0)"
                                                    class="deleteAsset btn btn-sm btn-outline-danger"
                                                    onclick="deleteLiabilities({{ $liability->id }}, this)"><i
                                                        class="material-icons text-danger position-relative text-lg">delete</i>
                                                    Delete</a></a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                    <div class="col-12">
                        <p class="text-center  px-5">
                            <hr style="border-top: dotted 2px;" />
                        </p>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-8 col-lg-7">
                                <h5 class="text-center navycolor">Liabilities Summary</h5>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <p>Mortgages</p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="mortgagesLiabilities">$0.00</b></p>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p>Student Loans</p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="studentLiabilities">$0.00</b></p>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p>Vehicle Loans </p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="vehicleLiabilities">$0.00</b></p>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p>Personal Loans </p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="personalLiabilities">$0.00</b></p>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p>Credit Cards</p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="creditLiabilities">$0.00</b></p>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <p>Other Liabilities</p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="otherLiabilities">$0.000</b></p>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p><b>Total Liabilities</b></p>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <p><b id="totalLiabilities">$0.000</b></p>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-lg-5">
                                <div class="card mt-4">
                                    <div class="row">
                                        <div class="col-12 text-start">
                                            <div class="chart mt-2">
                                                <canvas id="pie-chart8" class="chart-canvas" height="200"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-12 text-center my-auto">
                                            <div class="row">
                                                <div class="col md-6">
                                                    <span class="badge badge-md badge-dot  d-block text-start ms-6">
                                                        <i style="background-color:#d7df23"></i>
                                                        <span class="text-dark text-xs">Mortgages</span>
                                                    </span>
                                                    <span class="badge badge-md badge-dot  d-block text-start ms-6">
                                                        <i style="background-color:#00acc1"></i>
                                                        <span class="text-dark text-xs">Student</span>
                                                    </span>

                                                    <span class="badge badge-md badge-dot  d-block text-start ms-6">
                                                        <i style="background-color:#000000"></i>
                                                        <span class="text-dark text-xs">Vehicle</span>
                                                    </span>
                                                </div>
                                                <div class="col md-6">
                                                    <span class="badge badge-md badge-dot  d-block text-start ms-5">
                                                        <i style="background-color:#47ff4d"></i>
                                                        <span class="text-dark text-xs">Personal</span>
                                                    </span>
                                                    <span class="badge badge-md badge-dot  d-block text-start ms-5">
                                                        <i style="background-color:#5700c1"></i>
                                                        <span class="text-dark text-xs">Credit Card</span>
                                                    </span>
                                                    <span class="badge badge-md badge-dot  d-block text-start ms-5">
                                                        <i style="background-color:#c10003"></i>
                                                        <span class="text-dark text-xs">Other</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('backend/assets/js/plugins/chartjs.min.js') }}"></script>

<!--Chart JS -->
<script>
    var ctx4 = document.getElementById("pie-chart8").getContext("2d");

    var chart1 = new Chart(ctx4, {
        type: "pie",
        data: {
            labels: ['Mortgages Liabilities', 'Student Liabilities', 'Vehicle Liabilities',
                'Personal Liabilities', 'Credit Card Liabilities', 'Other Liabilities'
            ],
            datasets: [{
                label: "Projects",
                weight: 9,
                cutout: 0,
                tension: 0.9,
                pointRadius: 2,
                borderWidth: 2,
                backgroundColor: ['#d7df23', '#00acc1', '#000000', '#47ff4d', '#5700c1', '#c10003'],
                data: [0, 0, 0, 0, 0, 0], // Initial placeholders, will be updated later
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
<!-- *****-----  Liabilities-----*******-->

<!--Add mortgages -->
<script>
    $(document).ready(function() {
        $(".Mortgages").click(function() {

            $("#customFieldsMortgages").prepend(`<div class="row liability-set" id="mortgagesLabel">
                <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control mortgagesLender NameDataList"
                                        name="mortgages_name[]" id="getMortgageName" placeholder=" e.g. ABC Bank"
                                        oninput="NameDataList()" list="NameDataList" >
                                        <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                            <h6 class="my-0 text-xs">Who Owns This Debt?
                             <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="75">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                             </h6>
                             <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="mortgages_loan_owned[]" required id="mortgagesLoanRelativeSettlor" >
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control mortgagesLenderDisable usersAddressList"
                                        name="mortgages_address[]" placeholder="Street Address, City, State, Zip Code"
                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                        <datalist id="backupUsersAddressList">

                                        </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Telephone </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control mortgagesLenderDisable usersTelephoneList"
                                        name="mortgages_telephone[]" placeholder="(123)345-6789" oninput="backupUsersTelephoneList()" list="backupUsersTelephoneList">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Account Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control  mortgagesLenderDisable"
                                        name="mortgages_account_number[]" placeholder="123456-789">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Outstanding balance </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" onkeyup="estimateLiabilitykeyup(this)"
                                        class="form-control estimateLiability liabilityCalculate  mortgagesLenderDisable"
                                        name="mortgages_outstanding_balance[]"  placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control  mortgagesLenderDisable"
                                        name="mortgages_monthly_payment[]" placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date"
                                        class="form-control  mortgagesLenderDisable"
                                        name="mortgages_payoff_date[]">
                                </div>
                            </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removeMortgage btn btn-sm btn-outline-danger" id="customFieldsMortgages" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`);
            $(document).on('click', ".removeMortgage", function() {

                //open swal model
                let name = $(this).parent().parent().parent().parent().find('#getMortgageName')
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
                        cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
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

    });
</script>
<!--Add Business Interest-->
<script>
    $(document).ready(function() {
        $(".studentLoans").click(function() {

            $("#customFieldsStudentLoans").prepend(`<div class="row liability-set" id="StudentLabel">
                <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control studentLender NameDataList"
                                        name="student_name[]" id="getstudentLoanseName" placeholder=" e.g. ABC Bank"
                                        oninput="NameDataList()" list="NameDataList" >
                                        <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                             <div class="col-md-6">
                            <h6 class="my-0 text-xs">Who Owns This Debt?
                             <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="75">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                             </h6>
                             <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="student_loan_owned[]" required id="studentLoanRelativeSettlor" >
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control StudentLenderDisable usersAddressList"
                                        name="student_address[]" placeholder="Street Address, City, State, Zip Code"
                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                        <datalist id="backupUsersAddressList">

                                        </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Telephone </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control StudentLenderDisable usersTelephoneList"
                                        name="student_telephone[]" placeholder="(123)345-6789" oninput="backupUsersTelephoneList()" list="backupUsersTelephoneList">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Account Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control  StudentLenderDisable"
                                        name="student_account_number[]" placeholder="123456-789">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Outstanding balance </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" onkeyup="estimateLiabilitykeyup(this)"
                                        class="form-control estimateLiability liabilityCalculate StudentLenderDisable"
                                        name="student_outstanding_balance[]"  placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control  StudentLenderDisable"
                                        name="student_monthly_payment[]" placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date"
                                        class="form-control  StudentLenderDisable"
                                        name="student_payoff_date[]">
                                </div>
                            </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
    <a  href="javascript:;" class="removestudentLoans btn btn-sm btn-outline-danger" id="customFieldsStudentLoans" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i>Delete
                          </a>
                        </div>
                      </div>
                  </div>`);

            $(document).on('click', ".removestudentLoans", function() {

                //open swal model
                let name = $(this).parent().parent().parent().parent().find(
                        '#getstudentLoanseName')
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
                        cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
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
    });
</script>

<!--Add vehicle Loans-->
<script>
    $(document).ready(function() {
        $(".vehicleLoans").click(function() {

            $("#customFieldsVehicleLoans").prepend(`<div class="row  liability-set" id="vehicleLabel">

                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control vehicleLoans NameDataList"
                                        name="vehicle_name[]" id="getvehicleLoanseName" placeholder=" e.g. ABC Bank"
                                        oninput="NameDataList()" list="NameDataList" >
                                        <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                             <div class="col-md-6">
                            <h6 class="my-0 text-xs">Who Owns This Debt?
                             <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="75">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                             </h6>
                             <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="vehicle_loan_owned[]" required id="vehicleLoanRelativeSettlor" >
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control vehicleLoansDisable usersAddressList"
                                        name="vehicle_address[]" placeholder="Street Address, City, State, Zip Code"
                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                        <datalist id="backupUsersAddressList">

                                        </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Telephone </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control vehicleLoansDisable usersTelephoneList"
                                        name="vehicle_telephone[]" placeholder="(123)345-6789" oninput="backupUsersTelephoneList()" list="backupUsersTelephoneList">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Account Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control  vehicleLoansDisable"
                                        name="vehicle_account_number[]" placeholder="123456-789">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Outstanding balance </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" onkeyup="estimateLiabilitykeyup(this)"
                                        class="form-control estimateLiability liabilityCalculate vehicleLoansDisable"
                                        name="vehicle_outstanding_balance[]"  placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control  vehicleLoansDisable"
                                        name="vehicle_monthly_payment[]" placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date"
                                        class="form-control  vehicleLoansDisable"
                                        name="vehicle_payoff_date[]">
                                </div>
                            </div>

                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a href="javascript:;" class="removevehicleLoans btn btn-sm btn-outline-danger" id="customFieldsVehicleLoans" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`);

            $(document).on('click', ".removevehicleLoans", function() {

                //open swal model
                let name = $(this).parent().parent().parent().parent().find(
                        '#getvehicleLoanseName')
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
                        cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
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
    });
</script>
<!--Add Personal Loans -->
<script>
    $(document).ready(function() {
        $(".PersonalLoans").click(function() {

            $("#customFieldsPersonalLoans").prepend(`<div class="row  liability-set " id="personalLabel">
                <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" id="getPersonalLoansName" class="form-control personalLoansLender NameDataList"
                                        name="personal_name[]" placeholder=" e.g. ABC Bank"
                                        oninput="NameDataList()" list="NameDataList" >
                                        <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                              <div class="col-md-6">
                            <h6 class="my-0 text-xs">Who Owns This Debt?
                             <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="75">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                             </h6>
                             <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="personal_loan_owned[]" required id="personalLoanRelativeSettlor" >
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control personalLoansDisable usersAddressList"
                                        name="personal_address[]" placeholder="Street Address, City, State, Zip Code"
                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                        <datalist id="backupUsersAddressList">

                                        </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Telephone </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control personalLoansDisable usersTelephoneList"
                                        name="personal_telephone[]" placeholder="(123)345-6789" oninput="backupUsersTelephoneList()" list="backupUsersTelephoneList">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Account Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control personalLoansDisable"
                                        name="personal_account_number[]" placeholder="123456-789">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Outstanding balance </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" onkeyup="estimateLiabilitykeyup(this)"
                                        class="form-control estimateLiability liabilityCalculate personalLoansDisable"
                                        name="personal_outstanding_balance[]"  placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control personalLoansDisable"
                                        name="personal_monthly_payment[]" placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date"
                                        class="form-control   personalLoansDisable"
                                        name="personal_payoff_date[]">
                                </div>
                            </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removePersonalLoans btn btn-sm btn-outline-danger" id="customFieldsPersonalLoans" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i>Delete
                          </a>
                        </div>
                      </div>
                  </div>`);
            $(document).on('click', ".removePersonalLoans", function() {

                //open swal model
                let name = $(this).parent().parent().parent().parent().find(
                        '#getPersonalLoansName')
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
                        cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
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
    });
</script>
<!--Add creditCards  -->
<script>
    $(document).ready(function() {
        $(".creditCards").click(function() {

            $("#customFieldsCreditCards").prepend(`<div class="row  liability-set" id="creditCardsLabel">
                <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" id="getcreditCardsName" class="form-control creditCardsLender NameDataList"
                                        name="credit_name[]" placeholder=" e.g. ABC Bank"
                                        oninput="NameDataList()" list="NameDataList" >
                                        <datalist id="NameDataList">

                                    </datalist>
                                </div>
                            </div>
                             <div class="col-md-6">
                            <h6 class="my-0 text-xs">Who Owns This Debt?
                             <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="75">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                             </h6>
                             <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="credit_card_loan_owned[]" required id="creditCardLoanRelativeSettlor" >
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control creditCardsDisable usersAddressList"
                                        name="credit_address[]" placeholder="Street Address, City, State, Zip Code"
                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                        <datalist id="backupUsersAddressList">

                                       </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Telephone </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control creditCardsDisable usersTelephoneList"
                                        name="credit_telephone[]" placeholder="(123)345-6789" oninput="backupUsersTelephoneList()" list="backupUsersTelephoneList">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Account Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control creditCardsDisable"
                                        name="credit_account_number[]" placeholder="123456-789">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Outstanding balance </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" onkeyup="estimateLiabilitykeyup(this)"
                                        class="form-control estimateLiability liabilityCalculate creditCardsDisable"
                                        name="credit_outstanding_balance[]"  placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control creditCardsDisable"
                                        name="credit_monthly_payment[]" placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date"
                                        class="form-control creditCardsDisable"
                                        name="credit_payoff_date[]">
                                </div>
                            </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a  href="javascript:;" class="removecreditCards btn btn-sm btn-outline-danger" id="customFieldsCreditCards" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i> Delete
                          </a>
                        </div>
                      </div>
                  </div>`);

            $(document).on('click', ".removecreditCards", function() {

                //open swal model
                let name = $(this).parent().parent().parent().parent().find(
                        '#getcreditCardsName')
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
                        cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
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
    });
</script>
<!--Add Other Liabilities-->
<script>
    $(document).ready(function() {
        $(".otherLiabilities").click(function() {

            $("#customFieldsOtherLiabilities").prepend(`<div class="row liability-set" id="otherLiabilitiesLabel">
                <div class="col-md-6">
                        <h6 class="my-0 text-xs">Lender Name</h6>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control otherLiabilitiesLender NameDataList"
                                name="other_liability_name[]" id="getotherLiabilitiesName" placeholder=" e.g. ABC Bank"
                                oninput="NameDataList()" list="NameDataList" >
                                <datalist id="NameDataList">

                            </datalist>
                        </div>
                    </div>
                            <div class="col-md-6">
                            <h6 class="my-0 text-xs">Who Owns This Debt?
                             <button type="button" class="btn  m-0 p-0 btn-sm hoverButton" id=""
                                    data-id="75">
                                    <i class="fa fa-question-circle fs-5" aria-hidden="true"></i>
                                   </button>
                             </h6>
                             <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="other_loan_owned[]" required id="OtherLoanRelativeSettlor" >
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control otherLiabilitiesDisable usersAddressList"
                                        name="other_liability_address[]" placeholder="Street Address, City, State, Zip Code"
                                        oninput="backupUsersAddressList()" list="backupUsersAddressList">
                                        <datalist id="backupUsersAddressList"></datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Lender Telephone </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control otherLiabilitiesDisable usersTelephoneList"
                                        name="other_liability_telephone[]" placeholder="(123)345-6789" oninput="backupUsersTelephoneList()" list="backupUsersTelephoneList">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Account Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control otherLiabilitiesDisable"
                                        name="other_liability_account_number[]" placeholder="123456-789">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Outstanding balance </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" onkeyup="estimateLiabilitykeyup(this)"
                                        class="form-control estimateLiability liabilityCalculate otherLiabilitiesDisable"
                                        name="other_liability_outstanding_balance[]"  placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text"
                                        class="form-control otherLiabilitiesDisable"
                                        name="other_liability_monthly_payment[]" placeholder="Enter numeric values only">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date"
                                        class="form-control otherLiabilitiesDisable"
                                        name="other_liability_payoff_date[]">
                                </div>
                            </div>
                  <div class="col-md-6 d-flex">
                      <div class=" ms-auto my-auto  me-3"  style="border: none;">
                      <a href="javascript:;" class="removeotherLiabilities btn btn-sm btn-outline-danger" id="customFieldsOtherLiabilities" name="customFieldName[]">
                            <i class="material-icons text-danger position-relative text-lg" >delete</i>Delete
                          </a>
                        </div>
                      </div>
                  </div>`);

            $(document).on('click', ".removeotherLiabilities", function() {

                //open swal model
                let name = $(this).parent().parent().parent().parent().find(
                        '#getotherLiabilitiesName')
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
                        cancelButton: 'btn btn-outline-danger ms-3' // Define your custom class for the cancel button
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
    });
</script>

<script>
    $(document).ready(function() {
        dynamicLiabilityCalculate();
        $(document).on('change', '.liabilityCalculate', function() {
            dynamicLiabilityCalculate();
        });



        function dynamicLiabilityCalculate() {
            let mortgagesTotal = 0;
            let studentLoansTotal = 0;
            let vehicleLoansTotal = 0;
            let personalLoansTotal = 0;
            let creditCardsTotal = 0;
            let otherLiabilitiesTotal = 0;

            // Find the parent container that holds both the input field and the corresponding radio button
            // Iterate through each set of inputs and calculate the corresponding probate and non-probate assets
            $('.liability-set').each(function(index) {
                let container = $(this);
                let estimatedValueString = container.find('.liabilityCalculate').val().replace(/,/g,
                    ''); // Remove commas and convert to string
                let estimatedValue = parseFloat(
                    estimatedValueString); // Convert to floating-point number
                console.log(estimatedValue + "  obi");

                // let isProbate = container.find('.probateType:checked').val() ===
                //     "1"; // Check the radio button within the container
                // //alert(isProbate)
                if (!isNaN(estimatedValue)) { // Check if it's a valid number
                    // Get the ID of the liability type
                    let liabilityType = container.closest('.liability-set').attr('id');
                    switch (liabilityType) {
                        case 'mortgagesLabel':
                            mortgagesTotal += estimatedValue;
                            break;
                        case 'StudentLabel':
                            studentLoansTotal += estimatedValue;
                            break;
                        case 'vehicleLabel':
                            vehicleLoansTotal += estimatedValue;
                            break;
                        case 'personalLabel':
                            personalLoansTotal += estimatedValue;
                            break;
                        case 'creditCardsLabel':
                            creditCardsTotal += estimatedValue;
                            break;
                        case 'otherLiabilitiesLabel':
                            otherLiabilitiesTotal += estimatedValue;
                            break;
                    }

                }
            });
            // Update Chart JS data with the new calculated values
            chart1.data.datasets[0].data = [mortgagesTotal, studentLoansTotal, vehicleLoansTotal,
                personalLoansTotal, creditCardsTotal, otherLiabilitiesTotal
            ];
            chart1.update();

            let mortgagesLiabilitiesield = $('#mortgagesLiabilities');
            let studentLiabilitiesField = $('#studentLiabilities');
            let vehicleLiabilitiesField = $('#vehicleLiabilities');
            let personalLiabilitiesField = $('#personalLiabilities');
            let creditLiabilitiesField = $('#creditLiabilities');
            let otherLiabilitiesField = $('#otherLiabilities');
            let totalLiabilitiesField = $('#totalLiabilities');

            mortgagesLiabilitiesield.text('$' + mortgagesTotal
                .toLocaleString()); // Format as comma-separated value

            studentLiabilitiesField.text('$' + studentLoansTotal
                .toLocaleString()); // Format as comma-separated value

            vehicleLiabilitiesField.text('$' + vehicleLoansTotal
                .toLocaleString()); // Format as comma-separated value

            personalLiabilitiesField.text('$' + personalLoansTotal
                .toLocaleString()); // Format as comma-separated value

            creditLiabilitiesField.text('$' + creditCardsTotal
                .toLocaleString()); // Format as comma-separated value

            otherLiabilitiesField.text('$' + otherLiabilitiesTotal
                .toLocaleString()); // Format as comma-separated value

            const totalLiabilities = mortgagesTotal + studentLoansTotal + vehicleLoansTotal +
                personalLoansTotal + creditCardsTotal + otherLiabilitiesTotal;
            totalLiabilitiesField.text('$' + totalLiabilities
                .toLocaleString()); // Format as comma-separated value
        }
    });
</script>

<script>
    function updateTextView2(_obj) {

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
        $('.estimateLiability').on('keyup', function() {
            updateTextView2($(this));
        });
    });

    function estimateLiabilitykeyup(obj) {
        updateTextView2($(obj));
    }
</script>

<script>
    $(document).on('click',
        '#mortgagesLoanRelativeSettlor, #studentLoanRelativeSettlor, #vehicleLoanRelativeSettlor, #personalLoanRelativeSettlor, #creditCardLoanRelativeSettlor,#OtherLoanRelativeSettlor',
        function() {

            onAppendPopulateSettlorNames();

        });
</script>
