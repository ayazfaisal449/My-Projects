@extends('layout.portal.master')
@section('title')
    Service Detials
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Service Detials
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/service-grey-icon.png') }}" alt="Service Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('supplier.service.index') }}">Service</a></li>
        </ol>
        <h6 class="mt-0">Service</h6>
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
                                    <h4 class="d-flex gap-2 flex-wrap align-items-center">
                                        {{ @$booking_service->booking->contact_name ?? '' }}
                                    </h4>
                                    <p class="mb-0" style="color: #eec447">Customer</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-start">
                                <button class="btn {{ $booking_service->status == 'Confirmed' ? 'disabled' : 'change-status' }} " data-action-url="{{ route('supplier.booking.service.status') }}" data-status="Confirmed"
                                    style="background-color: #2e924c; color: white">
                                    ACCEPT
                                </button>
                                <button class="btn {{ $booking_service->status == 'Rejected' ? 'disabled' : 'change-status' }} " data-action-url="{{ route('supplier.booking.service.status') }}" data-status="Rejected"
                                    style="background-color: #cf5151; color: white">
                                    REJECT
                                </button>
                                <button class="btn {{ $booking_service->status == 'Not Confirmed' ? 'disabled' : 'change-status' }} " data-action-url="{{ route('supplier.booking.service.status') }}" data-status="Not Confirmed"
                                    style="background-color: #2e5492; color: white">
                                    NOT CONFIRM
                                </button>
                            </div>
                        </div>
                        <div class="card-body px-0">
                            <div class="container-fluid px-0">
                                @foreach ($booking_service->booking->persons as $person)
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
                                        <p class="mb-0">{{ $booking_service->number_of_person }}</p>
                                    </div>
                                </div>
                                @foreach ($booking_service->booking->persons as $person)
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
                                        <p class="mb-0">{{ $booking_service->booking->addedBy->name ?? '' }}</p>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Responsible Collaborator:</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-0">{{ $booking_service->booking->contact_name ?? '' }}</p>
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
                                        {{-- @foreach ($booking_service->service as $service) --}}
                                        <p class="mb-0 d-inline-block p-2" style="border: 1px solid #d2d6da; border-radius: 8px">
                                            {{ $booking_service->service->service_name ?? '' }}
                                        </p>
                                        {{-- @endforeach --}}
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-4">
                                    <h6 class="mb-0">{{ $booking_service->service->service_name ?? '' }}</h6>
                                    <p class="mb-0" style="color: #2e5492">
                                        {{ \Carbon\Carbon::parse($booking_service->service_start_date)->format('d/m/Y') ?? '' }} - {{ \Carbon\Carbon::parse($booking_service->service_time)->format('h:i A') ?? '' }}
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
                                            {{ $booking_service->service->service_name }}
                                            @php
                                                if ($booking_service->booking->tour_operator_id) {
                                                    $tourOperator = 'With Tour Operator - ' . $booking_service->booking->tourOperator->name;
                                                } else {
                                                    $tourOperator = 'Without Tour Operator';
                                                }
                                                echo $tourOperator . '<br>';
                                                if ($booking_service->service->type == 'Car') {
                                                    echo $carType = $booking_service->service->carType->name . '<br>';
                                                }
                                                if ($booking_service->service->belonging_state_id) {
                                                    echo 'In <b>' . $booking_service->service->state->name . '</b> State <br>';
                                                }
                                            @endphp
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
                                        <p class="mb-0">${{ $booking_service->price }}</p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Booking Notes:</h6>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        @foreach ($booking_service->booking->serviceNotes as $remark)
                                            <p class="mb-0">{{ $remark->notes }}</p>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mb-0">Service Provider Notes:</h6>
                                    </div>
                                    <div class="col-12 col-md-9">
                                        @foreach ($booking_service->booking->serviceProviderNotes as $notes)
                                            <p class="mb-0">{{ $notes->notes }}</p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Status Change Confirmation Modal -->
    <div class="modal fade" id="statusChangeConfirmModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="statusChangeConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body p-5">
                    <div class="d-flex justify-content-center">
                        <img src="{{ asset('portal/assets/images/warning.png') }}" alt="Warning Icon" style="width: 70px; height: 70px;" />
                    </div>
                    <div class="text-center mt-3">
                        <h3 id="statusChangeModalTitle">Confirm Status Change</h3>
                        <p id="statusChangeModalText">Are you sure you want to proceed with this status change?</p>
                    </div>
                    <div class="confirmation mt-4">
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-md mt-3 mb-0" style="background-color: #2e5492; color: white" id="confirmStatusChangeButton">
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                <span class="button-text">CONFIRM</span>
                            </button>
                            <button type="button" class="btn btn-secondary btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
                                <span>CANCEL</span>
                            </button>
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
            const bookingServiceIdEncrypted = '{{ Crypt::encrypt($booking_service->id) }}';
            let currentStatusToSet, currentActionURL;

            $('.change-status').on('click', function() {
                if ($(this).hasClass('disabled')) {
                    return false;
                }
                currentStatusToSet = $(this).data('status');
                currentActionURL = $(this).data('action-url');

                $('#statusChangeModalText').html(`Are you sure you want to change the status to <strong>${currentStatusToSet}</strong>?`);
                $('#statusChangeConfirmModal').modal('show');
            });

            $('#confirmStatusChangeButton').on('click', function() {
                const $button = $(this);
                const $loader = $button.find('.spinner-border-sm');
                const $buttonText = $button.find('.button-text');

                $loader.removeClass('d-none');
                $buttonText.addClass('d-none');
                $button.prop('disabled', true);

                const processData = {
                    bookingId: bookingServiceIdEncrypted,
                    status: currentStatusToSet,
                    _token: $('meta[name="csrf-token"]').attr('content')
                };
                const actionType = 'post';

                saveInfo(currentActionURL, actionType, processData);

                setTimeout(function() {
                    if ($('#statusChangeConfirmModal').is(':visible')) {
                        $('#statusChangeConfirmModal').modal('hide');
                    }
                    $loader.addClass('d-none');
                    $buttonText.removeClass('d-none');
                    $button.prop('disabled', false);
                }, 1500);
            });
        });
    </script>
@endsection
