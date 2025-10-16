@extends('layouts.portal.master')
@section('title')
    UB-04 Claim Details
@endsection
@section('type')
    Doctor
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

        .card-body p,
        .card-body span {
            font-size: 14px;
            margin: 0;
            padding: 5px;
            border: 1px solid #ced4da;
            background-color: #fff;
            border-radius: 0.25rem;
            min-height: 34px;
        }

        .text-end {
            text-align: right;
        }

        .text-start {
            text-align: left;
        }

        table th,
        table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            vertical-align: middle;
        }

        .form-label {
            font-weight: bold;
            margin-bottom: 0.25rem;
        }

        .field-group {
            margin-bottom: 15px;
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
                margin-bottom: 15px;
                border: 1px solid #ddd;
            }

            .no-print {
                display: none !important;
            }

            .card-header {
                display: block !important;
                background-color: #f8f9fa;
                padding: 10px;
                border-bottom: 1px solid #ddd;
            }

            .card-body {
                padding: 15px !important;
            }

            .container-fluid {
                padding: 0 !important;
            }

            .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
                display: flex;
                flex-wrap: wrap;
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
                padding-left: 5px;
                padding-right: 5px;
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

            .rounded {
                border-radius: 0.25rem !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse;
            }

            table,
            th,
            td {
                border: 1px solid #dee2e6 !important;
            }

            th,
            td {
                padding: 0.3rem !important;
                text-align: center;
            }

            p,
            span {
                border: 1px solid #ced4da !important;
                background-color: #fff !important;
                padding: 5px !important;
                margin: 0 !important;
            }

            @page {
                size: 330mm 500mm;
                margin: 5mm;
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Billing gray.png') }}" class="mx-1" /></div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">Billing</li>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">UB-04 Claim Details</li>
        </ol>
        <h6>UB-04 Claim Details</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card pb-4">
                    <!-- Card header -->
                    <div class="card-header pb-0">
                        <h5 class="mb-0">UB-04 Claim Details</h5>
                        <div class="card mt-3">
                            <div class="card-header bg-light rounded">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Insurer Or Billing Claim Number</label>
                                        <p>{{ $claim->primary_payer_name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Patient Name</label>
                                        <p>{{ $claim->patient_first_name . ' ' . $claim->patient_last_name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-4 mt-2">
                                        <button type="button" onclick="printExactPage()" id="printButton"
                                            class="btn btn-info mb-0 mt-4 no-print">
                                            <i class="fa fa-print me-2"></i> Print Claim
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- FL 1-4: Provider and Basic Info -->
                        <div class="row mt-3">
                            <!-- FL 1: Billing Provider Address -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">1</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">BILLING PROVIDER ADDRESS</label>
                                                <div class="field-group">
                                                    <label class="form-label">Address</label>
                                                    <p>{{ $claim->billing_provider_address1 ?? 'N/A' }}</p>
                                                    @if ($claim->billing_provider_address2)
                                                        <p>{{ $claim->billing_provider_address2 ?? '' }}</p>
                                                    @endif
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 field-group">
                                                        <label class="form-label">City</label>
                                                        <p>{{ $claim->billing_provider_city ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-4 field-group">
                                                        <label class="form-label">State</label>
                                                        <p>{{ $claim->billing_provider_state ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-4 field-group">
                                                        <label class="form-label">Zip</label>
                                                        <p>{{ $claim->billing_provider_zip ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 2: Pay-to Provider Address -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">2</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">PAY-TO PROVIDER ADDRESS</label>
                                                <div class="field-group">
                                                    <label class="form-label">Address</label>
                                                    <p>{{ $claim->pay_to_provider_address ?? 'N/A' }}</p>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 field-group">
                                                        <label class="form-label">City</label>
                                                        <p>{{ $claim->pay_to_provider_city ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-3 field-group">
                                                        <label class="form-label">State</label>
                                                        <p>{{ $claim->pay_to_provider_state ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-3 field-group">
                                                        <label class="form-label">Zip</label>
                                                        <p>{{ $claim->pay_to_provider_zip ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 3-4: Patient Control & Type of Bill -->
                            <div class="col-md-4">
                                <!-- FL 3: Patient Control Number -->
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">3</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="row">
                                                    <div class="col-md-6 field-group">
                                                        <label class="form-label">PATIENT CONTROL #</label>
                                                        <p>{{ $claim->patient_control_number ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-6 field-group">
                                                        <label class="form-label">MEDICAL RECORD #</label>
                                                        <p>{{ $claim->medical_record_number ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- FL 4: Type of Bill -->
                                <div class="card mt-2">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">4</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">TYPE OF BILL</label>
                                                    <p>{{ $claim->type_of_bill ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 5-12: Provider and Patient Info -->
                        <div class="row mt-3">
                            <!-- FL 5: Federal Tax Number -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">5</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">FEDERAL TAX NUMBER</label>
                                                    <p>{{ $claim->federal_tax_number ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 6: Statement Covers Period -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">6</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">STATEMENT COVERS PERIOD</label>
                                                <div class="row">
                                                    <div class="col-md-6 field-group">
                                                        <label class="form-label">From</label>
                                                        <p>{{ $claim->statement_period_from ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-6 field-group">
                                                        <label class="form-label">Through</label>
                                                        <p>{{ $claim->statement_period_through ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 7: Reserved -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">7</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <p class="text-center p-2 pb-3">RESERVED</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 8-12: Patient Information -->
                        <div class="row mt-3">
                            <!-- FL 8: Patient Name and ID -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">8</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">PATIENT NAME</label>
                                                    <p>{{ $claim->patient_last_name . ', ' . $claim->patient_first_name ?? 'N/A' }}
                                                    </p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">PATIENT ID</label>
                                                    <p>{{ $claim->patient_id_display ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 9: Patient Address -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">9</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">PATIENT ADDRESS</label>
                                                <div class="field-group">
                                                    <label class="form-label">Street Address</label>
                                                    <p>{{ $claim->patient_address ?? 'N/A' }}</p>
                                                    @if ($claim->patient_street)
                                                        <p>{{ $claim->patient_street ?? '' }}</p>
                                                    @endif
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 field-group">
                                                        <label class="form-label">City</label>
                                                        <p>{{ $claim->patient_city ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-3 field-group">
                                                        <label class="form-label">State</label>
                                                        <p>{{ $claim->patient_state ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-3 field-group">
                                                        <label class="form-label">Zip</label>
                                                        <p>{{ $claim->patient_zip ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 10-12: Patient Demographics -->
                            <div class="col-md-4">
                                <!-- FL 10: Birth Date -->
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">10</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">BIRTH DATE</label>
                                                    <p>{{ $claim->patient_dob ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- FL 11: Sex -->
                                <div class="card mt-2">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">11</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">SEX</label>
                                                    <p>{{ $claim->patient_sex ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- FL 12: Admission Date -->
                                <div class="card mt-2">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">12</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">ADMISSION DATE</label>
                                                    <p>{{ $claim->admission_date ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 13-15: Admission Info -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">13</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">ADMISSION HOUR</label>
                                                    <p>{{ $claim->admission_hour ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">14</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">ADMISSION TYPE</label>
                                                    <p>{{ $claim->admission_type ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">15</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">ADMISSION SOURCE</label>
                                                    <p>{{ $claim->admission_source ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 16-27: Condition Codes -->
                        <div class="row mt-3">
                            @php
                                $conditionCodes = json_decode($claim->condition_codes, true) ?? [];
                            @endphp
                            @for ($i = 16; $i <= 27; $i++)
                                <div class="col-md-2 mt-3">
                                    <div class="card h-100">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">{{ $i }}</div>
                                                </div>
                                                <div class="col-10 py-3">
                                                    <div class="field-group">
                                                        <label class="form-label">CONDITION CODE</label>
                                                        <p>{{ $conditionCodes[$i] ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>

                        <!-- FL 29-37: Occurrence Codes and Address -->
                        <div class="row mt-3">
                            <div class="col-md-2 mt-3">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">29</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">ACCIDENT STATE</label>
                                                    <p>{{ $claim->accident_state ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 mt-3">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">30</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <p class="text-center p-3 pt-4">RESERVED</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php
                                $occurrenceCodes = json_decode($claim->occurrence_codes, true) ?? [];
                            @endphp
                            @foreach ([31, 32, 34, 35, 37] as $field)
                                <div class="col-md-3 mt-3">
                                    <div class="card h-100">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">{{ $field }}</div>
                                                </div>
                                                <div class="col-10 py-1">
                                                    <label class="form-label">OCCURRENCE</label>
                                                    <div class="row">
                                                        <div class="col-md-6 field-group">
                                                            <label class="form-label">Code</label>
                                                            <p>{{ $occurrenceCodes[$field]['code'] ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-md-6 field-group">
                                                            <label
                                                                class="form-label">{{ $field == 35 || $field == 37 ? 'From' : 'Date' }}</label>
                                                            <p>{{ $occurrenceCodes[$field][$field == 35 || $field == 37 ? 'from' : 'date'] ?? 'N/A' }}
                                                            </p>
                                                        </div>
                                                        @if ($field == 35 || $field == 37)
                                                            <div class="col-md-6 field-group">
                                                                <label class="form-label">Through</label>
                                                                <p>{{ $occurrenceCodes[$field]['through'] ?? 'N/A' }}</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-md-4 mt-3">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">36</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <p class="text-center p-4">Reserved</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 38: Other Provider Address -->
                        <div class="row mt-3">
                            <div class="col-md-8 mt-3">
                                <div class="card">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">38</div>
                                            </div>
                                            <div class="col-10 py-2">
                                                <label class="form-label">OTHER PROVIDER ADDRESS</label>
                                                <div class="field-group">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Name</label>
                                                            <p>{{ $claim->other_provider_name ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Address</label>
                                                            <p>{{ $claim->other_provider_address ?? 'N/A' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="field-group">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label class="form-label">City</label>
                                                            <p>{{ $claim->other_provider_city ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">State</label>
                                                            <p>{{ $claim->other_provider_state ?? 'N/A' }}</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Zip</label>
                                                            <p>{{ $claim->other_provider_zip ?? 'N/A' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 39-41: Value Codes -->
                        @php
                            $valueCodes = json_decode($claim->value_codes, true) ?? [];
                        @endphp
                        <div class="row mt-3">
                            @foreach ([39, 40, 41] as $field)
                                <div class="col-md-4 mt-3">
                                    <div class="card h-100">
                                        <div class="card-body p-1 bg-light rounded">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="circle-singleline">{{ $field }}</div>
                                                </div>
                                                <div class="col-10 py-2 px-0">
                                                    <label class="form-label">VALUE CODES</label>
                                                    @foreach (['a', 'b', 'c', 'd'] as $subfield)
                                                        <div class="row field-group">
                                                            <div class="col-md-6">
                                                                <label class="form-label">{{ strtoupper($subfield) }}.
                                                                    Code</label>
                                                                <p>{{ $valueCodes[$field][$subfield]['code'] ?? 'N/A' }}
                                                                </p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label">Value</label>
                                                                <p>{{ $valueCodes[$field][$subfield]['amount'] ?? 'N/A' }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- FL 42-49: Line Items Table -->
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
                                                            <div class="circle-singleline">44</div>HCPCS / RATE / HIPPS
                                                            CODE
                                                        </th>
                                                        <th>
                                                            <div class="circle-singleline">45</div>SERV. DATE
                                                        </th>
                                                        <th>
                                                            <div class="circle-singleline">46</div>SERV. UNITS
                                                        </th>
                                                        <th>
                                                            <div class="circle-singleline">47</div>TOTAL CHARGES
                                                        </th>
                                                        <th>
                                                            <div class="circle-singleline">48</div>NON-COVERED CHARGES
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($claim?->lineItems->isEmpty())
                                                        <tr>
                                                            <td colspan="7" class="text-center">No line items found.
                                                            </td>
                                                        </tr>
                                                    @else
                                                        @foreach ($claim->lineItems as $index => $lineItem)
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex">
                                                                        <label
                                                                            class="form-label me-2 mt-2">{{ $index + 1 }}.</label>
                                                                        <p>{{ $lineItem->rev_code ?? 'N/A' }}</p>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <p>{{ $lineItem->description ?? 'N/A' }}</p>
                                                                </td>
                                                                <td>
                                                                    <p>{{ $lineItem->hcpcs_code ?? 'N/A' }}</p>
                                                                </td>
                                                                <td>
                                                                    <p>{{ $lineItem->service_date ? \Carbon\Carbon::parse($lineItem->service_date)->format('m/d/Y') : 'N/A' }}
                                                                    </p>
                                                                </td>
                                                                <td>
                                                                    <p>{{ $lineItem->service_units ?? 'N/A' }}</p>
                                                                </td>
                                                                <td>
                                                                    <p>{{ number_format($lineItem->total_charges, 2) }}</p>
                                                                </td>
                                                                <td>
                                                                    <p>{{ number_format($lineItem->non_covered_charges, 2) }}
                                                                    </p>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                                <tfoot>
                                                    @if ($claim?->lineItems->isEmpty())
                                                        <tr>
                                                            <td colspan="7" class="text-center">No line items found.
                                                            </td>
                                                        </tr>
                                                    @else
                                                        <tr>
                                                            <td colspan="5" class="text-info text-end">Sum of Charges
                                                            </td>
                                                            <td class="text-danger text-start">
                                                                @php
                                                                    $totalSum = (float) $claim
                                                                        ->lineItems()
                                                                        ->sum('total_charges');
                                                                @endphp
                                                                {{ number_format($totalSum, 2) }}
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="5" class="text-info text-end">Non-Covered</td>
                                                            <td class="text-danger text-start">
                                                                @php
                                                                    $nonCoveredSum = (float) $claim->total_non_covered;
                                                                @endphp
                                                                {{ number_format($nonCoveredSum, 2) }}
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="5" class="text-info text-end">Total Charges
                                                            </td>
                                                            <td class="text-danger text-start">
                                                                {{ number_format($claim->total_charges, 2) }}
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                    @endif
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 50-55: Payer Information -->
                        <div class="row mt-3">
                            <!-- FL 50: Payer Names -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">50</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">PRIMARY PAYER NAME</label>
                                                    <p>{{ $claim->primary_payer_name ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">SECONDARY PAYER NAME</label>
                                                    <p>{{ $claim->secondary_payer_name ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">TERTIARY PAYER NAME</label>
                                                    <p>{{ $claim->tertiary_payer_name ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 51: Health Plan ID -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">51</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">HEALTH PLAN ID</label>
                                                    <p>{{ $claim->primary_payer_id ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 52: Release of Info -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">52</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">RELEASE OF INFO</label>
                                                    <p>{{ $claim->release_of_info ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <!-- FL 53: Assignment of Benefits -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">53</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">ASSIGNMENT OF BENEFITS</label>
                                                    <p>{{ $claim->assignment_of_benefits ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 54: Prior Payments -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">54</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">PRIOR PAYMENTS</label>
                                                <div class="field-group">
                                                    <label class="form-label">Primary</label>
                                                    <p>{{ $claim->prior_payments_primary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Secondary</label>
                                                    <p>{{ $claim->prior_payments_secondary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Tertiary</label>
                                                    <p>{{ $claim->prior_payments_tertiary ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 55: Estimated Amount Due -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">55</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">ESTIMATED AMOUNT DUE</label>
                                                <div class="field-group">
                                                    <label class="form-label">Primary</label>
                                                    <p>{{ $claim->est_amount_due_primary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Secondary</label>
                                                    <p>{{ $claim->est_amount_due_secondary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Tertiary</label>
                                                    <p>{{ $claim->est_amount_due_tertiary ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 56-62: Provider and Insured Info -->
                        <div class="row mt-3">
                            <!-- FL 56: NPI -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">56</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">BILLING PROVIDER NPI</label>
                                                    <p>{{ $claim->billing_provider_npi ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 57: Other Provider ID -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">57</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">OTHER PROVIDER ID</label>
                                                <div class="field-group">
                                                    <label class="form-label">Primary</label>
                                                    <p>{{ $claim->other_provider_qualifier_primary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Secondary</label>
                                                    <p>{{ $claim->other_provider_qualifier_secondary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Tertiary</label>
                                                    <p>{{ $claim->other_provider_qualifier_tertiary ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 58: Insured's Name -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">58</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">INSURED'S NAME</label>
                                                <div class="field-group">
                                                    <label class="form-label">Primary</label>
                                                    <p>{{ $claim->insured_name_primary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Secondary</label>
                                                    <p>{{ $claim->insured_name_secondary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Tertiary</label>
                                                    <p>{{ $claim->insured_name_tertiary ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <!-- FL 59: Provider Accepts Assignment -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">59</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">PROVIDER ACCEPTS ASSIGNMENT</label>
                                                    <p>{{ $claim->provider_accepts_assignment ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 60: Patient Relationship -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">60</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">PATIENT RELATIONSHIP</label>
                                                    <p>{{ $claim->patient_relationship ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 61: Group Name -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">61</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">INSURED GROUP NAME</label>
                                                    <p>{{ $claim->insured_group_name ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 62: Insurance Group Number -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">62</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">INSURANCE GROUP NUMBER</label>
                                                    <p>{{ $claim->insurance_group_number ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 63-68: Authorization and Diagnosis -->
                        <div class="row mt-3">
                            <!-- FL 63: Treatment Authorization Codes -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">63</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <label class="form-label">TREATMENT AUTHORIZATION CODES</label>
                                                <div class="field-group">
                                                    <label class="form-label">Primary</label>
                                                    <p>{{ $claim->treatment_auth_code_primary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Secondary</label>
                                                    <p>{{ $claim->treatment_auth_code_secondary ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Tertiary</label>
                                                    <p>{{ $claim->treatment_auth_code_tertiary ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 64: Document Control Number -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">64</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">DOCUMENT CONTROL NUMBER</label>
                                                    <p>{{ $claim->document_control_number ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 65: Employer Related Info -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">65</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">EMPLOYER RELATED INFO</label>
                                                    <p>{{ $claim->employer_related_info ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <!-- FL 66: Principal Diagnosis Code -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">66</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">PRINCIPAL DIAGNOSIS CODE</label>
                                                    <p>{{ $claim->principal_diagnosis_code ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 67: Reserved -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">67</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <p class="text-center py-4">Reserved</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 68: Reserved -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">68</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <p class="text-center py-4">Reserved</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 69-73: Diagnosis and PPS -->
                        <div class="row mt-3">
                            <!-- FL 69: Admitting Diagnosis Code -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">69</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">ADMITTING DIAGNOSIS CODE</label>
                                                    <p>{{ $claim->admitting_diagnosis_code ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 70: Patient Reason Diagnosis Code -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">70</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">PATIENT REASON DX CODE</label>
                                                    <p>{{ $claim->patient_reason_diagnosis_code ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 71: PPS Code -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">71</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">PPS CODE</label>
                                                    <p>{{ $claim->pps_code ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <!-- FL 72: External Cause of Injury -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">72</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                <div class="field-group">
                                                    <label class="form-label">EXTERNAL CAUSE OF INJURY</label>
                                                    <p>{{ $claim->external_cause_of_injury ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 73: Reserved -->
                            <div class="col-md-4">
                                <div class="card h-100">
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

                        <!-- FL 74-79: Procedure and Physician Info -->
                        <div class="row mt-3">
                            <!-- FL 74: Procedure Codes -->
                            <div class="col-md-8">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">74</div>
                                            </div>
                                            <div class="col-10 py-3">
                                                @php
                                                    $procedureCodes = json_decode($claim->procedure_codes, true) ?? [
                                                        'principal' => [],
                                                        'other' => [],
                                                    ];
                                                @endphp
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="field-group">
                                                            <label class="form-label">PRINCIPAL PROCEDURE</label>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Code</label>
                                                                    <p>{{ $procedureCodes['principal']['code'] ?? 'N/A' }}
                                                                    </p>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Date</label>
                                                                    <p>{{ $procedureCodes['principal']['date'] ?? 'N/A' }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        @foreach (['a', 'b'] as $subfield)
                                                            <div class="field-group">
                                                                <label class="form-label">{{ strtoupper($subfield) }}.
                                                                    OTHER PROCEDURE</label>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <label class="form-label">Code</label>
                                                                        <p>{{ $procedureCodes['other'][$subfield]['code'] ?? 'N/A' }}
                                                                        </p>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label">Date</label>
                                                                        <p>{{ $procedureCodes['other'][$subfield]['date'] ?? 'N/A' }}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="col-md-6">
                                                        @foreach (['c', 'd', 'e'] as $subfield)
                                                            <div class="field-group">
                                                                <label class="form-label">{{ strtoupper($subfield) }}.
                                                                    OTHER PROCEDURE</label>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <label class="form-label">Code</label>
                                                                        <p>{{ $procedureCodes['other'][$subfield]['code'] ?? 'N/A' }}
                                                                        </p>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label">Date</label>
                                                                        <p>{{ $procedureCodes['other'][$subfield]['date'] ?? 'N/A' }}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 75: Reserved -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">75</div>
                                            </div>
                                            <div class="col-10 py-4">
                                                <p class="text-center py-4">Reserved</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 76-79: Provider Information -->
                        <div class="row mt-3">
                            <!-- FL 76: Attending Provider -->
                            <div class="col-md-3">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">76</div>
                                            </div>
                                            <div class="col-10 py-1">
                                                <label class="form-label">ATTENDING PROVIDER</label>
                                                <div class="field-group">
                                                    <label class="form-label">NPI</label>
                                                    <p>{{ $claim->attending_provider_npi ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Qualifier</label>
                                                    <p>{{ $claim->attending_provider_qualifier ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Last Name</label>
                                                    <p>{{ $claim->attending_provider_last_name ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">First Name</label>
                                                    <p>{{ $claim->attending_provider_first_name ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 77: Operating Provider -->
                            <div class="col-md-3">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">77</div>
                                            </div>
                                            <div class="col-10 py-1">
                                                <label class="form-label">OPERATING PROVIDER</label>
                                                <div class="field-group">
                                                    <label class="form-label">NPI</label>
                                                    <p>{{ $claim->operating_provider_npi ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Qualifier</label>
                                                    <p>{{ $claim->operating_provider_qualifier ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Last Name</label>
                                                    <p>{{ $claim->operating_provider_last_name ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">First Name</label>
                                                    <p>{{ $claim->operating_provider_first_name ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 78: Other Provider -->
                            <div class="col-md-3">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">78</div>
                                            </div>
                                            <div class="col-10 py-1">
                                                <label class="form-label">OTHER PROVIDER</label>
                                                <div class="field-group">
                                                    <label class="form-label">NPI</label>
                                                    <p>{{ $claim->other_provider_npi ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Qualifier</label>
                                                    <p>{{ $claim->other_provider_qualifier ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Last Name</label>
                                                    <p>{{ $claim->other_provider_last_name ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">First Name</label>
                                                    <p>{{ $claim->other_provider_first_name ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 79: Other Provider 2 -->
                            <div class="col-md-3">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">79</div>
                                            </div>
                                            <div class="col-10 py-1">
                                                <label class="form-label">OTHER PROVIDER 2</label>
                                                <div class="field-group">
                                                    <label class="form-label">NPI</label>
                                                    <p>{{ $claim->other_provider2_npi ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Qualifier</label>
                                                    <p>{{ $claim->other_provider2_qualifier ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">Last Name</label>
                                                    <p>{{ $claim->other_provider2_last_name ?? 'N/A' }}</p>
                                                </div>
                                                <div class="field-group">
                                                    <label class="form-label">First Name</label>
                                                    <p>{{ $claim->other_provider2_first_name ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FL 80-81: Remarks and CC Codes -->
                        <div class="row mt-3">
                            <!-- FL 80: Remarks -->
                            <div class="col-md-8">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">80</div>
                                            </div>
                                            <div class="col-10 py-1">
                                                <div class="field-group">
                                                    <label class="form-label">REMARKS</label>
                                                    <p style="min-height: 100px;">{{ $claim->remarks ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FL 81: CC Codes -->
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body p-1 bg-light rounded">
                                        <div class="row">
                                            <div class="col-2">
                                                <div class="circle-singleline">81</div>
                                            </div>
                                            <div class="col-10 py-1">
                                                <label class="form-label">CC CODES</label>
                                                @php
                                                    $ccCodes = json_decode($claim->cc_codes, true) ?? [];
                                                @endphp
                                                @foreach (['a', 'b', 'c', 'd'] as $subfield)
                                                    <div class="field-group">
                                                        <label class="form-label">{{ strtoupper($subfield) }}.</label>
                                                        <p>{{ $ccCodes[$subfield] ?? 'N/A' }}</p>
                                                    </div>
                                                @endforeach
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
@endsection
@section('script')
    <script>
        function printExactPage() {
            // Store original styles
            const originalBody = document.body.innerHTML;
            const originalOverflow = document.body.style.overflow;

            // Clone the card content
            const cardClone = document.querySelector('.card').cloneNode(true);
            $(cardClone).find('.no-print').remove();

            // Create a wrapper with print styles
            const printContentWrapper = document.createElement('div');
            printContentWrapper.id = 'printWrapper';
            printContentWrapper.appendChild(cardClone);

            // Append the print wrapper to the document
            document.body.appendChild(printContentWrapper);

            // Trigger print
            window.print();

            // Clean up after printing
            setTimeout(() => {
                document.body.removeChild(printContentWrapper);
                document.body.style.overflow = originalOverflow;
            }, 500);
        }
    </script>
@endsection
