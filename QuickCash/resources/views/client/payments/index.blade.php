@extends('layouts.portal.master')
@section('title')
    Payments
@endsection
@section('type')
    Client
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
    use Carbon\Carbon;
@endphp
@section('content')
    <div class="container-fluid py-2">

        <div class="card p-4 ">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0">Payments</h5>
                </div>

            </div>
            <div class="table-responsive">
                <table class="table table-flush" id="products-list">
                    <colgroup>
                        <col style="width: 10%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                    </colgroup>
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9">ID</th>
                            <th class="text-dark opacity-9">BROKER CODE</th>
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
                        @if (empty($payments) || $payments->isEmpty())
                            <tr>
                                <td colspan="10" class="text-center text-muted">No payments found.</td>
                            </tr>
                        @else
                            @foreach ($payments as $index => $payment)
                                <tr>
                                    <td class="text-sm">{{ $index + 1 }}</td>
                                    <td class="text-sm">{{ $payment->invoice?->broker?->code ?? 'N/A' }}</td>
                                    <td class="text-sm">{{ $payment->invoice?->invoice_no ?? 'N/A' }}</td>
                                    <td class="text-sm">
                                        {{ $payment->invoice?->due_date ? Carbon::parse($payment->invoice?->due_date)->format('m/d/Y') : 'N/A' }}
                                    </td>
                                    <td class="text-sm">{{ $payment->invoice?->currency }}
                                        {{ number_format($payment->invoice?->amount, 2) }}</td>
                                    <td class="text-sm">{{ $payment->invoice?->currency }}
                                        {{ number_format($payment->advance_received, 2) }}</td>
                                    <td class="text-sm text-danger">
                                        @php

                                            if ($payment->status === 'paid') {
                                                $pendingAmount = 0;
                                            } else {
                                                $pendingAmount =
                                                    $payment->pending_amount - $payment->pending_factoring_fee;
                                            }
                                        @endphp
                                        {{ $payment->invoice?->currency }}
                                        {{ number_format($pendingAmount, 2) }}
                                    </td>
                                    <td class="text-sm">{{ $payment->factoring_fee }} %</td>
                                    <td class="text-sm">{{ $payment->invoice?->currency }}
                                        {{ number_format($payment->final_amount, 2) }}</td>
                                    <td class="">
                                        <a href="{{ route('client.payments.download', $payment->id) }}"><span
                                                class="badge bg-warning">
                                                <i class="fa-solid fa-download text-sm"></i>
                                            </span>
                                        </a>
                                        <a href="{{ route('client.payments.view', $payment->id) }}">
                                            <span class="badge bg-info me-3">
                                                <i class="fa fa-eye text-sm"></i>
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

        <div class="modal fade" id="paynowModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style=" overflow: hidden; border: none">
                    <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                        <img src="{{ asset('portal/assets/images/pay now.png') }}" alt="" class="w-20" />
                        <b class="mb-0 my-4 text-dark" style=" font-size: 22px; text-align: center;    font-weight: 600;">
                            Are you sure you want to pay off<br /> the remaining amount <b>$50?</b>"
                        </b>
                    </div>
                    <div style="background-color: white; width: 100%"
                        class="d-flex justify-content-center pb-3 my-4 align-items-center gap-2">
                        <p class="mb-0   btn btn-lg btn-outline-danger" style="color: #DF4861;cursor: pointer;"
                            data-bs-dismiss="modal" aria-label="Close">
                            No</p>
                        <p class="mb-0 btn btn-lg  bg-info   " style="color:#fff;cursor: pointer;" data-bs-dismiss="modal"
                            aria-label="Close">No
                        </p>
                    </div>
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
