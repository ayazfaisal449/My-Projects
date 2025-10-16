@extends('layout.portal.master-fullwidth')
@section('title')
    Bookings
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Bookings & Reservations
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/booking-grey-icon.png') }}" alt="Bookings Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark"
                    href="{{ route('admin.bookings.index') }}">Bookings</a></li>
        </ol>
        <h6 class="mt-0">Bookings</h6>
    </nav>
@endsection
@section('style')
    <style>
        .dropdown .dropdown-menu.dropdown-menu-end {
            left: 0 !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <!-- <div class="row g-3">
                        <div class="col-lg-3 col-sm-6">
                            <div class="card cursor-pointer" onclick="window.location.href = '{{ route('admin.bookings.total') }}'">
                                <div class="card-body p-3">
                                    <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                                        Total Bookings
                                    </p>
                                    <div class="row">
                                        <div class="col-8 d-flex align-items-end">
                                            <div class="numbers">
                                                <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                                    40
                                                    <span class="text-success text-sm font-weight-bolder">0%</span>
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                            <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;">
                                                <img src="{{ asset('portal/assets/images/calendar-icon.png') }}" alt="" style="width: 20px; height:20px;" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="card cursor-pointer" onclick="window.location.href = '{{ route('admin.bookings.active') }}'">
                                <div class="card-body p-3">
                                    <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                                        Active Bookings
                                    </p>
                                    <div class="row">
                                        <div class="col-8 d-flex align-items-end">
                                            <div class="numbers">
                                                <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                                    20
                                                    <span class="text-success text-sm font-weight-bolder">0%</span>
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                            <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2e924c; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;">
                                                <img src="{{ asset('portal/assets/images/calendar-icon.png') }}" alt="" style="width: 20px; height:20px;" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="card cursor-pointer" onclick="window.location.href = '{{ route('admin.bookings.pending') }}'">
                                <div class="card-body p-3">
                                    <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                                        Pending Bookings
                                    </p>
                                    <div class="row">
                                        <div class="col-8 d-flex align-items-end">
                                            <div class="numbers">
                                                <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                                    20
                                                    <span class="text-success text-sm font-weight-bolder">0%</span>
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                            <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #d45765; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;">
                                                <img src="{{ asset('portal/assets/images/calendar-icon.png') }}" alt="" style="width: 20px; height:20px;" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

        <!-- Filter Section -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>Booking Filters
                    </h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetBookingFilters()">
                            <i class="fas fa-undo me-1"></i>Reset Filters
                        </button>
                        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>New Booking
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form id="bookingFilterForm">
                    <!-- Filter Fields Row 1 -->
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Client / People / Tour Operator</label>
                            <input type="text" class="form-control" id="clientPeople" name="client_people"
                                placeholder="Enter client, people, or tour operator name">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">From Date</label>
                            <input type="date" class="form-control" id="fromDate" name="from_date">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">To Date</label>
                            <input type="date" class="form-control" id="toDate" name="to_date">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Service</label>
                            <select class="form-select" id="service" name="service">
                                <option value="">All Services</option>
                                <!-- Options will be loaded dynamically -->
                            </select>
                        </div>
                    </div>

                    <!-- Filter Fields Row 2 -->
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Hotel</label>
                            <select class="form-select" id="hotel" name="hotel">
                                <option value="">All Hotels</option>
                                <!-- Dynamic hotel options will be loaded here -->
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Supplier</label>
                            <select class="form-select" id="supplier" name="supplier">
                                <option value="">All Suppliers</option>
                                <!-- Dynamic supplier options will be loaded here -->
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="Draft">Draft</option>
                                <option value="Confirmed">Confirmed</option>
                                <option value="Not Confirmed">Not Confirmed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label">Trip Name</label>
                            <input type="text" class="form-control" id="tripName" name="trip_name"
                                placeholder="Enter trip name">
                        </div>
                    </div>

                    <!-- Radio Buttons Section -->
                    <div class="row">
                        <div class="col-12">
                            <div
                                class="d-flex gap-3 gap-md-4 align-items-center flex-wrap justify-content-center justify-content-md-start">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reservation_type"
                                        id="allReservations" value="all" checked>
                                    <label class="form-check-label fw-medium" for="allReservations">
                                        All Reservations
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reservation_type"
                                        id="thisMonthReservations" value="this_month">
                                    <label class="form-check-label fw-medium" for="thisMonthReservations">
                                        This Month's Reservations
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reservation_type"
                                        id="pastReservations" value="past">
                                    <label class="form-check-label fw-medium" for="pastReservations">
                                        Past Reservations
                                    </label>
                                </div>
                                <div class="ms-auto">
                                    <div id="filterLoadingIndicator" class="d-none">
                                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <span class="small text-muted">Filtering...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Bookings List</h5>
                    <div class="d-flex align-items-center gap-2">
                        <span id="bookingCount" class="badge bg-primary">{{ count($trips) }} Total</span>
                        <div class="input-group" style="width: 250px;">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" class="form-control" id="quickSearch" placeholder="Quick search..." />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive custom-table-header" style="overflow-y: hidden; overflow-x: auto">
                    <table class="table table-flush" id="bookings-table">
                        <thead class="thead-light">
                            <tr class="text-capitalize text-secondary text-xxs font-weight-bolder opacity-7">
                                <th> CUSTOMER NAME </th>
                                <th> DEPARTURE DATE </th>
                                <th> RETURN DATE </th>
                                <th> PEOPLE </th>
                                <th> EMAIL </th>
                                <th> PAYMENT </th>
                                <th> REMARKS </th>
                                <th> RESPONSIBLE COLLABORATOR </th>
                                <th> BOOKING CREATOR </th>
                                <th> STATUS </th>
                                <th> ACTION </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($trips as $trip)
                                <tr data-status="{{ $trip->status }}" class="remove_trip_{{ $loop->iteration }}">
                                    <td class="text-sm font-weight-bold">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="clickable-customer-name"
                                                style="cursor: pointer; color: #007bff; text-decoration: underline;"
                                                data-booking-id="{{ $trip->booking ? Crypt::encrypt($trip->booking->id) : '' }}"
                                                data-customer-name="{{ @$trip->booking->contact_name }}">
                                                {{ @$trip->booking->contact_name }}
                                            </span>
                                            <!-- Actions Tray Button -->
                                            <div class="dropdown">
                                                <button class="btn btn-link p-0" type="button" data-bs-toggle="dropdown"
                                                    aria-expanded="false"
                                                    style="border: none; background: none; color: #6c757d;">
                                                    <i class="fas fa-ellipsis-h" style="font-size: 12px;"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end"
                                                    style="min-width: 200px; font-size: 11px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); border-radius: 6px; z-index: 1050; transform: translate3d(0, 0, 0) !important; ">
                                                    <li class="d-flex gap-1 justify-content-center px-3 py-2">
                                                        <a href="{{ route('admin.bookings.edit', ['id' => Crypt::encrypt($trip->id)]) }}"
                                                            class="btn btn-outline-primary btn-xs" title="Edit"
                                                            style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-edit" style="font-size: 10px;"></i>
                                                        </a>
                                                        <a href="{{ route('admin.bookings.service.details', ['id' => Crypt::encrypt($trip->id)]) }}"
                                                            class="btn btn-outline-info btn-xs" title="View"
                                                            style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-eye" style="font-size: 10px;"></i>
                                                        </a>
                                                        @php
                                                            $hasHotels =
                                                                $trip->booking &&
                                                                $trip->booking->bookingHotels &&
                                                                $trip->booking->bookingHotels->count() > 0;
                                                            $hasServices =
                                                                $trip->booking &&
                                                                $trip->booking->bookingServices &&
                                                                $trip->booking->bookingServices->count() > 0;
                                                            $canDelete = !$hasHotels && !$hasServices;
                                                        @endphp

                                                        @if ($trip->status === 'Draft')
                                                            @if ($canDelete)
                                                                <button type="button"
                                                                    class="btn btn-outline-danger btn-xs delete-draft-booking"
                                                                    title="Delete Draft"
                                                                    style="padding: 4px 8px; font-size: 12px;"
                                                                    data-removed-class="remove_trip_{{ $loop->iteration }}"
                                                                    data-action-url="{{ route('admin.bookings.draft.delete', ['id' => Crypt::encrypt($trip->id)]) }}">
                                                                    <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                                </button>
                                                            @else
                                                                <button type="button"
                                                                    class="btn btn-outline-secondary btn-xs"
                                                                    title="Cannot delete - has hotels or services"
                                                                    style="padding: 4px 8px; font-size: 12px;" disabled>
                                                                    <i class="fas fa-ban" style="font-size: 10px;"></i>
                                                                </button>
                                                            @endif
                                                        @else
                                                            @if ($canDelete)
                                                                <button type="button"
                                                                    class="btn btn-outline-danger btn-xs delete-trip-info"
                                                                    title="Delete"
                                                                    style="padding: 4px 8px; font-size: 12px;"
                                                                    data-removed-class="remove_trip_{{ $loop->iteration }}"
                                                                    data-action-url="{{ route('admin.bookings.delete', ['id' => Crypt::encrypt($trip->id)]) }}">
                                                                    <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                                </button>
                                                            @else
                                                                <button type="button"
                                                                    class="btn btn-outline-secondary btn-xs"
                                                                    title="Cannot delete - has hotels or services"
                                                                    style="padding: 4px 8px; font-size: 12px;" disabled>
                                                                    <i class="fas fa-ban" style="font-size: 10px;"></i>
                                                                </button>
                                                            @endif
                                                        @endif
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        {{ Carbon\carbon::parse(@$trip->trip_start_date)->format('d/m/Y') }}</td>
                                    <td class="text-sm font-weight-normal">
                                        {{ Carbon\carbon::parse(@$trip->trip_end_date)->format('d/m/Y') }}</td>
                                    <td class="text-sm font-weight-normal">{{ @$trip->no_of_persons }}</td>
                                    <td class="text-sm font-weight-normal">{{ @$trip->booking->contact_email }}</td>
                                    <td class="text-sm font-weight-normal">
                                        @if ($trip->booking && $trip->booking->payments->count() > 0)
                                            ${{ $trip->booking->payments->sum('payment_amount_received') }}
                                        @else
                                            $0
                                        @endif
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        @if ($trip->booking)
                                            @foreach ($trip->booking->serviceNotes as $booking_notes)
                                                {{ @$booking_notes->notes }} <br>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td class="text-sm font-weight-normal">-</td>
                                    <td class="text-sm font-weight-normal">{{ @$trip->booking->addedBy->name }}</td>
                                    <td class="text-sm font-weight-normal">
                                        <div
                                            class="text-xs custom-status custom-{{ $trip->status == 'Confirmed' ? 'green' : ($trip->status == 'Not Confirmed' ? 'purple' : ($trip->status == 'Cancelled' ? 'red' : ($trip->status == 'Draft' ? 'yellow' : ''))) }}-status">
                                            {{ $trip->status }}
                                        </div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.bookings.edit', ['id' => Crypt::encrypt($trip->id)]) }}"
                                                class="btn btn-outline-primary btn-xs" title="Edit"
                                                style="padding: 4px 8px; font-size: 12px;">
                                                <i class="fas fa-edit" style="font-size: 10px;"></i>
                                            </a>

                                            <!-- View Button -->
                                            <a href="{{ route('admin.bookings.service.details', ['id' => Crypt::encrypt($trip->id)]) }}"
                                                class="btn btn-outline-info btn-xs" title="View"
                                                style="padding: 4px 8px; font-size: 12px;">
                                                <i class="fas fa-eye" style="font-size: 10px;"></i>
                                            </a>

                                            <!-- Delete Button -->
                                            @php
                                                $hasHotels =
                                                    $trip->booking &&
                                                    $trip->booking->bookingHotels &&
                                                    $trip->booking->bookingHotels->count() > 0;
                                                $hasServices =
                                                    $trip->booking &&
                                                    $trip->booking->bookingServices &&
                                                    $trip->booking->bookingServices->count() > 0;
                                                $canDelete = !$hasHotels && !$hasServices;
                                            @endphp

                                            @if ($trip->status === 'Draft')
                                                @if ($canDelete)
                                                    <button type="button"
                                                        class="btn btn-outline-danger btn-xs delete-draft-booking"
                                                        title="Delete Draft" style="padding: 4px 8px; font-size: 12px;"
                                                        data-removed-class="remove_trip_{{ $loop->iteration }}"
                                                        data-action-url="{{ route('admin.bookings.draft.delete', ['id' => Crypt::encrypt($trip->id)]) }}">
                                                        <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-outline-secondary btn-xs"
                                                        title="Cannot delete - has hotels or services"
                                                        style="padding: 4px 8px; font-size: 12px;" disabled>
                                                        <i class="fas fa-ban" style="font-size: 10px;"></i>
                                                    </button>
                                                @endif
                                            @else
                                                @if ($canDelete)
                                                    <button type="button"
                                                        class="btn btn-outline-danger btn-xs delete-trip-info"
                                                        title="Delete" style="padding: 4px 8px; font-size: 12px;"
                                                        data-removed-class="remove_trip_{{ $loop->iteration }}"
                                                        data-action-url="{{ route('admin.bookings.delete', ['id' => Crypt::encrypt($trip->id)]) }}">
                                                        <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-outline-secondary btn-xs"
                                                        title="Cannot delete - has hotels or services"
                                                        style="padding: 4px 8px; font-size: 12px;" disabled>
                                                        <i class="fas fa-ban" style="font-size: 10px;"></i>
                                                    </button>
                                                @endif
                                            @endif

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
    <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body p-5">
                    <div class="d-flex justify-content-center">
                        <img src="{{ asset('portal/assets/images/warning.png') }}" alt="icon" />
                    </div>
                    <div class="text-center">
                        <h3>Are you sure?</h3>
                        <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                    </div>
                    <div class="conformation">
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button"
                                class="btn btn-danger float-end btn-md mt-3 mb-0 text-white removed-data">
                                <div id="removedData-loader" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                </div>
                                <span>YES DELETE IT</span>
                            </button>
                            <button type="button" class="btn btn-secondary float-end btn-md mt-3 mb-0 text-white"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span>CANCEL</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <style>
        .dropdown-menu {
            z-index: 1050 !important;
            transform: translate3d(0, 0, 0) !important;
        }

        @media (max-width: 768px) {
            .dropdown-menu {
                min-width: 100px !important;
                font-size: 10px !important;
            }
        }
    </style>
@endsection

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script></script>
    <script>
        $(document).on('click', '.delete-trip-info', function(e) {
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');

            $('.removed-data').attr('data-removed-class', removedClass);
            $('.removed-data').attr('data-action-url', actionURL);
            $('#deleteInfoModal').modal('show');
        });
        $(document).on('click', '.removed-data', function(e) {
            let actionType = 'delete';
            let loaderId = 'removedData-loader';
            let closedModalId = 'deleteInfoModal';
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');
            let processData = {
                "_token": "{{ csrf_token() }}",
            };

            removeInfo(actionURL, actionType, processData, removedClass, closedModalId, loaderId);
        });

        // Handle draft booking deletion
        $(document).on('click', '.delete-draft-booking', function(e) {
            e.preventDefault();
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');

            $('.removed-data').attr('data-removed-class', removedClass);
            $('.removed-data').attr('data-action-url', actionURL);
            $('#deleteInfoModal').modal('show');
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const bookingsTableSearch = new simpleDatatables.DataTable("#bookings-table", {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                labels: {
                    placeholder: "Search...", // Default search placeholder text
                    perPage: "{select} entries per page", // Entries per page dropdown text
                    noRows: `<div style="text-align: center;">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                                <br />
                                <p class="font-weight-bold">No entries found</p>
                            </div> `, // Shown when there are no rows
                    info: "Showing {start} to {end} of {rows} entries" // Table info text
                }
            });

            // Quick Search Functionality
            const quickSearchInput = document.getElementById('quickSearch');
            if (quickSearchInput) {
                quickSearchInput.addEventListener('input', function(e) {
                    bookingsTableSearch.search(e.target.value); // Perform the search
                });
            }
        });

        // Booking Filter Functionality
        let filterTimeout;

        // Debounce function for better performance
        function debounce(func, wait) {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(func, wait);
        }

        // Reset filters function
        function resetBookingFilters() {
            document.getElementById('bookingFilterForm').reset();
            document.getElementById('allReservations').checked = true;
            applyBookingFiltersAjax();
        }

        // Apply filters function
        function applyBookingFilters() {
            const loadingIndicator = document.getElementById('filterLoadingIndicator');
            loadingIndicator.classList.remove('d-none');

            const formData = new FormData(document.getElementById('bookingFilterForm'));
            const filters = Object.fromEntries(formData);

            // Get all table rows (except header)
            const tableRows = document.querySelectorAll('#bookings-table tbody tr');
            let visibleCount = 0;

            tableRows.forEach(row => {
                let showRow = true;

                // Get row data
                const cells = row.querySelectorAll('td');
                if (cells.length === 0) return; // Skip if no cells

                const tripName = cells[0]?.textContent?.trim().toLowerCase() || '';
                const customerName = cells[1]?.textContent?.trim().toLowerCase() || '';
                const startDate = cells[2]?.textContent?.trim() || '';
                const endDate = cells[3]?.textContent?.trim() || '';
                const totalPersons = cells[4]?.textContent?.trim() || '';
                const status = cells[6]?.textContent?.trim() || '';

                // Apply filters

                // Client/People/Tour Operator filter
                if (filters.client_people && filters.client_people.trim() !== '') {
                    const searchTerm = filters.client_people.toLowerCase();
                    if (!customerName.includes(searchTerm) && !tripName.includes(searchTerm)) {
                        showRow = false;
                    }
                }

                // From Date filter
                if (filters.from_date && filters.from_date.trim() !== '') {
                    const filterDate = new Date(filters.from_date);
                    const rowDate = new Date(startDate);
                    if (rowDate < filterDate) {
                        showRow = false;
                    }
                }

                // To Date filter
                if (filters.to_date && filters.to_date.trim() !== '') {
                    const filterDate = new Date(filters.to_date);
                    const rowDate = new Date(endDate);
                    if (rowDate > filterDate) {
                        showRow = false;
                    }
                }

                // Status filter
                if (filters.status && filters.status.trim() !== '') {
                    if (!status.toLowerCase().includes(filters.status.toLowerCase())) {
                        showRow = false;
                    }
                }

                // Trip Name filter
                if (filters.trip_name && filters.trip_name.trim() !== '') {
                    const searchTerm = filters.trip_name.toLowerCase();
                    if (!tripName.includes(searchTerm)) {
                        showRow = false;
                    }
                }

                // Reservation type radio buttons
                if (filters.reservation_type) {
                    const today = new Date();
                    const currentMonth = today.getMonth();
                    const currentYear = today.getFullYear();
                    const firstDayOfMonth = new Date(currentYear, currentMonth, 1);
                    const lastDayOfMonth = new Date(currentYear, currentMonth + 1, 0);

                    if (filters.reservation_type === 'this_month') {
                        // Show reservations that overlap the current calendar month
                        const rowStartDate = new Date(startDate);
                        const rowEndDate = new Date(endDate);
                        
                        // Check if reservation overlaps with current month
                        const overlaps = (rowStartDate <= lastDayOfMonth && rowEndDate >= firstDayOfMonth);
                        if (!overlaps) {
                            showRow = false;
                        }
                    } else if (filters.reservation_type === 'past') {
                        // Show historical reservations only (exclude current/future)
                        const rowEndDate = new Date(endDate);
                        if (rowEndDate >= today) {
                            showRow = false;
                        }
                    } else if (filters.reservation_type === 'all') {
                        // Show current and future reservations only (exclude completed/past reservations)
                        const rowEndDate = new Date(endDate);
                        if (rowEndDate < today) {
                            showRow = false;
                        }
                    }
                }

                // Show/hide row with animation
                if (showRow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Update booking count
            document.getElementById('bookingCount').textContent = visibleCount + ' Showing';

            // Hide loading indicator
            setTimeout(() => {
                loadingIndicator.classList.add('d-none');
            }, 300);
        }

        // Load filter options on page load
        function loadFilterOptions() {
            $.get('{{ route('admin.bookings.filter.options') }}', function(response) {
                if (response.success) {
                    // Populate services dropdown
                    const serviceSelect = document.getElementById('service');
                    if (serviceSelect) {
                        serviceSelect.innerHTML = '<option value="">All Services</option>';
                        response.services.forEach(service => {
                            serviceSelect.innerHTML +=
                                `<option value="${service.id}">${service.service_name}</option>`;
                        });
                    }

                    // Populate hotels dropdown
                    const hotelSelect = document.getElementById('hotel');
                    if (hotelSelect) {
                        hotelSelect.innerHTML = '<option value="">All Hotels</option>';
                        response.hotels.forEach(hotel => {
                            hotelSelect.innerHTML += `<option value="${hotel.id}">${hotel.name}</option>`;
                        });
                    }

                    // Populate suppliers dropdown
                    const supplierSelect = document.getElementById('supplier');
                    if (supplierSelect) {
                        supplierSelect.innerHTML = '<option value="">All Suppliers</option>';
                        if (response.suppliers && response.suppliers.length > 0) {
                            response.suppliers.forEach(supplier => {
                                supplierSelect.innerHTML +=
                                    `<option value="${supplier.id}">${supplier.name || 'Unnamed Supplier'}</option>`;
                            });
                        } else {
                            console.log('No suppliers found in response:', response.suppliers);
                        }
                    }
                }
            }).fail(function() {
                console.log('Failed to load filter options');
            });
        }

        // Add event listeners to all filter inputs
        document.addEventListener('DOMContentLoaded', function() {
            // Load filter options first
            loadFilterOptions();

            const filterInputs = document.querySelectorAll('#bookingFilterForm input, #bookingFilterForm select');

            filterInputs.forEach(input => {
                if (input.type === 'radio') {
                    input.addEventListener('change', function() {
                        applyBookingFiltersAjax();
                    });
                } else {
                    input.addEventListener('input', function() {
                        debounce(applyBookingFiltersAjax, 500);
                    });
                }
            });
        });

        // Update bookings table with filtered data
        function updateBookingsTable(data) {
            const tableBody = document.querySelector('#bookings-table tbody');

            if (!data || data.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="13" class="text-center py-4">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No bookings found with current filters</p>
                        </td>
                    </tr>
                `;
                return;
            }

            let tableRows = '';
            data.forEach((trip, index) => {
                const loopIteration = trip.loop_iteration;
                tableRows += `
                    <tr data-status="${trip.status}" class="remove_trip_${loopIteration}">
                        <td class="text-sm font-weight-bold">
    <div class="d-flex align-items-center justify-content-between">
        <span class="clickable-customer-name"
              style="cursor: pointer; color: #007bff; text-decoration: underline;"
              data-booking-id="${trip.booking_id}"
              data-customer-name="${trip.contact_name}">
            ${trip.contact_name}
        </span>
        <!-- Actions Tray Button -->
        <div class="dropdown">
            <button class="btn btn-link p-0"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    style="border: none; background: none; color: #6c757d;">
                <i class="fas fa-ellipsis-h" style="font-size: 12px;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end"
                style="min-width: 200px; font-size: 11px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); border-radius: 6px; z-index: 1050; transform: translate3d(0, 0, 0) !important;">
                <li class="d-flex gap-1 justify-content-center px-3 py-2">
                    <a href="${trip.actions.edit_url}" class="btn btn-outline-primary btn-xs"
                       title="Edit" style="padding: 4px 8px; font-size: 12px;">
                        <i class="fas fa-edit" style="font-size: 10px;"></i>
                    </a>
                    <a href="${trip.actions.view_url}" class="btn btn-outline-info btn-xs"
                       title="View" style="padding: 4px 8px; font-size: 12px;">
                        <i class="fas fa-eye" style="font-size: 10px;"></i>
                    </a>
                    ${trip.actions.can_delete ?
                        `<button type="button"
                                            class="btn btn-outline-danger btn-xs ${trip.actions.is_draft ? 'delete-draft-booking' : 'delete-trip-info'}"
                                            title="${trip.actions.is_draft ? 'Delete Draft' : 'Delete'}"
                                            style="padding: 4px 8px; font-size: 12px;"
                                            data-removed-class="remove_trip_${trip.loop_iteration}"
                                            data-action-url="${trip.actions.delete_url}">
                                        <i class="fas fa-trash" style="font-size: 10px;"></i>
                                    </button>` :
                        `<button type="button"
                                            class="btn btn-outline-secondary btn-xs"
                                            title="Cannot delete - has hotels or services"
                                            style="padding: 4px 8px; font-size: 12px;"
                                            disabled>
                                        <i class="fas fa-ban" style="font-size: 10px;"></i>
                                    </button>`
                    }
                </li>
            </ul>
        </div>
    </div>
</td>
                        <td class="text-sm font-weight-normal">${trip.trip_start_date}</td>
                        <td class="text-sm font-weight-normal">${trip.trip_end_date}</td>
                        <td class="text-sm font-weight-normal">${trip.no_of_persons}</td>
                        <td class="text-sm font-weight-normal">${trip.contact_email}</td>
                        <td class="text-sm font-weight-normal">${trip.total_amount}</td>
                        <td class="text-sm font-weight-normal">${trip.hotels || ''}</td>
                        <td class="text-sm font-weight-normal">${trip.services || ''}</td>
                        <td class="text-sm font-weight-normal">${trip.notes || ''}</td>
                        <td class="text-sm font-weight-normal">${trip.responsible_collaborator}</td>
                        <td class="text-sm font-weight-normal">${trip.added_by}</td>
                        <td class="text-sm font-weight-normal">
                            <div class="text-xs custom-status custom-${trip.status_class}-status">
                                ${trip.status}
                            </div>
                        </td>
                        <td class="text-sm font-weight-normal">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="${trip.actions.edit_url}"
                                   class="btn btn-outline-primary btn-xs" title="Edit" style="padding: 4px 8px; font-size: 12px;">
                                    <i class="fas fa-edit" style="font-size: 10px;"></i>
                                </a>
                                <button type="button" class="btn btn-outline-info btn-xs" title="View" style="padding: 4px 8px; font-size: 12px;"
                                        onclick="window.location.href='${trip.actions.view_url}'">
                                    <i class="fas fa-eye" style="font-size: 10px;"></i>
                                </button>
                                ${trip.actions.is_draft ?
                                    `<button type="button" class="btn btn-outline-danger btn-xs delete-draft-booking"
                                                        title="Delete Draft" style="padding: 4px 8px; font-size: 12px;"
                                                        data-removed-class="remove_trip_${loopIteration}"
                                                        data-action-url="${trip.actions.delete_url}">
                                                    <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                </button>` :
                                    `<button type="button" class="btn btn-outline-danger btn-xs delete-trip-info"
                                                        title="Delete" style="padding: 4px 8px; font-size: 12px;"
                                                        data-removed-class="remove_trip_${loopIteration}"
                                                        data-action-url="${trip.actions.delete_url}">
                                                    <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                </button>`
                                }
                            </div>
                        </td>
                    </tr>
                `;
            });

            tableBody.innerHTML = tableRows;
        }

        // Update booking count
        function updateBookingCount(count) {
            document.getElementById('bookingCount').textContent = count + ' Total';
        }

        // Make AJAX version of applyBookingFilters (to replace the current client-side one)
        function applyBookingFiltersAjax() {
            const loadingIndicator = document.getElementById('filterLoadingIndicator');
            loadingIndicator.classList.remove('d-none');

            const formData = new FormData(document.getElementById('bookingFilterForm'));

            $.ajax({
                url: '{{ route('admin.bookings.filter') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        updateBookingsTable(response.data);
                        updateBookingCount(response.count);
                    } else {
                        console.error('Filter error:', response.message);
                        alert('Error filtering bookings: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    alert('Error occurred while filtering bookings. Please try again.');
                },
                complete: function() {
                    loadingIndicator.classList.add('d-none');
                }
            });
        }

        // Delete booking function for actions tray
        window.deleteBooking = function(bookingId, removedClass) {
            if (confirm('Are you sure you want to delete this booking? This action cannot be undone.')) {
                // Add your delete logic here
                console.log('Deleting booking with ID:', bookingId);
                alert('Booking deleted successfully!');
            }
        }

        // Delete draft booking function for actions tray
        window.deleteDraftBooking = function(bookingId, removedClass) {
            if (confirm('Are you sure you want to delete this draft booking? This action cannot be undone.')) {
                // Add your delete logic here
                console.log('Deleting draft booking with ID:', bookingId);
                alert('Draft booking deleted successfully!');
            }
        }

        // Handle clickable customer names
        $(document).on('click', '.clickable-customer-name', function() {
            const bookingId = $(this).data('booking-id');
            const customerName = $(this).data('customer-name');

            if (!bookingId) {
                alert('No booking data available');
                return;
            }

            // Show loading in modal
            $('#clientDetailsModal .modal-body').html(
                '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
            $('#clientDetailsModal').modal('show');

            // Fetch person details via AJAX
            $.ajax({
                url: '{{ route('admin.bookings.persons', ':id') }}'.replace(':id', bookingId),
                method: 'GET',
                success: function(response) {
                    let html = '<h6 class="mb-3">Client Details for: ' + customerName + '</h6>';

                    if (response.persons && response.persons.length > 0) {
                        html += '<div class="table-responsive"><table class="table table-sm">';
                        html +=
                            '<thead><tr><th>Name</th><th>Phone</th></tr></thead>';
                        html += '<tbody>';

                        response.persons.forEach(function(person) {
                            html += '<tr>';
                            html += '<td>' + (person.person_name || '-') + '</td>';
                            html += '<td>' + (person.person_phone || '-') + '</td>';
                            html += '</tr>';
                        });

                        html += '</tbody></table></div>';
                    } else {
                        html += '<p class="text-muted">No client details available.</p>';
                    }

                    $('#clientDetailsModal .modal-body').html(html);
                },
                error: function() {
                    $('#clientDetailsModal .modal-body').html(
                        '<p class="text-danger">Error loading client details.</p>');
                }
            });
        });
    </script>

    <!-- Client Details Modal -->
    <div class="modal fade" id="clientDetailsModal" tabindex="-1" aria-labelledby="clientDetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="clientDetailsModalLabel">Client Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Content will be loaded via AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection
