@extends('layouts.portal.master')
@section('title')
    Accounting
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #pdfContent,
            #pdfContent * {
                visibility: visible;
            }

            #pdfContent {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            table {
                width: 100% !important;
                table-layout: fixed !important;
                word-wrap: break-word;
            }

            th,
            td {
                font-size: 10px !important;
                white-space: normal !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            .table-section {
                page-break-inside: avoid;
            }

            .table-section+.table-section {
                page-break-before: always;
            }

        }
    </style>
    <style>
        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .active {
            background-color: black;
            color: white;
        }



        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 170px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Billing gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                Accounting
            </li>
        </ol>
        <h6>/ Accounting</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="card p-3">
            <div class="card-header pb-0 mx-2">
                <div class="d-lg-flex">
                    <div class="col-md-6">
                        <h5 class="mb-0">Accounting </h5>
                    </div>
                    <div class="col-md-6">
                        <form action="{{ route('hospital.billing.accounting.index') }}" method="POST" id="filterForm">
                            @csrf
                            <div class="d-flex gap-2 flex-wrap justify-content-end ">
                                <div class="flex-shrink-0">
                                    <div class="input-group">
                                        <span class="input-group-text text-body"></span>
                                        <input type="date" name="start_date" id="startDate" class="form-control"
                                            placeholder="From"
                                            value="{{ old('start_date', now()->startOfMonth()->format('Y-m-d')) }}">
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="input-group">
                                        <span class="input-group-text text-body"></span>
                                        <input type="date" name="end_date" id="endDate" class="form-control"
                                            placeholder="To"
                                            value="{{ old('end_date', now()->endOfMonth()->format('Y-m-d')) }}">
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="javascript:void(0)" id="downloadPdf" class="btn text-white   "
                                        style="background-color: #22C7B8;">
                                        DOWNLOAD PDF</a>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type ='submit' class="btn btn-info px-3">GENERATE REPORT</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <form id="filterForm2" method="POST" action="{{ route('hospital.billing.accounting.index') }}">
                    @csrf
                    <input type="hidden" name="period" id="selectedPeriod" value="{{ $oldInput['period'] ?? '' }}">
                    <div class="row">
                        <div class="col-md-1 border-radius-md py-1 text-center {{ isset($oldInput['period']) && $oldInput['period'] == 'DAY' ? 'active' : '' }}"
                            style="border: 1px solid #656565;" onclick="setActive(this, 'DAY')">
                            <b>DAY</b>
                        </div>
                        <div class="col-md-1 border-radius-md py-1 text-center {{ isset($oldInput['period']) && $oldInput['period'] == 'WEEK' ? 'active' : '' }}"
                            style="border: 1px solid #656565;" onclick="setActive(this, 'WEEK')">
                            <b>WEEK</b>
                        </div>
                        <div class="col-md-1 border-radius-md py-1 text-center {{ isset($oldInput['period']) && $oldInput['period'] == 'MONTH' ? 'active' : '' }}"
                            style="border: 1px solid #656565;" onclick="setActive(this, 'MONTH')">
                            <b>MONTH</b>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body mt-2" id="pdfContent">
                <div class="row mt-3">
                    <div class="col-md-3">
                        <div class="card " style="background-color: #F4F5F6;">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                                Billing
                                            </p>
                                            <h3 class="text-dark font-weight-bolder my-3">
                                                ${{ number_format($totals['claims']['amount'], 2) }}
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end my-3">
                                        <div
                                            class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                            <img src="{{ asset('portal/assets/img/Accounting.png') }}" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card" style="background-color: #F4F5F6;">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                                Prescriptions
                                            </p>
                                            <h3 class="text-dark font-weight-bolder my-3">
                                                ${{ number_format($totals['prescriptions']['amount'], 2) }}
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end my-3">
                                        <div
                                            class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                            <img src="{{ asset('portal/assets/img/Accounting.png') }}" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card" style="background-color: #F4F5F6;">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                                Lab Tests
                                            </p>
                                            <h3 class="text-dark font-weight-bolder my-3">
                                                ${{ number_format($totals['labTests']['amount'], 2) }}
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end my-3">
                                        <div
                                            class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                            <img src="{{ asset('portal/assets/img/Accounting.png') }}" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card" style="background-color: #1F36C726;border: 1px solid #1F36C7;">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                                Total
                                            </p>
                                            <h3 class="text-dark font-weight-bolder my-3">
                                                ${{ number_format($totals['claims']['amount'] + $totals['prescriptions']['amount'] + $totals['labTests']['amount'], 2) }}
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end my-3">
                                        <div
                                            class="icon icon-shape bg-info shadow text-center border-radius-md  d-flex justify-content-center align-items-center">
                                            <img src="{{ asset('portal/assets/img/Accounting.png') }}" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="table-responsive mt-3 p-2 border-radius-lg table-section" style="border: 1px solid #DBDBDD;">
                    <h5>Billing</h5>
                    <table class="table table-flush" id="products-list">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-dark opacity-9">PATIENT NAME</th>
                                <th class="text-dark opacity-9">DOB</th>
                                <th class="text-dark opacity-9">SERVICE LINES</th>
                                <th class="text-dark opacity-9">BILLED</th>
                                {{-- <th class="text-dark opacity-9">AUTHORIZED CODES</th> --}}
                                <th class="text-dark opacity-9">BILLING TYPE</th>
                                <th class="text-dark opacity-9">STATUS</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allClaims as $claim)
                                <tr>
                                    <td>
                                        <div class="d-flex py-1">
                                            <div>
                                                <img src="{{ $claim->patient?->user?->profile_picture ? asset('portal/assets/images/upload' . $claim->patient?->user?->profile_picture) : asset('portal/assets/images/user.png') }}"
                                                    class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0">
                                                    @if ($claim['claim_type'] == 'invoice')
                                                        {{ $claim->patient?->user?->first_name ?? 'N/A' }}
                                                        {{ $claim->patient?->user?->last_name ?? 'N/A' }}
                                                    @elseif($claim['claim_type'] == 'cms1500')
                                                        {{ $claim->patient?->user?->first_name ?? 'N/A' }}
                                                        {{ $claim->patient?->user?->last_name ?? 'N/A' }}
                                                    @else
                                                        {{ $claim->patient?->user?->first_name ?? 'N/A' }}
                                                        {{ $claim->patient?->user?->last_name ?? 'N/A' }}
                                                    @endif
                                                </h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-sm">
                                        <h6>
                                            @if ($claim['claim_type'] == 'invoice')
                                                {{ $claim->patient->dob ?? 'N/A' }}
                                            @elseif($claim['claim_type'] == 'cms1500')
                                                {{ $claim->patient_birth_date }}
                                            @else
                                                {{ $claim->patient_dob }}
                                            @endif
                                        </h6>
                                    </td>
                                    <td class="text-sm">
                                        <h6>
                                            @if ($claim['claim_type'] == 'invoice')
                                                {{ $claim->items->count() ?? 0 }}
                                            @elseif($claim['claim_type'] == 'cms1500')
                                                {{ $claim->cpt_code ? count(explode(',', $claim->cpt_code)) : 0 }}
                                            @else
                                                {{ $claim->service_dates ? count(json_decode($claim->service_dates, true)) : 0 }}
                                            @endif
                                        </h6>
                                    </td>
                                    <td class="text-sm">
                                        <h6>
                                            @if ($claim['claim_type'] == 'invoice')
                                                ${{ number_format($claim->total_due, 2) }}
                                            @elseif($claim['claim_type'] == 'cms1500')
                                                ${{ number_format($claim->total_charges, 2) }}
                                            @else
                                                ${{ number_format($claim->total_charges, 2) }}
                                            @endif
                                        </h6>
                                    </td>
                                    {{-- <td class="text-sm">
                                    @if ($claim['claim_type'] == 'cms1500')
                                        {{ $claim->cpt_code }}
                                    @elseif($claim['claim_type'] == 'ub04')
                                        {{ $claim->procedure_codes ? substr(json_decode($claim->procedure_codes)[0], 0, 4) : 'N/A' }}
                                    @else
                                        N/A
                                    @endif
                                </td> --}}
                                    <td class="text-sm">
                                        <h6>
                                            @if ($claim['claim_type'] == 'invoice')
                                                Billing Invoice
                                            @elseif($claim['claim_type'] == 'cms1500')
                                                Manual Claim 1500
                                            @else
                                                Manual Claim UB04
                                            @endif
                                        </h6>
                                    </td>
                                    <td>
                                        <span
                                            class="badge badge-{{ $claim->status == 'paid' ? 'success' : 'danger' }} badge-lg w-100">
                                            {{ strtoupper($claim->status ?? 'unpaid') }}
                                        </span>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
                <div class="table-responsive mt-3 p-2 border-radius-lg table-section" style="border: 1px solid #DBDBDD;">
                    <h5>Prescriptions</h5>
                    <table class="table table-flush" id="prescriptions-list">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-dark opacity-9">ID</th>
                                <th class="text-dark opacity-9">PATIENT NAME</th>
                                <th class="text-dark opacity-9">DATE</th>
                                <th class="text-dark opacity-9">BILLED</th>
                                <th class="text-dark opacity-9">DOCTOR NAME</th>
                                <th class="text-dark opacity-9">LOCATION</th>
                                <th class="text-dark opacity-9">STATUS</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($prescriptions as $key => $prescription)
                                <tr>
                                    <td class="text-sm">
                                        <h6>{{ $key + 1 }}</h6>
                                    </td>
                                    <td>
                                        <div class="d-flex py-1">
                                            <div>
                                                @php
                                                    $profilePic = $prescription->appointment?->patient?->user
                                                        ?->profile_picture
                                                        ? asset(
                                                            'portal/assets/images/upload/' .
                                                                $prescription->appointment->patient->user
                                                                    ->profile_picture,
                                                        )
                                                        : asset('portal/assets/images/user.png');
                                                @endphp
                                                <img src="{{ $profilePic }}"
                                                    class="avatar border-radius-lg me-3 avatar-sm" alt="patient-image">
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0">
                                                    {{ $prescription->appointment?->patient?->user?->first_name ?? 'N/A' }}
                                                    {{ $prescription->appointment?->patient?->user?->last_name ?? 'N/A' }}
                                                </h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-sm">
                                        {{ $prescription->created_at?->format('m/d/Y H:i') ?? 'N/A' }}
                                    </td>
                                    <td class="text-sm">
                                        <h6>${{ number_format($prescription->bill ?? 0, 2) }}</h6>
                                    </td>
                                    <td class="text-sm">
                                        <h6>
                                            {{ $prescription->appointment?->doctor?->user?->first_name ?? ($prescription->appointment?->hospital?->user?->first_name ?? 'N/A') }}
                                            {{ $prescription->appointment?->doctor?->user?->last_name ?? ($prescription->appointment?->hospital?->user?->last_name ?? '') }}
                                        </h6>
                                    </td>
                                    <td class="text-sm">
                                        <h6>{{ $prescription->pharmacy?->your_location ?? 'N/A' }}</h6>
                                    </td>
                                    <td>
                                        @php
                                            $status = $prescription->status ?? 'Pending';
                                            $badgeClass =
                                                [
                                                    'Pending' => 'badge-info',
                                                    'Cancelled' => 'badge-danger',
                                                    'Completed' => 'badge-success',
                                                ][$status] ?? 'badge-secondary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }} badge-lg w-80">
                                            {{ strtoupper($status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="table-responsive mt-3 p-2 border-radius-lg table-section" style="border: 1px solid #DBDBDD;">
                    <h5>Lab Tests</h5>
                    <table class="table table-flush" id="lab-list">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-dark opacity-9">ID</th>
                                <th class="text-dark opacity-9">LAB NAME</th>
                                <th class="text-dark opacity-9">LAB INCHARGE</th>
                                <th class="text-dark opacity-9">CONTACT</th>
                                <th class="text-dark opacity-9">BILLED</th>
                                <th class="text-dark opacity-9">EMAIL</th>
                                <th class="text-dark opacity-9">LOCATION</th>
                                <th class="text-dark opacity-9">STATUS</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($labTests as $key => $labTest)
                                <tr>
                                    <td class="text-sm">
                                        <h6>{{ $key + 1 }}</h6>
                                    </td>
                                    <td class="text-sm">
                                        <h6>{{ $labTest->lab?->name ?? 'N/A' }}</h6>
                                    </td>
                                    <td class="text-sm">
                                        <h6>{{ $labTest->appointment?->doctor?->user?->first_name ?? ($labTest->appointment?->hospital?->user?->first_name ?? 'N/A') }}
                                        </h6>
                                    </td>
                                    <td class="text-sm">
                                        {{ $labTest->lab?->contact ?? 'N/A' }}
                                    </td>
                                    <td class="text-sm">
                                        <h6>${{ $labTest->report?->bill ?? 'N/A' }}</h6>
                                    </td>
                                    <td class="text-sm">
                                        {{ $labTest->lab?->email ?? 'N/A' }}
                                    </td>
                                    <td class="text-sm">
                                        {{ $labTest->lab?->location ?? 'N/A' }}
                                    </td>
                                    <td class="text-sm">

                                        @php
                                            $status = $labTest->lab?->status ?? 'Inactive';
                                            $badgeClass = $status === 'Active' ? 'badge-success' : 'badge-danger';
                                            $badgeColor = $status === 'Active' ? '#C8FFDC' : '#FCDADA';
                                            $textColor = $status === 'Active' ? '#2DB25E' : '#F81E1E';
                                        @endphp
                                        <span class="badge badge-lg w-100"
                                            style="background-color: {{ $badgeColor }}; color: {{ $textColor }};">
                                            {{ strtoupper($status) }}
                                        </span>

                                        {{-- <button class="btn dropdown-toggle" type="button"
                                                id="statusDropdown-{{ $labTest->lab?->id }}" data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                                style="@if ($labTest->lab?->status == 'Active') background: #C8FFDC; color: #2DB25E; @else background: #FCDADA; color: #F81E1E; @endif">
                                                {{ $labTest->lab?->status ?? 'Inactive' }}
                                            </button>
                                            <ul class="dropdown-menu"
                                                aria-labelledby="statusDropdown-{{ $labTest->lab?->id }}">
                                                <li>
                                                    <a class="dropdown-item change-status" href="#"
                                                        data-id="{{ $labTest->lab?->id }}" data-status="Active">
                                                        Active
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item change-status" href="#"
                                                        data-id="{{ $labTest->lab?->id }}" data-status="Inactive">
                                                        Inactive
                                                    </a>
                                                </li>
                                            </ul> --}}

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Add New EOB</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Patient Name<sup
                                        class="text-danger text-sm">*</sup></label>
                                <select class="form-control" name="choices-sizes" id="choices-sizes"
                                    style="z-index: 100; position:absolute;">
                                    <option value="Choice 1" selected="">Patient ABC</option>
                                    <option value="Choice 2">Patient XYZ</option>

                                </select>
                            </div>
                            <div class="col-md-12 ">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Attachment<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="file" class="form-control" placeholder="Enter Services">
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info  ml-auto" data-bs-dismiss="modal">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const downloadBtn = document.getElementById('downloadPdf');

            downloadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                generatePDF();
            });
        });

        function generatePDF() {
            // Get the current date for filename
            const today = new Date();
            const dateString = today.toISOString().split('T')[0];

            // Get the element to print
            const element = document.getElementById('pdfContent');
            const downloadBtn = document.getElementById('downloadPdf');
            const originalText = downloadBtn.innerHTML;

            // Show loading state
            downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Generating PDF...';
            downloadBtn.disabled = true;

            // PDF options
            const opt = {
                margin: [10, 10, 10, 10],
                filename: `accounting-report_${dateString}.pdf`,
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 1.1, // Lower scale to prevent table overflow
                    useCORS: true,
                    logging: false
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'landscape'
                }
            };

            // Generate PDF
            html2pdf().from(element).set(opt).save().then(() => {
                // Restore button state
                downloadBtn.innerHTML = originalText;
                downloadBtn.disabled = false;
            });
        }
    </script>
    <script>
        function setActive(element, period) {
            // Remove active class from all tabs
            document.querySelectorAll('.tab-button').forEach(tab => {
                tab.classList.remove('active');
            });

            // Add active class to clicked tab
            element.classList.add('active');

            // Set the selected period
            document.getElementById('selectedPeriod').value = period;

            // Submit the form
            document.getElementById('filterForm2').submit();
        }
    </script>
@endsection
