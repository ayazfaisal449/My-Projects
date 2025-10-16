@extends('layouts.portal.master')
@section('title')
    Payment View
@endsection
@section('type')
    Admin
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt=" Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Payment</li>
        </ol>

    </nav>
@endsection
@php
    use Illuminate\Support\Str;
@endphp
@section('content')
    <div class="container-fluid py-2">
        <div class="card p-4">
            <div style="
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            background-image: url('{{ asset('portal/assets/images/Rectangle.png') }}');
            background-size: cover;
            background-repeat: no-repeat;
            border-radius: 20px;
            padding: 2rem 3rem;"
                class="responsive-container">
                <!-- Text Content -->
                <div style="flex: 1;min-width: 260px">
                    <h6 style="font-size: 1.3rem; font-weight: 600;">
                        <a href="{{ route('admin.payments.index') }}" class="text-white">
                            <i class="fa-solid fa-arrow-left"></i> Payment Details</a>
                    </h6>
                    <p class="mb-1" style="color: white; max-width: 90%;">
                        Invoice ID: {{ $invoice->id }}</p>
                    <p class="mb-1" style="color: white; max-width: 90%;">
                        Invoice Number: {{ $invoice?->invoice_no ?? 'N/A' }}</p>
                    <p class="mb-1" style="color: white; max-width: 90%;">
                        Broker Code: {{ $invoice?->broker?->code ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="card p-3 mt-3" style="border: 1px solid #DBDBDD;">
                <h5>Payment Details</h5>
                <div class="row p-3">
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Invoice Amount:</p>
                        <p class="text-md font-weight-normal">$ {{ number_format($invoice?->amount ?? 0, 2) }}</p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Advance Payment Received:</p>
                        <p class="text-md font-weight-normal">$
                            {{ number_format($invoice?->payment?->advance_received ?? 0, 2) }}</p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Remaining Balance:</p>
                        <p class="text-md font-weight-normal">$
                            {{ number_format($invoice->pending_amount, 2) }}</p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Factoring Fee:</p>
                        <p class="text-md font-weight-normal">$
                            {{ number_format($invoice?->payment?->total_factoring_fee ?? 0, 2) }}
                            ({{ $invoice?->payment?->factoring_fee ?? 0 }}%)</p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Amount Received:</p>
                        @php
                            $amountReceived =
                                $invoice?->payment?->advance_received ?? (0 + $invoice?->payment?->final_amount ?? 0);
                        @endphp
                        <p class="text-md font-weight-normal">$ {{ number_format($amountReceived, 2) }}</p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Payment Status:</p>
                        <span class="badge badge-{{ $invoice->status_class }} w-md-30">
                            {{ Str::title(str_replace('_', ' ', $invoice->payment_status)) }}
                        </span>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Final Pa Amount:</p>
                        @php
                            // $finalPaymentAmount = $payment->invoice?->amount - $payment->factoring_amount;
                            $finalPaymentAmount = $invoice?->payment?->final_amount ?? 0;
                        @endphp
                        <p class="text-md font-weight-normal">$ {{ number_format($finalPaymentAmount, 2) }}</p>
                    </div>
                </div>

                <h5>Transaction Details</h5>
                <div class="row p-3">
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Payment Date:</p>
                        <p class="text-md font-weight-normal">

                            {{ $invoice?->payment?->payment_date ? Carbon\Carbon::parse($invoice?->payment->payment_date)->format('m/d/Y') : 'N/A' }}
                        </p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Payment Method:</p>
                        <p class="text-md font-weight-normal">
                            {{ $invoice?->payment?->payment_method ? ucfirst(str_replace('_', ' ', $invoice?->payment?->payment_method)) : 'Stripe' }}
                        </p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Company Name:</p>
                        <p class="text-md font-weight-normal">
                            {{ $invoice?->payment?->company_name ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Customer Payment Date:</p>
                        <p class="text-md font-weight-normal">
                            {{ $invoice?->payment?->customer_payment_date ? \Carbon\Carbon::parse($invoice?->payment?->customer_payment_date)->format('m/d/Y') ?? 'N/A' : 'N/A' }}
                        </p>
                    </div>
                    <div class="col-md-4 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Bank Reference Number:</p>
                        <p class="text-md font-weight-normal">
                            {{ $invoice?->payment?->bank_reference_number ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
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
@endsection
