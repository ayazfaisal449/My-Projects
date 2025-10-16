@extends('layout.portal.master-fullwidth')
@section('title')
    Supplier Details
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Supplier Details
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/booking-grey-icon.png') }}" alt="Bookings Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.bookings.index') }}">Bookings</a></li>
        </ol>
        <h6 class="mt-0">Supplier Details</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex gap-2 align-items-center">
                        <a href="{{ route('admin.bookings.index') }}" style="margin-top: 5px">
                            <i class="bi bi-arrow-left-short" style="font-size: 32px; color: #445573"></i>
                        </a>
                        <h5 class="mb-0">Supplier Details</h5>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CUSTOMER DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        TELEPHONE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CUSTOMER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        NOTES FOR CUSTOMER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        NOTES FOR BOOKING
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        STAFF MEMBER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ASSIGN SERVICE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ASSIGN HOTEL
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookings as $booking)
                                    <tr>
                                        <td class="text-sm font-weight-bold">
                                            {{ Carbon\carbon::parse($booking->trip->trip_start_date)->format('d/m/Y') }} <br />
                                            - <br />
                                            {{ Carbon\carbon::parse($booking->trip->trip_end_date)->format('d/m/Y') }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $booking->contact_email }}
                                        </td>
                                        <td class="text-sm font-weight-normal">{{ $booking->contact_name }}</td>
                                        <td class="text-sm font-weight-normal">{{ $booking->trip->no_of_persons }}</td>
                                        <td class="text-sm font-weight-normal">
                                            @foreach ($booking->serviceProviderNotes as $notes)
                                                {{ $notes->notes }} <br>
                                            @endforeach
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @foreach ($booking->tripNotes as $notes)
                                                {{ $notes->booking_notes }} <br>
                                            @endforeach
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $booking->trip->staffMember->name }}<br />
                                            <button class="btn btn-sm mt-3" style="background-color: #004d73; color: white">
                                                CREATE VOUCHER
                                            </button>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @foreach ($booking->bookingServices as $services)
                                                {{ $services->service->service_name }} <br>
                                            @endforeach
                                            <br />
                                            <div class="mt-1 cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/add-circle-icon.png') }}" alt="" />
                                                <a href="{{ route('admin.suppliers.create') }}?tab=add-service" style="color: #0000ee; text-decoration: underline; font-weight: bold; ">Add
                                                    Service</a>
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @foreach ($booking->bookingHotels as $hotels)
                                                {{ $hotels->hotel->name }} <br>
                                            @endforeach
                                            <br />
                                            <div class="mt-1 cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/add-circle-icon.png') }}" alt="" />
                                                <a href="{{ route('admin.hotels.create') }}" style="color: #0000ee; text-decoration: underl ; font-weight: bold; ">Add
                                                    Hotel</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12 col-md-6 col-lg-3 mb-3 mb-md-0 d-flex align-items-center justify-content-between" style="background-color: #0851c8; border-radius: 16px; padding: 24px; color: white; ">
                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap w-100">
                    <p class="mb-0" style="font-size: 23px; text-align: center">
                        Payment <br />
                        Schedule
                    </p>
                    <p class="mb-0" style="font-size: 32px; text-align: center">
                        0.00
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="card d-flex justify-content-between align-items-center gap-2 flex-wrap cursor-pointer" style="padding: 24px; text-align: center">
                    <a data-bs-toggle="modal" data-bs-target="#addSchedulePaymentModal">
                        <img src="{{ asset('portal/assets/images/add-simple-icon.png') }}" alt="" style="max-width: 100%; height: auto" />
                        <p class="mb-0" style="font-size: 20px; font-weight: bold; text-align: center">
                            Add Payment in schedule for this supplier
                        </p>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex gap-2 align-items-center">
                        <h5 class="mb-0">Related Services</h5>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic2">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        SUPPLIER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        SERVICE HOURS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        FLIGHT
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        HOTEL
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        SERVICE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        INTERNAL COLLABORATORS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        COST
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        NOTES FOR SUPPLIER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        AMOUNT RECEIVED
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CONFIRMED
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        READ
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        LAST MODIFIED
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking_services as $service)
                                    <tr>
                                        <td class="text-sm font-weight-bold">
                                            {{ Carbon\carbon::parse($service->service_start_date)->format('d/m/Y') }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $booking->trip->no_of_persons }}
                                            <br>
                                            <img src="{{ asset('portal/assets/images/car.png') }}" class="mt-3" alt="" style="margin-bottom: 16px;">
                                        </td>
                                        <td class="text-sm font-weight-normal">{{ $service->service->suppliers[0]->user->name }}</td>
                                        <td class="text-sm font-weight-normal">{{ Carbon\carbon::parse($service->service_time)->format('h:i A') ?? '' }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $service->service->type == 'Flight' ? $service->service->flight_no : '-' }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @foreach ($bookings[0]->bookingHotels as $hotels)
                                                {{ $hotels->hotel->name }} <br>
                                            @endforeach
                                        </td>
                                        <td class="text-sm font-weight-normal" style="max-width: 150px; white-space: wrap;">
                                            {{ $service->service->service_name }}
                                            @php
                                                if ($service->booking->tour_operator_id) {
                                                    $tourOperator = 'With Tour Operator - ' . $service->booking->tourOperator->name;
                                                } else {
                                                    $tourOperator = 'Without Tour Operator';
                                                }
                                                echo $tourOperator . '<br>';
                                                if ($service->service->type == 'Car') {
                                                    echo $carType = $service->service->carType->name . '<br>';
                                                }
                                                if ($service->service->belonging_state_id) {
                                                    echo 'In <b>' . $service->service->state->name . '</b> State <br>';
                                                }
                                            @endphp
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            -
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            ${{ $bookings[0]->total_amount }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{-- @foreach ($service->serviceNotes as $notes)
                                                {{ $notes->notes }}
                                            @endforeach --}}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            -
                                        </td>
                                        <td class="text-sm font-weight-normal" style="background-color: #FCDADA;">
                                            <span style="color: #C8174D; font-weight: bold;">{{ $service->status }}</span> {{ $service->service_start_date }} <br>{{ $service->service_time }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $bookings[0]->addedBy->name }}
                                            <br>
                                            {{ $bookings[0]->updated_at }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex gap-2 align-items-center">
                        <h5 class="mb-0">Hotels Associates</h5>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic3">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-IN DAY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-OUT DAY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        HOTEL
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ROOM
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        INTERNAL COLLABORATORS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        COST
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        NOTES FOR SUPPLIER
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CONFIRMED
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        LAST MODIFIED
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking_hotels as $hotel)
                                    <tr>
                                        <td class="text-sm font-weight-bold">
                                            {{ $hotel->check_in_date }}
                                        </td>
                                        <td class="text-sm font-weight-bold">
                                            {{ $hotel->check_out_date }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $hotel->booking->trip->no_of_persons }}
                                        </td>
                                        <td class="text-sm font-weight-normal">{{ $hotel->hotel->name }}</td>
                                        <td class="text-sm font-weight-normal">
                                            @foreach ($hotel->personRooms as $room)
                                                {{ $room->roomType->name }} - {{ $room->roomCategory->name }}<br>
                                            @endforeach
                                            {{-- Double Twin <br>
                                             (Standard) --}}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            -
                                        </td>
                                        <td class="text-sm font-weight-normal" style="max-width: 150px; white-space: wrap;">
                                            -
                                        </td>
                                        <td class="text-sm font-weight-normal" style="max-width: 150px; white-space: wrap;">
                                            -
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @foreach ($hotel->bookingHotelNotes as $hotel_notes)
                                                {{ $hotel_notes->notes }} <br>
                                            @endforeach
                                        </td>
                                        <td class="text-sm font-weight-normal" style="background-color: #E2FCDA;">
                                            <span style="color: #20AE41; font-weight: bold;">{{ $hotel->hotel->status }}</span>
                                            {{-- 03/12/2024 <br>11:26:12 --}}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $hotel->updated_at }}
                                            <br>
                                            {{-- 03/12/2024 --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- TODO: MODALS  -->
    <div class="modal fade" id="addSchedulePaymentModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addSchedulePayment-form">
                    @csrf
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">
                            Schedule Payment
                        </h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">Trip <span style="color: #f94343">*</span></label>
                                <select name="booking_id" class="form-select" id="booking_id">
                                    <option value="">Select Trip</option>
                                    @foreach ($bookings as $booking)
                                        <option value="{{ Crypt::encrypt($booking->id) }}">{{ $booking->trip->trip_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label">Amount <span style="color: #f94343">*</span></label>
                                <input type="number" name="payment_amount_received" class="form-control" placeholder="Enter Amount" />
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label">Schedule On <span style="color: #f94343">*</span></label>
                                <input type="date" name="schedule_date" class="form-control" min="{{ date('Y-m-d') }}" />
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label">Bank <span style="color: #f94343">*</span></label>
                                <input type="text" name="payment_bank_name" class="form-control" placeholder="Enter Bank Name" />
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label">Account No <span style="color: #f94343">*</span></label>
                                <input type="text" name="payment_account_no" class="form-control" placeholder="Enter Account Number" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn add-schedule-payment" style="background-color: #2e5492; color: white" data-action-url="{{ route('admin.payments.schedule.store') }}">
                            ADD
                            <div id="addSchedulePayment-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#addSchedulePayment-form').validate({
                rules: {
                    booking_id: {
                        required: true
                    },
                    amount: {
                        required: true,
                        number: true
                    },
                    schedule_date: {
                        required: true
                    },
                    payment_bank_name: {
                        required: true
                    },
                    payment_account_no: {
                        required: true
                    }
                },
                messages: {
                    booking_id: {
                        required: "Please select a trip"
                    },
                    amount: {
                        required: "Please enter the amount",
                        number: "Amount must be a valid number"
                    },
                    schedule_date: {
                        required: "Please choose a schedule date"
                    },
                    payment_bank_name: {
                        required: "Please enter the bank name"
                    },
                    payment_account_no: {
                        required: "Please enter the account number"
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    error.insertAfter(element);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.add-schedule-payment', function(e) {
                if ($('#addSchedulePayment-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'addSchedulePayment-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let reset_form_id = 'addSchedulePayment-form';
                    let close_modal_id = 'addSchedulePaymentModal';
                    let processData = $('#addSchedulePayment-form').serialize();

                    saveInfo(actionURL, actionType, processData, loaderId, reset_form_id, null, close_modal_id);

                    location.reload();
                }
            });
        });
    </script>
@endsection
