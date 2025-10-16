@extends('layouts.portal.master')
@section('title')
    Reporting
@endsection
@section('type')
    Admin
@endsection
@section('style')
    <style>
        .badge-purple {
            background-color: #72009b81;
            color: #72009B;
        }
    </style>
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
@php
    use Carbon\Carbon;
@endphp
@section('content')
    <div class="container-fluid pb-5 ">
        <div class="row ">
            <div class="col-12">
                <div style="
                background-color: #f5f5f5;
                border-radius: 50px;
                width:fit-content;
              "
                    class=" col-12  d-flex flex-wrap p-2">
                    <button class="btn mb-0 custom-btn"
                        onclick="window.location.href = '{{ route('admin.reporting.invoices') }}'">
                        Invoices
                    </button>
                    <button class="btn mb-0" style="background-color: transparent; box-shadow: none"
                        onclick="window.location.href = '{{ route('admin.reporting.clients') }}'">
                        Clients
                    </button>
                    <button class="btn mb-0" style="background-color: transparent; box-shadow: none"
                        onclick="window.location.href = '{{ route('admin.reporting.payments') }}'">
                        Payments
                    </button>
                </div>
                <div class="card p-4 mt-3">
                    <div class="card-header p-0 d-flex flex-wrap justify-content-between align-items-center">
                        <h6 class="mb-0" style="width: fit-content;">Invoices</h6>
                        <form method="GET" action="{{ route('admin.reporting.invoices') }}"
                            class="d-flex flex-wrap align-items-center gap-2">
                            <div class="form-group mb-0 w-100 w-md-auto" style="min-width: 150px;">
                                <select name="invoice_no" class="form-select invoice-select" id="invoice-filter"
                                    onchange="this.classList.remove('placeholder')">

                                    <option value="" selected class="placeholder">All Invoices</option>
                                    @foreach ($invoiceNumbers as $invoice)
                                        <option value="{{ $invoice['text'] }}"
                                            {{ request('invoice_no') == $invoice['text'] ? 'selected' : '' }}>
                                            {{ $invoice['text'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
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
                            <a href="{{ route('admin.reporting.invoices') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Reset
                            </a>
                            <button type="button" class="btn btn-info"
                                onclick="window.location.href = '{{ route('admin.reporting.export', ['type' => 'invoice']) }}'">
                                <i class="fa-solid fa-file-import me-2"></i>Export
                            </button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="products-list">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-dark opacity-9">ID</th>
                                    <th class="text-dark opacity-9">INVOICE NO</th>
                                    <th class="text-dark opacity-9">INVOICE DATE</th>
                                    <th class="text-dark opacity-9">DUE DATE</th>
                                    <th class="text-dark opacity-9">CUSTOMER NAME</th>
                                    <th class="text-dark opacity-9">INVOICE AMOUNT</th>
                                    <th class="text-dark opacity-9">CURRENCY</th>
                                    <th class="text-dark opacity-9">STATUS</th>

                                </tr>
                            </thead>
                            <tbody>
                                @if (count($invoices) > 0)
                                    @foreach ($invoices as $key => $invoice)
                                        <tr>
                                            <td class="text-sm">{{ $key + 1 }}</td>
                                            <td class="text-sm">{{ $invoice->invoice_no }}</td>

                                            <td class="text-sm">
                                                {{ Carbon::parse($invoice->invoice_date)->format('m/d/Y') }}
                                            </td>
                                            <td class="text-sm">
                                                {{ Carbon::parse($invoice->due_date)->format('m/d/Y') }}
                                            </td>
                                            <td class="text-sm">{{ $invoice->customer_name }}</td>
                                            <td class="text-sm">{{ $invoice->currency }} {{ $invoice->amount }}</td>
                                            <td class="text-sm">{{ $invoice->currency }}</td>
                                            <td class="text-sm">
                                                @if ($invoice->status == 'pending')
                                                    <span class="badge badge-info w-md-100">Pending</span>
                                                @elseif($invoice->status == 'approved')
                                                    <span class="badge badge-warning w-md-100">Approved</span>
                                                @elseif($invoice->status == 'partially_paid')
                                                    <span class="badge badge-info w-md-100">Partially Paid</span>
                                                @elseif($invoice->status == 'paid')
                                                    <span class="badge badge-success w-md-100">Paid</span>
                                                @elseif($invoice->status == 'requested')
                                                    <span class="badge badge-purple w-md-100">Requested</span>
                                                @elseif($invoice->status == 'rejected')
                                                    <span class="badge badge-danger w-md-100">Rejected</span>
                                                @endif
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
