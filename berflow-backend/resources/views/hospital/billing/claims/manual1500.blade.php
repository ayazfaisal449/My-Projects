@extends('layouts.portal.master')
@section('title')
    CMS 1500 Claim Form
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
        .circle-singleline {
            margin: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            font-size: 12px;
            line-height: 20px;
            text-align: center;
            background: #588C87;
            color: #fff;
        }

        label,
        .form-label {
            font-weight: bold !important;
        }

        /* Print-specific styles */
        @media print {
            body * {
                visibility: hidden;
            }

            .card,
            .card * {
                visibility: visible;
            }

            .card {
                position: relative;
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .no-print {
                display: none !important;
            }

            .card-header {
                display: block !important;
            }

            .card-body {
                padding: 0 !important;
            }

            .container-fluid {
                padding: 0 !important;
            }

            .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            .col-md-1,
            .col-md-2,
            .col-md-3,
            .col-md-4,
            .col-md-5,
            .col-md-6,
            .col-md-7,
            .col-md-8,
            .col-md-9,
            .col-md-10,
            .col-md-11,
            .col-md-12 {
                float: left;
            }

            .col-md-12 {
                width: 100%;
            }

            .col-md-11 {
                width: 91.66666667%;
            }

            .col-md-10 {
                width: 83.33333333%;
            }

            .col-md-9 {
                width: 75%;
            }

            .col-md-8 {
                width: 66.66666667%;
            }

            .col-md-7 {
                width: 58.33333333%;
            }

            .col-md-6 {
                width: 50%;
            }

            .col-md-5 {
                width: 41.66666667%;
            }

            .col-md-4 {
                width: 33.33333333%;
            }

            .col-md-3 {
                width: 25%;
            }

            .col-md-2 {
                width: 16.66666667%;
            }

            .col-md-1 {
                width: 8.33333333%;
            }

            .col-md-1,
            .col-md-2,
            .col-md-3,
            .col-md-4,
            .col-md-5,
            .col-md-6,
            .col-md-7,
            .col-md-8,
            .col-md-9,
            .col-md-10,
            .col-md-11,
            .col-md-12 {
                padding-left: 5px;
                padding-right: 5px;
            }

            .row {
                display: flex;
                flex-wrap: wrap;
            }

            .bg-light {
                background-color: #f8f9fa !important;
            }

            .rounded {
                border-radius: 0.25rem !important;
            }

            .form-control {
                border: 1px solid #ced4da !important;
                background-color: #fff !important;
            }

            table {
                width: 100% !important;
            }

            table,
            th,
            td {
                border: 1px solid #dee2e6 !important;
            }

            th,
            td {
                padding: 0.3rem !important;
            }
        }
    </style>
    <style>
        .select2-container .select2-selection--single {
            height: 39px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 39px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 39px;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Billing gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                Billing
            </li>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                Manual Claim 1500
            </li>
        </ol>
        <h6>/ Manual Claim 1500</h6>
    </nav>
@endsection
@section('content')
    <form id="ManualClaim1500" method="POST" action="{{ route('hospital.billing.claim1500.store') }}">
        @csrf
        <div class="container-fluid py-4">
            <div class="row ">
                <div class="col-12">
                    <div class="card pb-4">
                        <!-- Card header -->
                        <div class="card-header pb-0">
                            <h5 class="mb-0">Manual Claim 1500</h5>

                            <div class="card mt-3">
                                <div class="card-header bg-light rounded">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="form-label">Insurer Or Billing Claim Number</label>
                                            <div class="input-group input-group-outline me-2">
                                                <select name="patient_insurance_id" id="insurance_provider_id"
                                                    class="form-control employeesearch" style="width:100%">
                                                    <option value="">Select Insurance Provider</option>
                                                    @foreach ($insuranceProviders as $key => $provider)
                                                        <option value="{{ $key }}">
                                                            {{ $provider }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="exampleFormControlInput1" class="form-label">Patient Name</label>
                                            <div class="input-group input-group-outline me-2">
                                                <select name="patient_id" id="patient_id"
                                                    class="form-control employeesearch" style="width:100%">
                                                    <option value="">Select Patient</option>
                                                    @foreach ($patients as $p)
                                                        <option value="{{ $p->patient?->id }}">
                                                            {{ $p->first_name . ' ' . $p->last_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <button class="btn btn-info mb-0 mt-4 no-print" id="processBtn">PROCESS</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card">
                                <div class="card-body bg-light rounded">
                                    <div class="row">
                                        <div class="col-md-8 d-flex">
                                            <div><label for="exampleFormControlInput1"
                                                    class="form-label me-3">PAYOR:</label>
                                            </div>
                                            <div class="input-group input-group-outline w-100">
                                                <input class="form-control bg-white" type="text" name="payor" />
                                            </div>
                                        </div>

                                        <div class="col-md-4 text-end">
                                            <button class="btn text-danger mb-0">CLAIM NOT PROCESSED</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-body bg-light rounded p-1">
                                            <div class="row">
                                                <div class="col-1">
                                                    <div class="circle-singleline">1</div>
                                                </div>
                                                <div class="col-11 table-responsive">
                                                    <table class="w-100 table table-bordered">
                                                        <thead class="text-center">
                                                            <tr>
                                                                <th>MEDICARE</th>
                                                                <th>TRICARE CAMPUS</th>
                                                                <th>CHAMPVA</th>
                                                                <th>GROUP HEALTH PLAN</th>
                                                                <th>FECA BLK LUNG</th>
                                                                <th>BLUE SHIELD</th>
                                                                <th>BCBS</th>
                                                                <th>OTHER</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="text-center">
                                                            <tr>
                                                                <td>
                                                                    <input type="radio" name="insurance_type"
                                                                        value="medicare" />
                                                                    <br /><small>(Medicaid #)</small>
                                                                </td>
                                                                <td>
                                                                    <input type="radio" name="insurance_type"
                                                                        value="tricare_campus" />
                                                                    <br /><small>(ID)</small>
                                                                </td>
                                                                <td>
                                                                    <input type="radio" name="insurance_type"
                                                                        value="champva" />
                                                                    <br /><small>(ID)</small>
                                                                </td>
                                                                <td>
                                                                    <input type="radio" name="insurance_type"
                                                                        value="group_health_plan" />
                                                                    <br /><small>(ID)</small>
                                                                </td>
                                                                <td>
                                                                    <input type="radio" name="insurance_type"
                                                                        value="feca_blk_lung" />
                                                                    <br /><small>(ID)</small>
                                                                </td>
                                                                <td>
                                                                    <input type="radio" name="insurance_type"
                                                                        value="blue_shield" />
                                                                    <br /><small>(ID)</small>
                                                                </td>
                                                                <td>
                                                                    <input type="radio" name="insurance_type"
                                                                        value="bcbs" />
                                                                    <br /><small>(ID)</small>
                                                                </td>
                                                                <td>
                                                                    <input type="radio" name="insurance_type"
                                                                        value="other" />
                                                                    <br /><small>(Medicare #)</small>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">1A</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">INSURED I.D.
                                                        NUMBER</label>
                                                    <div class="input-group input-group-outline pb-3">
                                                        <input class="form-control" type="text"
                                                            name="insured_id_number" />
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">

                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">2</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">PATIENT'S
                                                        NAME
                                                        <small class="text-xs">(Last, First, MI)</small></label>
                                                    <div class="input-group input-group-outline  d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            name="patient_first_name" id="patient_f_name" />
                                                        <input class="form-control bg-white mx-2" type="text"
                                                            name="patient_middle_name" id="patient_m_name" />
                                                        <input class="form-control bg-white" type="text"
                                                            name="patient_last_name" id="patient_l_name" />
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">3</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <div class="row">
                                                        <!-- Patient's Birth Date -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Patient's Birth Date</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="patient_birth_date" id="patient_birth_date" />
                                                            </div>
                                                        </div>

                                                        <!-- Sex -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Sex</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="patient_gender" id="patient_gender" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">4</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label class="form-label">INSURED'S NAME
                                                        <small class="text-xs">(Last, First, MI)</small>
                                                    </label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            name="insured_last_name" placeholder="Last" />
                                                        <input class="form-control bg-white mx-2" type="text"
                                                            name="insured_first_name" placeholder="First" />
                                                        <input class="form-control bg-white" type="text"
                                                            name="insured_middle_initial" placeholder="MI" />
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row mt-3">

                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">5</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label">INSURED'S ADDRESS
                                                        <small class="text-xs">(Street, City, State, Zip, Phone)</small>
                                                    </label>

                                                    <!-- Street -->
                                                    <div class="d-flex">
                                                        <label class="form-label me-2 mt-2">Street</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insured_address" placeholder="Street Address" />
                                                        </div>
                                                    </div>

                                                    <!-- City, State, Zip -->
                                                    <div class="d-flex mt-3">
                                                        <label class="form-label me-2 mt-2">City</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insured_city" placeholder="City" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">St</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insured_state" placeholder="State" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Zip</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insured_zip" placeholder="Zip Code" />
                                                        </div>
                                                    </div>

                                                    <!-- Phone -->
                                                    <div class="d-flex mt-3">
                                                        <label class="form-label me-2 mt-2">Phone</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insured_phone" placeholder="Phone Number" />
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">6</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label">PATIENT RELATIONSHIP TO INSURED</label>
                                                    <div class="input-group input-group-outline text-center d-flex">
                                                        <label class="me-3">
                                                            <input type="radio" name="patient_relationship"
                                                                value="self" />
                                                            <br />Self
                                                        </label>
                                                        <label class="me-3">
                                                            <input type="radio" name="patient_relationship"
                                                                value="spouse" />
                                                            <br />Spouse
                                                        </label>
                                                        <label class="me-3">
                                                            <input type="radio" name="patient_relationship"
                                                                value="child" />
                                                            <br />Child
                                                        </label>
                                                        <label class="me-3">
                                                            <input type="radio" name="patient_relationship"
                                                                value="other" />
                                                            <br />Other
                                                        </label>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">8</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">RESERVED FOR
                                                        NUCC
                                                        USE <small class="text-xs">(NO DATA ENTRY)</small></label>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">7</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1" class="form-label">PATIENT'S
                                                        ADDRESS
                                                        <small class="text-xs">(Last, First, MI)</small></label>
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Address</label>
                                                        <div class="input-group input-group-outline  d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_address" id="patient_address" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">City</label>
                                                        <div class="input-group input-group-outline  d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_city" id="patient_city" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">St</label>
                                                        <div class="input-group input-group-outline  d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_state" id="patient_state" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">Zip</label>
                                                        <div class="input-group input-group-outline  d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_zip" id="patient_zip" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Phone</label>
                                                        <div class="input-group input-group-outline  d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_phone" id="patient_phone" />
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">9</div>
                                                </div>
                                                <div class="col-10 py-4 pb-5">
                                                    <div class="col-12">
                                                        <label class="form-label">OTHER INSURED'S NAME <small
                                                                class="text-xs">(Last, First, MI)</small></label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="other_insured_last_name" placeholder="Last Name" />
                                                            <input class="form-control bg-white mx-2" type="text"
                                                                name="other_insured_first_name"
                                                                placeholder="First Name" />
                                                            <input class="form-control bg-white" type="text"
                                                                name="other_insured_middle_initial" placeholder="MI" />
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">A. OTHER INSURED'S POLICY OR GROUP
                                                            #</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="other_insured_policy_number" />
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">B. RESERVED FOR NUCC USE</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="nucc_reserved_b" />
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">C. RESERVED FOR NUCC USE</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="nucc_reserved_c" />
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">D. INSURANCE PLAN NAME OR PROGRAM
                                                            NAME</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insurance_plan_name" />
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">10</div>
                                                </div>
                                                <div class="col-10 py-2">
                                                    <div class="col-12">
                                                        <label class="form-label">IS PATIENT'S CONDITION RELATED
                                                            TO:</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="condition_related_to_1" />
                                                            <input class="form-control bg-white mx-2" type="text"
                                                                name="condition_related_to_2" />
                                                            <input class="form-control bg-white" type="text"
                                                                name="condition_related_to_3" />
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">A. EMPLOYMENT?</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <label class="me-3">
                                                                <input type="radio" name="related_to_employment"
                                                                    value="1" class="me-2" /> Yes
                                                            </label>
                                                            <label>
                                                                <input type="radio" name="related_to_employment"
                                                                    value="0" class="me-2" /> No
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">B. AUTO ACCIDENT?</label>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="input-group input-group-outline d-flex">
                                                                    <label class="me-3">
                                                                        <input type="radio" name="auto_accident"
                                                                            value="1" class="me-2" /> Yes
                                                                    </label>
                                                                    <label>
                                                                        <input type="radio" name="auto_accident"
                                                                            value="0" class="me-2" /> No
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 d-flex">
                                                                <label class="form-label mt-2 me-2">State</label>
                                                                <div class="input-group input-group-outline d-flex">
                                                                    <select class="form-control bg-white"
                                                                        name="accident_state">
                                                                        <option value="">Select</option>
                                                                        <option value="lorem">Lorem</option>
                                                                        <!-- Add actual state options here -->
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">C. OTHER ACCIDENT?</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <label class="me-3">
                                                                <input type="radio" name="other_accident"
                                                                    value="1" class="me-2" /> Yes
                                                            </label>
                                                            <label>
                                                                <input type="radio" name="other_accident"
                                                                    value="0" class="me-2" /> No
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">D. CLAIM CODES</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="claim_codes" />
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">11</div>
                                                </div>
                                                <div class="col-10 py-2">
                                                    <div class="col-12">
                                                        <label for="exampleFormControlInput1" class="form-label">INSURED'S
                                                            POLICY GROUP OR FECA #</label>
                                                        <div class="input-group input-group-outline  d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insured_policy_group" />
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mt-1">
                                                        <label class="form-label">INSURED'S DATE OF BIRTH</label>
                                                        <label class="form-label ms-6">Sex</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="date"
                                                                name="insured_dob" />
                                                            <select class="form-control bg-white ms-2" name="insured_sex">
                                                                <option value="">Select</option>
                                                                <option value="male">Male</option>
                                                                <option value="female">Female</option>
                                                                <option value="other">Others</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-1">
                                                        <label class="form-label">B. OTHER CLAIM ID</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="other_claim_id" />
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">C. INSURANCE PLAN NAME OR PROGRAM
                                                            NAME</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insurance_plan_name_2" />
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2">
                                                        <label class="form-label">D. IS THERE ANOTHER HEALTH BENEFIT
                                                            PLAN?</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <label class="me-3">
                                                                <input type="radio" class="me-2"
                                                                    name="another_health_plan" value="1" /> Yes
                                                            </label>
                                                            <label>
                                                                <input type="radio" class="me-2"
                                                                    name="another_health_plan" value="0" /> No
                                                            </label>
                                                            <label class="ms-3">If Yes, Complete 9, 9A And S0</label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">12</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1" class="form-label">PATIENT'S OR
                                                        AUTHORIZED PERSON'S SIGNATURE</label><br />
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label text-danger">READ
                                                        BEFORE COMPLETING AND SINING</label>
                                                    <p>I Authorize The Release Of Any Medical Or Other Informacion Necessary
                                                        To
                                                        Process This Clai I Also Request Payment Of Government Benefits
                                                        Either
                                                        To Myself Or To The Sarty Who Accepes Assignment Below.</p>
                                                    <div class="d-flex">
                                                        <div class="row">
                                                            <div class="col-7">
                                                                <div class="input-group input-group-outline  d-flex">
                                                                    <label class="me-3"><input type="radio"
                                                                            name="patient_signature_authorized"
                                                                            value="1" class="me-2" />
                                                                        Yes</label>
                                                                    <label><input type="radio"
                                                                            name="patient_signature_authorized"
                                                                            value="0" class="me-2" /> No</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-5 d-flex">
                                                                <label for="exampleFormControlInput1"
                                                                    class="form-label mt-2 me-2">DATE</label>
                                                                <div class="input-group input-group-outline  d-flex">
                                                                    <input class="form-control bg-white" type="date"
                                                                        name="patient_signature_date" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">13</div>
                                                </div>
                                                <div class="col-10 py-4 pb-5">
                                                    <label for="exampleFormControlInput1" class="form-label">INSURED'S OR
                                                        AUTHORIZED PERSON'S SIGNATURE</label><br />
                                                    <p>I Authorize Payment Of Medical Benefits To The Undersigned Physician
                                                        Or
                                                        Supplier For Services Described Below</p>
                                                    <div class="d-flex">
                                                        <div class="input-group input-group-outline pb-4 d-flex">
                                                            <label class="me-3"><input type="radio"
                                                                    name="insured_signature_authorized" value="1"
                                                                    class="me-2" /> Yes</label>
                                                            <label><input type="radio"
                                                                    name="insured_signature_authorized" value="0"
                                                                    class="me-2" /> No</label>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">14</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">NAME OF
                                                        REFERRING
                                                        PHYSICIAN OR OTHER SOURCE</label>
                                                    <div class="input-group input-group-outline  d-flex">
                                                        <div><input class="form-control bg-white" type="text"
                                                                name="referring_physician_name" /></div>
                                                        <div><button
                                                                class="btn btn-primary mb-0 ms-2 shadow-none">Clear</button>
                                                        </div>
                                                    </div>
                                                    <div class="input-group input-group-outline mt-2">
                                                        <div><input class="form-control bg-white" type="text"
                                                                name="referring_physician_info" /></div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">15</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">A-B
                                                        REFERRING/OTHER
                                                        PHYSICIAN ID</label>
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-75 mt-2 me-2">17A-PIN</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="physician_id_a" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-75 mt-2 mx-2">17B-PIN</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="physician_id_b" />
                                                        </div>
                                                    </div>
                                                    <div class="input-group input-group-outline mt-2">
                                                        <input class="form-control bg-white" type="text"
                                                            name="physician_additional_info" />
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">16</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">HOSPITALIZATION
                                                        DATES RELATED TO CURRENT SERVICES</label>
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mt-2 me-2">From</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="date"
                                                                name="hospitalization_date_from" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mt-2 mx-2">To</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="date"
                                                                name="hospitalization_date_to" />
                                                        </div>
                                                    </div>

                                                    <div class="input-group input-group-outline mt-2">
                                                        <input class="form-control bg-white" type="text"
                                                            name="hospitalization_additional_info" />
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">17</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <div class="row">
                                                        <div class="col-7">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label">RESERVED
                                                                FOR LOCAL USE</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="local_use_reserved" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-5">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label">REMARKS</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="remarks" /></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <label for="exampleFormControlInput1" class="form-label">SELECT
                                                        SPECIALTY
                                                        OPTION IF APPLICABLE:</label>
                                                    <div class="input-group input-group-outline  d-flex">
                                                        <div><input class="form-control bg-white" type="text"
                                                                name="specialty_option" /></div>
                                                        <div><button
                                                                class="btn btn-primary mb-0 ms-2 shadow-none">View</button>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">18</div>
                                                </div>
                                                <div class="col-10 py-4 mb-5">
                                                    <label for="exampleFormControlInput1" class="form-label">OUTSIDE
                                                        LAB?</label>
                                                    <div class="input-group input-group-outline mt-1">
                                                        <label class="me-3"><input type="radio" name="outside_lab"
                                                                value="1" class="me-2" /> Yes</label>
                                                        <label><input type="radio" name="outside_lab" value="0"
                                                                class="me-2" />
                                                            No</label>
                                                    </div>
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-75 mt-1 me-2">$ CHARGES</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="lab_charges" />
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card ">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">19</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1" class="form-label">RESUBMISSION
                                                        CODE</label>
                                                    <div class="input-group input-group-outline mt-2">
                                                        <input class="form-control bg-white" type="text"
                                                            name="resubmission_code" />
                                                    </div>

                                                    <label for="exampleFormControlInput1" class="form-label">ORIGINAL REF.
                                                        NO.</label>
                                                    <div class="input-group input-group-outline mt-2 mb-2">
                                                        <input class="form-control bg-white" type="text"
                                                            name="original_ref_number" />
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>




                            <div class="row mt-3">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-1">
                                                    <div class="circle-singleline">20</div>
                                                </div>
                                                <div class="col-11 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">DIAGNOSIS OR
                                                        NATURE
                                                        OF ILLNESS OR INJURY (Relate Bems A4. To Hem 246) ICD-10-CM <input
                                                            type="checkbox" name="icd_10_cm" class="ms-2" /></label>

                                                    <div class="row">
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">A.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_a" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">B.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_b" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">C.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_c" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">D.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_d" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">E.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_e" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">F.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_f" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">G.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_g" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">H.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_h" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">I.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_i" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">J.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_j" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">K.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_k" /></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 d-flex">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mt-2 me-2">L.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <div><input class="form-control bg-white" type="text"
                                                                        name="diagnosis_code_l" /></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">21</div>
                                                </div>
                                                <div class="col-10 py-4 mb-5">
                                                    <label for="exampleFormControlInput1" class="form-label">PRIOR
                                                        AUTHORIZATION
                                                        #</label>
                                                    <div class="input-group input-group-outline mb-5 w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="prior_authorization_number" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body bg-light rounded">
                                            <div class="row">
                                                <div class="col-lg-1 col-2">
                                                    <div class="circle-singleline">22</div>
                                                </div>
                                                <div class="col-lg-11 col-10">
                                                    <div class="row">
                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-2">
                                                                            <p class="text-center">A</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">DATE(S) OF
                                                                                SERVICES</label>
                                                                            <div class="d-flex mt-2">
                                                                                <label for="exampleFormControlInput1"
                                                                                    class="form-label me-2 mt-2">From</label>
                                                                                <div
                                                                                    class="input-group input-group-outline d-flex">
                                                                                    <input class="form-control bg-white"
                                                                                        type="date"
                                                                                        name="service_date_from" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="d-flex mt-2">
                                                                                <label for="exampleFormControlInput1"
                                                                                    class="form-label mx-2 mt-2">To</label>
                                                                                <div
                                                                                    class="input-group input-group-outline d-flex">
                                                                                    <input class="form-control bg-white"
                                                                                        type="date"
                                                                                        name="service_date_to" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="d-flex mt-2">
                                                                                <label for="exampleFormControlInput1"
                                                                                    class="form-label me-2 mt-2">Comment</label>
                                                                                <div
                                                                                    class="input-group input-group-outline d-flex">
                                                                                    <input class="form-control bg-white"
                                                                                        type="text"
                                                                                        name="service_date_comment" />
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-2 pb-5">
                                                                            <p class="text-center">B</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">PLACE OF
                                                                                SERVICES</label>
                                                                            <div
                                                                                class="input-group input-group-outline pb-3">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    name="place_of_service_code" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-2 pb-5">
                                                                            <p class="text-center">C</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">EMG</label>
                                                                            <div
                                                                                class="input-group input-group-outline pb-3">
                                                                                <input class="form-control bg-white"
                                                                                    type="text" name="emg_code" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-1">
                                                                            <p class="text-center">D</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">PROCEDURES, SERVICES, OR
                                                                                SUPPLIES
                                                                                CPT@@</label>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text" name="cpt_code" />
                                                                            </div>
                                                                            <div class="d-flex mt-2">
                                                                                <div
                                                                                    class="input-group input-group-outline">
                                                                                    <input class="form-control bg-white"
                                                                                        type="text"
                                                                                        name="procedure_modifier_1" />
                                                                                </div>
                                                                                <div
                                                                                    class="input-group input-group-outline mx-2">
                                                                                    <input class="form-control bg-white"
                                                                                        type="text"
                                                                                        name="procedure_modifier_2" />
                                                                                </div>
                                                                                <div
                                                                                    class="input-group input-group-outline">
                                                                                    <input class="form-control bg-white"
                                                                                        type="text"
                                                                                        name="procedure_modifier_3" />
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-4 pb-5">
                                                                            <p class="text-center">E</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">DIAG. POINTERS</label>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    name="diagnosis_pointer_e" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-4 pb-5">
                                                                            <p class="text-center">F</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">DIAG. POINTERS</label>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    name="diagnosis_pointer_f" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-4 pb-5">
                                                                            <p class="text-center">G</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">DAYS OR UNITS</label>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text" name="service_units" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-4 pb-5">
                                                                            <p class="text-center">H</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">ID. QUAL</label>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text" name="id_qualifier" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-4">
                                                                            <p class="text-center">I</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">ID. QUAL</label><br />
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">PIN</label><br />
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">NPI</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-4 pb-5">
                                                                            <p class="text-center">J</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">RENDERING # PROVIDER
                                                                                ID</label>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    name="rendering_provider_id" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-4 pb-5">
                                                                            <p class="text-center">K</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">EMG</label>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text" name="emg_code_k" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3 mt-2">
                                                            <div class="card">
                                                                <div class="card-body bg-light rounded">
                                                                    <div class="row">
                                                                        <div class="col-12 py-4 pb-5">
                                                                            <p class="text-center">L</p>
                                                                            <label for="exampleFormControlInput1"
                                                                                class="form-label">EMG</label>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text" name="emg_code_l" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-2">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">23</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">FEDERAL TAX
                                                        ID
                                                        NUMBER</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="federal_tax_id" />
                                                    </div>
                                                    <div class="input-group input-group-outline mt-2">
                                                        <label><input type="radio" name="tax_id_type" value="ssn"
                                                                class="me-2" />SSN</label>
                                                        <label class="ms-2"><input type="radio" name="tax_id_type"
                                                                value="ein" class="me-2" />EIN</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">24</div>
                                                </div>
                                                <div class="col-10 py-5">
                                                    <label for="exampleFormControlInput1" class="form-label">PATIENT
                                                        ACCOUNT
                                                        #</label>
                                                    <div class="input-group input-group-outline mt-2">
                                                        <input class="form-control bg-white" type="text"
                                                            name="patient_account_number" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">25</div>
                                                </div>
                                                <div class="col-10 py-5">
                                                    <label for="exampleFormControlInput1" class="form-label">ACCEPT
                                                        ASSIGNMENT</label>
                                                    <div class="input-group input-group-outline mt-2">
                                                        <label><input type="radio" name="accept_assignment"
                                                                value="1" class="me-2" />Yes</label>
                                                        <label class="ms-2"><input type="radio"
                                                                name="accept_assignment" value="0"
                                                                class="me-2" />No</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">26</div>
                                                </div>
                                                <div class="col-10 py-5">
                                                    <label for="exampleFormControlInput1" class="form-label">TOTAL
                                                        CHARGES</label>
                                                    <div class="input-group input-group-outline mt-2">
                                                        <input type="number" class="form-control bg-white"
                                                            type="text" name="total_charges" placeholder="$" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">27</div>
                                                </div>
                                                <div class="col-10 py-5">
                                                    <label for="exampleFormControlInput1" class="form-label">AMOUNT
                                                        PAID</label>
                                                    <div class="input-group input-group-outline mt-2">
                                                        <input type="number" class="form-control bg-white"
                                                            type="text" name="amount_paid" placeholder="$" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">28</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">RESERVED
                                                        FOR
                                                        NUCC USE</label>
                                                    <div class="input-group input-group-outline mt-2 mb-4">
                                                        <input class="form-control bg-white" type="text"
                                                            name="nucc_reserved" placeholder="$" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">29</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1" class="form-label">SIGNATURE
                                                        OF
                                                        PHYSICIAN OR SUPPLIER</label>
                                                    <p>[LAST, FIRST. MIOOLE) . ICLUDINO DEGREES OR CREDENTIALS</p>
                                                    <div class="d-flex mt-3">
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="physician_last_name" />
                                                        </div>
                                                        <div class="input-group input-group-outline mx-2">
                                                            <input class="form-control bg-white" type="text"
                                                                name="physician_first_name" />
                                                        </div>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="physician_middle_initial" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">TITLE</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="physician_title" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-3 mb-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">DATE</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="date"
                                                                name="physician_signature_date" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">30</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label for="exampleFormControlInput1" class="form-label">Service
                                                        facility
                                                        location info</small></label>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">NAME</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="facility_name" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Street</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="facility_street" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">City</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="facility_city" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">St</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="facility_state" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">Zip</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="facility_zip" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">32A NPI</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="facility_npi" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 mx-2 mt-2">32B LEGACY</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="facility_legacy_id" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">LEGACY ID QUALIFIER</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="facility_legacy_qualifier" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">31</div>
                                                </div>
                                                <div class="col-10 py-2">
                                                    <label for="exampleFormControlInput1" class="form-label">BILLING
                                                        PROVIDER
                                                        INFO
                                                        <small class="text-xs">(Last, First, MI)</small></label>
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Name</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_name" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Street</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_street" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">City</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_city" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">St</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_state" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">Zip</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_zip" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Phone</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_phone" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">32A NPI</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_npi" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 mx-2 mt-2">32B LEGACY</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_legacy_id" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">LEGACY ID QUALIFIER</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_legacy_qualifier" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-12 text-end">
                                            <button type="button" onclick="printExactPage()" id="printButton"
                                                class="btn btn-info ms-2 no-print">
                                                <i class="fa fa-print me-2"></i> Print Invoice
                                            </button>
                                            <button type="submit" class="btn btn-success  no-print">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
@endsection
@section('script')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function printExactPage() {
            // Store original styles
            const originalBody = document.body.innerHTML;
            const originalOverflow = document.body.style.overflow;

            // Clone the target form
            const formClone = document.getElementById('ManualClaim1500').cloneNode(true);
            $(formClone).find('.no-print').remove();

            // Create a wrapper with print styles
            const printContentWrapper = document.createElement('div');
            printContentWrapper.id = 'printWrapper';
            printContentWrapper.appendChild(formClone);

            // Create print-specific styles
            const printStyles = document.createElement('style');
            printStyles.id = 'printStyles';
            printStyles.innerHTML = `
            @media print {
                body * {
                    visibility: hidden !important;
                }
                #printWrapper, #printWrapper * {
                    visibility: visible !important;
                }
                #printWrapper {
                    position: absolute;
                    left: 0;
                    top: 0;
                    width: 100%;
                    padding: 20px;
                    background: #fff;
                }
                .card {
                    margin-bottom: 15px;
                    border: 1px solid #ddd;
                    page-break-inside: avoid;
                }
                .card-header {
                    background-color: #f8f9fa;
                    padding: 10px;
                    border-bottom: 1px solid #ddd;
                }
                .card-body {
                    padding: 15px;
                }
                .form-control {
                    border: 1px solid #ced4da;
                    padding: 5px;
                    background-color: #fff;
                    width: 100%;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                }
                table, th, td {
                    border: 1px solid #ddd;
                }
                th, td {
                    padding: 5px;
                    text-align: center;
                }
                label, .form-label {
                    font-weight: bold;
                }
                .circle-singleline {
                    margin: 5px;
                    width: 20px;
                    height: 20px;
                    border-radius: 50%;
                    font-size: 12px;
                    line-height: 20px;
                    text-align: center;
                    background: #588C87;
                    color: #fff;
                }
                @page {
                    size: 330mm 500mm;
                    margin: 5mm;
                }
            }
        `;

            // Append the print wrapper and styles to the document
            document.body.appendChild(printContentWrapper);
            document.head.appendChild(printStyles);

            // Set overflow hidden
            document.body.style.overflow = 'hidden';

            // Trigger print
            window.print();

            // Clean up after printing
            setTimeout(() => {
                document.body.removeChild(printContentWrapper);
                document.head.removeChild(printStyles);
                document.body.style.overflow = originalOverflow;
            }, 500);
        }

        function bindEventListeners() {
            // Rebind any event listeners that were lost during the print process
            $('#printButton').on('click', printExactPage);
            // Add other event listeners as needed
        }

        $(document).ready(function() {
            bindEventListeners();

            $('.employeesearch').select2();

            // Process button to load patient data
            $('#processBtn').click(function(e) {
                e.preventDefault();
                var patientId = $('#patient_id').val();
                var providerId = $('#insurance_provider_id').val();

                if (!patientId || !providerId) {
                    alert('Please select both patient and insurance provider');
                    return;
                }

                // Show loading state
                $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> PROCESSING');

                // Fetch patient data
                $.get('/hospital/billing/patients/' + patientId, function(patient) {
                    // Populate patient fields
                    $('#patient_f_name').val(patient.user.first_name);
                    $('#patient_m_name').val(patient.user.middle_name || '');
                    $('#patient_l_name').val(patient.user.last_name);
                    $('#patient_birth_date').val(patient.dob);
                    $('#patient_gender').val(patient.gender.toLowerCase());
                    $('#patient_address').val(patient.street_address);
                    $('#patient_city').val(patient.city);
                    $('#patient_state').val(patient.state);
                    $('#patient_zip').val(patient.zip_code);
                    $('#patient_phone').val(patient.contact);

                    // Enable the button
                    $('#processBtn').prop('disabled', false).text('PROCESS');
                }).fail(function() {
                    alert('Failed to load patient data');
                    $('#processBtn').prop('disabled', false).text('PROCESS');
                });

                // Fetch insurance provider data
                $.get('/hospital/billing/insurance-providers/' + providerId, function(provider) {
                    $('input[name="payor"]').val(provider.provider);
                }).fail(function() {
                    alert('Failed to load insurance provider data');
                });
            });

            // Form submission
            $('#ManualClaim1500').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        // toastr.success(response.message);
                        showNotify(response.message, 'success');

                        if (response.redirect) {
                            window.location.href = '{{ route('hospital.billing.index') }}';
                        }
                    },
                    error: function(xhr) {

                        var message = xhr.responseJSON?.message || 'Error submitting claim';
                        showNotify(message, 'error');

                    }
                });
            });

            // Submit claim button
            $('#submitClaimBtn').click(function(e) {
                e.preventDefault();
                if (confirm('Are you sure you want to submit this claim?')) {
                    $('#ManualClaim1500').append(
                        '<input type="hidden" name="submit_after_save" value="yes">');
                    $('#ManualClaim1500').submit();
                }
            });
        });
    </script>
@endsection
