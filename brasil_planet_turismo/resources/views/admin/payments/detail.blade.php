<div class="modal-content">
    <div class="modal-header d-flex justify-content-between align-items-center">
        <h5 class="modal-title" id="addContentModalLabel">Confirm Payment</h5>
        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
    </div>
    <div class="modal-body" data-remaining-amount="{{ $remaining_amount }}">
        <h6>Payment Details</h6>
        <div class="container-fluid px-0">
            <div class="row">
                <div class="col-12 col-md-3">
                    <div class="d-flex gap-2">
                        <h6 class="mb-0">Total:</h6>
                        <p class="mb-0">${{ number_format($total_amount, 2) }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="d-flex gap-2">
                        <h6 class="mb-0">Paid:</h6>
                        <p class="mb-0">${{ number_format($paid_amount, 2) }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="d-flex gap-2">
                        <h6 class="mb-0">Remaining:</h6>
                        <p class="mb-0">${{ number_format($remaining_amount, 2) }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="d-flex gap-2">
                        <h6 class="mb-0">Upcoming:</h6>
                        <p class="mb-0">${{ number_format($upcoming_amount, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="d-flex flex-column flex-md-row gap-2 align-items-start">
                    <h6 class="mb-0 col-md-auto">Service Summary:</h6>
                    <p class="mb-0 col">
                        @foreach ($payment->booking->bookingServices as $booking_service)
                            {{ $booking_service->service->service_name }}<br>
                            @if ($booking_service->service->type == 'Car')
                                {{ $booking_service->service->carType->name }}
                            @endif
                            ${{ $booking_service->price }}
                            @if ($booking_service->extra_charges)
                                + (Extra Charges: ${{ $booking_service->extra_charges }})
                            @endif
                            <br>
                        @endforeach
                    </p>
                </div>
            </div>

            <h6>Bank Details</h6>
            @foreach ($payment->booking->payments as $pay)
                @if ($pay->payment_method == 'Bank')
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="d-flex gap-2 flex-wrap">
                                <h6 class="mb-0">Bank Name:</h6>
                                <p class="mb-0">{{ $pay->payment_bank_name }}</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="d-flex gap-2 flex-wrap">
                                <h6 class="mb-0">Account No:</h6>
                                <p class="mb-0">{{ $pay->payment_account_no }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
            <div class="row">
                <div class="d-flex flex-column flex-md-row gap-2 align-items-start mt-3">
                    <h6 class="mb-0 col-md-auto">Remarks:</h6>
                    <p class="mb-0 col">-</p>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <h6 class="mb-0">PAYMENT Details</h6>
                <p class="mb-0" style="color: #2E5492;">
                    Installments: {{ count($payment->booking->payments) }}
                </p>
            </div>

            @foreach ($payment->booking->payments as $pay)
                <div class="row mt-3">
                    <div class="col-12 col-md-3">
                        {{ \Carbon\Carbon::parse($pay->payment_date)->format('d/m/Y') }}
                    </div>
                    <div class="col-12 col-md-2">
                        ${{ $pay->payment_amount_received }}
                    </div>
                    <div class="col-12 col-md-3">
                        @if ($pay->payment_method == 'Bank')
                            {{ $pay->payment_bank_name }}
                        @else
                            {{ $pay->payment_method }}
                        @endif
                    </div>
                    <div class="col-12 col-md-2">
                        <div class="custom-status custom-{{ $pay->payment_status == 'Paid' ? 'green' : 'purple' }}-status">
                            {{ $pay->payment_status }}
                        </div>
                    </div>
                    @if ($pay->payment_status == 'Pending')
                        <div class="col-12 col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-success change-payment-status" title="Confirm Payment" data-id="{{ Crypt::encrypt($pay->id) }}" data-action-url="{{ route('admin.payments.confirm.payment') }}">
                                <i class="fa fa-check"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach

            @if ($remaining_amount != 0)
                <div class="row mt-3">
                    <div class="col-12">
                        <label class="form-label">Payment Amount <span style="color: #F94343;">*</span></label>
                        <input type="number" class="form-control" id="add-new-payment" placeholder="Enter Payment Amount" />
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="modal-footer" style="border-top: 0">
        @if ($remaining_amount != 0)
            <button type="button" class="btn savePayment-btn" style="background-color: #2e5492; color: white" data-remaining-amount="{{ $remaining_amount }}" data-total-amount="{{ $total_amount }}"
                data-action-url="{{ route('admin.payments.new.store') }}" data-booking-id="{{ Crypt::encrypt($payment->booking->id) }}">
                ADD NEW PAYMENT
                <div id="addNewPayment-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status" style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                    <span class="sr-only">Loading...</span>
                </div>
            </button>
        @endif
    </div>
</div>
