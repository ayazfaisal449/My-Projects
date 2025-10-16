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
        <div class="card p-3">
            <img src="{{ asset('portal/assets/images/welcome-bg.png') }}" alt="" />
            <div class="d-flex justify-content-center" style="margin-top: -60px">
                <div class="card" style="width: 95%; border: 1px solid #e7e7e7">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                            <div class="d-flex gap-2">
                                <img src="{{ asset('portal/assets/images/team-2.jpg') }}" alt="" style="width: 80x; height: 80px; border-radius: 8px" />
                                <div>
                                    <h4 class="d-flex gap-2 flex-wrap align-items-center mb-0">
                                        {{ @$payment->booking->contact_name ?? '' }}
                                    </h4>
                                    <p class="mb-0" style="color: #eec447">Customer</p>
                                    <p class="mb-0" style="color: #F5222D">${{ $total_amount }}</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-start">
                                <button class="btn {{ $payment->status == 'Confirmed' ? 'disabled' : 'change-payment-status' }}" data-action-url="{{ route('supplier.payments.confirm.payment') }}" data-status="Confirmed"
                                    data-id={{ Crypt::encrypt($payment->id) }} style="background-color: #2e924c; color: white">
                                    CONFIRMED
                                </button>
                                <button class="btn {{ $payment->status == 'Not Confirmed' ? 'disabled' : 'change-payment-status' }}" data-action-url="{{ route('supplier.payments.confirm.payment') }}" data-status="Not Confirmed"
                                    data-id={{ Crypt::encrypt($payment->id) }} style="background-color: #2e5492; color: white">
                                    NOT CONFIRM
                                </button>
                            </div>
                        </div>
                        <div class="card-body px-0">
                            <div class="container-fluid px-0">
                                @foreach ($payment->booking->persons as $person)
                                    <br>
                                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                        <h6 class="mb-0">{{ $person->person_name ?? '' }}</h6>
                                        <p class="mb-0" style="color: #2e5492">Passenger {{ $loop->index + 1 }}</p>
                                    </div>
                                    <div style="width: 100%; height: 1px; background-color: rgba(151, 151, 151, 0.4); margin: 16px 0;"></div>
                                    <div class="row">
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">Email:</h6>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <p class="mb-0"> {{ @$booking_service->booking->contact_email ?? '' }}</p>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">Contact no:</h6>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <p class="mb-0"> {{ @$booking_service->booking->contact_no ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">DOB:</h6>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <p class="mb-0">{{ Carbon\Carbon::parse($person->person_dob)->format('d/m/Y') ?? '-' }}</p>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">Passport no:</h6>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <p class="mb-0">{{ $person->person_passport_no ?? '-' }}</p>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-4">
                                    <h6 class="mb-0">Client Information</h6>
                                    <div class="d-flex gap-2 align-items-start">
                                        <img src="{{ asset('portal/assets/images/location-yellow.png') }}" alt="" />
                                        <p class="mb-0">-</p>
                                    </div>
                                </div>
                                <div style="width: 100%; height: 1px; background-color: rgba(151, 151, 151, 0.4); margin: 16px 0; ">
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Number of Clients:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ $payment->booking->persons->count() }}</p>
                                    </div>
                                    @foreach ($payment->booking->persons as $person)
                                        <div class="row mt-2">
                                            <div class="col-12 col-md-3">
                                                <h6 class="mb-0">Client {{ $loop->index + 1 }}:</h6>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <p class="mb-0">{{ $person->person_name ?? '' }}</p>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <h6 class="mb-0">Passport Details:</h6>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <p class="mb-0">{{ $person->person_passport_no ?? '-' }}</p>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <h6 class="mb-0">DOB:</h6>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <p class="mb-0">{{ Carbon\Carbon::parse($person->person_dob)->format('d/m/Y') ?? '-' }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-4">
                                    <h6 class="mb-0">Booking Information</h6>
                                </div>
                                <div style="width: 100%; height: 1px; background-color: rgba(151, 151, 151, 0.4); margin: 16px 0; ">
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Booking Creator:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ $payment->booking->addedBy->name ?? '' }}</p>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Responsible Collaborator:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ $payment->booking->contact_name ?? '' }}</p>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-4">
                                    <h6 class="mb-0">Services Details</h6>
                                </div>
                                <div style="width: 100%; height: 1px; background-color: rgba(151, 151, 151, 0.4); margin: 16px 0; ">
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Services:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        @foreach ($payment->booking->bookingServices as $services)
                                            <p class="mb-0 d-inline-block p-2" style="border: 1px solid #d2d6da; border-radius: 8px">
                                                {{ $services->service->service_name ?? '' }}
                                            </p>
                                        @endforeach
                                    </div>
                                </div>
                                @foreach ($payment->booking->bookingServices as $key => $services)
                                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-4">
                                        <h6 class="mb-0">Service {{ $loop->iteration }}</h6>
                                        <p class="mb-0" style="color: #2e5492">
                                            {{ \Carbon\Carbon::parse($services->service_start_date)->format('d/m/Y') ?? '' }} - {{ \Carbon\Carbon::parse($services->service_time)->format('h:i A') ?? '' }}
                                        </p>
                                    </div>
                                    <div style="width: 100%; height: 1px; background-color: rgba(151, 151, 151, 0.4); margin: 16px 0; ">
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">Service:</h6>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <p class="mb-0">
                                                {{-- SSA - Trf IN - 02 pax' s Sedan WITHOUT GUIDE day (from
                                                07:00 to 20:00) (Other States) --}}
                                                {{ $services->service->service_name ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">Service Schedule:</h6>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <p class="mb-0">-</p>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">Cost:</h6>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <p class="mb-0">${{ $services->service->total_amount ?? '' }}</p>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">Booking Notes:</h6>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            @foreach ($payment->booking->serviceNotes as $notes)
                                                <p class="mb-0">{{ $notes->notes ?? '' }}<br></p>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12 col-md-3">
                                            <h6 class="mb-0">Service Provider Notes:</h6>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            @foreach ($payment->booking->serviceProviderNotes as $notes)
                                                <p class="mb-0">{{ $notes->notes ?? '' }}<br></p>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.change-payment-status', function(e) {
                e.preventDefault();

                const paymentId = $(this).data('id');
                const status = $(this).data('status');
                const actionURL = $(this).data('action-url');
                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                const processData = {
                    id: paymentId,
                    status: status,
                    _token: csrfToken
                };

                $.ajax({
                    url: actionURL,
                    type: 'POST',
                    data: processData,
                    success: function(response) {
                        $.notify({
                            title: 'Success!',
                            message: '<br>' + (response.message),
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

                        setTimeout(function() {
                            if (response.redirect_url) {
                                window.location.href = response.redirect_url;
                            }
                        }, 1000);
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

        });
    </script>
@endsection
