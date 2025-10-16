@extends('layout.portal.master')
@section('title')
    Booking
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Booking
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/booking-grey-icon.png') }}" alt="Bookings Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.bookings.index') }}">Dashboard</a></li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="javascript:viod(0)">Booking Details</a></li>
        </ol>
        <h6 class="mt-0">Booking Details</h6>
    </nav>
@endsection
@section('style')
<style>
    .hotel-status-select.loading {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .hotel-status-select.status-updated {
        border-color: #28a745 !important;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
    }
    
    .status-message {
        animation: slideInRight 0.3s ease-out;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .hotel-details-table {
        table-layout: fixed;
        width: 100%;
        max-width: 100%;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .hotel-details-table td {
        vertical-align: top;
        padding: 4px 2px;
        font-size: 11px;
        border-bottom: 1px solid #f0f0f0;
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        max-width: 0;
        overflow: hidden;
    }
    
    .hotel-details-table th {
        padding: 6px 3px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        white-space: nowrap;
        text-align: center;
    }
    
    /* Room Types and Categories - Vertical Expansion */
    .room-types-list, .room-categories-list {
        font-size: 11px;
        line-height: 1.3;
        max-height: none; /* Allow vertical expansion */
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }
    
    .room-types-group, .room-categories-group {
        margin-bottom: 5px;
        padding: 2px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .room-types-group:last-child, .room-categories-group:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .room-type-item, .room-category-item {
        padding: 0.5px 0;
        color: #495057;
        font-size: 10px;
        margin-left: 6px;
        position: relative;
        font-weight: 500;
    }
    
    .room-type-item:before, .room-category-item:before {
        content: "•";
        color: #6c757d;
        position: absolute;
        left: -8px;
    }
    
    /* Persons Column - Vertical Expansion */
    .persons-list {
        font-size: 11px;
        line-height: 1.3;
        max-height: none; /* Allow vertical expansion */
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }
    
    .room-persons-group {
        margin-bottom: 8px;
        padding: 4px 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .room-persons-group:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .room-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 9px;
        text-transform: uppercase;
        margin-bottom: 2px;
        letter-spacing: 0.3px;
    }
    
    .person-item {
        padding: 0.5px 0;
        color: #495057;
        font-size: 10px;
        margin-left: 6px;
        position: relative;
    }
    
    .person-item:before {
        content: "•";
        color: #6c757d;
        position: absolute;
        left: -8px;
    }
    
    /* Optimized Button and Dropdown Styling */
    .edit-hotel-btn {
        min-width: 28px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .hotel-status-select {
        max-width: 150px !important;
        font-size: 9px !important;
        padding: 2px 4px !important;
        height: 24px !important;
    }
    
    .hotel-status-select option {
        font-size: 10px;
        padding: 2px;
    }
    
    /* Remove dropdown arrow from status select */
    .hotel-status-select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: none;
    }
    
    .hotel-status-select::-ms-expand {
        display: none;
    }
    
    /* Compact Table Styling */
    .hotel-details-table {
        font-size: 11px;
    }
    
    .hotel-details-table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .hotel-details-table tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    /* Service Details Table - Same styling as Hotel Details Table */
    .service-details-table {
        table-layout: fixed;
        width: 100%;
        max-width: 100%;
        word-wrap: break-word;
        overflow-wrap: break-word;
        font-size: 11px;
    }
    
    .service-details-table td {
        vertical-align: top;
        padding: 4px 2px;
        font-size: 11px;
        border-bottom: 1px solid #f0f0f0;
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        max-width: 0;
        overflow: hidden;
    }
    
    .service-details-table th {
        padding: 6px 3px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        white-space: nowrap;
        text-align: center;
    }
    
    .service-details-table tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    /* Service Edit Button - Same styling as Hotel Edit Button */
    .edit-service-btn {
        min-width: 28px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Service Status Dropdown Styling */
    .service-status-select {

        max-width: 150px !important;
        font-size: 9px !important;
        padding: 2px 4px !important;
        height: 24px !important;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: none;
    }
    
    .service-status-select::-ms-expand {
        display: none;
    }
    
    .service-status-select option {
        font-size: 10px;
        padding: 2px;
    }
    
    .service-status-select.loading {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .service-status-select.status-updated {
        border-color: #28a745 !important;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
    }
    
    /* Alternative: Tooltip approach for better space management */
    .room-tooltip {
        position: relative;
        cursor: help;
        border-bottom: 1px dotted #007bff;
    }
    
    .room-tooltip:hover::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: #333;
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 11px;
        white-space: nowrap;
        z-index: 1000;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    
    /* Email button sent state styling */
    .hotel-email-request-btn[data-email-sent="true"],
    .service-email-request-btn[data-email-sent="true"] {
        opacity: 0.8;
        cursor: not-allowed;
    }
    
    .hotel-email-request-btn[data-email-sent="true"]:hover,
    .service-email-request-btn[data-email-sent="true"]:hover {
        transform: none;
    }
    
    /* Partial state styling for hotel buttons */
    .hotel-email-request-btn[data-email-sent="partial"] {
        opacity: 0.9;
        cursor: pointer;
    }
    
    .hotel-email-request-btn[data-email-sent="partial"]:hover {
        transform: scale(1.02);
    }
    
    /* Room status indicators in modal */
    .room-checkbox:disabled + label {
        opacity: 0.7;
        cursor: not-allowed;
    }
    
    .room-checkbox:disabled {
        cursor: not-allowed;
    }
    
    .form-check-label.text-success {
        font-weight: 500;
    }
    
    .form-check-label.text-primary {
        font-weight: 500;
    }
    
    /* Service status indicators in modal */
    .service-checkbox:disabled + label {
        opacity: 0.7;
        cursor: not-allowed;
    }
    
    .service-checkbox:disabled {
        cursor: not-allowed;
    }
    
    /* Resend button styling */
    .resend-btn {
        transition: all 0.2s ease;
    }
    
    .resend-btn:hover {
        transform: scale(1.05);
    }
    
    .resend-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div style="background-image: url({{ asset('portal/assets/images/service-details.png') }}); background-size: cover; background-repeat: no-repeat; background-position: center; text-align: center; padding: 2rem; ">
            <h5 style="margin: 0; font-size: 1.5rem; color: white">
                Reservation Detail
            </h5>
        </div>

        <!-- Booking Summary -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Booking Summary</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user me-2 text-primary"></i>
                            <strong>Client:</strong>
                        </div>
                        <p class="mb-0">
                            <a href="#" class="text-decoration-none" onclick="openClientsTab()">
                                {{ $booking->contact_name ?? 'N/A' }}
                            </a>
                        </p>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-phone me-2 text-success"></i>
                            <strong>Phone:</strong>
                        </div>
                        <p class="mb-0">{{ $booking->contact_email ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-users me-2 text-info"></i>
                            <strong>Persons:</strong>
                        </div>
                        <p class="mb-0">{{ $persons->count() ?? 0 }}</p>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-calendar me-2 text-warning"></i>
                            <strong>Dates:</strong>
                        </div>
                        <p class="mb-0">
                            @if($trip->trip_start_date && $trip->trip_end_date)
                                {{ \Carbon\Carbon::parse($trip->trip_start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($trip->trip_end_date)->format('d/m/Y') }}
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user-tie me-2 text-secondary"></i>
                            <strong>Staff:</strong>
                        </div>
                        <p class="mb-0">{{ $added_by->name ?? 'N/A' }}</p>
                    </div>
                </div>
                @if($booking->notes && $booking->notes->count() > 0)
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-sticky-note me-2 text-warning"></i>
                            <strong>Client Notes:</strong>
                        </div>
                        <div class="bg-light p-2 rounded">
                            @foreach($booking->notes as $note)
                                <p class="mb-1 small">{{ $note->note }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="card mt-3 d-none">
            <div class="card-body d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <h5 class="mb-0">Booking Details</h5>
                <div class="d-flex gap-3 align-items-center flex-wrap">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="reservation" id="reservation1" value="option1" checked onclick="goToStep1()" />
                        <label class="form-check-label" for="reservation1"> All </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="reservation" id="reservation2" value="option2" onclick="goToStep2()" />
                        <label class="form-check-label" for="reservation2">
                            Separate
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <!-- Dynamic Hotels Section -->
        @if($hotels && $hotels->count() > 0)
        <div class="card mt-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h5 class="mb-0">Hotel Details</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped hotel-details-table">
                        <thead>
                            <tr>
                                <th style="width: 200px;">Hotel</th>
                                <th style="width: 80px;">Check-in</th>
                                <th style="width: 80px;">Check-out</th>
                                <th style="width: 120px;">Type</th>
                                <th style="width: 120px;">Category</th>
                                <th style="width: 250px;">Persons</th>
                                <th style="width: 60px;">Rooms</th>
                                <th style="width: 80px;">Status</th>
                                <th style="width: 100px;">Email Request</th>
                                <th style="width: 60px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hotels as $index => $hotel)
                            <tr>
                                <td>{{ $hotel->hotel->name ?? 'N/A' }}</td>
                                <td>
                                    @if($hotel->check_in_date)
                                        {{ \Carbon\Carbon::parse($hotel->check_in_date)->format('d/m/Y') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if($hotel->check_out_date)
                                        {{ \Carbon\Carbon::parse($hotel->check_out_date)->format('d/m/Y') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if($hotel->rooms && $hotel->rooms->count() > 0)
                                        <div class="room-types-list">
                                            @foreach($hotel->rooms as $room)
                                                <div class="room-types-group">
                                                    <div class="room-label">Room {{ $loop->iteration }}:</div>
                                                    <div class="room-type-item">{{ $room->roomType->name ?? 'N/A' }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if($hotel->rooms && $hotel->rooms->count() > 0)
                                        <div class="room-categories-list">
                                            @foreach($hotel->rooms as $room)
                                                <div class="room-categories-group">
                                                    <div class="room-label">Room {{ $loop->iteration }}:</div>
                                                    <div class="room-category-item">{{ $room->roomCategory->name ?? 'N/A' }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if($hotel->rooms && $hotel->rooms->count() > 0)
                                        <div class="persons-list">
                                            @foreach($hotel->rooms as $room)
                                                @if($room->persons && $room->persons->count() > 0)
                                                    <div class="room-persons-group">
                                                        <div class="room-label">Room {{ $loop->iteration }}:</div>
                                                        @foreach($room->persons as $person)
                                                            <div class="person-item">{{ $person->person->person_name ?? 'Unknown' }}</div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>{{ $hotel->number_of_rooms ?? 0 }}</td>
                                <td>
                                    <select class="form-select form-select-sm hotel-status-select" 
                                            data-hotel-id="{{ $hotel->id }}" 
                                            data-booking-id="{{ $booking->id }}"
                                            style="width: 100%; max-width: 120px; font-size: 10px;">
                                        <option value="Not Confirmed" {{ ($hotel->status ?? 'Not Confirmed') == 'Not Confirmed' ? 'selected' : '' }}>Not Confirmed</option>
                                        <option value="Waiting for Confirmation of Change" {{ ($hotel->status ?? 'Not Confirmed') == 'Waiting for Confirmation of Change' ? 'selected' : '' }}>Waiting for Confirmation of Change</option>
                                        <option value="Confirmed by Email" {{ ($hotel->status ?? 'Not Confirmed') == 'Confirmed by Email' ? 'selected' : '' }}>Confirmed by Email</option>
                                        <option value="Confirmed - Added to Allotment" {{ ($hotel->status ?? 'Not Confirmed') == 'Confirmed - Added to Allotment' ? 'selected' : '' }}>Confirmed - Added to Allotment</option>
                                    </select>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info hotel-email-request-btn" 
                                            data-hotel-id="{{ $hotel->id }}" 
                                            data-booking-id="{{ $booking->id }}"
                                            data-email-sent="false"
                                            style="font-size: 9px; padding: 2px 4px;">
                                        <i class="fas fa-envelope"></i> <span class="btn-text">Send</span>
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary edit-hotel-btn" onclick="editHotel({{ $index + 1 }})" style="font-size: 10px; padding: 2px 6px;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- Dynamic Services Section -->
        @if($services && $services->count() > 0)
        <div class="card mt-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h5 class="mb-0">Service Details</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped service-details-table">
                        <thead>
                            <tr>
                                <th>Service Name</th>
                                <th>Service Date</th>
                                <th>Persons Count</th>
                                <th>Supplier Name</th>
                                <th>Service Time</th>
                                <th>Hotel Name</th>
                                <th>Cost</th>
                                <th>Notes to Supplier</th>
                                <th>Status</th>
                                <th>Email Request</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($services as $index => $service)
                            <tr>
                                <td>{{ $service->service->service_name ?? 'N/A' }}</td>
                                <td>
                                    @if($service->service_start_date)
                                        {{ \Carbon\Carbon::parse($service->service_start_date)->format('d/m/Y') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    {{ $service->number_of_person ?? 0 }}
                                    @if($service->service && count($service->service->details) > 0 && $service->service->details[0]->vehicleType)
                                        <img src="{{ $service->service->details[0]->vehicleType->getLogoUrlAttribute() }}" 
                                             alt="{{ $service->service->details[0]->vehicleType->name }}" 
                                             style="width: 50px; height: 50px; margin-left: 5px; border-radius: 3px; object-fit: cover;" 
                                             onerror="this.src='{{ asset('portal/assets/images/vehicle.png') }}'" />
                                    @endif
                                </td>
                                <td>{{ $service->supplier?->user?->name ?? 'N/A' }}</td>
                                <td>{{ $service->service_time ?? 'N/A' }}</td>
                                <td>{{ $service->destination ?? 'N/A' }}</td>
                                <td>{{ number_format($service->price ?? 0, 2) }}</td>
                                <td>
                                    @if($service->bookingServiceProviderNotes && $service->bookingServiceProviderNotes->count() > 0)
                                        @foreach($service->bookingServiceProviderNotes as $note)
                                            {{ $note->notes }}<br>
                                        @endforeach
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    <select class="form-select form-select-sm service-status-select" 
                                            data-service-id="{{ $service->id }}" 
                                            data-booking-id="{{ $booking->id }}"
                                            style="width: 100%; max-width: 120px; font-size: 10px;">
                                        <option value="Not Confirmed" {{ ($service->status ?? 'Not Confirmed') == 'Not Confirmed' ? 'selected' : '' }}>Not Confirmed</option>
                                        <option value="Waiting for Confirmation of Change" {{ ($service->status ?? 'Not Confirmed') == 'Waiting for Confirmation of Change' ? 'selected' : '' }}>Waiting for Confirmation of Change</option>
                                        <option value="Confirmed by Email" {{ ($service->status ?? 'Not Confirmed') == 'Confirmed by Email' ? 'selected' : '' }}>Confirmed by Email</option>
                                        <option value="Confirmed by WhatsApp" {{ ($service->status ?? 'Not Confirmed') == 'Confirmed by WhatsApp' ? 'selected' : '' }}>Confirmed by WhatsApp</option>
                                    </select>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info service-email-request-btn" 
                                            data-service-id="{{ $service->id }}" 
                                            data-booking-id="{{ $booking->id }}"
                                            data-email-sent="false"
                                            style="font-size: 9px; padding: 2px 4px;">
                                        <i class="fas fa-envelope"></i> <span class="btn-text">Send</span>
                                    </button>
                                </td>
                                <td>
                                    <a href="{{ route('admin.bookings.edit', ['id' => Crypt::encrypt($trip->id), 'step' => 6]) }}" class="btn btn-sm btn-outline-primary edit-service-btn" style="font-size: 10px; padding: 2px 6px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <div id="service-step-1" class="d-none">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="mb-0">Hotel Details</h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary" onclick="editHotel(1)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CUSTOMER NAME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        HOTEL
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-IN DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-OUT DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ROOM CATEGORY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ROOM TYPE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        REMARKS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        STATUS
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRMED
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-purple-status text-xs">
                                            PENDING
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Service Details</h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary" onclick="editService(1)">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic2">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        TIME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        FLIGHT NO
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DESTINATION
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        RESPONSIBLE COLLABORATOR
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        BOOKING CREATOR
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        REMARKS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        STATUS
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRM
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status text-xs">
                                            REJECTED
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="mb-0">Hotel Details</h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary" onclick="editHotel(2)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic3">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CUSTOMER NAME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        HOTEL
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-IN DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-OUT DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ROOM CATEGORY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ROOM TYPE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        REMARKS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        STATUS
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRMED
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-purple-status text-xs">
                                            PENDING
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Supplier Details</h5>
                        <h5 class="mb-0" style="color: #6bbf50">$450</h5>
                    </div>
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic4">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        TIME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        FLIGHT NO
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DESTINATION
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        RESPONSIBLE COLLABORATOR
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        BOOKING CREATOR
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        REMARKS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        STATUS
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRM
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status text-xs">
                                            REJECTED
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div id="service-step-2" class="d-none">
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="mb-0">Hotel Details</h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary" onclick="editHotel(3)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden">
                        <table class="table table-flush" id="datatable-basic">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CUSTOMER NAME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        HOTEL
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-IN DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        CHECK-OUT DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ROOM CATEGORY
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ROOM TYPE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        REMARKS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        STATUS
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRMED
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-purple-status text-xs">
                                            PENDING
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRMED
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-purple-status text-xs">
                                            PENDING
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRMED
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">
                                        Pousada Do Buriti - Barreirinhas
                                    </td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">Single Bed</td>
                                    <td class="text-sm font-weight-normal">Apartment</td>
                                    <td class="text-sm font-weight-normal">4</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-purple-status text-xs">
                                            PENDING
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="mb-0">Supplier Details</h5>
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
                                        TIME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        FLIGHT NO
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DESTINATION
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        RESPONSIBLE COLLABORATOR
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        BOOKING CREATOR
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        REMARKS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        STATUS
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRM
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status text-xs">
                                            REJECTED
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRM
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status text-xs">
                                            REJECTED
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-green-status text-xs">
                                            CONFIRM
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm font-weight-normal">10/12/2024</td>
                                    <td class="text-sm font-weight-normal">10:00 AM</td>
                                    <td class="text-sm font-weight-normal">F3954</td>
                                    <td class="text-sm font-weight-normal">
                                        The Wonders of Brazil
                                    </td>
                                    <td class="text-sm font-weight-normal">
                                        2
                                        <br />
                                        <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                    </td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Ryan Holland</td>
                                    <td class="text-sm font-weight-normal">Lorem ipsum</td>
                                    <td class="text-sm font-weight-normal">
                                        <div class="custom-status custom-red-status text-xs">
                                            REJECTED
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Clients Modal -->
    <div class="modal fade" id="clientsModal" tabindex="-1" aria-labelledby="clientsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="clientsModalLabel">Booking Clients</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Date of Birth</th>
                                    <th>Passport No.</th>
                                    <th>Phone</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($persons as $person)
                                <tr>
                                    <td>{{ $person->person_name ?? 'N/A' }}</td>
                                    <td>
                                        @if($person->person_dob)
                                            {{ \Carbon\Carbon::parse($person->person_dob)->format('d/m/Y') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $person->person_passport_no ?? 'N/A' }}</td>
                                    <td>{{ $person->person_phone ?? 'N/A' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No clients found for this booking.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function goToStep2() {
            document.getElementById('service-step-1').classList.add('d-none');
            document.getElementById('service-step-2').classList.remove('d-none');
        }

        function goToStep1() {
            document.getElementById('service-step-2').classList.add('d-none');
            document.getElementById('service-step-1').classList.remove('d-none');
        }

        function openClientsTab() {
            // Open modal with clients list
            $('#clientsModal').modal('show');
        }

        function editService(serviceId) {
            // Open service editing page (Step 6) in new tab
            window.open("{{ route('admin.bookings.edit', ['id' => Crypt::encrypt($trip->id), 'step' => 6]) }}", "_blank");
        }

        function editHotel(hotelId) {
            // Open hotel editing page (Step 5) in new tab
            window.open("{{ route('admin.bookings.edit', ['id' => Crypt::encrypt($trip->id), 'step' => 5]) }}", "_blank");
        }

        // AJAX status update functionality
        $(document).ready(function() {
            $('.hotel-status-select').on('change', function() {
                const $select = $(this);
                const hotelId = $select.data('hotel-id');
                const bookingId = $select.data('booking-id');
                const newStatus = $select.val();
                const originalStatus = $select.data('original-status') || 'Pending';

                // Show loading state
                $select.prop('disabled', true);
                $select.addClass('loading');

                $.ajax({
                    url: "{{ route('admin.bookings.api.hotel.status') }}",
                    method: 'POST',
                    data: {
                        hotel_id: hotelId,
                        booking_id: bookingId,
                        status: newStatus,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success message
                            showStatusMessage('success', 'Hotel status updated successfully!');
                            
                            // Update the select with new status
                            $select.data('original-status', newStatus);
                            
                            // Add visual feedback
                            $select.removeClass('loading').addClass('status-updated');
                            setTimeout(() => {
                                $select.removeClass('status-updated');
                            }, 2000);
                        } else {
                            // Show error message
                            showStatusMessage('error', response.message || 'Failed to update status');
                            
                            // Revert to original status
                            $select.val(originalStatus);
                        }
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        const errorMessage = response?.message || 'An error occurred while updating status';
                        
                        // Show error message
                        showStatusMessage('error', errorMessage);
                        
                        // Revert to original status
                        $select.val(originalStatus);
                    },
                    complete: function() {
                        // Re-enable select
                        $select.prop('disabled', false);
                        $select.removeClass('loading');
                    }
                });
            });

            // Service Status Updates
            $('.service-status-select').on('change', function() {
                const $select = $(this);
                const serviceId = $select.data('service-id');
                const bookingId = $select.data('booking-id');
                const newStatus = $select.val();
                const originalStatus = $select.data('original-status') || 'Not Confirmed';

                // Show loading state
                $select.prop('disabled', true);
                $select.addClass('loading');

                $.ajax({
                    url: "{{ route('admin.bookings.api.service.status') }}",
                    method: 'POST',
                    data: {
                        service_id: serviceId,
                        booking_id: bookingId,
                        status: newStatus,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            showStatusMessage('success', 'Service status updated successfully!');
                            $select.data('original-status', newStatus);
                            $select.removeClass('loading').addClass('status-updated');
                            setTimeout(() => {
                                $select.removeClass('status-updated');
                            }, 2000);
                        } else {
                            showStatusMessage('error', response.message || 'Failed to update status');
                            $select.val(originalStatus);
                        }
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        const errorMessage = response?.message || 'An error occurred while updating status';
                        showStatusMessage('error', errorMessage);
                        $select.val(originalStatus);
                    },
                    complete: function() {
                        $select.prop('disabled', false);
                        $select.removeClass('loading');
                    }
                });
            });

            // Store original status values
            $('.hotel-status-select, .service-status-select').each(function() {
                $(this).data('original-status', $(this).val());
            });

            // Hotel Email Request Modal
            $('.hotel-email-request-btn').on('click', function() {
                const hotelId = $(this).data('hotel-id');
                const bookingId = $(this).data('booking-id');
                
                // Store IDs in global variables for use in send functions
                window.currentHotelId = hotelId;
                window.currentBookingId = bookingId;
                
                // Load hotel data and show modal
                loadHotelEmailModal(hotelId, bookingId);
                $('#hotelEmailModal').modal('show');
            });

            // Service Email Request Modal
            $('.service-email-request-btn').on('click', function() {
                const serviceId = $(this).data('service-id');
                const bookingId = $(this).data('booking-id');
                
                // Store IDs in global variables for use in send functions
                window.currentServiceId = serviceId;
                window.currentBookingId = bookingId;
                
                // Load service data and show modal
                loadServiceEmailModal(serviceId, bookingId);
                $('#serviceEmailModal').modal('show');
            });

            // Send Hotel Email
            $('#sendHotelEmail').on('click', function() {
                sendHotelEmail();
            });

            // Send Service Email
            $('#sendServiceEmail').on('click', function() {
                sendServiceEmail();
            });

            // Resend Hotel Email - Open Selection Modal
            $(document).on('click', '.resend-btn[data-hotel-id]', function() {
                const hotelId = $(this).data('hotel-id');
                const bookingId = $(this).data('booking-id');
                loadHotelResendModal(hotelId, bookingId);
                $('#hotelResendModal').modal('show');
            });

            // Resend Service Email - Open Selection Modal
            $(document).on('click', '.resend-btn[data-service-id]', function() {
                const serviceId = $(this).data('service-id');
                const bookingId = $(this).data('booking-id');
                loadServiceResendModal(serviceId, bookingId);
                $('#serviceResendModal').modal('show');
            });

            // Hotel Resend Option Change
            $('input[name="resendOption"]').on('change', function() {
                if ($(this).val() === 'selected') {
                    $('#room-resend-selection').show();
                } else {
                    $('#room-resend-selection').hide();
                }
            });

            // Service Resend Option Change
            $('input[name="serviceResendOption"]').on('change', function() {
                if ($(this).val() === 'selected') {
                    $('#service-resend-selection').show();
                } else {
                    $('#service-resend-selection').hide();
                }
            });

            // Confirm Hotel Resend
            $('#confirmHotelResend').on('click', function() {
                const hotelId = window.currentResendHotelId;
                const bookingId = window.currentResendBookingId;
                const resendOption = $('input[name="resendOption"]:checked').val();
                
                if (resendOption === 'all') {
                    resendHotelEmail(hotelId, bookingId);
                } else {
                    const selectedRooms = $('.room-resend-checkbox:checked').map(function() {
                        return $(this).val();
                    }).get();
                    
                    if (selectedRooms.length === 0) {
                        showStatusMessage('error', 'Please select at least one room to resend.');
                        return;
                    }
                    
                    resendHotelEmailSelected(hotelId, bookingId, selectedRooms);
                }
                
                $('#hotelResendModal').modal('hide');
            });

            // Confirm Service Resend
            $('#confirmServiceResend').on('click', function() {
                const serviceId = window.currentResendServiceId;
                const bookingId = window.currentResendBookingId;
                const resendOption = $('input[name="serviceResendOption"]:checked').val();
                
                if (resendOption === 'all') {
                    resendServiceEmail(serviceId, bookingId);
                } else {
                    const selectedServices = $('.service-resend-checkbox:checked').map(function() {
                        return $(this).val();
                    }).get();
                    
                    if (selectedServices.length === 0) {
                        showStatusMessage('error', 'Please select at least one service to resend.');
                        return;
                    }
                    
                    resendServiceEmailSelected(serviceId, bookingId, selectedServices);
                }
                
                $('#serviceResendModal').modal('hide');
            });
        });

        // Hotel Email Modal Functions
        function loadHotelEmailModal(hotelId, bookingId) {
            $('#hotel-name').text('Hotel: Loading...');
            $('#room-selection-container').html('<p class="text-muted">Loading rooms...</p>');
            $('#date-selection-container').html('<p class="text-muted">Loading dates...</p>');
            
            // Fetch hotel data via AJAX
            $.ajax({
                url: "{{ route('admin.bookings.api.hotel.email.data') }}",
                method: 'GET',
                data: {
                    hotel_id: hotelId,
                    booking_id: bookingId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        // Update hotel name
                        $('#hotel-name').text('Hotel: ' + response.hotel.name);
                        
                        // Build room selection HTML
                        let roomHtml = '';
                        if (response.rooms && response.rooms.length > 0) {
                            response.rooms.forEach(function(room, index) {
                                const roomType = room.room_type ? room.room_type.name : 'N/A';
                                const roomCategory = room.room_category ? room.room_category.name : 'N/A';
                                const personsCount = room.persons ? room.persons.length : 0;
                                const emailSent = room.email_sent || false;
                                
                                // Determine checkbox state and styling
                                const checkedAttr = emailSent ? '' : 'checked';
                                const disabledAttr = emailSent ? 'disabled' : '';
                                const statusClass = emailSent ? 'text-success' : 'text-primary';
                                const statusIcon = emailSent ? '<i class="fas fa-check-circle text-success me-1"></i>' : '<i class="fas fa-envelope text-primary me-1"></i>';
                                const statusText = emailSent ? ' (Already Sent)' : ' (Available)';
                                
                                roomHtml += `
                                    <div class="form-check">
                                        <input class="form-check-input room-checkbox" type="checkbox" 
                                               value="${room.id}" id="room-${room.id}" ${checkedAttr} ${disabledAttr}>
                                        <label class="form-check-label ${statusClass}" for="room-${room.id}">
                                            ${statusIcon}Room ${index + 1}: ${roomType} (${roomCategory}) - ${personsCount} persons${statusText}
                                        </label>
                                    </div>
                                `;
                            });
                        } else {
                            roomHtml = '<p class="text-muted">No rooms found for this hotel.</p>';
                        }
                        $('#room-selection-container').html(roomHtml);
                        
                        // Show email status summary
                        const totalRooms = response.rooms.length;
                        const sentRooms = response.rooms.filter(room => room.email_sent).length;
                        const availableRooms = totalRooms - sentRooms;
                        
                        let statusText = '';
                        if (sentRooms === 0) {
                            statusText = `All ${totalRooms} rooms are available for email requests.`;
                        } else if (sentRooms === totalRooms) {
                            statusText = `All ${totalRooms} rooms have already been included in email requests.`;
                        } else {
                            statusText = `${sentRooms} of ${totalRooms} rooms have been sent. ${availableRooms} rooms are still available.`;
                        }
                        
                        $('#status-summary-text').text(statusText);
                        $('#email-status-summary').show();
                        
                        // Build date selection HTML (check-in and check-out dates)
                        let dateHtml = '';
                        if (response.hotel.check_in_date && response.hotel.check_out_date) {
                            const checkIn = new Date(response.hotel.check_in_date).toLocaleDateString('en-GB');
                            const checkOut = new Date(response.hotel.check_out_date).toLocaleDateString('en-GB');
                            
                            dateHtml = `
                                <div class="form-check">
                                    <input class="form-check-input date-checkbox" type="checkbox" 
                                           value="${response.hotel.check_in_date}_${response.hotel.check_out_date}" 
                                           id="dates-${response.hotel.id}" checked>
                                    <label class="form-check-label" for="dates-${response.hotel.id}">
                                        ${checkIn} to ${checkOut}
                                    </label>
                                </div>
                            `;
                        } else {
                            dateHtml = '<p class="text-muted">No dates found for this hotel.</p>';
                        }
                        $('#date-selection-container').html(dateHtml);
                    } else {
                        alert('Error loading hotel data: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function(xhr) {
                    console.error('Error loading hotel data:', xhr);
                    alert('Error loading hotel data. Please try again.');
                }
            });
        }

        function sendHotelEmail() {
            const selectedRooms = $('.room-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            
            const selectedDates = $('.date-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            
            if (selectedRooms.length === 0 || selectedDates.length === 0) {
                showStatusMessage('error', 'Please select at least one room and one date range.');
                return;
            }
            
            // Show loading state
            $('#sendHotelEmail').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');
            
            // Get hotel and booking IDs from the button that opened the modal
            const $openingButton = $('.hotel-email-request-btn[data-hotel-id="' + window.currentHotelId + '"]');
            const hotelId = window.currentHotelId;
            const bookingId = window.currentBookingId;
            
            // Real AJAX call for sending hotel email
            $.ajax({
                url: "{{ route('admin.bookings.api.hotel.email.send') }}",
                method: 'POST',
                data: {
                    hotel_id: hotelId,
                    booking_id: bookingId,
                    selected_rooms: selectedRooms,
                    selected_dates: selectedDates,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        showStatusMessage('success', 'Hotel email request sent successfully!');
                        $('#hotelEmailModal').modal('hide');
                        
                        // Update the button visual indicator - check if all rooms are now sent
                        const $button = $('.hotel-email-request-btn[data-hotel-id="' + hotelId + '"]');
                        
                        // Re-check the email status to get updated room counts
                        $.ajax({
                            url: '{{ route("admin.bookings.api.email.status") }}',
                            method: 'POST',
                            data: {
                                booking_id: bookingId,
                                type: 'hotel',
                                item_ids: [hotelId],
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(statusResponse) {
                                if (statusResponse.success && statusResponse.status[hotelId]) {
                                    const status = statusResponse.status[hotelId];
                                    if (status.all_rooms_sent) {
                                        // All rooms sent - show "Sent" (green)
                                        $button.removeClass('btn-outline-info btn-warning').addClass('btn-success');
                                        $button.find('.btn-text').text('Sent');
                                        $button.find('i').removeClass('fa-envelope fa-exclamation-triangle').addClass('fa-check');
                                        $button.attr('data-email-sent', 'true');
                                        $button.prop('disabled', true);
                                    } else {
                                        // Some rooms sent - show "Partial" (orange)
                                        $button.removeClass('btn-outline-info btn-success').addClass('btn-warning');
                                        $button.find('.btn-text').text(`Partial (${status.sent_count}/${status.total_rooms})`);
                                        $button.find('i').removeClass('fa-envelope fa-check').addClass('fa-exclamation-triangle');
                                        $button.attr('data-email-sent', 'partial');
                                        $button.prop('disabled', false);
                                    }
                                }
                            }
                        });
                    } else {
                        showStatusMessage('error', response.message || 'Failed to send email request');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    const errorMessage = response?.message || 'An error occurred while sending email request';
                    showStatusMessage('error', errorMessage);
                },
                complete: function() {
                    $('#sendHotelEmail').prop('disabled', false).html('<i class="fas fa-envelope"></i> Send Request');
                }
            });
        }

        // Service Email Modal Functions
        function loadServiceEmailModal(serviceId, bookingId) {
            $('#supplier-name').text('Supplier: Loading...');
            $('#service-selection-container').html('<p class="text-muted">Loading services...</p>');
            
            // Fetch service data via AJAX
            $.ajax({
                url: "{{ route('admin.bookings.api.service.email.data') }}",
                method: 'GET',
                data: {
                    service_id: serviceId,
                    booking_id: bookingId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        // Update supplier name
                        $('#supplier-name').text('Supplier: ' + response.supplier.name);
                        
                        // Build service selection HTML with status indicators
                        let serviceHtml = '';
                        if (response.services && response.services.length > 0) {
                            response.services.forEach(function(service, index) {
                                const serviceName = service.service ? service.service.service_name : 'N/A';
                                const serviceDate = service.service_start_date ? 
                                    new Date(service.service_start_date).toLocaleDateString('en-GB') : 'N/A';
                                const serviceTime = service.service_time || 'N/A';
                                const emailSent = service.email_sent || false;
                                
                                // Determine checkbox state and styling
                                const checkedAttr = emailSent ? '' : 'checked';
                                const disabledAttr = emailSent ? 'disabled' : '';
                                const statusClass = emailSent ? 'text-success' : 'text-primary';
                                const statusIcon = emailSent ? '<i class="fas fa-check-circle text-success me-1"></i>' : '<i class="fas fa-envelope text-primary me-1"></i>';
                                const statusText = emailSent ? ' (Already Sent)' : ' (Available)';
                                
                                serviceHtml += `
                                    <div class="form-check">
                                        <input class="form-check-input service-checkbox" type="checkbox" 
                                               value="${service.id}" id="service-${service.id}" ${checkedAttr} ${disabledAttr}>
                                        <label class="form-check-label ${statusClass}" for="service-${service.id}">
                                            ${statusIcon}${serviceName} (${serviceDate} at ${serviceTime})${statusText}
                                        </label>
                                    </div>
                                `;
                            });
                        } else {
                            serviceHtml = '<p class="text-muted">No services found for this supplier.</p>';
                        }
                        $('#service-selection-container').html(serviceHtml);
                        
                        // Show email status summary
                        const totalServices = response.services.length;
                        const sentServices = response.services.filter(service => service.email_sent).length;
                        const availableServices = totalServices - sentServices;
                        
                        let statusText = '';
                        if (sentServices === 0) {
                            statusText = `All ${totalServices} services are available for email requests.`;
                        } else if (sentServices === totalServices) {
                            statusText = `All ${totalServices} services have already been included in email requests.`;
                        } else {
                            statusText = `${sentServices} of ${totalServices} services have been sent. ${availableServices} services are still available.`;
                        }
                        
                        $('#service-status-summary-text').text(statusText);
                        $('#service-email-status-summary').show();
                    } else {
                        alert('Error loading service data: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function(xhr) {
                    console.error('Error loading service data:', xhr);
                    alert('Error loading service data. Please try again.');
                }
            });
        }

        function sendServiceEmail() {
            const selectedServices = $('.service-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            
            if (selectedServices.length === 0) {
                showStatusMessage('error', 'Please select at least one service.');
                return;
            }
            
            // Show loading state
            $('#sendServiceEmail').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');
            
            // Get service and booking IDs from the button that opened the modal
            const serviceId = window.currentServiceId;
            const bookingId = window.currentBookingId;
            
            // Real AJAX call for sending service email
            $.ajax({
                url: "{{ route('admin.bookings.api.service.email.send') }}",
                method: 'POST',
                data: {
                    service_id: serviceId,
                    booking_id: bookingId,
                    selected_services: selectedServices,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        showStatusMessage('success', 'Service email request sent successfully!');
                        $('#serviceEmailModal').modal('hide');
                        
                        // Update the button visual indicator - check if all services are now sent
                        const $button = $('.service-email-request-btn[data-service-id="' + serviceId + '"]');
                        
                        // Re-check the email status to get updated service counts
                        $.ajax({
                            url: '{{ route("admin.bookings.api.email.status") }}',
                            method: 'POST',
                            data: {
                                booking_id: bookingId,
                                type: 'service',
                                item_ids: [serviceId],
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(statusResponse) {
                                if (statusResponse.success && statusResponse.status[serviceId]) {
                                    const status = statusResponse.status[serviceId];
                                    if (status) {
                                        // All services sent - show "Sent" (green)
                                        $button.removeClass('btn-outline-info btn-warning').addClass('btn-success');
                                        $button.find('.btn-text').text('Sent');
                                        $button.find('i').removeClass('fa-envelope fa-exclamation-triangle').addClass('fa-check');
                                        $button.attr('data-email-sent', 'true');
                                        $button.prop('disabled', true);
                                    }
                                }
                            }
                        });
                    } else {
                        showStatusMessage('error', response.message || 'Failed to send email request');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    const errorMessage = response?.message || 'An error occurred while sending email request';
                    showStatusMessage('error', errorMessage);
                },
                complete: function() {
                    $('#sendServiceEmail').prop('disabled', false).html('<i class="fas fa-envelope"></i> Send Request');
                }
            });
        }

        function showStatusMessage(type, message) {
            // Remove existing messages
            $('.status-message').remove();
            
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            const messageHtml = `
                <div class="alert ${alertClass} status-message alert-dismissible fade show" 
                     style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                    <i class="fas ${icon} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            $('body').append(messageHtml);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                $('.status-message').fadeOut(500, function() {
                    $(this).remove();
                });
            }, 5000);
        }

        // Check email status for hotels and services
        function checkEmailStatus() {
            const bookingId = {{ $booking->id }};
            
            // Check hotel email status
            const hotelIds = $('.hotel-email-request-btn').map(function() {
                return $(this).data('hotel-id');
            }).get();
            
            if (hotelIds.length > 0) {
                $.ajax({
                    url: '{{ route("admin.bookings.api.email.status") }}',
                    method: 'POST',
                    data: {
                        booking_id: bookingId,
                        type: 'hotel',
                        item_ids: hotelIds,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('.hotel-email-request-btn').each(function() {
                                const hotelId = $(this).data('hotel-id');
                                const status = response.status[hotelId];
                                
                                if (status && status.has_emails) {
                                    if (status.all_rooms_sent) {
                                        // All rooms have been sent - show "Sent" with resend option
                                        $(this).removeClass('btn-outline-info').addClass('btn-success');
                                        $(this).find('.btn-text').text('Sent');
                                        $(this).find('i').removeClass('fa-envelope').addClass('fa-check');
                                        $(this).attr('data-email-sent', 'true');
                                        $(this).prop('disabled', false);
                                        
                                        // Add resend button
                                        if (!$(this).next('.resend-btn').length) {
                                            $(this).after(`
                                                <button class="btn btn-sm btn-outline-warning resend-btn ms-1" 
                                                        data-hotel-id="${hotelId}" 
                                                        data-booking-id="${bookingId}"
                                                        style="font-size: 9px; padding: 2px 4px;">
                                                    <i class="fas fa-redo"></i> Resend
                                                </button>
                                            `);
                                        }
                                    } else {
                                        // Some rooms sent - show "Partial" (orange)
                                        $(this).removeClass('btn-outline-info').addClass('btn-warning');
                                        $(this).find('.btn-text').text(`Partial (${status.sent_count}/${status.total_rooms})`);
                                        $(this).find('i').removeClass('fa-envelope').addClass('fa-exclamation-triangle');
                                        $(this).attr('data-email-sent', 'partial');
                                        $(this).prop('disabled', false);
                                    }
                                }
                            });
                        }
                    }
                });
            }
            
            // Check service email status
            const serviceIds = $('.service-email-request-btn').map(function() {
                return $(this).data('service-id');
            }).get();
            
            if (serviceIds.length > 0) {
                $.ajax({
                    url: '{{ route("admin.bookings.api.email.status") }}',
                    method: 'POST',
                    data: {
                        booking_id: bookingId,
                        type: 'service',
                        item_ids: serviceIds,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('.service-email-request-btn').each(function() {
                                const serviceId = $(this).data('service-id');
                                const isSent = response.status[serviceId];
                                
                                if (isSent) {
                                    $(this).removeClass('btn-outline-info').addClass('btn-success');
                                    $(this).find('.btn-text').text('Sent');
                                    $(this).find('i').removeClass('fa-envelope').addClass('fa-check');
                                    $(this).attr('data-email-sent', 'true');
                                    $(this).prop('disabled', false);
                                    
                                    // Add resend button
                                    if (!$(this).next('.resend-btn').length) {
                                        $(this).after(`
                                            <button class="btn btn-sm btn-outline-warning resend-btn ms-1" 
                                                    data-service-id="${serviceId}" 
                                                    data-booking-id="${bookingId}"
                                                    style="font-size: 9px; padding: 2px 4px;">
                                                <i class="fas fa-redo"></i> Resend
                                            </button>
                                        `);
                                    }
                                }
                            });
                        }
                    }
                });
            }
        }

        // Call email status check on page load
        $(document).ready(function() {
            checkEmailStatus();
        });

        // Resend Hotel Email Function
        function resendHotelEmail(hotelId, bookingId) {
            if (!confirm('Are you sure you want to resend the email request for this hotel? This will send the same email again.')) {
                return;
            }

            const $button = $(`.resend-btn[data-hotel-id="${hotelId}"]`);
            $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Resending...');

            $.ajax({
                url: '{{ route("admin.bookings.api.hotel.email.resend") }}',
                method: 'POST',
                data: {
                    hotel_id: hotelId,
                    booking_id: bookingId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showStatusMessage('success', 'Hotel email request resent successfully!');
                        $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                    } else {
                        showStatusMessage('error', response.message || 'Failed to resend email request');
                        $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    const errorMessage = response?.message || 'An error occurred while resending email request';
                    showStatusMessage('error', errorMessage);
                    $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                }
            });
        }

        // Resend Service Email Function
        function resendServiceEmail(serviceId, bookingId) {
            const $button = $(`.resend-btn[data-service-id="${serviceId}"]`);
            $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Resending...');

            $.ajax({
                url: '{{ route("admin.bookings.api.service.email.resend") }}',
                method: 'POST',
                data: {
                    service_id: serviceId,
                    booking_id: bookingId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showStatusMessage('success', 'Service email request resent successfully!');
                        $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                    } else {
                        showStatusMessage('error', response.message || 'Failed to resend email request');
                        $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    const errorMessage = response?.message || 'An error occurred while resending email request';
                    showStatusMessage('error', errorMessage);
                    $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                }
            });
        }

        // Load Hotel Resend Modal
        function loadHotelResendModal(hotelId, bookingId) {
            window.currentResendHotelId = hotelId;
            window.currentResendBookingId = bookingId;
            
            $('#resend-hotel-name').text('Hotel: Loading...');
            $('#room-resend-container').html('<p class="text-muted">Loading rooms...</p>');
            
            // Fetch hotel data for resend
            $.ajax({
                url: "{{ route('admin.bookings.api.hotel.email.data') }}",
                method: 'GET',
                data: {
                    hotel_id: hotelId,
                    booking_id: bookingId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        $('#resend-hotel-name').text('Hotel: ' + response.hotel.name);
                        
                        // Build room selection for resend
                        let roomHtml = '';
                        if (response.rooms && response.rooms.length > 0) {
                            response.rooms.forEach(function(room, index) {
                                const roomType = room.room_type ? room.room_type.name : 'N/A';
                                const roomCategory = room.room_category ? room.room_category.name : 'N/A';
                                const personsCount = room.persons ? room.persons.length : 0;
                                
                                roomHtml += `
                                    <div class="form-check">
                                        <input class="form-check-input room-resend-checkbox" type="checkbox" 
                                               value="${room.id}" id="resend-room-${room.id}" checked>
                                        <label class="form-check-label" for="resend-room-${room.id}">
                                            Room ${index + 1}: ${roomType} (${roomCategory}) - ${personsCount} persons
                                        </label>
                                    </div>
                                `;
                            });
                        } else {
                            roomHtml = '<p class="text-muted">No rooms found for this hotel.</p>';
                        }
                        $('#room-resend-container').html(roomHtml);
                    } else {
                        alert('Error loading hotel data: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function(xhr) {
                    console.error('Error loading hotel data:', xhr);
                    alert('Error loading hotel data. Please try again.');
                }
            });
        }

        // Load Service Resend Modal
        function loadServiceResendModal(serviceId, bookingId) {
            window.currentResendServiceId = serviceId;
            window.currentResendBookingId = bookingId;
            
            $('#resend-supplier-name').text('Supplier: Loading...');
            $('#service-resend-container').html('<p class="text-muted">Loading services...</p>');
            
            // Fetch service data for resend
            $.ajax({
                url: "{{ route('admin.bookings.api.service.email.data') }}",
                method: 'GET',
                data: {
                    service_id: serviceId,
                    booking_id: bookingId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        $('#resend-supplier-name').text('Supplier: ' + response.supplier.name);
                        
                        // Build service selection for resend
                        let serviceHtml = '';
                        if (response.services && response.services.length > 0) {
                            response.services.forEach(function(service, index) {
                                const serviceName = service.service ? service.service.service_name : 'N/A';
                                const serviceDate = service.service_start_date ? 
                                    new Date(service.service_start_date).toLocaleDateString('en-GB') : 'N/A';
                                const serviceTime = service.service_time || 'N/A';
                                
                                serviceHtml += `
                                    <div class="form-check">
                                        <input class="form-check-input service-resend-checkbox" type="checkbox" 
                                               value="${service.id}" id="resend-service-${service.id}" checked>
                                        <label class="form-check-label" for="resend-service-${service.id}">
                                            ${serviceName} (${serviceDate} at ${serviceTime})
                                        </label>
                                    </div>
                                `;
                            });
                        } else {
                            serviceHtml = '<p class="text-muted">No services found for this supplier.</p>';
                        }
                        $('#service-resend-container').html(serviceHtml);
                    } else {
                        alert('Error loading service data: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function(xhr) {
                    console.error('Error loading service data:', xhr);
                    alert('Error loading service data. Please try again.');
                }
            });
        }

        // Resend Hotel Email with Selected Rooms
        function resendHotelEmailSelected(hotelId, bookingId, selectedRooms) {
            const $button = $(`.resend-btn[data-hotel-id="${hotelId}"]`);
            $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Resending...');

            $.ajax({
                url: '{{ route("admin.bookings.api.hotel.email.resend.selected") }}',
                method: 'POST',
                data: {
                    hotel_id: hotelId,
                    booking_id: bookingId,
                    selected_rooms: selectedRooms,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showStatusMessage('success', 'Hotel email request resent successfully for selected rooms!');
                        $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                    } else {
                        showStatusMessage('error', response.message || 'Failed to resend email request');
                        $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    const errorMessage = response?.message || 'An error occurred while resending email request';
                    showStatusMessage('error', errorMessage);
                    $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                }
            });
        }

        // Resend Service Email with Selected Services
        function resendServiceEmailSelected(serviceId, bookingId, selectedServices) {
            const $button = $(`.resend-btn[data-service-id="${serviceId}"]`);
            $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Resending...');

            $.ajax({
                url: '{{ route("admin.bookings.api.service.email.resend.selected") }}',
                method: 'POST',
                data: {
                    service_id: serviceId,
                    booking_id: bookingId,
                    selected_services: selectedServices,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showStatusMessage('success', 'Service email request resent successfully for selected services!');
                        $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                    } else {
                        showStatusMessage('error', response.message || 'Failed to resend email request');
                        $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    const errorMessage = response?.message || 'An error occurred while resending email request';
                    showStatusMessage('error', errorMessage);
                    $button.prop('disabled', false).html('<i class="fas fa-redo"></i> Resend');
                }
            });
        }
    </script>

    <!-- Hotel Email Request Modal -->
    <div class="modal fade" id="hotelEmailModal" tabindex="-1" aria-labelledby="hotelEmailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="hotelEmailModalLabel">Send Hotel Email Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="hotel-selection">
                        <h6 id="hotel-name">Hotel: Loading...</h6>
                        
                        <!-- Email Status Summary -->
                        <div class="email-status-summary mt-2 mb-3" id="email-status-summary" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <span id="status-summary-text">Loading status...</span>
                            </div>
                        </div>
                        
                        <!-- Room Selection -->
                        <div class="room-selection mt-3">
                            <h6>Select Rooms:</h6>
                            <div id="room-selection-container">
                                <p class="text-muted">Loading rooms...</p>
                            </div>
                        </div>
                        
                        <!-- Date Range Selection -->
                        <div class="date-selection mt-3">
                            <h6>Select Date Ranges:</h6>
                            <div id="date-selection-container">
                                <p class="text-muted">Loading dates...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="sendHotelEmail">
                        <i class="fas fa-envelope"></i> Send Request
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Email Request Modal -->
    <div class="modal fade" id="serviceEmailModal" tabindex="-1" aria-labelledby="serviceEmailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceEmailModalLabel">Send Service Email Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="service-selection">
                        <h6 id="supplier-name">Supplier: Loading...</h6>
                        
                        <!-- Email Status Summary -->
                        <div class="email-status-summary mt-2 mb-3" id="service-email-status-summary" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <span id="service-status-summary-text">Loading status...</span>
                            </div>
                        </div>
                        
                        <!-- Service Selection -->
                        <div class="service-selection mt-3">
                            <h6>Select Services:</h6>
                            <div id="service-selection-container">
                                <p class="text-muted">Loading services...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="sendServiceEmail">
                        <i class="fas fa-envelope"></i> Send Request
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hotel Resend Selection Modal -->
    <div class="modal fade" id="hotelResendModal" tabindex="-1" aria-labelledby="hotelResendModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="hotelResendModalLabel">Resend Hotel Email Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="hotel-resend-selection">
                        <h6 id="resend-hotel-name">Hotel: Loading...</h6>
                        
                        <!-- Resend Options -->
                        <div class="resend-options mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="resendOption" id="resendAll" value="all" checked>
                                <label class="form-check-label" for="resendAll">
                                    <strong>Resend All Rooms</strong> - Send the complete email again with all rooms
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="resendOption" id="resendSelected" value="selected">
                                <label class="form-check-label" for="resendSelected">
                                    <strong>Resend Selected Rooms</strong> - Choose specific rooms to resend
                                </label>
                            </div>
                        </div>
                        
                        <!-- Room Selection for Resend -->
                        <div class="room-resend-selection mt-3" id="room-resend-selection" style="display: none;">
                            <h6>Select Rooms to Resend:</h6>
                            <div id="room-resend-container">
                                <p class="text-muted">Loading rooms...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="confirmHotelResend">
                        <i class="fas fa-redo"></i> Resend Email
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Resend Selection Modal -->
    <div class="modal fade" id="serviceResendModal" tabindex="-1" aria-labelledby="serviceResendModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceResendModalLabel">Resend Service Email Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="service-resend-selection">
                        <h6 id="resend-supplier-name">Supplier: Loading...</h6>
                        
                        <!-- Resend Options -->
                        <div class="resend-options mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="serviceResendOption" id="serviceResendAll" value="all" checked>
                                <label class="form-check-label" for="serviceResendAll">
                                    <strong>Resend All Services</strong> - Send the complete email again with all services
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="serviceResendOption" id="serviceResendSelected" value="selected">
                                <label class="form-check-label" for="serviceResendSelected">
                                    <strong>Resend Selected Services</strong> - Choose specific services to resend
                                </label>
                            </div>
                        </div>
                        
                        <!-- Service Selection for Resend -->
                        <div class="service-resend-selection mt-3" id="service-resend-selection" style="display: none;">
                            <h6>Select Services to Resend:</h6>
                            <div id="service-resend-container">
                                <p class="text-muted">Loading services...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="confirmServiceResend">
                        <i class="fas fa-redo"></i> Resend Email
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
