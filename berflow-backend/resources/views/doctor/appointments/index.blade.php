@extends('layouts.portal.master')
@section('title')
    Appointments
@endsection
@section('type')
    Doctor
@endsection
@section('style')
    <style>
        .card {
            pointer-events: auto;
        }

        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .active-circle {
            position: absolute;
            margin-left: 45px;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 170px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                opacity: 1;
            }
        }


        .video-box video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #local-video video,
        #remote-video video {
            width: 100%;
            height: 100%;
            object-fit: contain;
            /* or 'cover' if you prefer full crop zoom */
        }

        .control-btn {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            font-size: 18px;
            transition: all 0.3s ease-in-out;
        }

        .control-btn:hover {
            transform: scale(1.1);
        }

        .btn-muted {
            background-color: #dc3545 !important;
            /* Red background for muted */
            color: white !important;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div>
                <img src="{{ asset('portal/assets/img/Appointments gray.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Appointments
            </li>
        </ol>
        <h6>Appointments</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- Card header -->


                    <div class="" id="Divone">
                        <div class="row m-3">

                            <div class="card-header pb-0  mb-0">
                                <div class="row align-items-center">
                                    <!-- Left Section -->
                                    <div class="col-md-2">
                                        <h5 class="mb-0">Appointments</h5>
                                    </div>

                                    <!-- Right Section -->
                                    <div class="col-md-10">
                                        <form method="POST" action="{{ route('doctor.appointments.index') }}">
                                            @csrf
                                            <div class="d-flex gap-2 flex-wrap justify-content-end">

                                                <!-- Status Dropdown -->
                                                <div class="flex-grow-1 flex-md-shrink-0">
                                                    <select class="form-control" name="status" id="choices-category">
                                                        <option value="">Status</option>
                                                        <option value="Start"
                                                            {{ request()->input('status') == 'Start' ? 'selected' : '' }}>
                                                            Start</option>
                                                        <option value="Pending"
                                                            {{ request()->input('status') == 'Pending' ? 'selected' : '' }}>
                                                            Pending</option>
                                                        <option value="Cancelled"
                                                            {{ request()->input('status') == 'Cancelled' ? 'selected' : '' }}>
                                                            Cancelled</option>
                                                        <option value="Progress"
                                                            {{ request()->input('status') == 'In-progress' ? 'selected' : '' }}>
                                                            Progress</option>
                                                        <option value="Completed"
                                                            {{ request()->input('status') == 'Completed' ? 'selected' : '' }}>
                                                            Completed</option>
                                                    </select>
                                                </div>

                                                <!-- From Date -->
                                                <div class="flex-shrink-0">
                                                    <div class="input-group">
                                                        <input type="date" name="from_date"
                                                            value="{{ request()->input('from_date') ?? '' }}"
                                                            class="form-control" placeholder="From">
                                                    </div>
                                                </div>

                                                <!-- To Date -->
                                                <div class="flex-shrink-0">
                                                    <div class="input-group">
                                                        <input type="date" name="to_date"
                                                            value="{{ request()->input('to_date') ?? '' }}"
                                                            class="form-control" placeholder="To">
                                                    </div>
                                                </div>

                                                <!-- Search Input -->
                                                <div class="flex-shrink-0">
                                                    <div class="input-group">
                                                        <span class="input-group-text text-body">
                                                            <i class="fas fa-search" aria-hidden="true"></i>
                                                        </span>
                                                        <input type="text" name="search"
                                                            value="{{ request()->input('search') ?? '' }}"
                                                            class="form-control" placeholder="Type here...">
                                                    </div>
                                                </div>

                                                <!-- Filter Button -->
                                                <div class="flex-shrink-0">
                                                    <button type="submit" class="btn btn-primary">Filter</button>
                                                </div>

                                                <!-- View Toggle Icons -->
                                                <div class="flex-shrink-0">
                                                    <img src="{{ asset('portal/assets/img/grid view.png') }}"
                                                        width="40px" onclick="switchBackDocument()" />
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <img src="{{ asset('portal/assets/img/table view.png') }}"
                                                        width="40px" onclick="switchDocument()" />
                                                </div>

                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class=" m-3 border-radius-lg" style="background-color: #DFF7F5;">
                            <h5 class="p-3 ">Appointment Requests</h5>
                            <div id="carouselExampleIndicators" class="carousel slide mx-2" data-bs-ride="carousel">
                                @php
                                    $chunkedAppointments = $pendingAppointments->chunk(4); // Split into groups of 4 for carousel items
                                @endphp
                                @if ($pendingAppointments->count() > 4)
                                    <div class="carousel-indicators">
                                        @forelse($chunkedAppointments as $index => $appointmentGroup)
                                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                                data-bs-slide-to="{{ $index }}"
                                                class="{{ $index === 0 ? 'active' : '' }}"
                                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                                aria-label="Slide {{ $index + 1 }}">
                                            </button>
                                        @empty
                                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                                data-bs-slide-to="0" class="active" aria-current="true"
                                                aria-label="Slide 1">
                                            </button>
                                        @endforelse
                                    </div>
                                @endif
                                <div class="carousel-inner">


                                    @forelse($chunkedAppointments as $index => $appointmentGroup)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <!-- Desktop View: 4 Cards -->
                                            <div class="row mx-3 d-none d-md-flex">
                                                @foreach ($appointmentGroup as $appointment)
                                                    <div class="col-md-3">
                                                        <div class="card p-2 my-4">
                                                            <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                <a href="javascript:;" class="ps-4"
                                                                    id="dropdownCam{{ $appointment->id }}"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="fas fa-ellipsis-h"></i>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                                                    aria-labelledby="dropdownCam{{ $appointment->id }}">
                                                                    <li>
                                                                        <a class="dropdown-item border-radius-md"
                                                                            href="{{ route('doctor.appointments.view', ['id' => encrypt_id($appointment->id)]) }}">
                                                                            View
                                                                        </a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="dropdown-item border-radius-md"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#addappointment"
                                                                            href="#"
                                                                            data-id="{{ encrypt_id($appointment->id) }}">
                                                                            Reschedule
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <img src="{{ asset($appointment->patient->user->profile_picture ? 'portal/assets/upload/profile-images/' . $appointment->patient->user->profile_picture : 'portal/assets/images/user.png') }}"
                                                                    class="w-25 rounded-circle"
                                                                    alt="{{ $appointment->patient->user->first_name }} {{ $appointment->patient->user->last_name }}'s profile picture">
                                                                <i class="fa fa-circle text-warning active-circle"
                                                                    aria-hidden="true"></i>
                                                            </div>
                                                            <div class="text-center">
                                                                <h6 class="">
                                                                    {{ $appointment->patient->user->first_name }}
                                                                    {{ $appointment->patient->user->last_name }}</h6>
                                                                <p class="text-danger mb-0">
                                                                    {{ $appointment->type }}
                                                                </p>
                                                                <p class="mb-0">Date :
                                                                    {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                                                </p>

                                                                <p class="text-decoration-underline"
                                                                    data-bs-toggle="modal" data-bs-target="#addimport"
                                                                    data-doctor-name="{{ $appointment->doctor->user->first_name ?? 'N/A' }} {{ $appointment->doctor->user->last_name ?? '' }}"
                                                                    data-date="{{ \Carbon\Carbon::parse($appointment->date)->format('m/d/Y') }}"
                                                                    data-location="{{ $appointment->doctor
                                                                        ? ($appointment->doctor->street_address ? $appointment->doctor->street_address . ', ' : '') .
                                                                            ($appointment->doctor->city ? $appointment->doctor->city . ' ' : '') .
                                                                            ($appointment->doctor->state ? $appointment->doctor->state . ', ' : '') .
                                                                            ($appointment->doctor->zip_code ?? '')
                                                                        : 'N/A' }}"
                                                                    data-symptoms="{{ $appointment->symptoms_and_condition ?? 'No symptoms recorded' }}"
                                                                    style="color: #1F36C7; cursor: pointer;">
                                                                    Symptoms & Conditions
                                                                </p>



                                                                <hr class="horizontal dark" />
                                                                @php
                                                                    $isDatePassed = \Carbon\Carbon::parse(
                                                                        $appointment->date,
                                                                    )->isPast();
                                                                @endphp
                                                                @if (!$isDatePassed)
                                                                    <button type="button"
                                                                        class="btn bg-gradient-danger reject-btn"
                                                                        data-appointment-id="{{ encrypt_id($appointment->id) }}">
                                                                        REJECT
                                                                    </button>

                                                                    <button type="button"
                                                                        class="btn bg-gradient-success approve-btn"
                                                                        data-appointment-id="{{ encrypt_id($appointment->id) }}">
                                                                        APPROVE
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <!-- Mobile View: 1 Card per carousel item -->
                                            <div class="row d-flex d-md-none">
                                                @foreach ($appointmentGroup as $appointment)
                                                    <div class="col-12">
                                                        <div class="card p-2 my-4 mx-2">
                                                            <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                <a href="javascript:;" class="ps-4"
                                                                    id="dropdownCamMobile{{ $appointment->id }}"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="fas fa-ellipsis-h"></i>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                                                    aria-labelledby="dropdownCamMobile{{ $appointment->id }}">
                                                                    <li>
                                                                        <a class="dropdown-item border-radius-md"
                                                                            href="{{ route('doctor.appointments.view', ['id' => encrypt_id($appointment->id)]) }}">
                                                                            View
                                                                        </a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="dropdown-item border-radius-md"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#addappointment"
                                                                            data-id="{{ encrypt_id($appointment->id) }}"
                                                                            href="#">
                                                                            Reschedule
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <img src="{{ asset($appointment->patient->user->profile_picture ? 'portal/assets/upload/profile-images/' . $appointment->patient->user->profile_picture : 'portal/assets/images/user.png') }}"
                                                                    class="w-25 rounded-circle"
                                                                    alt="{{ $appointment->patient->user->first_name }} {{ $appointment->patient->user->last_name }}'s profile picture">
                                                                <i class="fa fa-circle text-warning active-circle"
                                                                    aria-hidden="true"></i>
                                                            </div>
                                                            <div class="text-center">
                                                                <h6 class="">
                                                                    {{ $appointment->patient->user->first_name }}
                                                                    {{ $appointment->patient->user->last_name }}</h6>
                                                                <p class="text-danger mb-0">
                                                                    {{ $appointment->type }}
                                                                </p>
                                                                <p class="mb-0">Date :
                                                                    {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                                                </p>

                                                                <p class="text-decoration-underline"
                                                                    data-bs-toggle="modal" data-bs-target="#addimport"
                                                                    data-doctor-name="{{ $appointment->doctor->user->first_name ?? 'N/A' }} {{ $appointment->doctor->user->last_name ?? '' }}"
                                                                    data-date="{{ \Carbon\Carbon::parse($appointment->date)->format('m/d/Y') }}"
                                                                    data-location="{{ $appointment->doctor
                                                                        ? ($appointment->doctor->street_address ? $appointment->doctor->street_address . ', ' : '') .
                                                                            ($appointment->doctor->city ? $appointment->doctor->city . ' ' : '') .
                                                                            ($appointment->doctor->state ? $appointment->doctor->state . ', ' : '') .
                                                                            ($appointment->doctor->zip_code ?? '')
                                                                        : 'N/A' }}"
                                                                    data-symptoms="{{ $appointment->symptoms_and_condition ?? 'No symptoms recorded' }}"
                                                                    style="color: #1F36C7; cursor: pointer;">
                                                                    Symptoms & Conditions
                                                                </p>




                                                                <hr class="horizontal dark" />
                                                                @php
                                                                    $isDatePassed = \Carbon\Carbon::parse(
                                                                        $appointment->date,
                                                                    )->isPast();
                                                                @endphp
                                                                @if (!$isDatePassed)
                                                                    <button type="button"
                                                                        class="btn bg-gradient-danger reject-btn"
                                                                        data-appointment-id="{{ encrypt_id($appointment->id) }}">
                                                                        REJECT
                                                                    </button>

                                                                    <button type="button"
                                                                        class="btn bg-gradient-success approve-btn"
                                                                        data-appointment-id="{{ encrypt_id($appointment->id) }}">
                                                                        APPROVE
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @empty
                                        <div class="carousel-item active">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="alert alert-info">No pending appointments found</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Carousel Controls -->
                                @if ($pendingAppointments->count() > 4)
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="m-3 border-radius-lg " style="border: 1px solid #DFF7F5;">
                            <h5 class="p-3">All Appointments</h5>
                            <div id="carouselExampleIndicators2" class="carousel slide mx-2" data-bs-ride="carousel">
                                <?php $chunkedAllAppointments = $allAppointments->chunk(4); ?>
                                @if ($allAppointments->count() > 4)
                                    <div class="carousel-indicators">
                                        <div class="carousel-indicators">
                                            @forelse($chunkedAllAppointments as $index => $appointmentGroup)
                                                <button type="button" data-bs-target="#carouselExampleIndicators2"
                                                    data-bs-slide-to="{{ $index }}"
                                                    class="{{ $index === 0 ? 'active' : '' }}"
                                                    aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                                    aria-label="Slide {{ $index + 1 }}">
                                                </button>
                                            @empty
                                                <button type="button" data-bs-target="#carouselExampleIndicators2"
                                                    data-bs-slide-to="0" class="active" aria-current="true"
                                                    aria-label="Slide 1">
                                                </button>
                                            @endforelse
                                        </div>

                                    </div>
                                @endif
                                <div class="carousel-inner">
                                    @forelse($chunkedAllAppointments as $index => $appointmentsChunk)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <!-- Desktop View: 4 Cards -->
                                            <div class="row d-none d-md-flex">
                                                @foreach ($appointmentsChunk as $appointment)
                                                    <div class="col-md-3">
                                                        <div class="card p-2 my-4">
                                                            <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                <a href="javascript:;" class="ps-4"
                                                                    id="dropdownCam{{ $appointment->id }}"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="fas fa-ellipsis-h"></i>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                                                    aria-labelledby="dropdownCam{{ $appointment->id }}">
                                                                    <li>
                                                                        <a class="dropdown-item border-radius-md"
                                                                            href="{{ route('doctor.appointments.view', ['id' => encrypt_id($appointment->id)]) }}">
                                                                            View
                                                                        </a>
                                                                    </li>
                                                                    @if ($appointment->status == 'Pending')
                                                                        <li>
                                                                            <a class="dropdown-item border-radius-md"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#addappointment"
                                                                                data-id="{{ encrypt_id($appointment->id) }}"
                                                                                href="#">
                                                                                Reschedule
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                                </ul>
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <img src="{{ asset($appointment->patient->user->profile_picture ? 'portal/assets/upload/profile-images/' . $appointment->patient->user->profile_picture : 'portal/assets/images/user.png') }}"
                                                                    class="w-25 rounded-circle"
                                                                    alt="{{ $appointment->patient->user->first_name }}'s profile picture">
                                                                @switch($appointment->status)
                                                                    @case('Completed')
                                                                        <i class="fas fa-circle text-success active-circle "></i>
                                                                    @break

                                                                    @case('In-progress')
                                                                        <i
                                                                            class="fas fa-play-circle text-primary fa-lg pulse-animation"></i>
                                                                    @break

                                                                    @case('Start')
                                                                        <i class="fas fa-circle text-info active-circle "></i>
                                                                    @break

                                                                    @case('Pending')
                                                                        <i class="fas fa-circle text-warning active-circle "></i>
                                                                    @break

                                                                    @case('Cancelled')
                                                                        <i class="fas fa-circle text-danger active-circle "></i>
                                                                    @break
                                                                @endswitch

                                                            </div>
                                                            <div class="text-center">
                                                                <h6 class="">
                                                                    {{ $appointment->patient->user->first_name }}
                                                                    {{ $appointment->patient->user->last_name }}</h6>
                                                                <p class="text-danger mb-0">
                                                                    {{ $appointment->type ?? 'N/A' }}</p>
                                                                <p>Date :
                                                                    {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                                                </p>
                                                                <p>Time :
                                                                    {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}
                                                                </p>

                                                                <hr class="horizontal dark" />

                                                                @if ($appointment->status === 'Completed')
                                                                    <span
                                                                        class="badge badge-success badge-lg mb-3">COMPLETED</span>
                                                                @elseif ($appointment->status === 'Cancelled')
                                                                    <span
                                                                        class="badge badge-danger badge-lg mb-3">CANCELLED</span>
                                                                @elseif ($appointment->status === 'Pending')
                                                                    <span
                                                                        class="badge badge-warning badge-lg mb-3">PENDING</span>
                                                                @elseif ($appointment->status === 'Start')
                                                                    @if ($appointment->type == 'Video Call')
                                                                        {{-- <a class="btn btn-primary btn-sm" onclick="startCall()">Start Video Call</a> --}}
                                                                        {{-- <a class="btn btn-info btn-sm" onclick="startCall()" data-bs-toggle="modal" data-doctor_id="{{ $appointment->doctor?->user?->id }}" data-bs-target="#videoCallModal">Start Video Call</a> --}}

                                                                        <a class="btn btn-info btn-sm"
                                                                            onclick="startCall(this)"
                                                                            data-doctor_id="{{ $appointment->id }}"
                                                                            data-appointment-id="{{ encrypt_id($appointment->id) }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#videoCallModal">
                                                                            Start Video Call
                                                                        </a>

                                                                        {{-- <div id="local-video"></div>
                                                                        <div id="remote-video"></div> --}}
                                                                    @elseif ($appointment->type == 'Audio Call')
                                                                        <a href="{{ route('doctor.appointments.create', ['id' => encrypt_id($appointment->id)]) }}"
                                                                            class="btn btn-info btn-sm">START</a>
                                                                    @else
                                                                        <a href="{{ route('doctor.appointments.create', ['id' => encrypt_id($appointment->id)]) }}"
                                                                            class="btn btn-info btn-sm">START</a>
                                                                    @endif
                                                                @elseif ($appointment->status === 'In-progress')
                                                                    <span class="badge badge-primary badge-lg mb-3">In
                                                                        Progress</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>


                                            <!-- Video Call Modal -->
                                            <div class="modal fade" id="videoCallModal" tabindex="-1"
                                                aria-labelledby="videoCallLabel" aria-hidden="true"
                                                data-bs-backdrop="static" data-bs-keyboard="false">
                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                    <div class="modal-content bg-dark text-white position-relative">
                                                        <div class="modal-header bg-black text-white">
                                                            <h5 class="modal-title text-white" id="videoCallLabel">Video
                                                                Call</h5>
                                                        </div>

                                                        <div class="modal-body p-0"
                                                            style="height: 500px; position: relative;">
                                                            <!-- Remote Video (Full Modal Area) -->
                                                            <div id="remote-video" class="w-100 h-100"
                                                                style="object-fit: cover;"></div>

                                                            <!-- Local Video Preview -->
                                                            <div id="local-video"
                                                                class="position-absolute bottom-3 end-3 border border-white rounded overflow-hidden"
                                                                style="width: 150px; height: 120px; z-index: 5;"></div>

                                                            <!-- Call Controls -->
                                                            <div class="d-flex justify-content-center gap-3 my-3">
                                                                <button id="mute-audio"
                                                                    class="btn btn-light rounded-circle control-btn">
                                                                    <i class="fas fa-microphone"></i>
                                                                </button>
                                                                <button id="mute-video"
                                                                    class="btn btn-light rounded-circle control-btn">
                                                                    <i class="fas fa-video"></i>
                                                                </button>
                                                                <button id="end-call" data-appointment-id=""
                                                                    class="btn btn-danger rounded-circle control-btn"
                                                                    onclick="endCall()">
                                                                    <i class="fas fa-phone-slash"></i>
                                                                </button>
                                                            </div>

                                                            <!-- Call Status (Bottom Left) -->
                                                            {{-- <div class="position-absolute bottom-0 start-0 p-2 small text-white">
                                                                🕒 11:35 | 2 people in the call
                                                                </div> --}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <!-- Mobile View: 1 Card -->
                                            <div class="row d-flex d-md-none">
                                                @foreach ($appointmentsChunk as $appointment)
                                                    <div class="col-12">
                                                        <div class="card p-2 my-4">
                                                            <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                <a href="javascript:;" class="ps-4"
                                                                    id="dropdownCamMobile{{ $appointment->id }}"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="fas fa-ellipsis-h"></i>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                                                    aria-labelledby="dropdownCamMobile{{ $appointment->id }}">
                                                                    <li>
                                                                        <a class="dropdown-item border-radius-md"
                                                                            href="{{ route('doctor.appointments.view', ['id' => encrypt_id($appointment->id)]) }}">
                                                                            View
                                                                        </a>
                                                                    </li>
                                                                    @if ($appointment->status == 'Pending')
                                                                        <li>
                                                                            <a class="dropdown-item border-radius-md"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#addappointment"
                                                                                data-id="{{ encrypt_id($appointment->id) }}"
                                                                                href="#">
                                                                                Reschedule
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                                </ul>
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <img src="{{ asset($appointment->patient->user->profile_picture ? 'portal/assets/upload/profile-images/' . $appointment->patient->user->profile_picture : 'portal/assets/images/user.png') }}"
                                                                    class="w-25 rounded-circle"
                                                                    alt="{{ $appointment->patient->user->first_name }}'s profile picture">
                                                                @switch($appointment->status)
                                                                    @case('Completed')
                                                                        <i class="fas fa-circle text-success active-circle "></i>
                                                                    @break

                                                                    @case('In-progress')
                                                                        <i
                                                                            class="fas fa-play-circle text-primary fa-lg pulse-animation"></i>
                                                                    @break

                                                                    @case('Start')
                                                                        <i class="fas fa-circle text-info active-circle "></i>
                                                                    @break

                                                                    @case('Pending')
                                                                        <i class="fas fa-circle text-warning active-circle "></i>
                                                                    @break

                                                                    @case('Cancelled')
                                                                        <i class="fas fa-circle text-danger active-circle "></i>
                                                                    @break
                                                                @endswitch

                                                            </div>
                                                            <div class="text-center">
                                                                <h6 class="">
                                                                    {{ $appointment->patient->user->first_name }}
                                                                    {{ $appointment->patient->user->last_name }}</h6>
                                                                <p class="text-danger mb-0">
                                                                    {{ $appointment->type ?? 'N/A' }}</p>
                                                                <p>Date :
                                                                    {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                                                </p>
                                                                <p>Time :
                                                                    {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}
                                                                </p>

                                                                <hr class="horizontal dark" />


                                                                @if ($appointment->status === 'Completed')
                                                                    <span
                                                                        class="badge badge-success badge-lg mb-3">COMPLETED</span>
                                                                @elseif ($appointment->status === 'Cancelled')
                                                                    <span
                                                                        class="badge badge-danger badge-lg mb-3">CANCELLED</span>
                                                                @elseif ($appointment->status === 'Pending')
                                                                    <span
                                                                        class="badge badge-warning badge-lg mb-3">PENDING</span>
                                                                @elseif ($appointment->status === 'Start')
                                                                    <a href="{{ route('doctor.appointments.create', ['id' => encrypt_id($appointment->id)]) }}"
                                                                        class="btn btn-info btn-sm">START</a>
                                                                @elseif ($appointment->status === 'In-progress')
                                                                    <span class="badge badge-primary badge-lg mb-3">In
                                                                        Progress</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @empty
                                            <div class="carousel-item active">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="alert alert-info">No appointments found</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>

                                    @if ($allAppointments->count() > 4)
                                        <!-- Carousel Controls -->
                                        <button class="carousel-control-prev" type="button"
                                            data-bs-target="#carouselExampleIndicators2" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button"
                                            data-bs-target="#carouselExampleIndicators2" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                    @endif
                                </div>

                            </div>
                        </div>
                        <div id="Divtwo" style="display: none;">
                            <div class="row m-3">
                                <!-- <div class="card-header pb-0">
                                                                                        <div class="d-lg-flex">
                                                                                            <div>
                                                                                                <h5 class="mb-0">Appointments</h5>

                                                                                            </div>

                                                                                            <div class="ms-auto my-auto row px-0  col-md-7  gap-1">
                                                                                                <div class="col-md-3 px-0">
                                                                                                    <select class="form-control" name="choices-category" id="choices-category">
                                                                                                        <option value="Choice 1" selected="">Staus</option>
                                                                                                        <option value="Choice 2">Start</option>
                                                                                                        <option value="Choice 2">Pending</option>
                                                                                                        <option value="Choice 3">Cancelled</option>
                                                                                                        <option value="Choice 4">In Progress</option>
                                                                                                        <option value="Choice 5">Completed</option>
                                                                                                    </select>
                                                                                                </div>
                                                                                                <div class="col-md-2 px-0">
                                                                                                    <input class="form-control datetimepicker" type="date" placeholder="From" data-input>

                                                                                                </div>
                                                                                                <div class="col-md-2 px-0">
                                                                                                    <input class="form-control datetimepicker" type="date" placeholder="To" data-input>

                                                                                                </div>
                                                                                                <div class="col-md-2 px-0">
                                                                                                    <div class="input-group w-100">
                                                                                                        <span class="input-group-text text-body"><i class="fas fa-search"
                                                                                                                aria-hidden="true"></i></span>
                                                                                                        <input type="text" class="form-control" placeholder="Type here...">
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="col-md-1 px-0">
                                                                                                    <img src="{{ asset('portal/assets/img/grid view.png') }}" width="40px"
                                                                                                        onclick="switchBackDocument()" />
                                                                                                </div>
                                                                                                <div class="col-md-1 px-0">
                                                                                                    <img src="{{ asset('portal/assets/img/table view.png') }}" width="40px"
                                                                                                        onclick="switchDocument()" />
                                                                                                </div>

                                                                                            </div>

                                                                                        </div>
                                                                                    </div> -->

                                <div class="card-header pb-0  mb-0">
                                    <div class="row align-items-center">
                                        <!-- Left Section -->
                                        <div class="col-md-2">
                                            <h5 class="mb-0">Appointments</h5>
                                        </div>

                                        <!-- Right Section -->
                                        <div class="col-md-10">
                                            <div class="d-flex gap-2 flex-wrap justify-content-end ">
                                                <!-- Dropdown -->
                                                <div class="flex-grow-1 flex-md-shrink-0">

                                                    <select class="form-control" name="choices-category"
                                                        id="choices-category">
                                                        <option value="Choice 1" selected="">Staus</option>
                                                        <option value="Choice 2">Start</option>
                                                        <option value="Choice 2">Pending</option>
                                                        <option value="Choice 3">Cancelled</option>
                                                        <option value="Choice 4">In Progress</option>
                                                        <option value="Choice 5">Completed</option>
                                                    </select>


                                                </div>

                                                <!-- Button -->
                                                <div class="flex-shrink-0">
                                                    <input class="form-control datetimepicker" value="2025-01-01"
                                                        type="date" placeholder="From" data-input>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <input class="form-control datetimepicker" value="2025-01-01"
                                                        type="date" placeholder="To" data-input>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="input-group">
                                                        <span class="input-group-text text-body"><i class="fas fa-search"
                                                                aria-hidden="true"></i></span>
                                                        <input type="text" class="form-control"
                                                            placeholder="Type here...">
                                                    </div>
                                                </div>

                                                <div class="flex-shrink-0">
                                                    <img src="{{ asset('portal/assets/img/grid view.png') }}" width="40px"
                                                        onclick="switchBackDocument()" />
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <img src="{{ asset('portal/assets/img/table view.png') }}" width="40px"
                                                        onclick="switchDocument()" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-flush" id="products-list">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-dark opacity-9">PATIENT NAME</th>
                                            <th class="text-dark opacity-9">APPOINTMENT TYPE</th>
                                            <th class="text-dark opacity-9">DOCTOR NAME</th>
                                            <th class="text-dark opacity-9">DATE</th>
                                            <th class="text-dark opacity-9">TIME</th>
                                            <th class="text-dark opacity-9">STATUS</th>
                                            <th class="text-dark opacity-9">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($allAppointments) > 0)
                                            @foreach ($allAppointments as $app)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex  py-1">
                                                            <div>
                                                                <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                                    class="avatar border-radius-lg me-3 avatar-sm"
                                                                    alt="image">
                                                            </div>
                                                            <div class="d-flex flex-column justify-content-center">
                                                                <h6 class=" mb-0">{{ $app?->patient?->user?->first_name }}
                                                                    {{ $app?->patient?->user?->last_name }}</h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-sm">{{ $app?->type }}</td>
                                                    <td>
                                                        <div class="d-flex  py-1">
                                                            <div>
                                                                <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                                    class="avatar border-radius-lg me-3 avatar-sm"
                                                                    alt="image">
                                                            </div>
                                                            <div class="d-flex flex-column justify-content-center">
                                                                <h6 class=" mb-0">{{ $app?->doctor?->user?->first_name }}
                                                                    {{ $app?->doctor?->user?->last_name }}</h6>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td class="text-sm">
                                                        <h6>{{ \Carbon\Carbon::parse($app?->date)->format('m/d/Y') }}</h6>
                                                    </td>
                                                    <td class="text-sm">
                                                        <h6>{{ \Carbon\Carbon::parse($app?->time)->format('h:i A') }}</h6>
                                                    </td>
                                                    <td>
                                                        @if ($app?->status == 'Pending')
                                                            <span class="badge badge-info">Pending</span>
                                                            @php
                                                                $isDatePassed = \Carbon\Carbon::parse(
                                                                    $app->date,
                                                                )->isPast();
                                                            @endphp

                                                            @if (!$isDatePassed)
                                                                <a href="#" class="reject-btn"
                                                                    data-appointment-id="{{ encrypt_id($app->id) }}">
                                                                    <img src="{{ asset('portal/assets/img/cancel.png') }}" />
                                                                </a>
                                                                <a href="#"
                                                                    data-appointment-id="{{ encrypt_id($app->id) }}"
                                                                    class="approve-btn">
                                                                    <img
                                                                        src="{{ asset('portal/assets/img/Approve.png') }}" />
                                                                </a>
                                                            @endif
                                                        @elseif ($app?->status == 'Completed')
                                                            <span class="badge badge-success">Confirmed</span>
                                                        @elseif ($app?->status == 'Cancelled')
                                                            <span class="badge badge-danger">Cancelled</span>
                                                        @elseif($app?->status == 'Start')
                                                            <a href="{{ route('doctor.appointments.create', ['id' => encrypt_id($app->id)]) }}"
                                                                class="btn btn-info btn-sm "> START</a>
                                                        @elseif ($app?->status === 'In-progress')
                                                            <span class="badge badge-primary badge-lg mb-3">In Progress</span>
                                                        @endif
                                                    </td>
                                                    <td class="">
                                                        <a
                                                            href="{{ route('doctor.appointments.view', ['id' => encrypt_id($app->id)]) }}"><img
                                                                src="{{ asset('portal/assets/img/view.png') }}" /></a>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Symptoms & Conditions</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Doctor Name</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal" id="modal-doctor-name">N/A</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Date:</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal" id="modal-date">N/A</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Location:</p>
                            </div>
                            <div class="col-md-9">
                                <p class="text-sm font-weight-normal" id="modal-location">N/A</p>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <p class="text-sm font-weight-bold text-dark">Symptoms & Conditions:</p>
                            <div class="col-12">
                                <div class="input-group input-group-outline mb-3">
                                    <textarea class="form-control" id="modal-symptoms" rows="3" readonly></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addappointment" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">
                            Reschedule Appointment
                        </h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <form id="rescheduleForm">
                        @csrf
                        <input type="hidden" id="appointmentId" name="id">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <p class="text-sm font-weight-bold text-dark">
                                        Doctor Name
                                    </p>
                                    <p class="text-sm font-weight-normal" id="re-doctorName">
                                        Sara Hughes
                                    </p>
                                </div>

                                <div class="col-md-4">
                                    <p class="text-sm font-weight-bold text-dark">Location</p>
                                    <p class="text-sm font-weight-normal" id="re-location"></p>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-sm font-weight-bold text-dark">
                                        Symptoms & Condition
                                    </p>
                                    <p class="text-sm font-weight-normal" id="re-symptoms">
                                        Lorem ipsum
                                    </p>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <label class="text-sm font-weight-bold text-dark">Enter Date</label>
                                <div class="col-12">
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" id="newDate" name="date" class="form-control date-input"
                                            value="2025-01-01" placeholder="Select a date" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="rescheduleBtn" class="btn btn-info ml-auto" data-bs-dismiss="modal">
                                RESCHEDULE
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    @endsection
    @section('script')
        <script src="https://media.twiliocdn.com/sdk/js/video/releases/2.27.0/twilio-video.min.js"></script>
        <script>
            if (document.querySelector('.datetimepicker')) {
                flatpickr('.datetimepicker', {
                    allowInput: true
                }); // flatpickr
            }

            function switchDocument() {
                if (document.getElementById('Divone')) {

                    if (document.getElementById('Divone').style.display == 'none') {
                        document.getElementById('Divone').style.display = 'block';
                        document.getElementById('Divtwo').style.display = 'none';
                    } else {
                        document.getElementById('Divone').style.display = 'none';
                        document.getElementById('Divtwo').style.display = 'block';
                    }
                }
            }

            function switchBackDocument() {
                if (document.getElementById('Divtwo')) {

                    if (document.getElementById('Divtwo').style.display == 'none') {
                        document.getElementById('Divtwo').style.display = 'block';
                        document.getElementById('Divone').style.display = 'none';
                    } else {
                        document.getElementById('Divtwo').style.display = 'none';
                        document.getElementById('Divone').style.display = 'block';
                    }
                }
            }
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const symptomsModal = document.getElementById('addimport');

                if (symptomsModal) {
                    symptomsModal.addEventListener('show.bs.modal', function(event) {
                        // Button that triggered the modal
                        const button = event.relatedTarget;

                        // Extract info from data-* attributes
                        const doctorName = button.getAttribute('data-doctor-name');
                        const date = button.getAttribute('data-date');
                        const location = button.getAttribute('data-location');
                        const symptoms = button.getAttribute('data-symptoms');

                        // Update the modal's content
                        document.getElementById('modal-doctor-name').textContent = doctorName;
                        document.getElementById('modal-date').textContent = date;
                        document.getElementById('modal-location').textContent = location;
                        document.getElementById('modal-symptoms').value = symptoms;
                    });
                }
            });
        </script>

        <script>
            $(document).ready(function() {
                // Handle Approve/Reject buttons
                $(document).on("click", ".approve-btn, .reject-btn", function(e) {
                    e.preventDefault();
                    const button = $(this);
                    const isApprove = button.hasClass("approve-btn");
                    const encryptedId = button.data("appointment-id");
                    const urlTemplate = isApprove ?
                        "{{ route('doctor.appointments.approve', ':id') }}" :
                        "{{ route('doctor.appointments.reject', ':id') }}";
                    const finalUrl = urlTemplate.replace(':id', encryptedId);
                    // Show loading state
                    button.prop("disabled", true);
                    button.html('<i class="fas fa-spinner fa-spin"></i> Processing...');

                    $.ajax({


                        url: finalUrl,
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            _method: "POST",
                        },
                        success: function(response) {
                            showNotify(response.message, "success");
                            // updateAppointmentUI(encryptedId, isApprove ? "approved" : "rejected");
                            window.location.reload();
                        },
                        error: function(xhr) {
                            const message =
                                xhr.responseJSON?.message || "Action failed. Please try again.";
                            showNotify(message, "error");
                        },
                        complete: function() {
                            button.prop("disabled", false);
                            button.html(isApprove ? "APPROVE" : "REJECT");
                        },
                    });
                });

                //     function updateAppointmentUI(encryptedId, status) {
                //         const card = $(`[data-appointment-id="${encryptedId}"]`).closest(".card");
                //         card
                //             .find(".status-badge")
                //             .removeClass("bg-warning bg-success bg-danger")
                //             .addClass(status === "approved" ? "bg-success" : "bg-danger")
                //             .text(status.toUpperCase());
                //         card.find(".approve-btn, .reject-btn").remove();
                //         card
                //             .find(".status-circle")
                //             .removeClass("text-warning text-success text-danger")
                //             .addClass(status === "approved" ? "text-success" : "text-danger")
                //             .attr("title", status.toUpperCase());
                //     }
            });


            const today2 = new Date().toISOString().split('T')[0];
            $('#newDate').attr('min', today2);

            $('#addappointment').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const appointmentId = button.data('id');
                $('#appointmentId').val(appointmentId);
                $('#rescheduleForm')[0].reset();
                $('#rescheduleBtn').prop('disabled', false);
                loadAppointmentDetails(appointmentId);
            });

            function loadAppointmentDetails(appointmentId) {
                const url = `{{ url('/doctor/appointments/details') }}/${appointmentId}`;

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        console.log(response);

                        const appointment = response.data;

                        $('#re-doctorName').text(appointment.doctor_name || 'N/A');
                        $('#re-location').text(appointment.location || 'N/A');
                        $('#re-symptoms').text(appointment.symptoms || 'N/A');
                    }
                });
            }

            $("#rescheduleBtn").on("click", function(e) {
                e.preventDefault();
                if (validateForm()) {
                    rescheduleAppointment();
                }
            });

            function validateForm() {
                const newDate = $("#newDate").val();
                const today = new Date().toISOString().split("T")[0];

                if (!newDate) {

                    showNotify('Please select a new date.', "error");
                    return false;
                }

                if (newDate < today) {
                    showNotify("Please select a future date.", "error");


                    return false;
                }

                return true;
            }

            function rescheduleAppointment() {
                const formData = {
                    id: $("#appointmentId").val(),
                    date: $("#newDate").val(),
                    _token: "{{ csrf_token() }}"
                };
                button = $("#rescheduleBtn");
                button.prop("disabled", true);
                button.html('<i class="fas fa-spinner fa-spin"></i> Processing...');

                $.ajax({
                    url: "{{ route('doctor.appointments.reschedule') }}", // Update with your actual route
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    success: function(response) {
                        button.prop("disabled", false);
                        button.html("Reschedule");

                        if (response.success) {
                            showNotify(response.message, "success");
                            setTimeout(() => {
                                $("#rescheduleModal").modal("hide");
                                location.reload();
                            }, 1000);
                        } else {
                            const message =
                                response.message || "Failed to reschedule appointment.";
                            showNotify(message, "error");
                            $("#rescheduleBtn").prop("disabled", false);
                        }
                    },
                    error: function(xhr, status, error) {
                        $("#rescheduleBtn").prop("disabled", false);
                        button.html("Reschedule");
                        let errorMessage =
                            "An error occurred while rescheduling the appointment.";

                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            } else if (xhr.responseJSON.errors) {
                                // Handle validation errors
                                const errors = Object.values(xhr.responseJSON.errors).flat();
                                errorMessage = errors.join("<br>");
                            }
                        } else if (xhr.status === 419) {
                            errorMessage =
                                "Session expired. Please refresh the page and try again.";
                        } else if (xhr.status === 500) {
                            errorMessage = "Server error. Please try again later.";
                        }

                        showNotify(errorMessage, "error");
                    },
                });
            }
        </script>

        <script>
            let activeRoom;
            let localVideoTrack = null;

            async function startCall() {
                const buttonElement = event.currentTarget || event.target;

                if (!buttonElement) {
                    console.error('Button element is undefined');
                    return;
                }

                const doctorId = buttonElement.getAttribute('data-doctor_id');
                const appointmentId = buttonElement.getAttribute('data-appointment-id');
                // add to the data-appointment-id of the button end-call
                const endCallButton = document.getElementById(`end-call`);

                endCallButton.setAttribute('data-appointment-id', appointmentId);



                if (!doctorId) {
                    console.error('doctor_id attribute not found on element');
                    return;
                }

                const roomName = `room-${doctorId}`;

                console.log('room name is: ', roomName);

                try {
                    const response = await fetch(`/doctor/video/token?room=${roomName}`);
                    const data = await response.json();
                    const token = data.token;

                    const room = await Twilio.Video.connect(token, {
                        name: roomName,
                        audio: true,
                        video: {
                            width: 640
                        }
                    });

                    activeRoom = room;

                    const localContainer = document.getElementById('local-video');
                    const remoteContainer = document.getElementById('remote-video');

                    room.localParticipant.videoTracks.forEach(publication => {
                        const track = publication.track;
                        localContainer.appendChild(track.attach());
                        localVideoTrack = track;
                    });

                    const attachParticipantTracks = (participant) => {
                        participant.tracks.forEach(publication => {
                            if (publication.isSubscribed) {
                                remoteContainer.appendChild(publication.track.attach());
                            }
                        });

                        participant.on('trackSubscribed', track => {
                            const videoElement = track.attach();
                            videoElement.dataset.identity = participant.identity;
                            remoteContainer.appendChild(videoElement);
                        });
                    };

                    room.participants.forEach(attachParticipantTracks);

                    room.on('participantConnected', participant => {
                        attachParticipantTracks(participant);
                    });

                    room.on('participantDisconnected', participant => {
                        console.log(`Participant "${participant.identity}" disconnected`);

                        participant.tracks.forEach(publication => {
                            if (publication.track) {
                                const attachedElements = publication.track.detach();
                                attachedElements.forEach(el => {
                                    el.remove(); // remove from DOM
                                });
                            }
                        });

                        // Also remove from remote video container if needed
                        const remoteContainer = document.getElementById('remote-video');
                        [...remoteContainer.children].forEach(child => {
                            if (child.dataset.identity === participant.identity) {
                                child.remove();
                            }
                        });
                    });

                    room.on('disconnected', () => {
                        room.localParticipant.tracks.forEach(publication => {
                            if (publication.track) {
                                const elements = publication.track.detach();
                                elements.forEach(el => el.remove());
                            }
                        });

                        localContainer.innerHTML = '';
                        remoteContainer.innerHTML = '';
                    });

                } catch (error) {
                    console.error('Unable to connect to Room:', error.message);
                }
            }

            function endCall() {
                if (activeRoom) {
                    activeRoom.disconnect();
                    activeRoom = null;
                }

                if (localVideoTrack) {
                    localVideoTrack.stop();
                    localVideoTrack.detach().forEach(el => el.remove());
                    localVideoTrack = null;
                }

                document.getElementById('local-video').innerHTML = '';
                document.getElementById('remote-video').innerHTML = '';

                // Hide modal
                const modalEl = document.getElementById('videoCallModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();

                // Remove modal backdrop manually
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();

                document.body.classList.remove('modal-open');
                document.body.style.paddingRight = '';

                const appointmentId = document.getElementById('end-call').getAttribute('data-appointment-id');

                window.location.href = `/doctor/appointments/create/${appointmentId}`;
            }

            document.getElementById('end-call').addEventListener('click', endCall);

            document.getElementById('mute-audio').addEventListener('click', function() {
                if (!activeRoom) return;
                const audioTracks = Array.from(activeRoom.localParticipant.audioTracks.values());

                audioTracks.forEach(({
                    track
                }) => {
                    const btn = document.getElementById('mute-audio');
                    const icon = btn.querySelector('i');

                    if (track.isEnabled) {
                        track.disable();
                        btn.classList.add('btn-muted');
                        icon.classList.remove('fa-microphone');
                        icon.classList.add('fa-microphone-slash');
                    } else {
                        track.enable();
                        btn.classList.remove('btn-muted');
                        icon.classList.remove('fa-microphone-slash');
                        icon.classList.add('fa-microphone');
                    }
                });
            });

            document.getElementById('mute-video').addEventListener('click', function() {
                if (!activeRoom) return;
                const videoTracks = Array.from(activeRoom.localParticipant.videoTracks.values());

                videoTracks.forEach(({
                    track
                }) => {
                    const btn = document.getElementById('mute-video');
                    const icon = btn.querySelector('i');

                    if (track.isEnabled) {
                        track.disable();
                        btn.classList.add('btn-muted');
                        icon.classList.remove('fa-video');
                        icon.classList.add('fa-video-slash');
                    } else {
                        track.enable();
                        btn.classList.remove('btn-muted');
                        icon.classList.remove('fa-video-slash');
                        icon.classList.add('fa-video');
                    }
                });
            });
        </script>
    @endsection
