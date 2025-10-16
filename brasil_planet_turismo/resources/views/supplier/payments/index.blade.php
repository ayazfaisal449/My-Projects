@extends('layout.portal.master')
@section('title')
    Payments
@endsection
@section('type')
    Supplier
@endsection
@section('page')
    Payments
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/payments-grey-icon.png') }}" alt="Payments Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('supplier.payments.index') }}">Payments</a></li>
        </ol>
        <h6 class="mt-0">Payments</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row g-3">

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" onclick="toggleCard(this, 'custom-confirmed-table')">
                    <div class="card-body p-3">
                        <p class="text-sm mb-5 text-capitalize font-weight-bold">
                            Confirmed Payments
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0">
                                        10
                                        <span class="text-success text-sm font-weight-bolder">+3%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 48px; height: 48px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/payments-white-icon.png') }}" alt="Confirmed Services" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" onclick="toggleCard(this, 'custom-upcoming-table')">
                    <div class="card-body p-3">
                        <p class="text-sm mb-5 text-capitalize font-weight-bold">
                            Upcoming Payments
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0">
                                        65
                                        <span class="text-success text-sm font-weight-bolder">+55%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 48px; height: 48px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/payments-white-icon.png') }}" alt="Upcoming Services" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="mb-0 col-12 col-md-3">Payments</h5>
                    <div class="d-flex flex-wrap justify-content-end align-items-center col-12 col-md-9 gap-2">
                        {{-- <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 180px">
                            <select class="form-select">
                                <option>Date</option>
                                <option>Date 1</option>
                                <option>Date 2</option>
                                <option>Date 3</option>
                                <option>Date 4</option>
                            </select>
                        </div>
                        <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 180px">
                            <select class="form-select">
                                <option>Services</option>
                                <option>Service 1</option>
                                <option>Service 2</option>
                                <option>Service 3</option>
                                <option>Service 4</option>
                            </select>
                        </div> --}}
                        <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 150px">
                            <select class="form-select">
                                <option>Status</option>
                                <option>All</option>
                                <option>Confirmed</option>
                                <option>Pending</option>
                            </select>
                        </div>
                        <div class="input-group me-2 w-100 w-md-auto">
                            <span class="input-group-text" id="basic-addon1">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="paymentSearchBox" class="form-control" placeholder="Search">
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header custom-confirmed-table" style="overflow-y: hidden; height: 500px">
                        <table class="table table-flush" id="payments-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        SERVICE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CUSTOMER <br />
                                        NAME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        COST
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        NOTES FOR <br> SUPPLIER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        NOTES FOR <br> BRASIL PLANET
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PAYMENT STATUS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ACTION
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payments as $payment)
                                    <tr data-status="{{ $payment->status }}">
                                        <td class="text-sm font-weight-normal">{{ $payment->payment_date }}</td>
                                        <td class="text-sm font-weight-normal">-</td>
                                        <td class="text-sm font-weight-normal">
                                            <div style="display: flex; align-items: center; position: relative; ">
                                                <img src="{{ asset('portal/assets/images/team-2.jpg') }}" class="avatar avatar-md rounded" style="width: 32px; height: 32px; margin-left: -10px; position: relative; z-index: 2; " alt="Profile" />
                                                <span style="font-weight: bold" class="ms-2">{{ optional($payment->booking)->contact_name ?? '' }}</span>
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @php
                                                foreach ($payment->booking->bookingServices as $service) {
                                                    echo @$service->supplier->user->name . '<br>' ?? '';
                                                }
                                            @endphp
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @php
                                                foreach ($payment->booking->bookingServices as $services) {
                                                    echo $services->total_amount;
                                                }
                                            @endphp
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @php
                                                foreach ($payment->booking->serviceProviderNotes as $notes) {
                                                    echo $notes->notes . '<br>' ?? '';
                                                }
                                            @endphp
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @php
                                                foreach ($payment->booking->serviceNotes as $notes) {
                                                    echo $notes->notes . '<br>' ?? '';
                                                }
                                            @endphp
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @if ($payment->status == 'Confirmed')
                                                <div class="custom-status custom-green-status text-xs">Confirmed</div>
                                            @elseif($payment->status == 'Not Confirmed')
                                                <div class="custom-status custom-purple-status text-xs">Not Confirmed</div>
                                            @else
                                                <div class="custom-status custom-grey-status text-xs">{{ $payment->status ?: 'N/A' }}</div>
                                            @endif
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <a href="{{ route('supplier.payments.details', Crypt::encrypt($payment->id)) }}" class="view-payment-detail-btn"><img src="{{ asset('portal/assets/images/view-icon.png') }}" alt="View Details"
                                                        class="cursor-pointer" />
                                                </a>
                                            </div>
                                        </td>
                                @endforeach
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
        document.addEventListener("DOMContentLoaded", function() {
            const paymentsTable = new simpleDatatables.DataTable("#payments-table", {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                labels: {
                    placeholder: "Searching...",
                    perPage: "{select} entries per page",
                    noRows: `<div style="text-align: center;">
                        <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `,
                    info: "Showing {start} to {end} of {rows} entries"
                }
            });

            const searchInput = document.getElementById('paymentSearchBox');
            if (searchInput && paymentsTable) {
                searchInput.addEventListener('input', function(e) {
                    paymentsTable.search(e.target.value);
                });
            }

            const statusFilterDropdown = document.getElementById('statusFilterDropdown');
            if (statusFilterDropdown && paymentsTable) {
                statusFilterDropdown.addEventListener('change', function(e) {
                    const selectedStatus = e.target.value.toLowerCase();
                    filterPaymentsByStatus(selectedStatus);
                });
            }

            function filterPaymentsByStatus(status) {
                const tableRows = document.querySelectorAll('#payments-table tbody tr');
                tableRows.forEach(row => {
                    const rowStatusAttr = row.getAttribute('data-status');
                    const rowStatus = rowStatusAttr ? rowStatusAttr.toLowerCase() : '';

                    if (status === "" || rowStatus === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });

                paymentsTable.search(searchInput.value || '');
            }

            if (statusFilterDropdown) {
                filterPaymentsByStatus(statusFilterDropdown.value.toLowerCase());
            }
        });
    </script>
@endsection
