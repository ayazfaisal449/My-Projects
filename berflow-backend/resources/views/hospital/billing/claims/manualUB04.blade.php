@extends('layouts.portal.master')
@section('title')
    Manual Claim UB04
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

        tfoot td {
            vertical-align: middle;
            padding: 6px 10px;
        }

        .text-end {
            text-align: right;
        }

        .text-start {
            text-align: left;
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
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Billing gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                Billing
            </li>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                Manual Claim UB-04
            </li>
        </ol>
        <h6>Manual Claim UB-04</h6>
    </nav>
@endsection
@section('content')
    <form id="BillingForm" method="POST" action="{{ route('hospital.billing.ub04.store') }}">
        @csrf
        <div class="container-fluid py-4">
            <div class="row ">
                <div class="col-12">
                    <div class="card pb-4">
                        <!-- Card header -->
                        <div class="card-header pb-0">
                            <h5 class="mb-0">Manual Claim UB04</h5>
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
                                            <button type="button" id="processBtn"
                                                class="btn btn-info mb-0 mt-4 no-print">PROCESS</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">

                            <input type="hidden" id="total_charges" name="total_charges" />
                            <input type="hidden" id="total_non_covered" name="total_non_covered" />

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">1</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1" class="form-label">ADDRESS</label>

                                                    <div class="d-flex mt-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Address</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_address1" id="provider_address1" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-3 mb-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Address2</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_address2" id="provider_address2" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">City</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_city" id="provider_city" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">St</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_state" id="provider_state" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">Zip</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="billing_provider_zip" id="provider_zip" />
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
                                                    <div class="circle-singleline">2</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">ADDRESS</label>

                                                    <div class="d-flex mt-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">Address</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="pay_to_provider_address" id="billing_address1" />
                                                        </div>
                                                    </div>

                                                    <div class="d-flex mt-1">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label me-2 mt-2">City</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="pay_to_provider_city" id="billing_city" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">St</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="pay_to_provider_state" id="billing_state" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label mx-2 mt-2">Zip</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="pay_to_provider_zip" id="billing_zip" />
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
                                                    <div class="circle-singleline">3</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">A. PAT.CNTL #</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_control_number"
                                                                id="patient_control_number" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-3 mb-3">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">B. MED .REC . #</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="medical_record_number" id="medical_record_number" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">4</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">TYPE OF BILL</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="type_of_bill" id="type_of_bill" />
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
                                                    <div class="circle-singleline">5</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">FED. TAX NO.</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="fed_tax_number" id="fed_tax_number" />
                                                        </div>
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
                                                <div class="col-10 py-3">
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">A. PATIENT NAME</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_name" id="patient_name" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">B. Patient ID</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_id_display" id="patient_id_display" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">10</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">BIRTH DATE</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="date"
                                                                name="patient_dob" id="patient_dob" />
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
                                                    <div class="circle-singleline">6</div>
                                                </div>
                                                <div class="col-10 py-2">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label w-100 me-2 mt-2">STATEMENT COVERS PERIOD</label>
                                                    <div class="d-flex">
                                                        <div class="d-flex mt-1">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label me-2 mt-2">From</label>
                                                            <div class="input-group input-group-outline d-flex">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="statement_from_date" id="statement_from_date" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex">
                                                        <div class="d-flex mt-1">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label mx-2 mt-2">Through</label>
                                                            <div class="input-group input-group-outline d-flex">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="statement_through_date"
                                                                    id="statement_through_date" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">9</div>
                                                </div>
                                                <div class="col-10 py-2">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label w-100 me-2 mt-2">PATIENT ADDRESS</label>

                                                    <div class="d-flex mt-2">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-50 me-2 mt-2">A. Address</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_address" id="patient_address" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">B. Street</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_street" id="patient_street" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 mx-2 mt-2">C. City</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_city" id="patient_city" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">D. St</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_state" id="patient_state" />
                                                        </div>
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 mx-2 mt-2">E. Zip</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_zip" id="patient_zip" />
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
                                                    <div class="circle-singleline">7</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <div class="d-flex">
                                                        <p class="p-2 pb-3 text-center">RESERVED</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">11</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <div class="d-flex mt-2">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">SEX</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="patient_gender" id="patient_gender" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">12</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <div class="d-flex">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label w-100 me-2 mt-2">ADMISSION DATE</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="date"
                                                                name="admission_date" id="admission_date" />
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
                                                    <div class="circle-singleline">13</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label me-2 mt-2">HR</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="hr" id="hr" />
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
                                                    <div class="circle-singleline">14</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label me-2 mt-2">TYPE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="type" id="type" />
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
                                                    <div class="circle-singleline">15</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label me-2 mt-2">SRC</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="src" id="src" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Fields 16-30 -->
                            <div class="row mt-3">
                                <div class="col-md-2">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">16</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_16" />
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
                                                    <div class="circle-singleline">17</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_17" />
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
                                                    <div class="circle-singleline">18</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_18" />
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
                                                    <div class="circle-singleline">19</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_19" />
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
                                                    <div class="circle-singleline">20</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_20" />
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
                                                    <div class="circle-singleline">21</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_21" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">22</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_22" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">23</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_23" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">24</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_24" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">25</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_25" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">26</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_26" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">27</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">CONDITION CODE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="condition_code_27" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">29</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label me-2 mt-2">ACDT STATE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            name="acdt_state" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">30</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <p class="text-center p-3 pt-4">RESERVED</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">31</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">OCCURRENCE</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">Code</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="occurrence_code_31" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">Date</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="occurrence_date_31" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">32</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">OCCURRENCE</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">Code</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="occurrence_code_32" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">Date</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="occurrence_date_32" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">33</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <p class="text-center py-4">Reserved</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fields 34-38 -->
                            <div class="row mt-3">
                                <div class="col-md-4 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">34</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">OCCURRENCE</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">Code</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="occurrence_code_34" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">Date</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="occurrence_date_34" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">35</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">OCCURRENCE</label>
                                                    <div class="row">
                                                        <div class="col-4">
                                                            <label class="form-label me-2 mt-2">Code</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="occurrence_code_35" />
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label me-2 mt-2">From</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="occurrence_from_35" />
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label me-2 mt-2">Through</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="occurrence_through_35" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">36</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <p class="text-center p-4">Reserved</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">37</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">OCCURRENCE</label>
                                                    <div class="row">
                                                        <div class="col-4">
                                                            <label class="form-label me-2 mt-2">Code</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="occurrence_code_37" />
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label me-2 mt-2">From</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="occurrence_from_37" />
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="form-label me-2 mt-2">Through</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="occurrence_through_37" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">38</div>
                                                </div>
                                                <div class="col-10 py-2">
                                                    <label class="form-label me-2">ADDRESS</label>
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label me-2 mt-2">Name</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="address_name_38" id="address_name_38" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Address</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="address_street_38" id="address_street_38" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-3">
                                                        <label class="form-label me-2 mt-2">City</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="address_city_38" id="address_city_38" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">St</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="address_state_38" id="address_state_38" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Zip</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="address_zip_38" id="address_zip_38" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <!-- VALUE CODE 39 -->
                                <div class="col-md-4 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">39</div>
                                                </div>
                                                <div class="col-10 py-2 px-0">
                                                    <label class="form-label me-2">VALUE CODES</label>
                                                    <!-- A -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">A. Code</label>
                                                        <div class="input-group input-group-outline w-100 d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_a_39" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_a_39" />
                                                        </div>
                                                    </div>
                                                    <!-- B -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">B. Code</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_b_39" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_b_39" />
                                                        </div>
                                                    </div>
                                                    <!-- C -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">C. Code</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_c_39" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_c_39" />
                                                        </div>
                                                    </div>
                                                    <!-- D -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">D. Code</label>
                                                        <div class="input-group input-group-outline d-flex w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_d_39" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_d_39" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- VALUE CODE 40 -->
                                <div class="col-md-4 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">40</div>
                                                </div>
                                                <div class="col-10 py-2 px-0">
                                                    <label class="form-label me-2">VALUE CODES</label>
                                                    <!-- A -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">A. Code</label>
                                                        <div class="input-group input-group-outline w-100 d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_a_40" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_a_40" />
                                                        </div>
                                                    </div>
                                                    <!-- B -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">B. Code</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_b_40" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_b_40" />
                                                        </div>
                                                    </div>
                                                    <!-- C -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">C. Code</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_c_40" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_c_40" />
                                                        </div>
                                                    </div>
                                                    <!-- D -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">D. Code</label>
                                                        <div class="input-group input-group-outline d-flex w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_d_40" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_d_40" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- VALUE CODE 41 -->
                                <div class="col-md-4 mt-3">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">41</div>
                                                </div>
                                                <div class="col-10 py-2 px-0">
                                                    <label class="form-label me-2">VALUE CODES</label>
                                                    <!-- A -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">A. Code</label>
                                                        <div class="input-group input-group-outline w-100 d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_a_41" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_a_41" />
                                                        </div>
                                                    </div>
                                                    <!-- B -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">B. Code</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_b_41" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_b_41" />
                                                        </div>
                                                    </div>
                                                    <!-- C -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">C. Code</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_c_41" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_c_41" />
                                                        </div>
                                                    </div>
                                                    <!-- D -->
                                                    <div class="d-flex mt-1">
                                                        <label class="form-label w-50 me-2 mt-2">D. Code</label>
                                                        <div class="input-group input-group-outline d-flex w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_code_d_41" />
                                                        </div>
                                                        <label class="form-label mx-2 mt-2">Value</label>
                                                        <div class="input-group input-group-outline d-flex">
                                                            <input class="form-control bg-white" type="text"
                                                                name="value_amount_d_41" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Line Items Table -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="col-12 table-responsive">
                                                <table class="table" id="lineItemsTable">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <div class="circle-singleline">42</div>REV. CD
                                                            </th>
                                                            <th>
                                                                <div class="circle-singleline">43</div>DESCRIPTION
                                                            </th>
                                                            <th>
                                                                <div class="circle-singleline">44</div>HCPCS / R ATE /
                                                                HIPPS
                                                                CODE
                                                            </th>
                                                            <th>
                                                                <div class="circle-singleline">45</div>SE RV. DATE
                                                            </th>
                                                            <th>
                                                                <div class="circle-singleline">46</div>SE RV. UNITS
                                                            </th>
                                                            <th>
                                                                <div class="circle-singleline">47</div>TOTAL CHARGES
                                                            </th>
                                                            <th>
                                                                <div class="circle-singleline">48</div>NON-COVERED CHARGES
                                                            </th>
                                                            <th class="no-print">
                                                                <div class="circle-singleline">49</div>Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex">
                                                                    <label class="form-label me-2 mt-2">1.</label>
                                                                    <div class="input-group input-group-outline">
                                                                        <input class="form-control bg-white"
                                                                            type="text"
                                                                            name="line_items[0][rev_code]" />
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input class="form-control bg-white" type="text"
                                                                        name="line_items[0][description]" />
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input class="form-control bg-white" type="text"
                                                                        name="line_items[0][hcpcs_code]" />
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input class="form-control bg-white" type="date"
                                                                        name="line_items[0][service_date]" />
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input class="form-control bg-white" type="number"
                                                                        name="line_items[0][service_units]" />
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input class="form-control bg-white line-total"
                                                                        type="number" step="0.01"
                                                                        name="line_items[0][total_charges]" />
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input class="form-control bg-white line-non-covered"
                                                                        type="number" step="0.01"
                                                                        name="line_items[0][non_covered_charges]" />
                                                                </div>
                                                            </td>
                                                            <td class="no-print">
                                                                <button type="button"
                                                                    class="btn btn-danger btn-sm remove-line no-print">X</button>
                                                            </td>
                                                        </tr>
                                                    </tbody>

                                                    <tfoot class="no-print">
                                                        <tr>
                                                            <td colspan="1">
                                                                <button type="button" id="addLineItem"
                                                                    class="btn btn-primary btn-sm no-print">
                                                                    Add Line Item
                                                                </button>
                                                            </td>
                                                            <td class="text-info text-end">Sum of Charges</td>
                                                            <td colspan="1" id="sumOfCharges"
                                                                class="text-danger text-start">0.00</td>

                                                            <td class="text-info text-end">Non-Covered</td>
                                                            <td colspan="1" id="sumOfNonCovered"
                                                                class="text-danger text-start">0.00</td>

                                                            <td class="text-info text-end">Total Charges</td>
                                                            <td colspan="1" id="totalNonCoveredDisplay"
                                                                class="text-danger text-start">0.00</td>

                                                            <td colspan="3"></td>
                                                            <!-- filler to keep the row balanced -->
                                                        </tr>
                                                    </tfoot>

                                                </table>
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
                                                    <div class="circle-singleline">50</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">PAYER NAME</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="payer_name" />
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label w-100 me-2 mt-2">Secondary Payer</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="secondary_payer_name" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label w-100 me-2 mt-2">Tertiary Payer</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="tertiary_payer_name" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">53</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">ASG. BEN</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="assignment_of_benefits" />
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
                                                    <div class="circle-singleline">51</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">HEALTH PLAN ID</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="health_plan_id" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">54</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">PRIOR PAYMENTS</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="prior_payments_primary" />
                                                    </div>
                                                    <div class="input-group input-group-outline my-2 w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="prior_payments_secondary" />
                                                    </div>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="prior_payments_tertiary" />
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
                                                    <div class="circle-singleline">52</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">REL. INFO</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="release_of_info" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">55</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">EST. AMOUNT DUE</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="est_amount_due_primary" />
                                                    </div>
                                                    <div class="input-group input-group-outline my-2 w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="est_amount_due_secondary" />
                                                    </div>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="est_amount_due_tertiary" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fields 56-62 -->
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">56</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2">NPI</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="billing_provider_npi" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-0 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">59</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2">P. RE</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="provider_accepts_assignment" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">60</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2">P.REL</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="patient_relationship" />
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
                                                    <div class="circle-singleline">57</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">OTHER PR V ID</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="other_provider_id_primary" />
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label w-100 me-2 mt-2">Secondary Payer</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="other_provider_id_secondary" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label w-100 me-2 mt-2">Tertiary Payer</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="other_provider_id_tertiary" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">61</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">GROUP NAME</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="insured_group_name" />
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
                                                    <div class="circle-singleline">58</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">INSURED'S NAME</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="insured_name_primary" />
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label w-100 me-2 mt-2">Secondary Payer</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insured_name_secondary" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label w-100 me-2 mt-2">Tertiary Payer</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="insured_name_tertiary" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">62</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <label class="form-label w-100 me-2 mt-2">INSURANCE GROUP NO.</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="insurance_group_number" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fields 63-68 -->
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">63</div>
                                                </div>
                                                <div class="col-10 py-0">
                                                    <label class="form-label w-100 me-2 mt-1">TREATMENT AUTHORIZATION
                                                        CODES</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="treatment_auth_code_primary" />
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label w-100 me-2 mt-1">Secondary Payer</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="treatment_auth_code_secondary" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label w-100 me-2 mt-1">Tertiary Payer</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                name="treatment_auth_code_tertiary" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-2">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">66</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label w-100 me-2 mt-2">DX</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="diagnosis_code_1" />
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
                                                    <div class="circle-singleline">64</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label class="form-label w-100 me-2 mt-2">DOCUMENT CONTROL
                                                        NUMBER</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="document_control_number" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-3">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">67</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <p class="text-center py-4">Reserved</p>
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
                                                    <div class="circle-singleline">65</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label class="form-label w-100 me-2 mt-2">REL. INFO</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="employer_related_info" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-3">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">68</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <p class="text-center py-4">Reserved</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fields 69-73 -->
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">69</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label class="form-label w-100 me-2 mt-2">ADMIT DX</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="admit_diagnosis_code" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">70</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label class="form-label w-100 me-2 mt-2">PATIENT REASON DX</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="patient_reason_diagnosis" />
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
                                                    <div class="circle-singleline">71</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label class="form-label w-100 me-2 mt-2">PPS CODE</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="pps_code" />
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
                                                    <div class="circle-singleline">72</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <label class="form-label w-100 me-2 mt-2">ECI</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            name="external_cause_of_injury" />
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
                                                    <div class="circle-singleline">73</div>
                                                </div>
                                                <div class="col-10 py-4">
                                                    <p class="text-center py-3">Reserved</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fields 74-81 -->
                            <div class="row mt-3">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">74</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label class="form-label w-100 me-2">PRINCIPAL
                                                                PROCEDURE</label>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Code</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="text"
                                                                            name="principal_procedure_code" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Date</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="date"
                                                                            name="principal_procedure_date" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <label class="form-label w-100 me-2">A. OTHER
                                                                PROCEDURE</label>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Code</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="text"
                                                                            name="other_procedure_code_a" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Date</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="date"
                                                                            name="other_procedure_date_a" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <label class="form-label w-100 me-2">B. OTHER
                                                                PROCEDURE</label>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Code</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="text"
                                                                            name="other_procedure_code_b" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Date</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="date"
                                                                            name="other_procedure_date_b" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label w-100 me-2">C. OTHER
                                                                PROCEDURE</label>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Code</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="text"
                                                                            name="other_procedure_code_c" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Date</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="date"
                                                                            name="other_procedure_date_c" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <label class="form-label w-100 me-2">D. OTHER
                                                                PROCEDURE</label>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Code</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="text"
                                                                            name="other_procedure_code_d" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Date</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="date"
                                                                            name="other_procedure_date_d" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <label class="form-label w-100 me-2">E. OTHER
                                                                PROCEDURE</label>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Code</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="text"
                                                                            name="other_procedure_code_e" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label w-100 me-2">Date</label>
                                                                    <div class="input-group input-group-outline w-100">
                                                                        <input class="form-control bg-white"
                                                                            type="date"
                                                                            name="other_procedure_date_e" />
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
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">75</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <p class="text-center py-4">Reserved</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mt-3">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">76</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">ATTENDING</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">NPI</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="attending_npi" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">QUAL</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="attending_qualifier" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">LAST</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="attending_last_name" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">FIRST</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="attending_first_name" />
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
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">77</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">OPERATING</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">NPI</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="operating_npi" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">QUAL</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="operating_qualifier" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">LAST</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="operating_last_name" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">FIRST</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="operating_first_name" />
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
                                                    <div class="circle-singleline">78</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">OTHER</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">NPI</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="other_physician_npi" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">QUAL</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="other_physician_qualifier" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">LAST</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="other_physician_last_name" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">FIRST</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="other_physician_first_name" />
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
                                                    <div class="circle-singleline">79</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">OTHER</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">NPI</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="other_physician2_npi" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">QUAL</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="other_physician2_qualifier" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">LAST</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="other_physician2_last_name" />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label me-2 mt-2">FIRST</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    name="other_physician2_first_name" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fields 80-81 -->
                            <div class="row mt-3">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">80</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">REMARKS</label>
                                                    <div class="input-group input-group-outline">
                                                        <textarea class="form-control bg-white" rows="10" name="remarks"></textarea>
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
                                                    <div class="circle-singleline">81</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label me-2">CC</label>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label me-2 mt-2">A.</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="cc_code_a" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label me-2 mt-2">B.</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="cc_code_b" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2">
                                                        <label class="form-label me-2 mt-2">C.</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="cc_code_c" />
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mt-2 mb-2">
                                                        <label class="form-label me-2 mt-2">D.</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                name="cc_code_d" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Final Submit Button -->
                            <div class="col-12 mt-3 text-end">
                                <button type="button" onclick="printExactPage()" id="printButton"
                                    class="btn btn-info ms-2 no-print">
                                    <i class="fa fa-print me-2"></i> Print Invoice
                                </button>
                                <button type="submit" class="btn btn-success  no-print">Submit</button>
                            </div>
    </form>
@endsection
@section('script')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.employeesearch').select2();

            // Process button click handler
            $('#processBtn').click(function() {
                var patientId = $('#patient_id').val();
                var providerId = $('#insurance_provider_id').val();

                if (!patientId || !providerId) {
                    showNotify('Please select both patient and insurance provider', 'error');

                    return;
                }

                // Show loading state
                $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> PROCESSING');

                // Fetch patient data
                $.get('/hospital/billing/patients/' + patientId, function(patient) {
                    // Populate patient fields
                    $('#patient_name').val(patient.user.first_name + ' ' + patient.user.last_name);
                    $('#patient_id_display').val(patient.id);
                    $('#patient_address').val(patient.street_address);
                    $('#patient_street').val(patient.street_address);
                    $('#patient_city').val(patient.city);
                    $('#patient_state').val(patient.state);
                    $('#patient_zip').val(patient.zip_code);
                    $('#patient_dob').val(patient.dob);
                    $('#patient_gender').val(patient.gender.charAt(0).toLowerCase());


                    $('#address_name_38').val(patient.user.first_name + ' ' + patient.user
                        .last_name);
                    $('#address_street_38').val(patient.address1);
                    $('#address_city_38').val(patient.city);
                    $('#address_state_38').val(patient.state);
                    $('#address_zip_38').val(patient.zip_code);


                    // Enable the button
                    $('#processBtn').prop('disabled', false).text('PROCESS');
                }).fail(function() {
                    alert('Failed to load patient data');
                    $('#processBtn').prop('disabled', false).text('PROCESS');
                });

                // Fetch insurance provider data
                $.get('/hospital/billing/insurance-providers/' + providerId, function(provider) {


                }).fail(function() {
                    showNotify('Failed to load insurance provider data', 'error');
                    $('#processBtn').prop('disabled', false).text('PROCESS');
                });
            });

            // Line item management
            let lineItemCount = 1;

            $('#addLineItem').click(function() {
                const newRow = `
        <tr>
            <td>
                <div class="d-flex">
                    <label class="form-label me-2 mt-2">${lineItemCount + 1}.</label>
                    <div class="input-group input-group-outline">
                        <input class="form-control bg-white" type="text" name="line_items[${lineItemCount}][rev_code]" />
                    </div>
                </div>
            </td>
            <td>
                <div class="input-group input-group-outline">
                    <input class="form-control bg-white" type="text" name="line_items[${lineItemCount}][description]" />
                </div>
            </td>
            <td>
                <div class="input-group input-group-outline">
                    <input class="form-control bg-white" type="text" name="line_items[${lineItemCount}][hcpcs_code]" />
                </div>
            </td>
            <td>
                <div class="input-group input-group-outline">
                    <input class="form-control bg-white" type="date" name="line_items[${lineItemCount}][service_date]" />
                </div>
            </td>
            <td>
                <div class="input-group input-group-outline">
                    <input class="form-control bg-white" type="number" name="line_items[${lineItemCount}][service_units]" />
                </div>
            </td>
            <td>
                <div class="input-group input-group-outline">
                    <input class="form-control bg-white line-total" type="number" step="0.01" name="line_items[${lineItemCount}][total_charges]" />
                </div>
            </td>
            <td>
                <div class="input-group input-group-outline">
                    <input class="form-control bg-white line-non-covered" type="number" step="0.01" name="line_items[${lineItemCount}][non_covered_charges]" />
                </div>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-line">X</button>
            </td>
        </tr>
    `;

                $('#lineItemsTable tbody').append(newRow);
                lineItemCount++;
                calculateTotals(); // ensure totals update
            });

            // Remove line item and recalculate
            $(document).on('click', '.remove-line', function() {
                $(this).closest('tr').remove();

                // Renumber rows and fix name attributes
                $('#lineItemsTable tbody tr').each(function(index) {
                    $(this).find('label').text((index + 1) + '.');

                    $(this).find('input').each(function() {
                        const name = $(this).attr('name');
                        if (name) {
                            const updatedName = name.replace(/\[\d+\]/, `[${index}]`);
                            $(this).attr('name', updatedName);
                        }
                    });
                });

                lineItemCount = $('#lineItemsTable tbody tr').length;
                calculateTotals();
            });

            // Update totals when input changes
            $(document).on('input', '.line-total, .line-non-covered', function() {
                calculateTotals();
            });

            // Totals Calculation
            function calculateTotals() {
                let totalCharges = 0;
                let totalNonCovered = 0;

                $('.line-total').each(function() {
                    totalCharges += parseFloat($(this).val()) || 0;

                });

                $('.line-non-covered').each(function() {
                    totalNonCovered += parseFloat($(this).val()) || 0;
                });

                const netTotal = totalCharges - totalNonCovered;

                // Optional hidden inputs
                $('#total_charges').val(netTotal.toFixed(2));
                $('#total_non_covered').val(totalNonCovered.toFixed(2));

                // Updated footer display
                $('#sumOfCharges').text(totalCharges.toFixed(2));
                $('#sumOfNonCovered').text(totalNonCovered.toFixed(2));
                $('#totalNonCoveredDisplay').text(netTotal.toFixed(2));
            }

        });


        $('#BillingForm').submit(function(e) {
            e.preventDefault();

            // 1. Process Line Items
            let lineItems = [];
            $('[name^="line_items["]').each(function() {
                let name = $(this).attr('name');
                let matches = name.match(/line_items\[(\d+)\]\[(\w+)\]/);

                if (matches) {
                    let index = matches[1];
                    let field = matches[2];
                    let value = $(this).val();

                    if (!lineItems[index]) lineItems[index] = {};
                    lineItems[index][field] = value;
                }
            });

            // 2. Prepare FormData
            let formData = new FormData(this);
            formData.append('line_items', JSON.stringify(lineItems.filter(item => item.rev_code)));

            // 3. Submit
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('button[type="submit"]').prop('disabled', true)
                        .html('<i class="fas fa-spinner fa-spin"></i> Processing...');
                },
                success: function(response) {
                    showNotify(response.message, 'success');


                    window.location.href = '{{ route('hospital.billing.index') }}';


                },
                error: function(xhr) {

                    var message = xhr.responseJSON?.message || 'Error submitting claim';
                    showNotify(message, 'error');
                    // displayErrors(errors);
                },
                complete: function() {
                    $('button[type="submit"]').prop('disabled', false).text('Submit');
                }
            });
        });

        function displayErrors(errors) {
            // Clear previous errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            // Display new errors
            $.each(errors, function(field, messages) {
                let input = $('[name="' + field + '"]');
                input.addClass('is-invalid');

                if (input.closest('.input-group').length) {
                    input.closest('.input-group').after(
                        '<div class="invalid-feedback">' + messages.join('<br>') + '</div>'
                    );
                } else {
                    input.after(
                        '<div class="invalid-feedback">' + messages.join('<br>') + '</div>'
                    );
                }
            });
        }
    </script>

    <script>
        function printExactPage() {
            // Store original styles
            const originalBody = document.body.innerHTML;
            const originalOverflow = document.body.style.overflow;

            // Clone the target form
            const formClone = document.getElementById('BillingForm').cloneNode(true);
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
    </script>
@endsection
