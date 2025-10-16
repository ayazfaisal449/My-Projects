@extends('layouts.portal.master')
@section('title')
    Invoice Details
@endsection
@section('style')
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
@section('content')
    <div class="container-fluid py-4" id="ClaimInvoice">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Invoice Details</h5>
                        <div class="no-print">
                            <a href="{{ route('hospital.billing.index') }}" class="btn btn-secondary">
                                <i class="fa fa-arrow-left me-2"></i> Back to Billing
                            </a>
                            <button onclick="printClaimForm()" class="btn btn-info ms-2 no-print">
                                <i class="fa fa-print me-2"></i> Print
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h4>{{ $invoice->company_name }}</h4>
                                <p>{{ $invoice->company_address }}<br>
                                    {{ $invoice->company_address1 }}<br>
                                    Tel: {{ $invoice->company_tel }}<br>
                                    Email: {{ $invoice->company_email }}</p>
                            </div>
                            <div class="col-md-6 text-end">
                                <h4>Invoice #{{ $invoice->invoice_number }}</h4>
                                <p>
                                    Date of Issue: {{ \Carbon\Carbon::parse($invoice->date_of_issue)->format('m/d/Y') }}<br>
                                    Due Date: {{ \Carbon\Carbon::parse($invoice->due_date)->format('m/d/Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Bill To:</h5>
                                <p>
                                    {{ $invoice->patient?->user?->first_name }}
                                    {{ $invoice->patient?->user?->last_name }}<br>
                                    {{ $invoice->client_address }}<br>
                                    Tel: {{ $invoice->client_tel }}<br>
                                    Email: {{ $invoice->client_email }}
                                </p>
                            </div>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Service Description</th>
                                        <th>Date of Service</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->items as $item)
                                        <tr>
                                            <td>{{ $item->service_description }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->date_of_service)->format('m/d/Y') }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>${{ number_format($item->unit_price, 2) }}</td>
                                            <td>${{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="row justify-content-end">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <table class="table">
                                            <tr>
                                                <th>Subtotal:</th>
                                                <td class="text-end">${{ number_format($invoice->subtotal, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Discount:</th>
                                                <td class="text-end">${{ number_format($invoice->discount, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tax:</th>
                                                <td class="text-end">${{ number_format($invoice->tax, 2) }}</td>
                                            </tr>
                                            <tr class="fw-bold">
                                                <th>Total Due:</th>
                                                <td class="text-end">${{ number_format($invoice->total_due, 2) }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Payment Information</h5>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <p><strong>Bank Name:</strong> {{ $invoice->payment?->bank_name }}</p>
                                            </div>
                                            <div class="col-md-4">
                                                <p><strong>Account Number:</strong>
                                                    {{ $invoice->payment?->account_number }}
                                                </p>
                                            </div>
                                            <div class="col-md-4">
                                                <p><strong>Routing Number:</strong>
                                                    {{ $invoice->payment?->routing_number }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Terms & Conditions</h5>
                                <ul>
                                    <li>Payments must be received by the due date to avoid late fees.</li>
                                    <li>Late payments may incur a percentage late fee after X days past due date.</li>
                                    <li>For questions about this invoice, please contact our billing department.</li>
                                </ul>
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
            const claimForm = document.getElementById('ClaimInvoice').cloneNode(true);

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
