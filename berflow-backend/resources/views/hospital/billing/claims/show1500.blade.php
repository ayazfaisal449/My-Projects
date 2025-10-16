@extends('layouts.portal.master')
@section('title')
    View CMS 1500 Claim - {{ $claim->claim_number }}
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
        .circle-singleline {
            margin: 5px;
            width: 25px;
            height: 25px;
            padding: 2px;
            border-radius: 50%;
            font-size: 15px;
            line-height: 20px;
            text-align: center;
            background: #1F36C7;
            color: #fff;
        }

        .bg-light {
            background-color: #F9F9F9 !important;
        }

        .form-control[readonly] {
            background-color: #f8f9fa;
            opacity: 1;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
        }

        .status-submitted {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-approved {
            background-color: #cce7ff;
            color: #004085;
            border: 1px solid #a6d0ff;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .info-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: 600;
            opacity: 0.9;
        }

        .info-value {
            font-weight: 500;
        }
    </style>
    <style>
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
                margin-bottom: 10px;
                border: 1px solid #ddd !important;
            }

            .no-print {
                display: none !important;
            }

            .container-fluid {
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            .row {
                display: flex !important;
                flex-wrap: wrap !important;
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
                padding-left: 5px !important;
                padding-right: 5px !important;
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

            .bg-light {
                background-color: #f8f9fa !important;
            }

            .form-control {
                border: 1px solid #ced4da !important;
                background-color: #fff !important;
                padding: 3px !important;
                font-size: 12px !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            table,
            th,
            td {
                border: 1px solid #dee2e6 !important;
            }

            th,
            td {
                padding: 0.2rem !important;
                font-size: 11px !important;
            }

            .circle-singleline {
                margin: 3px !important;
                width: 18px !important;
                height: 18px !important;
                font-size: 11px !important;
                line-height: 18px !important;
            }

            label,
            .form-label {
                font-weight: bold !important;
                font-size: 11px !important;
                margin-bottom: 2px !important;
            }

            .card-header {
                padding: 5px 10px !important;
                background-color: #f8f9fa !important;
                border-bottom: 1px solid #ddd !important;
            }

            .card-body {
                padding: 10px !important;
            }

            @page {
                size: A4 landscape;
                margin: 5mm;
            }
        }
    </style>
@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Billing gray.png') }}" class="mx-1" /></div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                <a href="{{ route('hospital.billing.index') }}" class="text-decoration-none">Billing</a>
            </li>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                <a href="{{ route('hospital.billing.index') }}" class="text-decoration-none">CMS 1500 Claims</a>
            </li>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                {{ $claim->claim_number }}
            </li>
        </ol>
        <h6>/ View CMS 1500 Claim</h6>
    </nav>
@endsection

@section('content')
    <div class="container-fluid py-4" id="ManualClaim1500">
        <div class="row">
            <div class="col-12">
                <!-- Claim Info Section -->
                <div class="info-section no-print">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-item">
                                <span class="info-label">Claim Number:</span>
                                <span class="info-value">{{ $claim->claim_number }}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item">
                                <span class="info-label">Status:</span>
                                <span class="status-badge status-{{ strtolower($claim->status) }}">
                                    {{ ucfirst($claim->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item">
                                <span class="info-label">Submitted Date:</span>
                                <span class="info-value">{{ $claim->created_at->format('M d, Y H:i A') }}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item">
                                <span class="info-label">Total Charges:</span>
                                <span class="info-value">${{ number_format($claim->total_charges ?? 0, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card pb-4">
                    <!-- Card header -->
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">CMS 1500 Claim Details</h5>
                            <div class="no-print">
                                <button type="button" onclick="printClaimForm()" class="btn btn-info no-print">
                                    <i class="fa fa-print me-2"></i> Print
                                </button>

                                <a href="{{ route('hospital.billing.index') }}" class="btn btn-secondary no-print">
                                    <i class="fa fa-arrow-left me-2"></i> Back to List
                                </a>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header bg-light rounded">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Patient Name</label>
                                        <div class="input-group input-group-outline me-2">
                                            <input class="form-control" type="text"
                                                value="{{ $claim->patient_first_name }} {{ $claim->patient_middle_name }} {{ $claim->patient_last_name }}"
                                                readonly />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Payor</label>
                                        <div class="input-group input-group-outline me-2">
                                            <input class="form-control" type="text" value="{{ $claim->payor }}"
                                                readonly />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Insurance Type Section -->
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
                                                                <input type="radio"
                                                                    {{ $claim->insurance_type == 'medicare' ? 'checked' : '' }}
                                                                    disabled />
                                                                <br /><small>(Medicaid #)</small>
                                                            </td>
                                                            <td>
                                                                <input type="radio"
                                                                    {{ $claim->insurance_type == 'tricare_campus' ? 'checked' : '' }}
                                                                    disabled />
                                                                <br /><small>(ID)</small>
                                                            </td>
                                                            <td>
                                                                <input type="radio"
                                                                    {{ $claim->insurance_type == 'champva' ? 'checked' : '' }}
                                                                    disabled />
                                                                <br /><small>(ID)</small>
                                                            </td>
                                                            <td>
                                                                <input type="radio"
                                                                    {{ $claim->insurance_type == 'group_health_plan' ? 'checked' : '' }}
                                                                    disabled />
                                                                <br /><small>(ID)</small>
                                                            </td>
                                                            <td>
                                                                <input type="radio"
                                                                    {{ $claim->insurance_type == 'feca_blk_lung' ? 'checked' : '' }}
                                                                    disabled />
                                                                <br /><small>(ID)</small>
                                                            </td>
                                                            <td>
                                                                <input type="radio"
                                                                    {{ $claim->insurance_type == 'blue_shield' ? 'checked' : '' }}
                                                                    disabled />
                                                                <br /><small>(ID)</small>
                                                            </td>
                                                            <td>
                                                                <input type="radio"
                                                                    {{ $claim->insurance_type == 'bcbs' ? 'checked' : '' }}
                                                                    disabled />
                                                                <br /><small>(ID)</small>
                                                            </td>
                                                            <td>
                                                                <input type="radio"
                                                                    {{ $claim->insurance_type == 'other' ? 'checked' : '' }}
                                                                    disabled />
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
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">1A</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <label class="form-label">INSURED I.D. NUMBER</label>
                                                <div class="input-group input-group-outline pb-3">
                                                    <input class="form-control" type="text"
                                                        value="{{ $claim->insured_id_number }}" readonly />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Patient Information Sections -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">2</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <label class="form-label">PATIENT'S NAME <small class="text-xs">(Last,
                                                        First, MI)</small></label>
                                                <div class="input-group input-group-outline d-flex">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->patient_first_name }}" readonly />
                                                    <input class="form-control bg-white mx-2" type="text"
                                                        value="{{ $claim->patient_middle_name }}" readonly />
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->patient_last_name }}" readonly />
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
                                            <div class="col-10 py-4">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Patient's Birth Date</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                value="{{ $claim->patient_birth_date ? \Carbon\Carbon::parse($claim->patient_birth_date)->format('m/d/Y') : '' }}"
                                                                readonly />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Sex</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                value="{{ ucfirst($claim->patient_gender) }}" readonly />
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
                                                <div class="circle-singleline">4</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <label class="form-label">INSURED'S NAME <small class="text-xs">(Last,
                                                        First, MI)</small></label>
                                                <div class="input-group input-group-outline d-flex">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->insured_last_name }}" readonly />
                                                    <input class="form-control bg-white mx-2" type="text"
                                                        value="{{ $claim->insured_first_name }}" readonly />
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->insured_middle_initial }}" readonly />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address and Contact Information -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">5</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">INSURED'S ADDRESS</label>

                                                <div class="d-flex">
                                                    <label class="form-label me-2 mt-2">Street</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insured_address }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="d-flex mt-3">
                                                    <label class="form-label me-2 mt-2">City</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insured_city }}" readonly />
                                                    </div>
                                                    <label class="form-label mx-2 mt-2">St</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insured_state }}" readonly />
                                                    </div>
                                                    <label class="form-label mx-2 mt-2">Zip</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insured_zip }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="d-flex mt-3">
                                                    <label class="form-label me-2 mt-2">Phone</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insured_phone }}" readonly />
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
                                            <div class="col-10 py-3">
                                                <label class="form-label">PATIENT RELATIONSHIP TO INSURED</label>
                                                <div class="input-group input-group-outline text-center d-flex">
                                                    <label class="me-3">
                                                        <input type="radio"
                                                            {{ $claim->patient_relationship == 'self' ? 'checked' : '' }}
                                                            disabled />
                                                        <br />Self
                                                    </label>
                                                    <label class="me-3">
                                                        <input type="radio"
                                                            {{ $claim->patient_relationship == 'spouse' ? 'checked' : '' }}
                                                            disabled />
                                                        <br />Spouse
                                                    </label>
                                                    <label class="me-3">
                                                        <input type="radio"
                                                            {{ $claim->patient_relationship == 'child' ? 'checked' : '' }}
                                                            disabled />
                                                        <br />Child
                                                    </label>
                                                    <label class="me-3">
                                                        <input type="radio"
                                                            {{ $claim->patient_relationship == 'other' ? 'checked' : '' }}
                                                            disabled />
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
                                                <label class="form-label">RESERVED FOR NUCC USE <small class="text-xs">(NO
                                                        DATA ENTRY)</small></label>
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
                                            <div class="col-10 py-3">
                                                <label class="form-label">PATIENT'S ADDRESS</label>
                                                <div class="d-flex">
                                                    <label class="form-label me-2 mt-2">Address</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->patient_address }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-3">
                                                    <label class="form-label me-2 mt-2">City</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->patient_city }}" readonly />
                                                    </div>
                                                    <label class="form-label mx-2 mt-2">St</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->patient_state }}" readonly />
                                                    </div>
                                                    <label class="form-label mx-2 mt-2">Zip</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->patient_zip }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-3">
                                                    <label class="form-label me-2 mt-2">Phone</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->patient_phone }}" readonly />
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
                                                            value="{{ $claim->other_insured_last_name }}" readonly />
                                                        <input class="form-control bg-white mx-2" type="text"
                                                            value="{{ $claim->other_insured_first_name }}" readonly />
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->other_insured_middle_initial }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">A. OTHER INSURED'S POLICY OR GROUP #</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->other_insured_policy_number }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">B. RESERVED FOR NUCC USE</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->nucc_reserved_b }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">C. RESERVED FOR NUCC USE</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->nucc_reserved_c }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">D. INSURANCE PLAN NAME OR PROGRAM
                                                        NAME</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insurance_plan_name }}" readonly />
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
                                                    <label class="form-label">IS PATIENT'S CONDITION RELATED TO:</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->condition_related_to_1 }}" readonly />
                                                        <input class="form-control bg-white mx-2" type="text"
                                                            value="{{ $claim->condition_related_to_2 }}" readonly />
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->condition_related_to_3 }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">A. EMPLOYMENT?</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <label class="me-3">
                                                            <input type="radio"
                                                                {{ $claim->related_to_employment == '1' ? 'checked' : '' }}
                                                                disabled class="me-2" /> Yes
                                                        </label>
                                                        <label>
                                                            <input type="radio"
                                                                {{ $claim->related_to_employment == '0' ? 'checked' : '' }}
                                                                disabled class="me-2" /> No
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">B. AUTO ACCIDENT?</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="input-group input-group-outline d-flex">
                                                                <label class="me-3">
                                                                    <input type="radio"
                                                                        {{ $claim->auto_accident == '1' ? 'checked' : '' }}
                                                                        disabled class="me-2" /> Yes
                                                                </label>
                                                                <label>
                                                                    <input type="radio"
                                                                        {{ $claim->auto_accident == '0' ? 'checked' : '' }}
                                                                        disabled class="me-2" /> No
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 d-flex">
                                                            <label class="form-label mt-2 me-2">State</label>
                                                            <div class="input-group input-group-outline d-flex">
                                                                <input class="form-control bg-white" type="text"
                                                                    value="{{ $claim->accident_state }}" readonly />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">C. OTHER ACCIDENT?</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <label class="me-3">
                                                            <input type="radio"
                                                                {{ $claim->other_accident == '1' ? 'checked' : '' }}
                                                                disabled class="me-2" /> Yes
                                                        </label>
                                                        <label>
                                                            <input type="radio"
                                                                {{ $claim->other_accident == '0' ? 'checked' : '' }}
                                                                disabled class="me-2" /> No
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">D. CLAIM CODES</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->claim_codes }}" readonly />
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
                                                    <label class="form-label">INSURED'S POLICY GROUP OR FECA #</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insured_policy_group }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="col-12 mt-1">
                                                    <label class="form-label">INSURED'S DATE OF BIRTH</label>
                                                    <label class="form-label ms-6">Sex</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insured_dob ? \Carbon\Carbon::parse($claim->insured_dob)->format('m/d/Y') : '' }}"
                                                            readonly />
                                                        <input class="form-control bg-white ms-2" type="text"
                                                            value="{{ ucfirst($claim->insured_sex) }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-1">
                                                    <label class="form-label">B. OTHER CLAIM ID</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->other_claim_id }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">C. INSURANCE PLAN NAME OR PROGRAM
                                                        NAME</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->insurance_plan_name_2 }}" readonly />
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <label class="form-label">D. IS THERE ANOTHER HEALTH BENEFIT
                                                        PLAN?</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <label class="me-3">
                                                            <input type="radio"
                                                                {{ $claim->another_health_plan == '1' ? 'checked' : '' }}
                                                                disabled class="me-2" /> Yes
                                                        </label>
                                                        <label>
                                                            <input type="radio"
                                                                {{ $claim->another_health_plan == '0' ? 'checked' : '' }}
                                                                disabled class="me-2" /> No
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 12-13 - Patient/Insured Authorization -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">12</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">PATIENT'S OR AUTHORIZED PERSON'S
                                                    SIGNATURE</label><br />
                                                <label class="form-label text-danger">READ BEFORE COMPLETING AND
                                                    SINING</label>
                                                <p>I Authorize The Release Of Any Medical Or Other Informacion Necessary To
                                                    Process This Clai I Also Request Payment Of Government Benefits Either
                                                    To Myself Or To The Sarty Who Accepes Assignment Below.</p>
                                                <div class="d-flex">
                                                    <div class="row">
                                                        <div class="col-7">
                                                            <div class="input-group input-group-outline d-flex">
                                                                <label class="me-3"><input type="radio"
                                                                        {{ $claim->patient_signature_authorized == '1' ? 'checked' : '' }}
                                                                        disabled class="me-2" /> Yes</label>
                                                                <label><input type="radio"
                                                                        {{ $claim->patient_signature_authorized == '0' ? 'checked' : '' }}
                                                                        disabled class="me-2" /> No</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-5 d-flex">
                                                            <label class="form-label mt-2 me-2">DATE</label>
                                                            <div class="input-group input-group-outline d-flex">
                                                                <input class="form-control bg-white" type="text"
                                                                    value="{{ $claim->patient_signature_date ? \Carbon\Carbon::parse($claim->patient_signature_date)->format('m/d/Y') : '' }}"
                                                                    readonly />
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
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">13</div>
                                            </div>
                                            <div class="col-10 py-4 pb-5">
                                                <label class="form-label">INSURED'S OR AUTHORIZED PERSON'S
                                                    SIGNATURE</label><br />
                                                <p>I Authorize Payment Of Medical Benefits To The Undersigned Physician Or
                                                    Supplier For Services Described Below</p>
                                                <div class="d-flex">
                                                    <div class="input-group input-group-outline pb-4 d-flex">
                                                        <label class="me-3"><input type="radio"
                                                                {{ $claim->insured_signature_authorized == '1' ? 'checked' : '' }}
                                                                disabled class="me-2" /> Yes</label>
                                                        <label><input type="radio"
                                                                {{ $claim->insured_signature_authorized == '0' ? 'checked' : '' }}
                                                                disabled class="me-2" /> No</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 14-17 - Referring Physician/Hospitalization -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">14</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <label class="form-label">NAME OF REFERRING PHYSICIAN OR OTHER
                                                    SOURCE</label>
                                                <div class="input-group input-group-outline d-flex">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->referring_physician_name }}" readonly />
                                                </div>
                                                <div class="input-group input-group-outline mt-2">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->referring_physician_info }}" readonly />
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
                                            <div class="col-10 py-4">
                                                <label class="form-label">A-B REFERRING/OTHER PHYSICIAN ID</label>
                                                <div class="d-flex">
                                                    <label class="form-label w-75 mt-2 me-2">17A-PIN</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->physician_id_a }}" readonly />
                                                    </div>
                                                    <label class="form-label w-75 mt-2 mx-2">17B-PIN</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->physician_id_b }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="input-group input-group-outline mt-2">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->physician_additional_info }}" readonly />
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
                                                <div class="circle-singleline">16</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">HOSPITALIZATION DATES RELATED TO CURRENT
                                                    SERVICES</label>
                                                <div class="d-flex">
                                                    <label class="form-label mt-2 me-2">From</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->hospitalization_date_from ? \Carbon\Carbon::parse($claim->hospitalization_date_from)->format('m/d/Y') : '' }}"
                                                            readonly />
                                                    </div>
                                                    <label class="form-label mt-2 mx-2">To</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->hospitalization_date_to ? \Carbon\Carbon::parse($claim->hospitalization_date_to)->format('m/d/Y') : '' }}"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="input-group input-group-outline mt-2">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->hospitalization_additional_info }}" readonly />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 17 - Reserved for Local Use -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">17</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <div class="row">
                                                    <div class="col-7">
                                                        <label class="form-label">RESERVED FOR LOCAL USE</label>
                                                        <div class="input-group input-group-outline mt-2">
                                                            <input class="form-control bg-white" type="text"
                                                                value="{{ $claim->local_use_reserved }}" readonly />
                                                        </div>
                                                    </div>
                                                    <div class="col-5">
                                                        <label class="form-label">REMARKS</label>
                                                        <div class="input-group input-group-outline mt-2">
                                                            <input class="form-control bg-white" type="text"
                                                                value="{{ $claim->remarks }}" readonly />
                                                        </div>
                                                    </div>
                                                </div>
                                                <label class="form-label">SELECT SPECIALTY OPTION IF APPLICABLE:</label>
                                                <div class="input-group input-group-outline d-flex">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->specialty_option }}" readonly />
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
                                                <div class="circle-singleline">18</div>
                                            </div>
                                            <div class="col-10 py-4 mb-5">
                                                <label class="form-label">OUTSIDE LAB?</label>
                                                <div class="input-group input-group-outline mt-1">
                                                    <label class="me-3">
                                                        <input type="radio"
                                                            {{ $claim->outside_lab == '1' ? 'checked' : '' }} disabled
                                                            class="me-2" /> Yes
                                                    </label>
                                                    <label>
                                                        <input type="radio"
                                                            {{ $claim->outside_lab == '0' ? 'checked' : '' }} disabled
                                                            class="me-2" /> No
                                                    </label>
                                                </div>
                                                @if ($claim->outside_lab == '1')
                                                    <div class="d-flex">
                                                        <label class="form-label w-75 mt-1 me-2">$ CHARGES</label>
                                                        <div class="input-group input-group-outline w-100">
                                                            <input class="form-control bg-white" type="text"
                                                                value="{{ $claim->lab_charges }}" readonly />
                                                        </div>
                                                    </div>
                                                @endif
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
                                                <div class="circle-singleline">19</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">RESUBMISSION CODE</label>
                                                <div class="input-group input-group-outline mt-2">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->resubmission_code }}" readonly />
                                                </div>

                                                @if ($claim->resubmission_code)
                                                    <label class="form-label">ORIGINAL REF. NO.</label>
                                                    <div class="input-group input-group-outline mt-2 mb-2">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->original_ref_number }}" readonly />
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>


                        <!-- Diagnosis Section -->
                        <div class="row mt-3">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-1">
                                                <div class="circle-singleline">20</div>
                                            </div>
                                            <div class="col-11 py-4">
                                                <label class="form-label">DIAGNOSIS OR NATURE OF ILLNESS OR INJURY
                                                    <input type="checkbox" {{ $claim->icd_10_cm ? 'checked' : '' }}
                                                        disabled class="ms-2" /> ICD-10-CM
                                                </label>

                                                <div class="row">
                                                    @foreach (['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l'] as $letter)
                                                        <div class="col-3 d-flex">
                                                            <label
                                                                class="form-label mt-2 me-2">{{ strtoupper($letter) }}.</label>
                                                            <div class="input-group input-group-outline mt-2">
                                                                <input class="form-control bg-white" type="text"
                                                                    value="{{ $claim->{'diagnosis_code_' . $letter} }}"
                                                                    readonly />
                                                            </div>
                                                        </div>
                                                    @endforeach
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
                                                <label class="form-label">PRIOR AUTHORIZATION #</label>
                                                <div class="input-group input-group-outline mb-5 w-100">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->prior_authorization_number }}" readonly />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Service Information Section -->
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
                                                                        <p class="text-center"><strong>A - DATE(S) OF
                                                                                SERVICES</strong></p>
                                                                        <div class="d-flex mt-2">
                                                                            <label
                                                                                class="form-label me-2 mt-2">From</label>
                                                                            <div
                                                                                class="input-group input-group-outline d-flex">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    value="{{ $claim->service_date_from ? \Carbon\Carbon::parse($claim->service_date_from)->format('m/d/Y') : '' }}"
                                                                                    readonly />
                                                                            </div>
                                                                        </div>
                                                                        <div class="d-flex mt-2">
                                                                            <label class="form-label mx-2 mt-2">To</label>
                                                                            <div
                                                                                class="input-group input-group-outline d-flex">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    value="{{ $claim->service_date_to ? \Carbon\Carbon::parse($claim->service_date_to)->format('m/d/Y') : '' }}"
                                                                                    readonly />
                                                                            </div>
                                                                        </div>
                                                                        <div class="d-flex mt-2">
                                                                            <label
                                                                                class="form-label me-2 mt-2">Comment</label>
                                                                            <div
                                                                                class="input-group input-group-outline d-flex">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    value="{{ $claim->service_date_comment }}"
                                                                                    readonly />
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
                                                                        <p class="text-center"><strong>B - PLACE OF
                                                                                SERVICES</strong></p>
                                                                        <div class="input-group input-group-outline pb-3">
                                                                            <input class="form-control bg-white"
                                                                                type="text"
                                                                                value="{{ $claim->place_of_service_code }}"
                                                                                readonly />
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
                                                                        <p class="text-center"><strong>D -
                                                                                PROCEDURES</strong></p>
                                                                        <label class="form-label">CPT Code</label>
                                                                        <div class="input-group input-group-outline">
                                                                            <input class="form-control bg-white"
                                                                                type="text"
                                                                                value="{{ $claim->cpt_code }}"
                                                                                readonly />
                                                                        </div>
                                                                        <label class="form-label mt-2">Modifiers</label>
                                                                        <div class="d-flex mt-2">
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    value="{{ $claim->procedure_modifier_1 }}"
                                                                                    readonly />
                                                                            </div>
                                                                            <div
                                                                                class="input-group input-group-outline mx-2">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    value="{{ $claim->procedure_modifier_2 }}"
                                                                                    readonly />
                                                                            </div>
                                                                            <div class="input-group input-group-outline">
                                                                                <input class="form-control bg-white"
                                                                                    type="text"
                                                                                    value="{{ $claim->procedure_modifier_3 }}"
                                                                                    readonly />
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
                                                                        <p class="text-center"><strong>G - DAYS OR
                                                                                UNITS</strong></p>
                                                                        <div class="input-group input-group-outline">
                                                                            <input class="form-control bg-white"
                                                                                type="text"
                                                                                value="{{ $claim->service_units }}"
                                                                                readonly />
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

                        <!-- Billing Information -->
                        <div class="row mt-3">
                            <div class="col-md-2">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">23</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <label class="form-label">FEDERAL TAX ID NUMBER</label>
                                                <div class="input-group input-group-outline">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->federal_tax_id }}" readonly />
                                                </div>
                                                <div class="input-group input-group-outline mt-2">
                                                    <label><input type="radio"
                                                            {{ $claim->tax_id_type == 'ssn' ? 'checked' : '' }} disabled
                                                            class="me-2" />SSN</label>
                                                    <label class="ms-2"><input type="radio"
                                                            {{ $claim->tax_id_type == 'ein' ? 'checked' : '' }} disabled
                                                            class="me-2" />EIN</label>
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
                                                <label class="form-label">PATIENT ACCOUNT #</label>
                                                <div class="input-group input-group-outline mt-2">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->patient_account_number }}" readonly />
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
                                                <label class="form-label">ACCEPT ASSIGNMENT</label>
                                                <div class="input-group input-group-outline mt-2">
                                                    <label><input type="radio"
                                                            {{ $claim->accept_assignment == '1' ? 'checked' : '' }}
                                                            disabled class="me-2" />Yes</label>
                                                    <label class="ms-2"><input type="radio"
                                                            {{ $claim->accept_assignment == '0' ? 'checked' : '' }}
                                                            disabled class="me-2" />No</label>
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
                                                <label class="form-label">TOTAL CHARGES</label>
                                                <div class="input-group input-group-outline mt-2">
                                                    <input class="form-control bg-white" type="text"
                                                        value="${{ number_format($claim->total_charges ?? 0, 2) }}"
                                                        readonly />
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
                                                <label class="form-label">AMOUNT PAID</label>
                                                <div class="input-group input-group-outline mt-2">
                                                    <input class="form-control bg-white" type="text"
                                                        value="${{ number_format($claim->amount_paid ?? 0, 2) }}"
                                                        readonly />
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
                                                <label class="form-label">RESERVED FOR NUCC USE</label>
                                                <div class="input-group input-group-outline mt-2 mb-4">
                                                    <input class="form-control bg-white" type="text"
                                                        value="{{ $claim->nucc_reserved }}" readonly />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Provider Information -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">29</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">SIGNATURE OF PHYSICIAN OR SUPPLIER</label>
                                                <p><small>[LAST, FIRST, MIDDLE] INCLUDING DEGREES OR CREDENTIALS</small></p>
                                                <div class="d-flex mt-3">
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->physician_last_name }}" readonly />
                                                    </div>
                                                    <div class="input-group input-group-outline mx-2">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->physician_first_name }}" readonly />
                                                    </div>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->physician_middle_initial }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-3">
                                                    <label class="form-label me-2 mt-2">TITLE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->physician_title }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-3 mb-3">
                                                    <label class="form-label me-2 mt-2">DATE</label>
                                                    <div class="input-group input-group-outline">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->physician_signature_date ? \Carbon\Carbon::parse($claim->physician_signature_date)->format('m/d/Y') : '' }}"
                                                            readonly />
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
                                                <label class="form-label">SERVICE FACILITY LOCATION INFO</label>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label me-2 mt-2">NAME</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->facility_name }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label me-2 mt-2">Street</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->facility_street }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label me-2 mt-2">City</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->facility_city }}" readonly />
                                                    </div>
                                                    <label class="form-label mx-2 mt-2">St</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->facility_state }}" readonly />
                                                    </div>
                                                    <label class="form-label mx-2 mt-2">Zip</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->facility_zip }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label w-100 me-2 mt-2">32A NPI</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->facility_npi }}" readonly />
                                                    </div>
                                                    <label class="form-label w-100 mx-2 mt-2">32B LEGACY</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->facility_legacy_id }}" readonly />
                                                    </div>

                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label w-100 me-2 mt-2">LEGACY ID QUALIFIER</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->facility_legacy_qualifier }}" readonly />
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
                                                <label class="form-label">BILLING PROVIDER INFO</label>
                                                <div class="d-flex">
                                                    <label class="form-label me-2 mt-2">Name</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_name }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label me-2 mt-2">Street</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_street }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label me-2 mt-2">City</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_city }}" readonly />
                                                    </div>
                                                    <label class="form-label mx-2 mt-2">St</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_state }}" readonly />
                                                    </div>
                                                    <label class="form-label mx-2 mt-2">Zip</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_zip }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label me-2 mt-2">Phone</label>
                                                    <div class="input-group input-group-outline d-flex">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_phone }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label w-100 me-2 mt-2">31A NPI</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_npi }}" readonly />
                                                    </div>
                                                    <label class="form-label w-100 mx-2 mt-2">31B LEGACY</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_legacy_id }}" readonly />
                                                    </div>
                                                </div>
                                                <div class="d-flex mt-1">
                                                    <label class="form-label w-100 me-2 mt-2">LEGACY ID QUALIFIER</label>
                                                    <div class="input-group input-group-outline w-100">
                                                        <input class="form-control bg-white" type="text"
                                                            value="{{ $claim->billing_provider_legacy_qualifier }}"
                                                            readonly />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        @if ($claim->remarks || $claim->outside_lab || $claim->resubmission_code)
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0">Additional Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                @if ($claim->remarks)
                                                    <div class="col-md-4">
                                                        <label class="form-label">Remarks</label>
                                                        <div class="input-group input-group-outline">
                                                            <textarea class="form-control bg-white" rows="3" readonly>{{ $claim->remarks }}</textarea>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($claim->outside_lab !== null)
                                                    <div class="col-md-4">
                                                        <label class="form-label">Outside Lab</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                value="{{ $claim->outside_lab ? 'Yes' : 'No' }}"
                                                                readonly />
                                                        </div>
                                                        @if ($claim->lab_charges)
                                                            <label class="form-label mt-2">Lab Charges</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    value="${{ $claim->lab_charges }}" readonly />
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif

                                                @if ($claim->resubmission_code)
                                                    <div class="col-md-4">
                                                        <label class="form-label">Resubmission Code</label>
                                                        <div class="input-group input-group-outline">
                                                            <input class="form-control bg-white" type="text"
                                                                value="{{ $claim->resubmission_code }}" readonly />
                                                        </div>
                                                        @if ($claim->original_ref_number)
                                                            <label class="form-label mt-2">Original Ref. Number</label>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="text"
                                                                    value="{{ $claim->original_ref_number }}" readonly />
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center no-print">
                            <div class="col-12 text-center">

                                <button type="button" onclick="printClaimForm()" class="btn btn-info me-2">
                                    <i class="fa fa-print me-2"></i> Print Claim
                                </button>
                                <a href="{{ route('hospital.billing.index') }}" class="btn btn-secondary me-2">
                                    <i class="fa fa-arrow-left me-2"></i> Back to Claims
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function printClaimForm() {
            // Store original body content
            const originalContent = document.body.innerHTML;

            // Get the claim form content
            const claimForm = document.getElementById('ManualClaim1500').cloneNode(true);

            // Remove no-print elements
            $(claimForm).find('.no-print').remove();

            // Create print container
            const printContainer = document.createElement('div');
            printContainer.id = 'print-container';
            printContainer.style.width = '100%';
            printContainer.style.padding = '0';
            printContainer.style.margin = '0';
            printContainer.appendChild(claimForm);

            // Replace body content with printable version
            document.body.innerHTML = '';
            document.body.appendChild(printContainer);

            // Add print-specific styles
            const style = document.createElement('style');
            style.innerHTML = `
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.2;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 5mm;
        }
        .card {
            margin-bottom: 8px;
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }
        .form-control[readonly] {
            background-color: #fff !important;
        }
        input[type="text"],
        input[type="date"],
        input[type="number"],
        textarea,
        select {
            border: 1px solid #ccc !important;
            padding: 3px !important;
            width: 100% !important;
        }
        .table-responsive {
            overflow-x: visible !important;
        }
    `;
            document.head.appendChild(style);

            // Trigger print
            setTimeout(() => {
                window.print();

                // Restore original content after printing
                setTimeout(() => {
                    document.body.innerHTML = originalContent;
                    window.location.reload(); // Ensure all scripts are reloaded
                }, 500);
            }, 300);
        }
    </script>
@endsection
