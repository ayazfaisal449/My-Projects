@extends('layouts.portal.master')
@section('title')
    Review Invoice
@endsection
@section('type')
    Admin
@endsection
@section('style')
    <style>
        .badge-purple {
            background-color: #72009b81;
            color: #fff;


        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Invoices</li>
        </ol>

    </nav>
@endsection

@php
    use Illuminate\Support\Str;
@endphp
@section('content')
    <div class="container-fluid py-2">
        <div class="card px-5 py-4">
            <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3 mt-3">
                <div class="d-flex gap-3 align-items-center">
                    <div class="d-flex gap-2 align-items-center">
                        <a href="{{ route('admin.invoices.index') }}">
                            <i class="fas fa-solid fa-arrow-left mt-2" style="color: #445573;"></i>
                        </a>
                        <h6 style="color: #445573;" class="mb-0"> Invoice</h6>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between flex-wrap border-radius-lg p-3 mt-2 mb-2"
                style="background-color: #eff6fb;">
                <div>
                    <img src="{{ asset('portal/assets/images/logo.png') }}" class="img-fluid" alt="" width="100">
                    <div class="">
                        @php
                            $addressParts = array_filter([
                                $admin?->businessInformation?->address,
                                $admin?->businessInformation?->city,
                                $admin?->businessInformation?->zip_code,
                                $admin?->businessInformation?->state,
                                $admin?->businessInformation?->country,
                            ]);
                        @endphp

                        <p class="mb-0">
                            {{ implode(', ', $addressParts) }}
                        </p>
                        <p class="mb-0">{{ $admin->phone }}</p>
                    </div>
                </div>
                <div>
                    <h6 style="color: #445573;">Invoice #{{ $invoice->invoice_no }}</h6>
                    <div class="">
                        <span
                            class="badge
                        @if ($invoice->status == 'pending') badge-warning
                        @elseif($invoice->status == 'approved') badge-success
                        @elseif($invoice->status == 'partially_paid') badge-info
                        @elseif($invoice->status == 'paid') badge-success
                        @elseif($invoice->status == 'requested') badge-purple
                        @elseif($invoice->status == 'rejected') badge-danger @endif">
                            {{ Str::title(str_replace('_', ' ', $invoice->status)) }}
                        </span>
                        <p class="mb-0">Date Issues: {{ Carbon\Carbon::parse($invoice->created_at)->format('d F Y') }}</p>
                        <p class="mb-0">Date Due: {{ Carbon\Carbon::parse($invoice->due_date)->format('d F Y') }}</p>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between flex-wrap mt-2 mb-2">
                <div>
                    <h6 style="color: #445573;">Invoice To:</h6>
                    <div class="">
                        <p class="mb-0">{{ $invoice->customer_name }}</p>
                        <p class="mb-0">{{ $invoice->customer_email }}</p>
                        <p class="mb-0">{{ $invoice->customer_phone }}</p>
                    </div>
                </div>
                <div>
                    <h6 style="color: #445573;">Broker:</h6>
                    <div class="">
                        <p class="mb-0">{{ $invoice->broker?->code }}</p>
                        <p class="mb-0">{{ $invoice->broker?->name }}</p>
                    </div>
                </div>
            </div>
            <div class="table-responsive border border-radius-lg p-2">
                <table class="table table-flush" id="products-list">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9" style="background-color: white">Invoice Number</th>
                            <th class="text-dark opacity-9" style="background-color: white">Notes</th>
                            <th class="text-dark opacity-9" style="background-color: white">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-sm">
                                {{ $invoice->invoice_no }}
                            </td>
                            <td class="text-sm">
                                {{ $invoice->note ?? 'N/A' }}
                            </td>
                            <td class="text-sm">
                                {{ $invoice->currency }} {{ number_format($invoice->amount, 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-1">
                <div class="table-responsive border-radius-lg small-table">
                    <table class="table mb-0" id="products-list">
                        <tbody>
                            <tr>
                                <td class="text-sm" style="font-weight: bold; text-align: right; padding: 12px 24px;">
                                    Total:
                                </td>
                                <td class="text-sm" style="font-weight: bold; text-align: right; padding: 12px 24px;">
                                    {{ $invoice->currency }} {{ number_format($invoice->amount, 2) }}
                                </td>
                            </tr>

                            @if (isset($invoice->payment) && $invoice->payment)
                                <tr>
                                    <td class="text-sm" style="text-align: right; padding: 12px 24px;">
                                        Advance Received:
                                    </td>
                                    <td class="text-sm" style="text-align: right; padding: 12px 24px;">
                                        {{ $invoice->currency }}
                                        {{ number_format($invoice->payment->advance_received ?? 0, 2) }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-sm" style="text-align: right; padding: 12px 24px;">
                                        Pending Amount:
                                    </td>
                                    @php
                                        $pendingAmount =
                                            $invoice->payment->status === 'paid'
                                                ? 0
                                                : $invoice->payment->pending_amount -
                                                    ($invoice->payment->pending_factoring_fee ?? 0);
                                    @endphp
                                    <td class="text-sm" style="text-align: right; padding: 12px 24px;">
                                        {{ $invoice->currency }} {{ number_format($pendingAmount, 2) }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-sm" style="text-align: right; padding: 12px 24px;">
                                        Factoring Fee:
                                    </td>
                                    <td class="text-sm" style="text-align: right; padding: 12px 24px;">
                                        {{ $invoice->currency }}
                                        {{ number_format($invoice->payment->total_factoring_fee ?? 0, 2) }}
                                    </td>
                                </tr>

                                <tr style="background-color: #f8f9fa;">
                                    <td class="text-sm" style="font-weight: bold; text-align: right; padding: 12px 24px;">
                                        Final Payment Amount:
                                    </td>
                                    <td class="text-sm" style="font-weight: bold; text-align: right; padding: 12px 24px;">
                                        {{ $invoice->currency }}
                                        {{ number_format($invoice->payment->final_amount ?? 0, 2) }}
                                    </td>
                                </tr>

                                <tr style="background-color: #f8f9fa;">
                                    <td class="text-sm" style="font-weight: bold; text-align: right; padding: 12px 24px;">
                                        Total Payment:
                                    </td>
                                    <td class="text-sm" style="font-weight: bold; text-align: right; padding: 12px 24px;">
                                        {{ $invoice->currency }}
                                        {{ number_format(($invoice->payment->final_amount ?? 0) + ($invoice->payment->advance_received ?? 0), 2) }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($invoice->documents && $invoice->documents->count() > 0)
                <div class="mt-4">
                    <h6 style="color: #445573;">Attached Documents:</h6>
                    <div class="list-group">
                        @foreach ($invoice->documents as $document)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-file-alt me-2"></i>
                                    {{ $document->name ?? 'File' }}
                                </span>
                                <a href="{{ route('admin.invoices.download', ['invoice' => $invoice->id, 'document' => $document->id]) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif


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
@endsection
