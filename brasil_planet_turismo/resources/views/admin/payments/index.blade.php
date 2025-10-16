@extends('layout.portal.master')
@section('title')
    Payments
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Payments
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/payments-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.payments.index') }}">Payments</a></li>
        </ol>
        <h6 class="mt-0">Payments</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                            <h5 class="mb-0">Payments</h5>

                            <div class="d-flex flex-column flex-md-row gap-2 w-100 w-md-auto">
                                <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1">
                                    {{-- <div class="form-group mb-0 w-100 w-md-auto">
                                        <select class="form-select" style="min-width: 150px;">
                                            <option>Select Suppliers</option>
                                            <option>Suppliers 1</option>
                                            <option>Suppliers 2</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-0 w-100 w-md-auto">
                                        <select class="form-select" style="min-width: 150px;">
                                            <option>Select Date</option>
                                            <option>Date 1</option>
                                            <option>Date 2</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-0 w-100 w-md-auto">
                                        <select class="form-select" style="min-width: 150px;">
                                            <option>Select Client</option>
                                            <option>Client 1</option>
                                            <option>Client 2</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-0 w-100 w-md-auto">
                                        <select class="form-select" style="min-width: 150px;">
                                            <option>Select Hotel</option>
                                            <option>Hotel 1</option>
                                            <option>Hotel 2</option>
                                        </select>
                                    </div> --}}
                                    <div class="form-group mb-0 w-100 w-md-auto">
                                        <select class="form-select" id="statusFilterDropdown" style="min-width: 150px;">
                                            <option value="">All Statuses</option>
                                            <option value="Confirmed">Confirmed</option>
                                            <option value="Not Confirmed">Not Confirmed</option>
                                            <option value="Rejected">Rejected</option>
                                            <option value="UpComing">UpComing</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="d-flex flex-column flex-md-row gap-2">
                                    <div class="input-group w-100 w-md-auto">
                                        <span class="input-group-text">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="text" id="paymentSearchBox" class="form-control" placeholder="Search">
                                    </div>
                                    <a href="{{ route('admin.random.payments.index') }}" class="btn mb-0 w-100 w-md-auto text-nowrap" style="background-color: #2e5492; color: white">
                                        RANDOM PAYMENTS
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="payments-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            ID
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            CLIENT NAME
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            HOTEL/SUPPLIER NAME
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            PAYMENT DATE
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            BANK ACCOUNT
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            REMARKS
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            PAYMENT
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            ACTION
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payments as $payment)
                                        <tr data-status="{{ $payment->status }}">
                                            <td class="text-sm font-weight-normal">{{ $loop->iteration }}</td>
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
                                            <td class="text-sm font-weight-normal">{{ $payment->payment_date }}</td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($payment->payment_method == 'Bank')
                                                    {{ $payment->payment_account_no }}
                                                @else
                                                    {{ $payment->payment_method }}
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">-</td>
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
                                                    <a href="{{ route('admin.payments.detail', Crypt::encrypt($payment->id)) }}" class="view-payment-detail-btn"><img src="{{ asset('portal/assets/images/view-icon.png') }}" alt="View Details"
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
    </div>

    <!-- TODO: MODALS  -->
    <div class="modal fade" id="viewPaymentModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div id="viewPayment-loader" class="modal-body text-center py-5 d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Loading payment details...</p>
                </div>
                <div id="viewPayment-content"></div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '.view-payment-detail-btn', function(e) {
                e.preventDefault();

                var url = $(this).attr('href');
                var $modal = $('#viewPaymentModal');
                var $loader = $('#viewPayment-loader');
                var $content = $('#viewPayment-content');

                $modal.data('trigger-button', $(this));

                $loader.removeClass('d-none');
                $content.empty();
                $modal.modal('show');

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        $loader.addClass('d-none');
                        $content.html(response.html);
                    },
                    error: function(xhr, status, error) {
                        $loader.addClass('d-none');
                        $content.html(`
                        <div class="modal-header">
                            <h5 class="modal-title">Error</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            <p>Could not load payment details. Please try again later.</p>
                            ${xhr.status ? `<p class="mb-0">Status: ${xhr.status} ${error || xhr.statusText}</p>` : ''}
                        </div>
                    `);
                    }
                });
            });

            $(document).on('click', '.change-payment-status', function(e) {
                e.preventDefault();

                const paymentId = $(this).data('id');
                const actionURL = $(this).data('action-url');
                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                const processData = {
                    id: paymentId,
                    _token: csrfToken
                };

                $.ajax({
                    url: actionURL,
                    type: 'POST',
                    data: processData,
                    success: function(response) {
                        $.notify({
                            title: 'Success!',
                            message: '<br>' + (response.message || 'Payment Confirmed Successfully.'),
                            icon: 'fa fa-check',
                        }, {
                            type: 'success',
                            z_index: 2000,
                            animate: {
                                enter: 'animated bounceInDown',
                                exit: 'animated bounceOutUp'
                            },
                            template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                        <span data-notify="icon"></span>
                                        <span data-notify="title" style="color: white;">{1}</span>
                                        <span data-notify="message" style="color: white;">{2}</span></div>
                                    `
                        });

                        var $modal = $('#viewPaymentModal');
                        var $triggerButton = $modal.data('trigger-button');

                        if ($triggerButton && $triggerButton.length) {
                            $modal.one('hidden.bs.modal', function() {
                                $triggerButton.click();
                            }).modal('hide');
                        } else {
                            console.error('Original trigger button for modal not found. Closing modal.');
                            $modal.modal('hide');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error confirming payment:', xhr.responseText);
                        let errorMessage = 'Error confirming payment. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        alert(errorMessage);
                    }
                });
            });

            $(document).on('click', '.savePayment-btn', function(e) {
                e.preventDefault();

                const $button = $(this);
                const actionURL = $button.data('action-url');
                const bookingId = $button.data('booking-id');
                const $paymentAmountInput = $('#add-new-payment');
                const paymentAmountStr = $paymentAmountInput.val().trim();
                const $loader = $('#addNewPayment-loader');
                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                // Retrieve remaining amount from the button's data attribute
                const remainingAmount = parseFloat($button.data('remaining-amount'));

                if (paymentAmountStr === "") {
                    alert('Please enter a payment amount.');
                    $paymentAmountInput.focus();
                    return;
                }

                const paymentAmount = parseFloat(paymentAmountStr);

                if (isNaN(paymentAmount)) {
                    alert('Please enter a valid number for the payment amount.');
                    $paymentAmountInput.focus();
                    return;
                }

                if (paymentAmount > remainingAmount) {
                    alert(`Payment amount cannot exceed the remaining amount of $${remainingAmount}.`);
                    $paymentAmountInput.focus();
                    return;
                }

                const processData = {
                    booking_id: bookingId,
                    amount: paymentAmount,
                    _token: csrfToken
                };

                $loader.removeClass('d-none');
                $button.prop('disabled', true);

                $.ajax({
                    url: actionURL,
                    type: 'POST',
                    data: processData,
                    success: function(response) {
                        $.notify({
                            title: 'Success!',
                            message: '<br>' + (response.message || 'New payment added successfully.'),
                            icon: 'fa fa-check',
                        }, {
                            type: 'success',
                            z_index: 2000
                        });

                        var $modal = $('#viewPaymentModal');
                        var $triggerButton = $modal.data('trigger-button');
                        if ($triggerButton && $triggerButton.length) {
                            $modal.one('hidden.bs.modal', function() {
                                $triggerButton.click();
                            }).modal('hide');
                        } else {
                            $modal.modal('hide');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Error adding new payment. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        alert(errorMessage);
                    },
                    complete: function() {
                        $loader.addClass('d-none');
                        $button.prop('disabled', false);
                    }
                });
            });
        });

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
