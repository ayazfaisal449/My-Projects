@extends('layouts.portal.master')
@section('title')
    Payments
@endsection
@section('type')
    Admin
@endsection
@section('style')
    <style>
        /* Your existing styles here */
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/grey-dashboard.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark">Payments</li>
        </ol>
    </nav>
@endsection
@php
    use Carbon\Carbon;
@endphp
@section('content')
    <div class="container-fluid py-2">
        <!-- Cards for Total Payments, Approved, and Rejected Requests (No changes needed here) -->

        <div class="card p-4 mt-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0">Payments</h5>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-flush" id="products-list">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9">ID</th>
                            <th class="text-dark opacity-9">INVOICE NO</th>
                            <th class="text-dark opacity-9">INVOICE DATE</th>
                            <th class="text-dark opacity-9">INVOICE AMOUNT</th>
                            <th class="text-dark opacity-9">ADVANCE RECEIVED</th>
                            <th class="text-dark opacity-9">PENDING AMOUNT</th>
                            <th class="text-dark opacity-9">FACTORING FEE</th>
                            <th class="text-dark opacity-9">FINAL PAYMENT AMOUNT</th>
                            <th class="text-dark opacity-9">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($invoices->isEmpty())
                            <tr>
                                <td colspan="10" class="text-center text-muted">No payments found.</td>
                            </tr>
                        @else
                            @foreach ($invoices as $index => $invoice)
                                <tr>
                                    <td class="text-sm">{{ $index + 1 }}</td>
                                    <td class="text-sm">{{ $invoice->invoice_no }}</td>
                                    <td class="text-sm">{{ Carbon::parse($invoice->created_at)->format('m/d/Y') }}</td>
                                    <td class="text-sm">{{ $invoice->currency }} {{ $invoice->amount }}</td>
                                    <td class="text-sm">{{ $invoice->currency }}
                                        {{ $invoice?->payment?->advance_received ?? 0 }}</td>
                                    <td class="text-sm text-danger">
                                        {{ $invoice->currency }}{{ $invoice?->pending_amount ?? $invoice->amount }}</td>
                                    <td class="text-sm">{{ $invoice?->payment?->factoring_fee }} %</td>
                                    <td class="text-sm">
                                        {{ $invoice->currency }}{{ $invoice?->payment?->final_amount ?? 0 }}
                                    </td>

                                    <td class="">
                                        <a href="{{ route('admin.payments.unpaid.view', $invoice->id) }}"><span
                                                class="badge bg-info ">
                                                <i class="fa fa-eye text-sm" aria-hidden="true"></i>
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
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
    </script>
@endsection
