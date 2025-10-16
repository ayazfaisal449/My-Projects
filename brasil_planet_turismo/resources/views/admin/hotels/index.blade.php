@extends('layout.portal.master')
@section('title')
    Hotels
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Hotels
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1">
                <a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item text-dark mt-1">
                <a class="opacity-5 text-dark" href="javascript:void(0)">Hotels</a>
            </li>
        </ol>
        <h6 class="mt-0">Hotels</h6>
    </nav>
@endsection
@section('style')
    <style>
        @media (min-width: 992px) {
            .col-lg-2 {
                flex: 0 0 auto;
                width: 19.666667%;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row g-3">
            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer">
                    <div class="card-body p-3">
                        <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Total Hotels
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $total_hotels ?? 0 }}
                                        <span class="text-success text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/hotels-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer">
                    <div class="card-body p-3">
                        <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Active Hotels
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $active_hotels ?? 0 }}
                                        <span class="text-success text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2e924c; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/hotels-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer">
                    <div class="card-body p-3">
                        <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Inactive Hotels
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $inactive_hotels ?? 0 }}
                                        <span class="text-success text-sm font-weight-bolder">0%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #d45765; width: 45px; height: 45px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/hotels-white-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer" onclick="window.location.href = '{{ route('admin.room.category.index') }}'">
                    <div class="card-body p-3">
                        <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Room Categories
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $category ?? 0 }}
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
            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer" onclick="window.location.href = '{{ route('admin.room.type.index') }}'">
                    <div class="card-body p-3">
                        <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Room Types
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        {{ $type ?? 0 }}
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
            
            <div class="col-lg-2 col-sm-6">
                <div class="card cursor-pointer" onclick="window.location.href = '{{ route('admin.hotels.all-agenda') }}'">
                    <div class="card-body p-3">
                        <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            All Hotels Agenda
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span class="text-success text-sm font-weight-bolder">View</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #28a745; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/calendar-icon.png') }}" alt="" style="width: 20px; height:20px;" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h5 class="mb-0 col-12 col-md-3">Hotels</h5>
                <div class="d-flex flex-wrap justify-content-end align-items-center col-12 col-md-9 gap-2">
                    <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 150px">
                        <select class="form-select">
                            <option>Hotel</option>
                        </select>
                    </div>
                    <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 150px">
                        <select class="form-select">
                            <option>City</option>
                        </select>
                    </div>
                    <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 150px">
                        <select class="form-select">
                            <option>Status</option>
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                    <div class="input-group me-2 w-100 w-md-auto">
                        <span class="input-group-text" id="basic-addon1">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" placeholder="Search" />
                    </div>
                    <a href="{{ route('admin.hotels.create') }}" class="btn mb-0 w-100 w-md-auto" style="background-color: #2e5492; color: white" type="button">
                        ADD NEW
                    </a>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                    <table class="table table-flush" id="hotel-table">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    ID
                                </th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    HOTEL NAME
                                </th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    PAYMENT
                                </th>
                                <th class="text-uppercase text-secondary text-xxs w-20 font-weight-bolder opacity-7">
                                    CITY
                                </th>
                                <th class="text-uppercase text-secondary text-xxs w-20 font-weight-bolder opacity-7">
                                    STATUS
                                </th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        <tbody> @php($hotel_no = 0)
                            @foreach ($hotels as $hotel)
                                @php($hotel_no++)
                                <tr class="remove_hotel_{{ $hotel_no }}">
                                    <td class="text-sm font-weight-normal">{{ $hotel_no }}</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;" />
                                                <a href="{{ route('admin.hotels.bookings', Crypt::encrypt($hotel->id)) }}" target="_blank" style="color: #0000ee; font-weight: bold; text-decoration: underline;">
                                                    {{ $hotel->name }}
                                                </a>
                                            </div>
                                            <!-- Actions Tray Button -->
                                            <div class="dropdown">
                                                <button class="btn btn-link p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border: none; background: none; color: #6c757d;">
                                                    <i class="fas fa-ellipsis-h" style="font-size: 12px;"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 250px; font-size: 11px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); border-radius: 6px; z-index: 1050;">
                                                    <li class="d-flex gap-1 justify-content-center px-3 py-2">
                                                        <a href="{{ route('admin.hotels.edit', Crypt::encrypt($hotel->id)) }}" class="btn btn-outline-primary btn-xs" title="Edit" style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-edit" style="font-size: 10px;"></i>
                                                        </a>
                                                        <a href="{{ route('admin.hotels.rates', Crypt::encrypt($hotel->id)) }}" class="btn btn-outline-success btn-xs" title="Rates" style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-dollar-sign" style="font-size: 10px;"></i>
                                                        </a>
                                                        <a href="{{ route('admin.hotels.bookings', Crypt::encrypt($hotel->id)) }}" target="_blank" class="btn btn-outline-info btn-xs" title="Bookings" style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-calendar" style="font-size: 10px;"></i>
                                                        </a>
                                                        <a href="#" onclick="deleteHotel('{{ Crypt::encrypt($hotel->id) }}', 'remove_hotel_{{ $hotel_no }}')" class="btn btn-outline-danger btn-xs" title="Delete" style="padding: 4px 8px; font-size: 12px;">
                                                            <i class="fas fa-trash" style="font-size: 10px;"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <?php
                                    $payments = is_array($hotel->payment) ? $hotel->payment : json_decode($hotel->payment, true);
                                    ?>
                                    <td class="text-sm font-weight-normal">{{ implode(', ', $payments) }}</td>
                                    <td class="text-sm font-weight-normal">{{ $hotel?->city?->name }}</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input status-toggle" type="checkbox" 
                                                   data-hotel-id="{{ Crypt::encrypt($hotel->id) }}"
                                                   data-current-status="{{ $hotel->status }}"
                                                   {{ $hotel->status == 'Active' ? 'checked' : '' }} />
                                        </div>
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ route('admin.hotels.edit', Crypt::encrypt($hotel->id)) }}" title="Edit Hotel">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="Edit" />
                                            </a>
                                            <a href="{{ route('admin.hotels.rates', Crypt::encrypt($hotel->id)) }}" title="Change Rates">
                                                <img src="{{ asset('portal/assets/images/payments-grey-icon.png') }}" alt="Change Rates" class="cursor-pointer" style="width: 25px; height: 25px; filter: brightness(0) saturate(100%) invert(45%) sepia(0%) saturate(0%) hue-rotate(0deg) brightness(0.7) contrast(1.1);" />
                                            </a>
                                            <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="Delete" class="cursor-pointer table-action-icon delete-hotel-info" data-removed-class="remove_hotel_{{ $hotel_no }}"
                                                data-action-url="{{ route('admin.hotels.delete', Crypt::encrypt($hotel->id)) }}" title="Delete Hotel" />
                                            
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

    <!-- TODO: MODALS  -->
    <div class="modal fade" id="viewHotelModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="addContentModalLabel">
                        Luxury Hotel
                    </h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <h6 class="mb-0 text-sm">Room Category 1</h6>
                        <img src="{{ asset('portal/assets/images/close.png') }}" alt="" />
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-1 p-3 align-items-start mt-2" style="background-color: rgba(0, 77, 115, 0.03)">
                        <img src="{{ asset('portal/assets/images/hotel.png') }}" alt="Hotel Image" class="img-fluid hotel-image" style="max-width: 100%; height: auto" />
                        <div class="container-fluid p-0">
                            <div class="row">
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Room Category</h6>
                                    <p class="mb-0 text-sm">Category 1</p>
                                </div>`
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Check-In</h6>
                                    <p class="mb-0 text-sm">12/28/2024</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Check-Out</h6>
                                    <p class="mb-0 text-sm">12/28/2024</p>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-12">
                                    <h6 class="mb-0">Details</h6>
                                    <p class="mb-0 text-sm">
                                        John Doe : Standard : Single Room
                                    </p>
                                    <p class="mb-0 text-sm">
                                        Ronnie & Louis : King Size : Double Room
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-3">
                        <h6 class="mb-0 text-sm">Room Category 2</h6>
                        <img src="{{ asset('portal/assets/images/close.png') }}" alt="" />
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-1 p-3 align-items-start mt-2" style="background-color: rgba(0, 77, 115, 0.03)">
                        <img src="{{ asset('portal/assets/images/hotel.png') }}" alt="Hotel Image" class="img-fluid hotel-image" style="max-width: 100%; height: auto" />
                        <div class="container-fluid p-0">
                            <div class="row">
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Room Category</h6>
                                    <p class="mb-0 text-sm">Category 2</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Check-In</h6>
                                    <p class="mb-0 text-sm">12/28/2024</p>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <h6 class="mb-0">Check-Out</h6>
                                    <p class="mb-0 text-sm">12/28/2024</p>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-12">
                                    <h6 class="mb-0">Details</h6>
                                    <p class="mb-0 text-sm">
                                        John Doe : Standard : Single Room
                                    </p>
                                    <p class="mb-0 text-sm">
                                        Ronnie & Louis : King Size : Double Room
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document" style="">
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
                            <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white removed-data">
                                <div id="removedData-loader" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </div>
                                <span>YES DELETE IT</span>
                            </button>
                            <button type="button" class="btn btn-secondary float-end btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const hotelsTableSearch = new simpleDatatables.DataTable("#hotel-table", {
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

            // Search Box Functionality
            const searchInput = document.getElementById('dataTableSearchBox');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    hotelsTableSearch.search(e.target.value); // Perform the search
                });
            }
        });

        /*----------- Removed Data Start -----------*/
        $(document).on('click', '.delete-hotel-info', function(e) {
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
        /*----------- Removed Data End -----------*/

        /*----------- Hotel Status Toggle Start -----------*/
        $(document).on('change', '.status-toggle', function(e) {
            const $toggle = $(this);
            const hotelId = $toggle.data('hotel-id');
            const currentStatus = $toggle.data('current-status');
            const newStatus = $toggle.is(':checked') ? 'Active' : 'In-active';
            
            // Show loading state
            $toggle.prop('disabled', true);
            
            $.ajax({
                url: '{{ route("admin.hotels.toggle-status") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    hotel_id: hotelId,
                    status: newStatus
                },
                success: function(response) {
                    if (response.success) {
                        // Update the data attribute
                        $toggle.data('current-status', newStatus);
                        
                        // Show success message
                        $.notify({
                            title: 'Success!',
                            message: `Hotel status updated to ${newStatus}`
                        }, {
                            type: 'success',
                            placement: {
                                from: 'top',
                                align: 'right'
                            },
                            template: `
                                <div data-notify="container" class="col-11 col-md-4 alert alert-{0} alert-with-icon" role="alert">
                                    <button type="button" aria-hidden="true" class="close" data-notify="dismiss"></button>
                                    <span data-notify="icon" class="material-icons text-white">check</span>
                                    <span data-notify="title" style="color: white;">{1}</span>
                                    <span data-notify="message" style="color: white;">{2}</span>
                                </div>
                            `
                        });
                    } else {
                        // Revert the toggle if failed
                        $toggle.prop('checked', currentStatus === 'Active');
                        $.notify({
                            title: 'Error!',
                            message: response.message || 'Failed to update hotel status'
                        }, {
                            type: 'danger',
                            placement: {
                                from: 'top',
                                align: 'right'
                            },
                            template: `
                                <div data-notify="container" class="col-11 col-md-4 alert alert-{0} alert-with-icon" role="alert">
                                    <button type="button" aria-hidden="true" class="close" data-notify="dismiss"></button>
                                    <span data-notify="icon" class="material-icons text-white">error</span>
                                    <span data-notify="title" style="color: white;">{1}</span>
                                    <span data-notify="message" style="color: white;">{2}</span>
                                </div>
                            `
                        });
                    }
                },
                error: function(xhr) {
                    // Revert the toggle on error
                    $toggle.prop('checked', currentStatus === 'Active');
                    
                    let errorMessage = 'An error occurred while updating hotel status';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    $.notify({
                        title: 'Error!',
                        message: errorMessage
                    }, {
                        type: 'danger',
                        placement: {
                            from: 'top',
                            align: 'right'
                        },
                        template: `
                            <div data-notify="container" class="col-11 col-md-4 alert alert-{0} alert-with-icon" role="alert">
                                <button type="button" aria-hidden="true" class="close" data-notify="dismiss"></button>
                                <span data-notify="icon" class="material-icons text-white">error</span>
                                <span data-notify="title" style="color: white;">{1}</span>
                                <span data-notify="message" style="color: white;">{2}</span>
                            </div>
                        `
                    });
                },
                complete: function() {
                    // Re-enable the toggle
                    $toggle.prop('disabled', false);
                }
            });
        });
        /*----------- Hotel Status Toggle End -----------*/

        // Delete hotel function for actions tray
        window.deleteHotel = function(hotelId, removedClass) {
            if (confirm('Are you sure you want to delete this hotel? This action cannot be undone.')) {
                // Add your delete logic here
                console.log('Deleting hotel with ID:', hotelId);
                alert('Hotel deleted successfully!');
            }
        }
    </script>
@endsection
