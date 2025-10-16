@extends('layouts.portal.master')
@section('title')
    Appointments
@endsection
@section('type')
    Patient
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
            <div><img src="{{ asset('portal/assets/img/Appointments gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Appointments
            </li>
        </ol>
        <h6>Appointments</h6>

    </nav>
@endsection
@section('content')
    @php
        use Carbon\Carbon;
    @endphp
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- Card header -->
                    <!-- <div class="card-header pb-0">
                                                                                            <div class="d-lg-flex">
                                                                                                <div>
                                                                                                    <h5 class="mb-0">Appointments</h5>

                                                                                                </div>

                                                                                                <div class="ms-auto my-auto d-flex gap-1">
                                                                                                    <div class="col-md-3">
                                                                                                        <select class="form-control" name="choices-category" id="choices-category">
                                                                                                            <option value="Choice 1" selected="">Staus</option>
                                                                                                            <option value="Choice 2">Start</option>
                                                                                                            <option value="Choice 2">Pending</option>
                                                                                                            <option value="Choice 3">Cancelled</option>
                                                                                                            <option value="Choice 4">In Progress</option>
                                                                                                            <option value="Choice 5">Completed</option>
                                                                                                        </select>
                                                                                                    </div>

                                                                                                    <div class="col-md-3">
                                                                                                        <div class="input-group">
                                                                                                            <span class="input-group-text text-body"><i class="fas fa-search"
                                                                                                                    aria-hidden="true"></i></span>
                                                                                                            <input type="text" class="form-control" placeholder="Type here...">
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="col-4">
                                                                                                        <a href="requestappointment.html">
                                                                                                            <button type="button" class="btn  w-100  btn-info  ">REQUEST
                                                                                                                APPOINTMENT</button>
                                                                                                        </a>
                                                                                                    </div>
                                                                                                    <div>
                                                                                                        <img src="{{ asset('portal/assets/img/grid view.png') }}" width="40px"
                                                                                                            onclick="switchBackDocument()" />
                                                                                                    </div>
                                                                                                    <div>
                                                                                                        <img src="{{ asset('portal/assets/img/table view.png') }}" width="40px"
                                                                                                            onclick="switchDocument()" />
                                                                                                    </div>

                                                                                                </div>

                                                                                            </div>
                                                                                        </div> -->
                    <div class="card-header pb-0 mb-0">
                        <div class="row align-items-center">
                            <!-- Left Section -->

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible text-white" role="alert">
                                    <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
                                    <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible text-white" role="alert">
                                    <span class="text-sm"><b>Error!</b> {{ session('error') ?? 'Error' }}</span>
                                    <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif


                            <div class="col-md-4">
                                <h5 class="mb-0">Appointments</h5>
                            </div>

                            <!-- Right Section -->
                            <div class="col-md-8">
                                <div class="d-flex gap-2 flex-wrap justify-content-end ">
                                    <!-- Dropdown -->
                                    <div class="flex-grow-1 flex-md-shrink-0">
                                        <select class="form-control" name="choices-category" id="choices-category">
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
                                        <div class="input-group">
                                            <span class="input-group-text text-body"><i class="fas fa-search"
                                                    aria-hidden="true"></i></span>
                                            <input type="text" class="form-control" placeholder="Type here...">
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('appointments.create') }}">
                                            <button type="button" class="btn  w-100  btn-info  ">REQUEST
                                                APPOINTMENT</button>
                                        </a>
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
                    <div class="" id="Divone">
                        <div class=" m-3 border-radius-lg" style="background-color: #DFF7F5;">

                            @php
                                $chunks = $appointmentRequests->chunk(4); // 4 items per carousel slide
                            @endphp

                            <div class="m-3 border-radius-lg" style="background-color: #DFF7F5;">
                                <h5 class="p-3">Requests Pending</h5>
                                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-indicators">
                                        @foreach ($chunks as $index => $chunk)
                                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                                data-bs-slide-to="{{ $index }}"
                                                class="{{ $loop->first ? 'active' : '' }}"
                                                aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                                aria-label="Slide {{ $index + 1 }}"></button>
                                        @endforeach
                                    </div>

                                    <div class="carousel-inner">
                                        @foreach ($chunks as $index => $chunk)
                                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                                <div class="row mx-3 d-none d-md-flex">
                                                    @foreach ($chunk as $appointment)
                                                        <div class="col-md-3">
                                                            <div class="card py-4 my-3">
                                                                <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                    <a href="javascript:;" class="ps-4"
                                                                        data-bs-toggle="dropdown">
                                                                        <i class="fas fa-ellipsis-h"></i>
                                                                    </a>
                                                                    <ul
                                                                        class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3">
                                                                        <li>
                                                                            <a class="dropdown-item border-radius-md"
                                                                                href="{{ route('patient.appointments.view', ['id' => encrypt_id($appointment->id)]) }}">
                                                                                View
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:void(0);"
                                                                                class="dropdown-item border-radius-md reschedule-request-btn"
                                                                                data-id="{{ $appointment->id }}"
                                                                                data-doctor_name="{{ $appointment->doctor?->user?->first_name . ' ' . $appointment?->doctor?->user?->last_name }}"
                                                                                data-symptoms_and_condition="{{ $appointment->symptoms_and_condition }}"
                                                                                data-location="{{ $appointment->doctor?->city }}"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#addappointment">
                                                                                Reschedule Appointment
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="d-flex justify-content-center">
                                                                    <img src="{{ $appointment->doctor?->user?->getUserPic() }}"
                                                                        class="w-25 rounded-circle" />
                                                                    <i class="fa fa-circle text-success active-circle"
                                                                        aria-hidden="true"></i>
                                                                </div>
                                                                <div class="text-center">
                                                                    <h6>{{ $appointment->doctor?->user?->first_name . ' ' . $appointment->doctor?->user?->last_name }}
                                                                    </h6>
                                                                    <p class="text-danger mb-0">
                                                                        {{ $appointment->type ?? 'Not Selected' }}</p>
                                                                    <p class="mb-0">Date :
                                                                        {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                                                    </p>
                                                                    <p>Time :
                                                                        {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}
                                                                    </p>
                                                                    <hr class="horizontal dark" />
                                                                    <span class="badge badge-info badge-lg">REQUEST
                                                                        PENDING</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if ($appointmentRequests->count() > 4)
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
                        </div>

                        @php
                            $allChunks = $allAppointments->chunk(4); // 4 items per carousel slide
                        @endphp

                        <div class="m-3 border-radius-lg" style="border: 1px solid #DFF7F5;">
                            <h5 class="p-3">All Appointments</h5>

                            <div id="carouselAllAppointments" class="carousel slide" data-bs-ride="carousel">
                                <!-- Carousel Indicators -->
                                <div class="carousel-indicators">
                                    @foreach ($allChunks as $index => $chunk)
                                        <button type="button" data-bs-target="#carouselAllAppointments"
                                            data-bs-slide-to="{{ $index }}"
                                            class="{{ $loop->first ? 'active' : '' }}"
                                            aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                            aria-label="Slide {{ $index + 1 }}"></button>
                                    @endforeach
                                </div>

                                <!-- Carousel Inner -->
                                <div class="carousel-inner mb-3">
                                    @foreach ($allChunks as $chunkIndex => $chunk)
                                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                            <div class="row mx-3 d-none d-md-flex">
                                                @foreach ($chunk as $appointment)
                                                    <div class="col-md-3">
                                                        <div class="card py-4 my-3">
                                                            <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                <a href="javascript:;" class="text-secondary ps-4"
                                                                    data-bs-toggle="dropdown">
                                                                    <i class="fas fa-ellipsis-h"></i>
                                                                </a>
                                                                <ul
                                                                    class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3">
                                                                    <li>
                                                                        <a class="dropdown-item border-radius-md"
                                                                            href="{{ route('patient.appointments.view', ['id' => encrypt_id($appointment->id)]) }}">
                                                                            View
                                                                        </a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript:void(0);"
                                                                            class="dropdown-item border-radius-md reschedule-request-btn"
                                                                            data-id="{{ $appointment->id }}"
                                                                            data-doctor_name="{{ $appointment->doctor?->user?->first_name . ' ' . $appointment?->doctor?->user?->last_name }}"
                                                                            data-symptoms_and_condition="{{ $appointment->symptoms_and_condition }}"
                                                                            data-location="{{ $appointment->doctor?->city }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#addappointment">
                                                                            Reschedule Appointment
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <img src="{{ $appointment->doctor?->user?->getUserPic() }}"
                                                                    class="w-25 rounded-circle" />
                                                                <i class="fa fa-circle text-success active-circle"
                                                                    aria-hidden="true"></i>
                                                            </div>
                                                            <div class="text-center">
                                                                <h6>{{ $appointment->doctor?->user?->first_name . ' ' . $appointment->doctor?->user?->last_name }}
                                                                </h6>
                                                                <p class="text-danger mb-0">{{ $appointment->type }}</p>
                                                                <p>Date :
                                                                    {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}
                                                                </p>
                                                                <p>Time :
                                                                    {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}
                                                                </p>

                                                                <hr class="horizontal dark" />
                                                                @php
                                                                    $statusClasses = [
                                                                        'Pending' => 'badge-info',
                                                                        'Completed' => 'badge-success',
                                                                        'Cancelled' => 'badge-danger',
                                                                        'In-progress' => 'badge-yellow',
                                                                        'start' => 'badge-info',
                                                                    ];

                                                                    $badgeClass =
                                                                        $statusClasses[$appointment->status] ??
                                                                        'badge-secondary';
                                                                @endphp

                                                                <span class="badge {{ $badgeClass }} badge-lg mb-3">
                                                                    @if ($appointment->type == 'Video Call' && $appointment->status == 'Start')
                                                                        <a class="btn btn-info btn-sm"
                                                                            onclick="startCall(this)"
                                                                            data-doctor_id="{{ $appointment->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#videoCallModal">
                                                                            Start Video Call
                                                                        </a>
                                                                    @else
                                                                        {{ $appointment->status }}
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Carousel Controls -->
                                @if ($allAppointments->count() > 4)
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carouselAllAppointments" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carouselAllAppointments" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                @endif

                            </div>
                        </div>



                        <!-- Video Call Modal -->
                        <div class="modal fade" id="videoCallModal" tabindex="-1" aria-labelledby="videoCallLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content bg-dark text-white position-relative">
                                    <div class="modal-header bg-black text-white">
                                        <h5 class="modal-title text-white" id="videoCallLabel">Video Call</h5>
                                    </div>

                                    <div class="modal-body p-0" style="height: 500px; position: relative;">
                                        <!-- Remote Video (Full Modal Area) -->
                                        <div id="remote-video" class="w-100 h-100" style="object-fit: cover;"></div>

                                        <!-- Local Video Preview -->
                                        <div id="local-video"
                                            class="position-absolute bottom-3 end-3 border border-white rounded overflow-hidden"
                                            style="width: 150px; height: 120px; z-index: 5;"></div>

                                        <!-- Call Controls -->
                                        <div class="d-flex justify-content-center gap-3 my-3">
                                            <button id="mute-audio" class="btn btn-light rounded-circle control-btn">
                                                <i class="fas fa-microphone"></i>
                                            </button>
                                            <button id="mute-video" class="btn btn-light rounded-circle control-btn">
                                                <i class="fas fa-video"></i>
                                            </button>
                                            <button id="end-call" class="btn btn-danger rounded-circle control-btn"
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




                    </div>
                    <div id="Divtwo" style="display: none;">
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
                                    @foreach ($allAppointments as $app)
                                        <tr>
                                            <td>
                                                <div class="d-flex  py-1">
                                                    <div>
                                                        <img src="{{ $app->patient?->user?->getUserPic() }}"
                                                            class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class=" mb-0">
                                                            {{ $app->patient?->user?->first_name . ' ' . $app->patient?->user?->last_name }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-sm">{{ $app->type }}</td>
                                            <td>
                                                <div class="d-flex  py-1">
                                                    <div>
                                                        <img src="{{ $app->doctor?->user?->getUserPic() }}"
                                                            class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class=" mb-0">
                                                            {{ $app->doctor?->user?->first_name . ' ' . $appointment->doctor?->user?->last_name }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-sm">
                                                <h6>{{ \Carbon\Carbon::parse($app->date)->format('d/m/Y') }}</h6>
                                            </td>
                                            <td class="text-sm">
                                                <h6>{{ \Carbon\Carbon::parse($app->time)->format('h:i A') }}</h6>
                                            </td>
                                            <td>
                                                @php
                                                    $statusClasses = [
                                                        'Pending' => 'badge-primary',
                                                        'Completed' => 'badge-success',
                                                        'Cancelled' => 'badge-danger',
                                                        'In-progress' => 'badge-info',
                                                        'start' => 'btn-info',
                                                    ];

                                                    $badgeClass = $statusClasses[$app->status] ?? 'badge-secondary';
                                                @endphp

                                                <span class=" badge {{ $badgeClass }} badge-lg mb-3">
                                                    {{ $app->status }}
                                                </span>
                                            </td>
                                            <td class="">
                                                <a href="appointmentbook.html"><img
                                                        src="{{ asset('portal/assets/img/view.png') }}" /></a>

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
                    <div class="row ">
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Doctor Name</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">Sara Hughes</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Date:</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">10/01/2024</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Location:</p>
                        </div>
                        <div class="col-lg-3">
                            <p class="text-sm font-weight-normal">112 Hawkin Street, US California, 00000</p>
                        </div>
                    </div>

                    <div class="row ">
                        <label class="form-label  mb-2 text-xs font-weight-bold">Symtoms & Conditions</label>
                        <div class="col-4">
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" class="form-control" placeholder="lorem ipsum">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" class="form-control" placeholder="lorem ipsum">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" class="form-control" placeholder="lorem ipsum">
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="addappointment" tabindex="-1" role="dialog" aria-labelledby="modal-default"
        aria-hidden="true">
        <form method="POST" id="appointment-form" class="ajax-form" action="{{ route('appointments.store') }}"
            novalidate>
            @csrf
            <input type="hidden" name="id" value="" id="appointment_id">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Reschedule Appointment</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row ">
                            <div class="col-md-4">
                                <p class="text-sm font-weight-bold text-dark">Doctor Name</p>
                                <p class="text-sm font-weight-normal" id="doctor_name"></p>
                            </div>

                            <div class="col-md-4">
                                <p class="text-sm font-weight-bold text-dark">Location</p>
                                <p class="text-sm font-weight-normal" id="location">Chicago</p>
                            </div>
                            <div class="col-md-4">
                                <p class="text-sm font-weight-bold text-dark">Symptoms & Condition</p>
                                <p class="text-sm font-weight-normal" id="symptoms_and_condition">Lorem ipsum</p>
                            </div>

                        </div>
                        <div class="row  mt-3">
                            <label class="text-sm font-weight-bold text-dark">Enter Date</label>
                            <div class="col-12">
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" name="date" class="form-control" placeholder="lorem ipsum"
                                        value="">
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-info  ml-auto" data-bs-dismiss="modal">RESCHEDULE</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@section('script')
    {{-- <script src="https://media.twiliocdn.com/sdk/js/video/releases/2.27.0/twilio-video.min.js"></script> --}}
    <script>
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 2000);
    </script>
    <script>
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
        $(document).ready(function() {

            $('.reschedule-request-btn').on('click', function() {
                $('#doctor_name').text($(this).data('doctor_name'));
                $('#location').text($(this).data('location'));
                $('#symptoms_and_condition').text($(this).data('symptoms_and_condition'));
                $('#appointment_id').val($(this).data('id'));

            });
        });
    </script>

    {{-- <script>
                let localVideoTrack = null; // Keep reference to local video track

                async function startCall() {
                    const videoModal = new bootstrap.Modal(document.getElementById('videoCallModal'));
                    videoModal.show();

                    const buttonElement = event.currentTarget;
                    const doctorId = buttonElement.getAttribute('data-video_doctor_id');

                    const roomName = `room-${doctorId}`;

                    console.log(roomName);

                    try {
                        const response = await fetch('/patient/video/token', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ room: roomName })
                        });

                        const { token } = await response.json();

                        // Create local video track
                        localVideoTrack = await Twilio.Video.createLocalVideoTrack({
                            width: { ideal: 1280 },
                            height: { ideal: 720 },
                            frameRate: 24,
                            facingMode: "user"
                        });

                        const room = await Twilio.Video.connect(token, {
                            name: roomName,
                            audio: true,
                            tracks: [localVideoTrack]
                        });

                        console.log(`Connected to Room: ${room.name}`);
                        window.activeRoom = room;

                        // Show local video
                        const localVideoEl = localVideoTrack.attach();
                        localVideoEl.style.width = "100%";
                        localVideoEl.style.height = "100%";
                        localVideoEl.style.objectFit = "contain";
                        document.getElementById('local-video').appendChild(localVideoEl);

                        // Show remote video
                        room.on('participantConnected', participant => {
                            participant.on('trackSubscribed', track => {
                                const remoteEl = track.attach();
                                remoteEl.style.width = "100%";
                                remoteEl.style.height = "100%";
                                remoteEl.style.objectFit = "contain";
                                document.getElementById('remote-video').appendChild(remoteEl);
                            });
                        });

                        // Cleanup remote video when disconnected
                        room.on('participantDisconnected', participant => {
                            document.getElementById('remote-video').innerHTML = '';
                        });

                    } catch (error) {
                        console.error("Video call failed:", error);
                        alert("Failed to start video call.");
                    }
                }

        </script> --}}

    <script src="https://media.twiliocdn.com/sdk/js/video/releases/2.26.0/twilio-video.min.js"></script>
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


            if (!doctorId) {
                console.error('doctor_id attribute not found on element');
                return;
            }

            const roomName = `room-${doctorId}`;

            console.log('room name is: ', roomName);

            try {
                const response = await fetch(`/patient/video/token?room=${roomName}`);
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
