@extends('layouts.portal.master')
@section('title')
    Payments
@endsection
@section('type')
    Admin
@endsection
@section('style')
    <style>
        #paynowModal .modal-dialog {
            max-width: 400px;
            /* Example size */
        }

        /* Optional: If you want to adjust the content area */
        #paynowModal .modal-body {
            max-height: 60vh;
            /* 60% of viewport height */
            overflow-y: auto;
            /* Add scroll if content overflows */
        }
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
                            <th class="text-dark opacity-9">BROKER CODE</th>
                            <th class="text-dark opacity-9">INVOICE NO</th>
                            <th class="text-dark opacity-9">INVOICE DATE</th>
                            <th class="text-dark opacity-9">INVOICE AMOUNT</th>
                            <th class="text-dark opacity-9">ADVANCE RECEIVED</th>
                            <th class="text-dark opacity-9">PENDING AMOUNT</th>
                            <th class="text-dark opacity-9">FACTORING FEE</th>
                            <th class="text-dark opacity-9">FINAL PAYMENT AMOUNT</th>
                            <th class="text-dark opacity-9">REQUEST STATUS</th>
                            <th class="text-dark opacity-9">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($payments->isEmpty())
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
                                        {{ $payment->invoice?->currency }}
                                        {{ number_format($payment->pendingAmountToPay, 2) }}
                                    </td>
                                    <td class="text-sm">{{ $payment->factoring_fee }} %</td>
                                    <td class="text-sm">
                                        {{ $payment->invoice?->currency }}{{ number_format($payment->final_amount, 2) }}
                                    </td>
                                    <td class="text-sm">
                                        <span
                                            class="badge badge-{{ $payment->badgeClass }} w-md-100">{{ ucfirst(str_replace('_', ' ', $payment->status)) }}</span>
                                    </td>
                                    <td class="text-sm">
                                        <a href="{{ route('admin.payments.download', $payment->id) }}">
                                            <span class="badge bg-warning">
                                                <i class="fa-solid fa-download text-sm"></i>
                                            </span>
                                        </a>
                                        <a href="{{ route('admin.payments.view', $payment->id) }}">
                                            <span class="badge bg-info me-3">
                                                <i class="fa fa-eye text-sm"></i>
                                            </span>
                                        </a>
                                        @if ($payment->status == 'unpaid' || ($payment->status == 'partially_paid' && $payment->pendingAmountToPay > 0))
                                            <p class="btn btn-sm my-2 btn-outline-info" style="cursor: pointer;"
                                                data-bs-toggle="modal" data-payment-id="{{ $payment->id }}"
                                                data-pending-amount="{{ $payment->invoice->currency }}{{ $payment->pendingAmountToPay }}"
                                                data-invoice-id="{{ $payment->invoice?->id }}"
                                                data-bs-target="#paynowModal">
                                                PAY NOW
                                            </p>
                                        @endif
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
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                        <img src="{{ asset('portal/assets/images/pay now.png') }}" alt="" class="w-20" />
                        <b class="mb-0 my-4 text-dark" style="font-size: 22px; text-align: center; font-weight: 600;">
                            Are you sure you want to pay off<br /> the remaining amount <span id="pending-amount"></span>?
                        </b>

                        <div class="form-group w-100 px-4 mt-3">
                            <label for="customer_payment_date" class="form-label">Payment Date</label>
                            <input type="date" class="form-control" id="customer_payment_date"
                                name="customer_payment_date" value="{{ now()->format('Y-m-d') }}"
                                max="{{ now()->format('Y-m-d') }}">
                            <small class="text-muted">Select the date when customer payment was made</small>
                        </div>
                    </div>
                    <div style="background-color: white; width: 100%"
                        class="d-flex justify-content-center pb-3 my-4 align-items-center gap-2">
                        <button class="btn btn-lg btn-outline-danger" style="color: #DF4861; cursor: pointer;"
                            data-bs-dismiss="modal" aria-label="Close">
                            No
                        </button>
                        <button id="confirmPaymentBtn" class="btn btn-lg bg-info" style="color:#fff; cursor: pointer;">
                            Yes
                        </button>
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
    </script>
    <script>
        $(document).ready(function() {
            // Set up modal data when shown
            $("#paynowModal").on("show.bs.modal", function(event) {
                var button = $(event.relatedTarget);
                var pendingAmount = button.data("pending-amount");
                var invoiceId = button.data("invoice-id");

                $("#pending-amount").text(pendingAmount);
                $("#confirmPaymentBtn").data("invoice-id", invoiceId);
            });

            // Handle payment confirmation
            $("#confirmPaymentBtn").click(function() {
                var invoiceId = $(this).data("invoice-id");
                var paymentDate = $("#customer_payment_date").val();

                if (!paymentDate) {
                    Toaster.show("Please select a payment date", {
                        type: "danger",
                        title: `<strong>Error!</strong>`,
                        icon: `<i class="fa fa-exclamation-triangle"></i>`,
                        duration: 5000,
                        dismissible: true,
                    });

                    return;
                }

                // Disable button during processing
                $(this)
                    .prop("disabled", true)
                    .html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...'
                    );

                $.ajax({
                    url: '{{ route('admin.payments.process.payment') }}',
                    method: "POST",
                    data: {
                        invoice_id: invoiceId,
                        final_amount: parseFloat(
                            $("#pending-amount")
                            .text()
                            .replace(/[^0-9.]/g, "")
                        ),
                        factoring_fee: 0, // Adjust as needed
                        customer_payment_date: paymentDate,
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success message and reload page

                            Toaster.show(response.message, {
                                type: "success",
                                title: `<strong>Success!</strong>`,
                                icon: `<i class="fa fa-check"></i>`,
                                duration: 1500,
                                dismissible: true,
                                onHide: () => {
                                    window.location.reload();
                                },
                            });
                        } else {
                            Toaster.show(response.message, {
                                type: "error",
                                title: `<strong>Error!</strong>`,
                                icon: `<i class="fa fa-exclamation-triangle"></i>`,
                                duration: 5000,
                                dismissible: true,
                            });
                            $("#confirmPaymentBtn").prop("disabled", false).text("Yes");
                        }
                    },
                    error: function(xhr) {
                        var errorMessage = xhr.responseJSON?.message || "An error occurred";
                        Toaster.show(errorMessage, {
                            type: "error",
                            title: `<strong>Error!</strong>`,
                            icon: `<i class="fa fa-exclamation-triangle"></i>`,
                            duration: 5000,
                            dismissible: true,
                        });
                        $("#confirmPaymentBtn").prop("disabled", false).text("Yes");
                    },
                });
            });
        });
    </script>
@endsection
