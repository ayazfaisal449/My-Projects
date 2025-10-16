@extends('layouts.portal.master')
@section('title')
    Invoices
@endsection
@section('type')
    Admin
@endsection
@section('style')
    <style>
        .invoice-card {
            background-color: #F7FAFD;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 1rem;
            border: 2px solid transparent;
        }

        .invoice-card.active {
            border-color: #007bff;
            /* Blue border */
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .invoice-id {
            font-weight: bold;
            color: #333;
        }

        .invoice-date {
            font-size: 0.9rem;
            color: #888;
        }

        .invoice-details {
            margin-top: -65px;
            font-size: 0.95rem;
            color: #333;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .btn-accept {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }

        .btn-reject {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }

        .btn-request {
            background-color: #72009B;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }

        .badge-purple {
            background-color: #72009b81;
            color: #72009B;


        }

        @media (max-width: 576px) {
            .invoice-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .action-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-accept,
            .btn-reject {
                width: 100%;
            }

            .invoice-details {
                margin-top: -10px;
                font-size: 0.95rem;
                color: #333;
            }
        }
    </style>
    <style>
        /* Hover Effects */
        #backToAdvanceModal:hover,
        #confirmYesButton:hover {
            transform: scale(1.05);
            background-color: #DF4861;
            /* Hover effect on button */
        }

        /* Add animation for modal fade-in */
        .modal.fade .modal-dialog {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(10px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Icon Bounce Animation */
        @keyframes iconBounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Button Gradient Effect */
        .bg-gradient-to-r {
            background: linear-gradient(to right, #4e73df, #1cc88a);
        }

        /* Subtle Shadow for Content */
        .modal-content {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Styling for the Amounts and Details */
        .modal-content .d-flex {
            font-size: 18px;
        }

        .modal-content .d-flex p {
            font-weight: 600;
        }

        .modal-content .d-flex div {
            font-weight: 500;
        }

        .modal-content .p-4 {
            border-radius: 10px;
        }

        .modal-content .mb-2 {
            font-size: 16px;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="settings Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Invoices</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                <div class="card h-60" style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body" aria-hidden="true" data-bs-toggle="modal" class="cursor-pointer"
                        data-bs-target="#totalInvoicesModal">
                        <div class="row">
                            <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-9 mt-2 me-md-3">
                                <p class="text-sm text-capitalize font-weight-bold" style="font-size: 18px">
                                    Total Invoices Requests
                                </p>
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $totalInvoices }}
                                        <span class="text-success text-sm font-weight-bolder">+{{ $totalChange }}%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-2 me-md-1 mt-4">
                                <div
                                    class="icon icon-shape bg-warning shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/document.png') }}" class="text-center" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                <div class="card h-60" style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-9 mt-2 me-md-3">
                                <p class="text-sm text-capitalize font-weight-bold" style="font-size: 18px">
                                    Approved Invoices
                                </p>
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $approvedInvoices }}
                                        <span
                                            class="text-danger text-sm font-weight-bolder">{{ $approvedChange > 0 ? '+' : '' }}{{ $approvedChange }}%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-2 me-md-1 mt-4">
                                <div
                                    class="icon icon-shape bg-success shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/document.png') }}" class="text-center" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                <div class="card h-60" style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-9 mt-2 me-md-3">
                                <p class="text-sm text-capitalize font-weight-bold" style="font-size: 18px">
                                    Rejected Invoices
                                </p>
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $rejectedInvoices }}
                                        <span class="text-success text-sm font-weight-bolder">+{{ $rejectedChange }}%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-2 me-md-1 mt-4">
                                <div
                                    class="icon icon-shape bg-danger shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/document.png') }}" class="text-center" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card p-4 mt-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0">Invoices</h5>
                </div>

            </div>
            <div class="table-responsive">
                <table class="table table-flush" id="products-list">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9">ID</th>
                            <th class="text-dark opacity-9">BROKER CODE</th>
                            <th class="text-dark opacity-9">INVOICE NO</th>
                            <th class="text-dark opacity-9">CUSTOMER NAME</th>
                            <th class="text-dark opacity-9">CREATE DATE</th>
                            <th class="text-dark opacity-9">AMOUNT</th>
                            <th class="text-dark opacity-9">DUE DATE</th>
                            <th class="text-dark opacity-9">STATUS</th>
                            <th class="text-dark opacity-9">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($invoices))
                            @foreach ($invoices as $index => $invoice)
                                <tr>
                                    <td class="text-sm">{{ $index + 1 }}</td>
                                    <td class="text-sm">{{ $invoice->broker?->code ?? 'N/A' }}</td>
                                    <td class="text-sm">{{ $invoice->invoice_no }}</td>
                                    <td class="text-sm">{{ $invoice->customer_name }}</td>
                                    <td class="text-sm">{{ \Carbon\Carbon::parse($invoice->created_at)->format('m/d/Y') }}
                                    </td>
                                    <td class="text-sm">{{ number_format($invoice->amount, 2) }}</td>
                                    <td class="text-sm">{{ \Carbon\Carbon::parse($invoice->due_date)->format('m/d/Y') }}
                                    </td>
                                    <td class="text-sm">
                                        @php
                                            $badgeClass = [
                                                'pending' => 'badge-info',
                                                'approved' => 'badge-warning',
                                                'partially_paid' => 'badge-info',
                                                'paid' => 'badge-success',
                                                'rejected' => 'badge-danger',
                                                'requested' => 'badge-purple',
                                            ][$invoice->status];
                                        @endphp
                                        <span class="badge {{ $badgeClass }} w-md-100">
                                            {{ ucfirst(str_replace('_', ' ', $invoice->status)) }}
                                        </span>
                                    </td>
                                    <td class="">
                                        <a href="{{ route('admin.invoices.download-all', $invoice->id) }}">
                                            <span class="badge bg-warning cursor-pointer">
                                                <i class="fa-solid fa-download text-sm"></i>
                                            </span>
                                        </a>

                                        <a href="{{ route('admin.invoices.view', $invoice->id) }}">
                                            <span class="badge bg-info cursor-pointer">
                                                <i class="fa fa-eye text-sm"></i>
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="text-center">No Invoices Found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="totalInvoicesModal" tabindex="-1" aria-labelledby="addContentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">Total Invoices Requests
                            ({{ count($pendingInvoices) }})</h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                            aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">
                        @forelse($pendingInvoices as $invoice)
                            <div class="invoice-card">
                                <div class="invoice-header">
                                    <span class="invoice-id font-weight-normal mb-0">{{ $invoice->customer_name }}</span>
                                    <div class="text-end">
                                        <span class="invoice-id">Invoice Id:
                                            <strong>{{ $invoice->invoice_no }}</strong></span><br />
                                        <span
                                            class="invoice-date">{{ \Carbon\Carbon::parse($invoice->created_at)->format('m/d/Y') }}</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="invoice-details">
                                        {{ $invoice->invoice_no }}<br />
                                        Amount: $ {{ number_format($invoice->amount, 2) }}
                                    </div>
                                    <div class="action-buttons ms-auto">
                                        <button class="btn btn-request" data-invoice-id="{{ $invoice->id }}">
                                            Request
                                        </button>
                                        <button class="btn btn-accept" data-invoice-id="{{ $invoice->id }}">
                                            Accept
                                        </button>
                                        <button class="btn btn-reject" data-invoice-id="{{ $invoice->id }}"
                                            data-bs-toggle="modal">
                                            Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p>No pending invoices found</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="approveSuccessModal" tabindex="-1" aria-labelledby="approveSuccessModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                        <img src="{{ asset('portal/assets/images/checked.png') }}" alt="Success" class="w-20" />
                        <b class="mb-0 mt-3 text-dark" style="font-size: 22px; text-align: center; font-weight: 600;">
                            Invoice request has been accepted <br /> Successfully
                        </b>
                        <input type="hidden" name="approvedInvoiceId" id="approvedInvoiceId">
                    </div>
                    <div style="background-color: white; width: 100%"
                        class="d-flex justify-content-center py-3 align-items-center gap-10">
                        <button type="button" class="btn w-30 btn-info" data-bs-dismiss="modal" id="continueToPayment">
                            Continue
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="paynowModal" tabindex="-1" aria-labelledby="paynowModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="paynowModalLabel">Set Factoring Fee</h5>

                    </div>
                    <form id="factoringFeeForm">
                        <input type="hidden" id="factoringInvoiceId" name="invoice_id">
                        <div class="modal-body mb-3">
                            <div class="mb-3">
                                <label class="form-label">Factoring Fee (%)</label>

                                <input type="number" class="form-control" id="factoringFee" name="factoring_fee"
                                    placeholder="Enter percentage" step="0.01" min="0" max="100"
                                    required>
                                <small class="text-muted">Invoice amount: $<span
                                        id="factoringInvoiceAmount"></span></small>
                            </div>
                        </div>
                        <div class="modal-footer mb-2" style="border-top: 0">

                            <button type="submit" class="btn btn-info">
                                Continue to Advance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="advanceModal" tabindex="-1" aria-labelledby="advanceModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="advanceModalLabel">Set Advance Amount</h5>

                    </div>
                    <form id="advanceForm">
                        <input type="hidden" id="advanceInvoiceId" name="invoice_id">
                        <input type="hidden" id="advanceFeePercentage" name="fee_percentage">
                        <div class="modal-body mb-3">
                            <div class="mb-3">
                                <label class="form-label">Advance Percentage (%)</label>
                                <input type="number" class="form-control" id="advancePercentage"
                                    name="advance_percentage" placeholder="Enter percentage" step="1"
                                    min="0" max="100" required>
                                <div class="mt-2">
                                    <p>Invoice Amount: $<span id="advanceInvoiceAmount"></span></p>
                                    <p>Factoring Fee (<span id="displayFeePercentage"></span>%): $<span
                                            id="feeAmount"></span></p>
                                    <p class="fw-bold">Net Advance Amount: $<span id="netAdvanceAmount"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mb-2" style="border-top: 0">
                            <button type="button" class="btn btn-secondary" id="backToFactoringFeeModal"
                                style="width: 30%;">Back</button>
                            <button type="submit" class="btn btn-info">
                                Confirm Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="addContentModalLabel"
            aria-hidden="true">
            <form id="confirmForm">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
                    <div class="modal-content"
                        style="overflow: hidden; border: none; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
                        <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                            <div class="mb-3 text-dark text-center"
                                style="font-size: 24px; font-weight: 700; color: #333;">
                                <i class="fa fa-question-circle"
                                    style="font-size: 35px; color: #DF4861; animation: iconBounce 1s infinite;"></i>
                                Are you sure you want to pay off the advance amount?
                            </div>
                            <div class="text-center w-100">
                                <input type="hidden" name="confirmInvoiceId" id="confirmInvoiceId">

                                <!-- Invoice Summary Section -->
                                <div class="mb-4 p-4 rounded shadow-sm"
                                    style="background-color: #f8f9fa; border: 1px solid #dee2e6;">
                                    <h5 class="fw-bold mb-3">Invoice Summary</h5>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <p><strong>Invoice Amount:</strong></p>
                                        <div><i class="fa fa-dollar-sign"></i> <span id="confirmInvoiceAmount">0.00</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Advance Payment Details Section -->
                                <div class="mb-4 p-4 rounded shadow-sm"
                                    style="background-color: #f8f9fa; border: 1px solid #dee2e6;">
                                    <h5 class="fw-bold mb-3">Advance Payment Details</h5>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <p><strong>Advance (%):</strong></p>
                                        <div><span id="confirmAdvancePercentage">0</span>%</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <p><strong>Gross Advance:</strong></p>
                                        <div><i class="fa fa-dollar-sign"></i> <span id="confirmGrossAdvance">0.00</span>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <p><strong>Factoring Fee (<span id="confirmFeePercentage">0</span>%):</strong></p>
                                        <div><i class="fa fa-calculator"></i> $<span id="confirmFeeAmount">0.00</span>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <p><strong>Net to Client:</strong></p>
                                        <div><i class="fa fa-credit-card"></i> $<span id="confirmNetAmount">0.00</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="d-flex justify-content-center pb-3 my-4 align-items-center gap-2"
                            style="background-color: white; width: 100%">
                            <button type="button" class="mb-0 btn btn-lg btn-outline-danger"
                                style="color: #DF4861; cursor: pointer; transition: transform 0.3s ease, background-color 0.3s;"
                                id="backToAdvanceModal" aria-label="Close">
                                <i class="fa fa-times-circle"></i> No
                            </button>

                            <button type="submit"
                                class="mb-0 btn btn-lg bg-gradient-to-r from-blue-500 to-blue-600 text-white"
                                style="cursor: pointer; transition: transform 0.3s ease, background-color 0.3s;"
                                id="confirmYesButton">
                                <i class="fa fa-check-circle"></i> Yes
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>
@endsection
@section('script')
    <script>
        if (document.getElementById('products-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 10
            });
        }
        document.addEventListener("DOMContentLoaded", function() {
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });
        if (document.getElementById('datatable-basic')) {
            const dataTableSearch = new simpleDatatables.DataTable("#datatable-basic", {
                searchable: true,
                fixedHeight: true,
                // perPage: ture
            });
        }
    </script>

    <script>
        if (document.querySelector('.datetimepicker')) {
            flatpickr('.datetimepicker', {
                allowInput: true
            }); // flatpickr
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            'use strict';

            // Application state management
            const InvoiceProcessor = {
                currentInvoiceId: null,
                modals: {},
                allowModalClose: false,
                isProcessing: false,

                // Constants for validation
                CONSTANTS: {
                    MIN_FEE_PERCENTAGE: 0.1,
                    MAX_FEE_PERCENTAGE: 50,
                    MIN_ADVANCE_PERCENTAGE: 1,
                    MAX_ADVANCE_PERCENTAGE: 95,
                    MIN_INVOICE_AMOUNT: 0.01,
                    MAX_DECIMAL_PLACES: 2
                },

                // Initialize the application
                init() {
                    this.initializeModals();
                    this.setupEventListeners();
                    this.validateRequiredElements();
                    this.setupBackButtons();
                },

                // Safe modal initialization with comprehensive error handling
                initializeModals() {
                    const modalIds = [
                        'totalInvoicesModal',
                        'approveSuccessModal',
                        'paynowModal',
                        'advanceModal',
                        'confirmModal',

                    ];

                    modalIds.forEach(modalId => {
                        try {
                            const modalElement = document.getElementById(modalId);
                            if (modalElement && typeof bootstrap !== 'undefined') {
                                this.modals[modalId] = new bootstrap.Modal(modalElement, {
                                    backdrop: 'static',
                                    keyboard: false
                                });
                            } else {
                                console.warn(
                                    `Modal element #${modalId} not found or Bootstrap not loaded`);
                                this.modals[modalId] = null;
                            }
                        } catch (error) {
                            console.error(`Error initializing modal #${modalId}:`, error);
                            this.modals[modalId] = null;
                        }
                    });

                    this.setupModalProtection();
                },

                // Setup modal protection to prevent unwanted closing
                setupModalProtection() {
                    const protectedModals = [
                        'approveSuccessModal',
                        'paynowModal',
                        'advanceModal',
                        'confirmModal'
                    ];

                    protectedModals.forEach(modalId => {
                        const modalElement = document.getElementById(modalId);
                        if (modalElement) {
                            modalElement.addEventListener('hide.bs.modal', (e) => {
                                if (!this.allowModalClose && this.isProcessing) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    this.showWarningToast(
                                        'Please wait for the current operation to complete');
                                }
                            });
                        }
                    });
                },

                // Validate required DOM elements exist
                validateRequiredElements() {
                    const requiredElements = [
                        'factoringFeeForm',
                        'advanceForm',
                        'confirmForm',
                        'factoringFee',
                        'advancePercentage',
                        // 'paymentMethod'
                    ];

                    const missing = requiredElements.filter(id => !document.getElementById(id));
                    if (missing.length > 0) {
                        console.error('Missing required elements:', missing);
                        this.showErrorToast('System initialization error: Missing required form elements');
                    }
                },

                // Setup all event listeners
                setupEventListeners() {
                    this.setupAcceptButtons();
                    this.setupRejectButtons();
                    this.setupRequestButtons();
                    this.setupFormSubmissions();
                    this.setupInputValidation();
                },

                // Setup accept button event listeners
                setupAcceptButtons() {
                    document.querySelectorAll(".btn-accept").forEach(button => {
                        button.addEventListener("click", (e) => {
                            e.preventDefault();
                            this.handleInvoiceAccept(button);
                        });
                    });
                },

                // Setup reject button event listeners
                setupRejectButtons() {
                    document.querySelectorAll('.btn-reject').forEach(button => {
                        button.addEventListener('click', (e) => {
                            e.preventDefault();
                            this.handleInvoiceReject(button);
                        });
                    });
                },
                setupRequestButtons() {
                    document.querySelectorAll('.btn-request').forEach(button => {
                        button.addEventListener('click', (e) => {
                            e.preventDefault();
                            this.handleInvoiceRequested(button);
                        });
                    });
                },



                // Setup form submission handlers
                setupFormSubmissions() {
                    const forms = [{
                            id: 'factoringFeeForm',
                            handler: this.handleFactoringFeeSubmit
                        },
                        {
                            id: 'advanceForm',
                            handler: this.handleAdvanceSubmit
                        },
                        {
                            id: 'confirmForm',
                            handler: this.handleConfirmSubmit
                        }
                    ];

                    forms.forEach(({
                        id,
                        handler
                    }) => {
                        const form = document.getElementById(id);
                        if (form) {
                            form.addEventListener('submit', (e) => {
                                e.preventDefault();
                                handler.call(this, e);
                            });
                        }
                    });
                },

                // Setup real-time input validation
                setupInputValidation() {
                    const factoringFeeInput = document.getElementById('factoringFee');
                    const advancePercentageInput = document.getElementById('advancePercentage');

                    if (factoringFeeInput) {
                        factoringFeeInput.addEventListener('input', (e) => {
                            this.validatePercentageInput(e.target, this.CONSTANTS.MIN_FEE_PERCENTAGE,
                                this.CONSTANTS.MAX_FEE_PERCENTAGE);
                        });
                    }

                    if (advancePercentageInput) {
                        advancePercentageInput.addEventListener('input', (e) => {
                            this.validatePercentageInput(e.target, this.CONSTANTS
                                .MIN_ADVANCE_PERCENTAGE, this.CONSTANTS.MAX_ADVANCE_PERCENTAGE);
                        });
                    }
                },

                // Validate percentage inputs in real-time
                validatePercentageInput(input, min, max) {
                    const value = parseFloat(input.value);
                    const isValid = !isNaN(value) && value >= min && value <= max;

                    input.classList.toggle('is-invalid', !isValid);
                    input.classList.toggle('is-valid', isValid);

                    // Update validation message
                    let feedback = input.nextElementSibling;
                    if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                        feedback = document.createElement('div');
                        feedback.classList.add('invalid-feedback');
                        input.parentNode.appendChild(feedback);
                    }

                    if (!isValid) {


                        feedback.textContent = `Value must be between ${min}% and ${max}%`;
                    } else {
                        feedback.textContent = '';
                    }

                    return isValid;
                },

                // Handle invoice acceptance
                async handleInvoiceAccept(button) {
                    if (this.isProcessing) {
                        this.showWarningToast('Another operation is in progress. Please wait.');
                        return;
                    }

                    if (!this.modals.approveSuccessModal) {
                        this.showErrorToast("System error: Approval modal not available");
                        return;
                    }

                    const invoiceId = button.getAttribute("data-invoice-id");
                    if (!invoiceId) {
                        this.showErrorToast("Invalid invoice ID");
                        return;
                    }

                    this.currentInvoiceId = invoiceId;
                    this.isProcessing = true;
                    this.allowModalClose = false;

                    const originalText = button.innerHTML;
                    this.setButtonLoading(button, 'Processing...');

                    try {
                        const response = await this.makeApiRequest('admin.invoices.approve', {
                            invoice_id: invoiceId
                        });

                        if (response.success) {
                            this.updateApprovalSuccess(invoiceId);
                            this.removeInvoiceCard(button);
                            this.showModal('approveSuccessModal');
                            this.setupPaymentContinuation();
                        } else {
                            throw new Error(response.message || "Approval failed");
                        }
                    } catch (error) {
                        this.handleError(error, 'Invoice approval failed');
                        this.resetButton(button, originalText);
                    } finally {
                        this.isProcessing = false;
                    }
                },

                async handleInvoiceReject(button) {
                    if (this.isProcessing) {
                        this.showWarningToast('Another operation is in progress. Please wait.');
                        return;
                    }



                    const invoiceId = button.getAttribute("data-invoice-id");
                    if (!invoiceId) {
                        this.showErrorToast("Invalid invoice ID");
                        return;
                    }

                    this.currentInvoiceId = invoiceId;
                    this.isProcessing = true;
                    this.allowModalClose = false;

                    const originalText = button.innerHTML;
                    this.setButtonLoading(button, 'Processing...');

                    try {
                        const response = await this.makeApiRequest('admin.invoices.reject', {
                            invoice_id: invoiceId
                        });

                        if (response.success) {
                            this.removeInvoiceCard(button);
                            this.showSuccessToast('Invoice rejected successfully');
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                            // close the modal
                            $('#totalInvoicesModal').modal('hide');

                        } else {
                            throw new Error(response.message || "Rejection failed");
                        }
                    } catch (error) {
                        this.handleError(error, 'Invoice rejection failed');
                        this.resetButton(button, originalText);
                    } finally {
                        this.isProcessing = false;
                    }
                },
                async handleInvoiceRequested(button) {
                    if (this.isProcessing) {
                        this.showWarningToast('Another operation is in progress. Please wait.');
                        return;
                    }



                    const invoiceId = button.getAttribute("data-invoice-id");
                    if (!invoiceId) {
                        this.showErrorToast("Invalid invoice ID");
                        return;
                    }

                    this.currentInvoiceId = invoiceId;
                    this.isProcessing = true;
                    this.allowModalClose = false;

                    const originalText = button.innerHTML;
                    this.setButtonLoading(button, 'Processing...');

                    try {
                        const response = await this.makeApiRequest('admin.invoices.requested', {
                            invoice_id: invoiceId
                        });

                        if (response.success) {
                            this.removeInvoiceCard(button);
                            this.showSuccessToast('Invoice requested successfully');
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                            // close the modal
                            $('#totalInvoicesModal').modal('hide');

                        } else {
                            throw new Error(response.message || "Request failed");
                        }
                    } catch (error) {
                        this.handleError(error, 'Invoice request failed');
                        this.resetButton(button, originalText);
                    } finally {
                        this.isProcessing = false;
                    }
                },

                // Handle factoring fee form submission
                async handleFactoringFeeSubmit(e) {
                    if (this.isProcessing) return;

                    const feeInput = document.getElementById('factoringFee');
                    if (!feeInput || !this.validatePercentageInput(feeInput, this.CONSTANTS
                            .MIN_FEE_PERCENTAGE, this.CONSTANTS.MAX_FEE_PERCENTAGE)) {
                        this.showErrorToast('Please enter a valid factoring fee percentage');
                        return;
                    }

                    const feePercentage = this.roundToDecimals(parseFloat(feeInput.value), this.CONSTANTS
                        .MAX_DECIMAL_PLACES);

                    this.isProcessing = true;

                    try {
                        const invoiceData = await this.fetchInvoiceDetails(this.currentInvoiceId);

                        this.updateAdvanceModalData(invoiceData, feePercentage);
                        this.transitionModal('paynowModal', 'advanceModal');

                    } catch (error) {
                        this.handleError(error, 'Failed to calculate factoring fee');
                    } finally {
                        this.isProcessing = false;
                    }
                },

                // Handle advance form submission
                async handleAdvanceSubmit(e) {
                    if (this.isProcessing) return;

                    const advanceInput = document.getElementById('advancePercentage');
                    if (!advanceInput || !this.validatePercentageInput(advanceInput, this.CONSTANTS
                            .MIN_ADVANCE_PERCENTAGE, this.CONSTANTS.MAX_ADVANCE_PERCENTAGE)) {
                        this.showErrorToast('Please enter a valid advance percentage');
                        return;
                    }

                    this.isProcessing = true;

                    try {
                        const invoiceData = await this.fetchInvoiceDetails(this.currentInvoiceId);
                        const calculations = this.calculateAdvanceAmounts(invoiceData);

                        this.updateConfirmationModal(invoiceData, calculations);
                        this.transitionModal('advanceModal', 'confirmModal');

                    } catch (error) {
                        this.handleError(error, 'Failed to calculate advance amounts');
                    } finally {
                        this.isProcessing = false;
                    }
                },

                // Handle confirmation form submission
                async handleConfirmSubmit(e) {
                    if (this.isProcessing) return;

                    const paymentData = this.collectPaymentData();
                    if (!this.validatePaymentData(paymentData)) {
                        return;
                    }

                    this.isProcessing = true;
                    const submitBtn = e.target.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerHTML;
                    this.setButtonLoading(submitBtn, 'Processing Payment...');

                    try {
                        const response = await this.makeApiRequest('admin.invoices.process-payment',
                            paymentData);

                        if (response.success) {
                            this.showSuccessToast("Payment processed successfully!");
                            this.closeModal('confirmModal');

                            // Delay reload to show success message
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            throw new Error(response.message || "Payment processing failed");
                        }
                    } catch (error) {
                        this.handleError(error, 'Failed to process payment');
                        this.resetButton(submitBtn, originalBtnText);
                    } finally {
                        this.isProcessing = false;
                    }
                },

                // Calculate advance amounts with concrete math
                calculateAdvanceAmounts(invoiceData) {
                    const feePercentage = this.roundToDecimals(parseFloat(document.getElementById(
                        'advanceFeePercentage').value), this.CONSTANTS.MAX_DECIMAL_PLACES);
                    const advancePercentage = this.roundToDecimals(parseFloat(document.getElementById(
                        'advancePercentage').value), this.CONSTANTS.MAX_DECIMAL_PLACES);
                    const invoiceAmount = this.roundToDecimals(parseFloat(invoiceData.amount), this.CONSTANTS
                        .MAX_DECIMAL_PLACES);

                    // 1. Calculate gross advance amount
                    const grossAdvance = this.roundToDecimals(
                        (invoiceAmount * advancePercentage) / 100,
                        this.CONSTANTS.MAX_DECIMAL_PLACES
                    );

                    // 2. Calculate factoring fee (on advance only)
                    const feeAmount = this.roundToDecimals(
                        (grossAdvance * feePercentage) / 100,
                        this.CONSTANTS.MAX_DECIMAL_PLACES
                    );

                    // 3. Calculate net advance
                    const netAmount = this.roundToDecimals(
                        grossAdvance - feeAmount,
                        this.CONSTANTS.MAX_DECIMAL_PLACES
                    );

                    // Validation checks
                    if (netAmount <= 0) {
                        throw new Error('Net advance amount cannot be zero or negative');
                    }

                    return {
                        invoiceAmount,
                        feePercentage,
                        advancePercentage,
                        grossAdvance,
                        feeAmount,
                        netAmount
                    };
                },

                // Collect payment data from form
                collectPaymentData() {
                    return {
                        invoice_id: this.currentInvoiceId,
                        invoice_amount: this.roundToDecimals(parseFloat(document.getElementById(
                            'confirmInvoiceAmount').textContent), this.CONSTANTS.MAX_DECIMAL_PLACES),
                        advance_percentage: this.roundToDecimals(parseFloat(document.getElementById(
                            'confirmAdvancePercentage').textContent), this.CONSTANTS.MAX_DECIMAL_PLACES),
                        factoring_fee: this.roundToDecimals(parseFloat(document.getElementById(
                            'confirmFeePercentage').textContent), this.CONSTANTS.MAX_DECIMAL_PLACES),
                        advance_received: this.roundToDecimals(parseFloat(document.getElementById(
                            'confirmNetAmount').textContent), this.CONSTANTS.MAX_DECIMAL_PLACES),
                        factoring_fee_amount: this.roundToDecimals(parseFloat(document.getElementById(
                            'confirmFeeAmount').textContent), this.CONSTANTS.MAX_DECIMAL_PLACES),
                        net_advance_amount: this.roundToDecimals(parseFloat(document.getElementById(
                            'confirmNetAmount').textContent), this.CONSTANTS.MAX_DECIMAL_PLACES),
                        company_name: document.getElementById('companyName')?.value || '',
                        customer_payment_date: document.getElementById('customerPaymentDate')?.value || '',
                        bank_reference_number: document.getElementById('bankReferenceNumber')?.value || '',
                        status: 'partially_paid'
                    };
                },

                // Validate payment data before submission
                validatePaymentData(paymentData) {
                    const requiredFields = ['invoice_id', 'advance_received', 'factoring_fee'];
                    const missingFields = requiredFields.filter(field => !paymentData[field]);

                    if (missingFields.length > 0) {
                        this.showErrorToast(`Missing required fields: ${missingFields.join(', ')}`);
                        return false;
                    }

                    if (paymentData.advance_received <= 0) {
                        this.showErrorToast('Advance amount must be greater than zero');
                        return false;
                    }

                    if (paymentData.factoring_fee < this.CONSTANTS.MIN_FEE_PERCENTAGE || paymentData
                        .factoring_fee > this.CONSTANTS.MAX_FEE_PERCENTAGE) {
                        this.showErrorToast(
                            `Factoring fee must be between ${this.CONSTANTS.MIN_FEE_PERCENTAGE}% and ${this.CONSTANTS.MAX_FEE_PERCENTAGE}%`
                        );
                        return false;
                    }

                    return true;
                },

                // Fetch invoice details from server
                async fetchInvoiceDetails(invoiceId) {
                    if (!invoiceId) {
                        throw new Error('Invoice ID is required');
                    }

                    const response = await fetch(`/admin/invoices/${invoiceId}/details`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        const errorData = await response.json().catch(() => ({}));
                        throw new Error(errorData.message ||
                            `HTTP ${response.status}: ${response.statusText}`);
                    }

                    const data = await response.json();
                    if (!data.success) {
                        throw new Error(data.message || 'Failed to fetch invoice details');
                    }

                    // Validate invoice data
                    if (!data.amount || data.amount < this.CONSTANTS.MIN_INVOICE_AMOUNT) {
                        throw new Error('Invalid invoice amount');
                    }

                    return data;
                },

                // Make API request with proper error handling
                async makeApiRequest(route, data) {
                    const routeUrls = {
                        'admin.invoices.approve': '/admin/invoices/approve',
                        'admin.invoices.reject': '/admin/invoices/reject',
                        'admin.invoices.process-payment': '/admin/invoices/process-payment',
                        'admin.invoices.requested': '/admin/invoices/requested'
                    };

                    const url = routeUrls[route];
                    if (!url) {
                        throw new Error(`Unknown route: ${route}`);
                    }

                    const csrfToken = '{{ csrf_token() }}';

                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(data)
                    });

                    if (!response.ok) {
                        const errorData = await response.json().catch(() => ({}));
                        throw new Error(errorData.message ||
                            `HTTP ${response.status}: ${response.statusText}`);
                    }

                    return await response.json();
                },

                // Update approval success modal
                updateApprovalSuccess(invoiceId) {
                    const approvedInvoiceInput = document.getElementById("approvedInvoiceId");
                    if (approvedInvoiceInput) {
                        approvedInvoiceInput.value = invoiceId;
                    }
                },

                // Setup payment continuation functionality
                setupPaymentContinuation() {
                    const continueBtn = document.getElementById("continueToPayment");
                    if (continueBtn) {
                        continueBtn.onclick = () => {
                            if (!this.modals.paynowModal) {
                                this.showErrorToast("System error: Payment modal not available");
                                return;
                            }

                            const factoringInvoiceInput = document.getElementById("factoringInvoiceId");
                            if (factoringInvoiceInput) {
                                factoringInvoiceInput.value = this.currentInvoiceId;
                            }

                            this.transitionModal('approveSuccessModal', 'paynowModal');
                        };
                    }
                },

                // Update advance modal with calculated data
                updateAdvanceModalData(invoiceData, feePercentage) {
                    const elements = {
                        'advanceFeePercentage': feePercentage,
                        'displayFeePercentage': feePercentage,
                        'advanceInvoiceId': this.currentInvoiceId,
                        'advanceInvoiceAmount': this.roundToDecimals(invoiceData.amount, this.CONSTANTS
                            .MAX_DECIMAL_PLACES),
                        'feeAmount': this.roundToDecimals((invoiceData.amount * feePercentage) / 100, this
                            .CONSTANTS.MAX_DECIMAL_PLACES)
                    };

                    this.updateElements(elements);
                },

                // Update confirmation modal with all calculations
                updateConfirmationModal(invoiceData, calculations) {
                    const elements = {
                        'confirmInvoiceId': this.currentInvoiceId,
                        'confirmInvoiceAmount': calculations.invoiceAmount,
                        'confirmAdvancePercentage': calculations.advancePercentage,
                        'confirmGrossAdvance': calculations.grossAdvance,
                        'confirmFeePercentage': calculations.feePercentage,
                        'confirmFeeAmount': calculations.feeAmount,
                        'confirmNetAmount': calculations.netAmount
                    };

                    this.updateElements(elements);
                },

                // Update DOM elements with values
                updateElements(elements) {
                    Object.entries(elements).forEach(([id, value]) => {
                        const element = document.getElementById(id);
                        if (element) {
                            if (element.tagName === 'INPUT' || element.tagName === 'SELECT' || element
                                .tagName === 'TEXTAREA') {
                                element.value = value;
                            } else {
                                element.textContent = typeof value === 'number' ? value.toFixed(this
                                    .CONSTANTS.MAX_DECIMAL_PLACES) : value;
                            }
                        }
                    });
                },

                // Remove invoice card from DOM
                removeInvoiceCard(button) {
                    const invoiceCard = button.closest(".invoice-card");
                    if (invoiceCard) {
                        invoiceCard.style.transition = 'opacity 0.3s ease';
                        invoiceCard.style.opacity = '0';
                        setTimeout(() => {
                            invoiceCard.remove();
                        }, 300);
                    }
                },

                // Show modal safely
                showModal(modalId) {
                    if (this.modals[modalId]) {
                        this.allowModalClose = false;
                        this.modals[modalId].show();
                    }
                },

                // Close modal safely
                closeModal(modalId) {
                    if (this.modals[modalId]) {
                        this.allowModalClose = true;
                        this.modals[modalId].hide();
                        this.allowModalClose = false;
                    }
                },

                setupBackButtons() {
                    // Back button for advance modal
                    const backToAdvanceModal = document.getElementById('backToFactoringFeeModal');
                    if (backToAdvanceModal) {
                        backToAdvanceModal.addEventListener('click', () => {
                            this.transitionModal('advanceModal', 'paynowModal');
                        });
                    }

                    // Back button for confirm modal
                    const backToConfirmModal = document.getElementById('backToAdvanceModal');
                    if (backToConfirmModal) {
                        backToConfirmModal.addEventListener('click', () => {
                            this.transitionModal('confirmModal', 'advanceModal');
                        });
                    }
                },

                // Transition between modals
                transitionModal(fromModalId, toModalId) {
                    if (this.modals[fromModalId] && this.modals[toModalId]) {
                        this.allowModalClose = true;
                        this.modals[fromModalId].hide();

                        setTimeout(() => {
                            this.modals[toModalId].show();
                            this.allowModalClose = false;
                        }, 300);
                    }
                },

                // Set button to loading state
                setButtonLoading(button, text) {
                    button.disabled = true;
                    button.innerHTML =
                        `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${text}`;
                },

                // Reset button to original state
                resetButton(button, originalText) {
                    button.disabled = false;
                    button.innerHTML = originalText;
                },

                // Round number to specified decimal places
                roundToDecimals(number, decimals) {
                    const factor = Math.pow(10, decimals);
                    return Math.round((number + Number.EPSILON) * factor) / factor;
                },

                // Handle errors consistently
                handleError(error, contextMessage) {
                    console.error(`${contextMessage}:`, error);
                    this.showErrorToast(`${contextMessage}: ${error.message || 'Unknown error'}`);
                },

                // Show error toast notification
                showErrorToast(message) {
                    this.showToast(message, 'danger', 'Error!', 'fa-exclamation-triangle');
                },

                // Show success toast notification
                showSuccessToast(message) {
                    this.showToast(message, 'success', 'Success!', 'fa-check');
                },

                // Show warning toast notification
                showWarningToast(message) {
                    this.showToast(message, 'warning', 'Warning!', 'fa-exclamation');
                },

                // Generic toast notification method
                showToast(message, type, title, icon) {
                    try {
                        if (typeof Toaster !== 'undefined' && Toaster.show) {
                            Toaster.show(message, {
                                type: type,
                                title: `<strong>${title}</strong>`,
                                icon: `<i class="fa ${icon}"></i>`,
                                duration: 5000,
                                dismissible: true,

                            });
                        } else {
                            // Fallback notification
                            const alertClass = type === 'danger' ? 'alert-danger' :
                                type === 'success' ? 'alert-success' :
                                'alert-warning';

                            const alertHtml = `
                        <div class="alert ${alertClass} alert-dismissible fade show position-fixed"
                             style="top: 20px; right: 20px; z-index: 9999; max-width: 400px;"
                             role="alert">
                            <strong>${title}</strong> ${message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;

                            document.body.insertAdjacentHTML('beforeend', alertHtml);

                            // Auto-remove after 5 seconds
                            setTimeout(() => {
                                const alert = document.querySelector('.alert:last-child');
                                if (alert) alert.remove();
                            }, 5000);
                        }
                    } catch (error) {
                        console.error('Failed to show toast:', error);
                        alert(`${title} ${message}`);
                    }
                }
            };

            // Initialize the application
            try {
                InvoiceProcessor.init();
            } catch (error) {
                console.error('Failed to initialize Invoice Processor:', error);
                alert('System initialization failed. Please refresh the page.');
            }
        });
    </script>
@endsection
