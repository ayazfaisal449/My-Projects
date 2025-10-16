@extends('layouts.portal.master')
@section('title')
    Reporting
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
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="settings Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Reporting</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid pb-5 ">
        <div class="row ">
            <div class="col-12">
                <div style="
                background-color: #F5F5F5;
                border-radius: 50px;
                width:fit-content;
              "
                    class=" col-12  d-flex flex-wrap p-2">
                    <button class="btn mb-0" onclick="window.location.href = '{{ route('admin.reporting.invoices') }}'"
                        style="background-color: transparent; box-shadow: none">
                        Invoices
                    </button>
                    <button class="btn mb-0 " style="background-color: transparent; box-shadow: none"
                        onclick="window.location.href = '{{ route('admin.reporting.clients') }}'">
                        Clients
                    </button>
                    <button class="btn mb-0 active custom-btn" style="background-color: transparent; box-shadow: none"
                        onclick="window.location.href = '{{ route('admin.reporting.payments') }}'">
                        Payments
                    </button>
                </div>
                <div class="card p-4 mt-3">
                    <div class="card-header p-0 d-flex flex-wrap justify-content-between align-items-center">
                        <h6 class="mb-0" style="width: fit-content;">Invoices</h6>
                        <form method="GET" action="{{ route('admin.reporting.payments') }}"
                            class="d-flex flex-wrap align-items-center gap-2">

                            <div class="dob-input-wrapper w-100 w-md-auto" style="min-width: 150px;">
                                <img src="{{ asset('portal/assets/images/filter.png') }}" alt="icon" />
                                <span class="dob-label">Date</span>
                                <input type="date" name="date" id="date-filter" value="{{ request('date') }}"
                                    style="width: 76px;" />
                                <img src="{{ asset('portal/assets/images/calendar.png') }}" alt="calendar"
                                    class="calendar-icon" onclick="document.getElementById('date-filter').showPicker()" />
                            </div>
                            <button type="submit" class="btn btn-primary filter-btn">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                            <a href="{{ route('admin.reporting.payments') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Reset
                            </a>
                            <button type="button" class="btn btn-info"
                                onclick="window.location.href = '{{ route('admin.reporting.export', ['type' => 'payment']) }}'">
                                <i class="fa-solid fa-file-import me-2"></i>Export
                            </button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="products-list">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-dark opacity-9">ID</th>
                                    <th class="text-dark opacity-9">INVOICE</th>
                                    <th class="text-dark opacity-9">CLIENT</th>
                                    <th class="text-dark opacity-9">ADVANCE PAYMENT</th>
                                    <th class="text-dark opacity-9">FACTORING FEE</th>
                                    <th class="text-dark opacity-9">REMAINING BALANCE</th>
                                    <th class="text-dark opacity-9">FINAL PAYMENT</th>
                                    <th class="text-dark opacity-9">TOTAL FEES</th>
                                    <th class="text-dark opacity-9">STATUS</th>
                                    <th class="text-dark opacity-9">PAYMENT DATE</th>
                                    <th class="text-dark opacity-9">CUSTOMER PAYMENT DATE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($payments->isEmpty())
                                    <tr>
                                        <td colspan="11" class="text-center">No payments found.</td>
                                    </tr>
                                @else
                                    @foreach ($payments as $payment)
                                        @php
                                            $totalFees = ($payment->amount * $payment->factoring_fee) / 100;
                                            $remainingBalance =
                                                $payment->amount -
                                                $payment->advance_received -
                                                $payment->final_amount -
                                                $totalFees;

                                            // Format dates with Carbon
                                            $paymentDate = $payment->payment_date
                                                ? Carbon\Carbon::parse($payment->payment_date)->format('m/d/Y')
                                                : 'N/A';
                                            $customerPaymentDate = $payment->customer_payment_date
                                                ? Carbon\Carbon::parse($payment->customer_payment_date)->format('m/d/Y')
                                                : 'N/A';
                                        @endphp
                                        <tr>
                                            <td class="text-sm">{{ $loop->iteration }}</td>
                                            <td class="text-sm">{{ $payment->invoice_no ?? 'N/A' }}</td>
                                            <td class="text-sm">{{ $payment->first_name }} {{ $payment->last_name }}</td>
                                            <td class="text-sm">
                                                {{ $payment->currency }}{{ number_format($payment->advance_received, 2) }}
                                            </td>
                                            <td class="text-sm">
                                                {{ $payment->currency }}{{ number_format($payment->factoring_fee, 2) }}
                                            </td>
                                            <td class="text-sm">
                                                {{ $payment->currency }}{{ number_format($remainingBalance, 2) }}</td>
                                            <td class="text-sm">
                                                {{ $payment->currency }}{{ number_format($payment->final_amount, 2) }}
                                            </td>
                                            <td class="text-sm">{{ $payment->currency }}{{ number_format($totalFees, 2) }}
                                            </td>
                                            <td class="text-sm">
                                                <span
                                                    class="badge badge-{{ $payment->status == 'paid' ? 'success' : 'danger' }} w-100">
                                                    {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                                                </span>
                                            </td>
                                            <td class="text-sm">{{ $paymentDate }}</td>
                                            <td class="text-sm">{{ $customerPaymentDate }}</td>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                        </table>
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

    <script>
        if (document.querySelector('.datetimepicker')) {
            flatpickr('.datetimepicker', {
                allowInput: true
            }); // flatpickr
        }
    </script>
@endsection
