@extends('layout.portal.master')
@section('title')
    Services
@endsection
@section('type')
    Supplier
@endsection
@section('page')
    Services
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/service-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('supplier.dashboard') }}">Services</a></li>
        </ol>
        <h6 class="mt-0">Services</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row g-3">
            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" id="cardUpComing">
                    <div class="card-body p-3">
                        <p class="text-sm mb-5 text-capitalize font-weight-bold">
                            Upcoming Services
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0">
                                        {{ $upcoming_services->count() }}
                                        <span class="text-success text-sm font-weight-bolder">0</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/booking-white.png') }}" alt="UpComing Services" style="width: 20px; height:20px;" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" id="cardConfirmed">
                    <div class="card-body p-3">
                        <p class="text-sm mb-5 text-capitalize font-weight-bold">
                            Confirmed Services
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0">
                                        {{ $confirmed_services->count() }}
                                        <span class="text-success text-sm font-weight-bolder">0</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/booking-white.png') }}" alt="Confirmed Services" style="width: 20px; height:20px;" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" id="cardNotConfirmed">
                    <div class="card-body p-3">
                        <p class="text-sm mb-5 text-capitalize font-weight-bold">
                            Services Not Confirmed
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0">
                                        {{ $notConfirmed_services->count() }}
                                        <span class="text-success text-sm font-weight-bolder">0</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/booking-white.png') }}" alt="Services Not Confirmed" style="width: 20px; height:20px;" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" id="cardRejected">
                    <div class="card-body p-3">
                        <p class="text-sm mb-5 text-capitalize font-weight-bold">
                            Rejected Services
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0">
                                        {{ $rejected_services->count() }}
                                        <span class="text-success text-sm font-weight-bolder">0</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; ">
                                    <img src="{{ asset('portal/assets/images/booking-white.png') }}" alt="Rejected Services" style="width: 20px; height:20px;" />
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
                    <h5 class="mb-0 col-12 col-md-3">Services</h5>
                    <div class="d-flex flex-wrap justify-content-end align-items-center col-12 col-md-9 gap-2">
                        <div class="form-group mb-0 me-2 w-100 w-md-auto" style="min-width: 180px">
                            <select class="form-select">
                                <option>Scheduled Services</option>
                                <option>Today</option>
                                <option>Tomorrow</option>
                                <option>Next 7 Days</option>
                            </select>
                        </div>
                        <div class="input-group me-2 w-100 w-md-auto">
                            <span class="input-group-text" id="basic-addon1">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="bookingServiceSearchBox" class="form-control" placeholder="Search" />
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive custom-table-header" style="overflow-y: hidden; height: auto;">
                        <table class="table table-flush" id="booking-services-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        TIME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        PEOPLE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs w-10 font-weight-bolder opacity-7">
                                        CUSTOMER <br />
                                        NAME
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs w-10 font-weight-bolder opacity-7">
                                        FLIGHT
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs w-10 font-weight-bolder opacity-7">
                                        HOTEL
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs w-40 font-weight-bolder opacity-7">
                                        SERVICE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs w-20 font-weight-bolder opacity-7">
                                        SCHEDULED <br />
                                        SERVICES
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs w-20 font-weight-bolder opacity-7">
                                        REMARKS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs w-20 font-weight-bolder opacity-7">
                                        COST
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs w-20 font-weight-bolder opacity-7">
                                        SERVICE <br />
                                        STATUS
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ACTION
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking_services as $booking_service)
                                    <tr data-status="{{ $booking_service->status }}">
                                        <td class="text-sm font-weight-bold">{{ Carbon\carbon::parse($booking_service->service_start_date)->format('d/m/Y') }}</td>
                                        <td class="text-sm font-weight-normal">{{ \Carbon\Carbon::parse($booking_service->service_time)->format('h:i A') ?? '' }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ $booking_service->number_of_person }}
                                            <br />
                                            <img src="{{ asset('portal/assets/images/car.png') }}" alt="" class="mt-3" />
                                        </td>
                                        <td class="text-sm font-weight-normal">{{ $booking_service->booking->contact_name }}</td>
                                        <td class="text-sm font-weight-normal" style="white-space: nowrap;">
                                            {{ $booking_service->service->type == 'Flight' ? $booking_service->service->flight_no : '' }}
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            @php
                                                foreach ($booking_service->booking->bookingHotels as $hotel) {
                                                    echo $hotel->hotel->name . '<br>';
                                                }
                                            @endphp
                                        </td>
                                        <td class="text-sm font-weight-normal" style="width: 150px; white-space: normal;">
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
                                        </td>
                                        <td class="text-sm font-weight-normal">-</td>
                                        <td class="text-sm font-weight-normal">
                                            @php
                                                foreach ($booking_service->booking->serviceNotes as $remark) {
                                                    echo $remark->notes . '<br>';
                                                }
                                            @endphp
                                        </td>
                                        <td class="text-sm font-weight-normal">${{ $booking_service->price }}</td>
                                        <td class="text-sm font-weight-normal">
                                            @php
                                                $statusClass = '';
                                                $statusText = strtoupper($booking_service->status);
                                                if ($booking_service->status == 'Confirmed') {
                                                    $statusClass = 'custom-green-status';
                                                } elseif ($booking_service->status == 'UpComing') {
                                                    $statusClass = 'custom-yellow-status';
                                                    $statusText = 'UPCOMING';
                                                } elseif ($booking_service->status == 'Not Confirmed') {
                                                    $statusClass = 'custom-purple-status';
                                                    $statusText = 'NOT CONFIRMED';
                                                } elseif ($booking_service->status == 'Rejected') {
                                                    $statusClass = 'custom-red-status';
                                                }
                                            @endphp
                                            <div class="custom-status {{ $statusClass }} text-xs">
                                                {{ $statusText }}
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <a class="cursor-pointer d-flex align-items-center gap-3" href="{{ route('supplier.service.details', Crypt::encrypt($booking_service->id)) }}">
                                                <img src="{{ asset('portal/assets/images/view-icon.png') }}" alt="" />
                                            </a>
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
@endsection

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const bookingServicesTableSearch = new simpleDatatables.DataTable("#booking-services-table", {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                labels: {
                    placeholder: "Search...",
                    perPage: "{select} entries per page",
                    noRows: `<div style="text-align: center;">
                        <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `,
                    info: "Showing {start} to {end} of {rows} entries"
                }
            });

            const searchInput = document.getElementById('bookingServiceSearchBox');
            if (searchInput && bookingServicesTableSearch) {
                searchInput.addEventListener('input', function(e) {
                    bookingServicesTableSearch.search(e.target.value);
                });
            }

            const statusCards = {
                'cardUpComing': 'UpComing',
                'cardConfirmed': 'Confirmed',
                'cardNotConfirmed': 'Not Confirmed',
                'cardRejected': 'Rejected'
            };

            function resetCardStyles(card) {
                card.style.backgroundColor = "";
                card.querySelectorAll("p, h5").forEach(textElement => {
                    textElement.style.color = "";
                });
                card.querySelectorAll("h5 span").forEach(spanElement => {
                    spanElement.style.color = "";
                });

                const icon = card.querySelector(".icon");
                if (icon) icon.style.backgroundColor = "#2a4885";

                const img = card.querySelector(".icon img");
                if (img && img.src.includes("booking.png")) {
                    img.src = img.src.replace("booking.png", "booking-white.png");
                }
            }

            function activateCard(card) {
                card.style.backgroundColor = "#2e5492";
                card.querySelectorAll("p, h5, h5 span").forEach(textElement => {
                    textElement.style.color = "white";
                });

                const icon = card.querySelector(".icon");
                if (icon) icon.style.backgroundColor = "white";

                const img = card.querySelector(".icon img");
                if (img && img.src.includes("booking-white.png")) {
                    img.src = img.src.replace("booking-white.png", "booking.png");
                }
            }

            function styleActiveCard(activeCardElement) {
                document.querySelectorAll('.row.g-3 .card[id]').forEach(card => {
                    if (statusCards.hasOwnProperty(card.id)) {
                        resetCardStyles(card);
                    }
                });
                activateCard(activeCardElement);
            }

            function filterTableRowsByStatus(status) {
                const tableBody = document.querySelector("#booking-services-table tbody");
                if (!tableBody) return;
                const dataRows = tableBody.querySelectorAll('tr[data-status]');

                dataRows.forEach(row => {
                    const rowStatus = row.getAttribute('data-status');
                    if (status === 'all' || rowStatus === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
                if (bookingServicesTableSearch) {
                    bookingServicesTableSearch.refresh();
                }
            }

            for (const cardId in statusCards) {
                const cardElement = document.getElementById(cardId);
                if (cardElement) {
                    cardElement.addEventListener('click', function() {
                        const statusToFilter = statusCards[cardId];
                        styleActiveCard(this);
                        filterTableRowsByStatus(statusToFilter);
                    });
                }
            }

            const tableWrapper = document.querySelector('.table-responsive.custom-table-header');
            if (tableWrapper) {
                tableWrapper.style.display = 'block';
            }

            filterTableRowsByStatus('all');

        });
    </script>
@endsection
