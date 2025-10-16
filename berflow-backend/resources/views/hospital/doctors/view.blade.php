@extends('layouts.portal.master')
@section('title')
    Doctor
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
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
            height: 200px;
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

        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            /* background-color: #fff; */
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
            /* border: 2px solid #ddd; */
            cursor: pointer;
        }

        .avatar-profile {
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border-radius: 50rem;
            height: 90px;
            width: 90px;
            transition: all .2s ease-in-out;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            display: inline-block;
            width: 150%;
            height: 150%;
            margin-left: 120px;
            margin-top: -9px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url("{{ asset('portal/assets/img/camera\ copy.png') }}") center center no-repeat;
            background-size: 150%;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/doctors gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Doctors
            </li>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                Add New
            </li>
        </ol>
        <h6>Doctors</h6>

    </nav>
@endsection
@section('content')
    @php
        $dayMap = [
            1 => 'Mon',
            2 => 'Tue',
            3 => 'Wed',
            4 => 'Thu',
            5 => 'Fri',
            6 => 'Sat',
            7 => 'Sun',
        ];
    @endphp
    <div class="container-fluid py-2">
        <div class="row card py-5 px-2 mx-2">
            <div class="col-lg-12 col-md-10 col-12 m-auto mt-2">
                <!-- Image container -->
                <div class="banner-container position-relative mb-4">
                    <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                </div>

                <!-- Card content -->
                <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">
                        <div class="row">
                            <!-- <div class=" gap-3 text-align-center"> -->
                            <div class="d-flex gap-3 text-align-center flex-wrap">
                                @if (
                                    !empty($doctor->user->profile_picture) &&
                                        file_exists(public_path('portal/assets/upload/profile-images/' . $doctor->user->profile_picture)))
                                    <img src="{{ asset('portal/assets/upload/profile-images/' . $doctor->user->profile_picture) }}"
                                        class="avatar img-fluid" alt="Header Image" />
                                @else
                                    <img src="{{ asset('portal/assets/images/user.png') }}" class="avatar img-fluid"
                                        alt="Header Image" />
                                @endif

                            </div>
                            <div class="col-md-4">
                                <div class="my-auto">
                                    <h6 class="mb-0">{{ $doctor->user->first_name ?? '' }}
                                        {{ $doctor->user->last_name ?? '' }}
                                    </h6>
                                    @php
                                        $types = [];
                                        if ($doctor->doctorCharges->status_audio_call_appointment == 'Yes') {
                                            $types[] = 'Audio Call';
                                        }
                                        if ($doctor->doctorCharges->status_video_call_appointment == 'Yes') {
                                            $types[] = 'Video Call';
                                        }
                                        if ($doctor->doctorCharges->status_physical_appointment == 'Yes') {
                                            $types[] = 'Physical Appointment';
                                        }
                                    @endphp

                                    @if (!empty($types))
                                        <p class="text-sm font-weight-normal">{{ implode(', ', $types) }}</p>
                                    @endif
                                    @php

                                        $dayStart = $dayMap[$doctor->doctorAvailability->day_start ?? 0] ?? '';
                                        $dayEnd = $dayMap[$doctor->doctorAvailability->day_end ?? 0] ?? '';
                                    @endphp
                                    <p class="text-sm font-weight-normal"> {{ $dayStart }} - {{ $dayEnd }} <small
                                            class="mx-2">{{ $formattedTime }}
                                        </small></p>
                                </div>
                            </div>

                            <!-- </div> -->
                        </div>
                        <h5 class="mt-3">Basic Details :</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        <div class="row mt-2">
                            <div class="row d-flex  justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Full Name:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->user->first_name ?? '' }}
                                        {{ $doctor->user->last_name ?? '' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Email:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->user->email ?? '' }}</p>
                                </div>
                            </div>

                            <div class="row d-flex   my-2 justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Phone Number:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->phone_number ?? '' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Department:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->department ?? '' }}</p>
                                </div>
                            </div>
                            <div class="row d-flex  justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Services:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->services ?? '' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Specialty and Area Expertise:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->specialty->title ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                        <h5 class="mt-3">Address Details :</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        <div class="row mt-2">
                            <div class="row d-flex  justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Street Address:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->street_address ?? '' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">City:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->city ?? '' }}</p>
                                </div>
                            </div>

                            <div class="row d-flex   my-2 justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">State:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->state ?? '' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Zip Code:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->zip_code ?? '' }}</p>
                                </div>
                            </div>

                        </div>
                        <h5 class="mt-3">Qualification :</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        @if ($doctor->doctorQualifications->count() > 0)
                            @foreach ($doctor->doctorQualifications as $key => $qualification)
                                <div class="row mt-2">
                                    <div class="row d-flex  justify-content-between">
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Degree:</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">{{ $qualification->degree ?? '' }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Session:</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">{{ $qualification->session ?? '' }}</p>
                                        </div>
                                    </div>

                                    <div class="row d-flex   my-2 justify-content-between">
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Result:</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">{{ $qualification->result ?? '' }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Attachments:</p>
                                        </div>
                                        @if ($qualification->attachments)
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal text-info">
                                                    {{ $doctor->user->first_name . '.' . pathinfo($qualification->attachments, PATHINFO_EXTENSION) }}
                                                    <a href="{{ asset('portal/assets/upload/files/' . $qualification->attachments) }}"
                                                        class="ms-2 text-success" target="_blank" download>
                                                        <i class="fa fa-download" aria-hidden="true"></i> Download
                                                    </a>
                                                </p>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            @endforeach
                        @endif

                        <h5 class="mt-3">Charges :</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        <div class="row mt-2">
                            @if ($doctor->doctorCharges->count() > 0)
                                @if ($doctor->doctorCharges->status_audio_call_appointment == 'Yes')
                                    <div class="row d-flex  ">
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Audio Call Appointment:</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">
                                                {{ $doctor->doctorCharges->audio_call_appointment ?? '' }}</p>
                                        </div>
                                    </div>
                                @endif
                                @if ($doctor->doctorCharges->status_video_call_appointment == 'Yes')
                                    <div class="row d-flex  ">
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Video Call Appointment</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">
                                                {{ $doctor->doctorCharges->video_call_appointment ?? '' }}</p>
                                        </div>
                                    </div>
                                @endif
                                @if ($doctor->doctorCharges->status_physical_appointment == 'Yes')
                                    <div class="row d-flex  ">
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Physical Appointment</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">
                                                {{ $doctor->doctorCharges->physical_appointment ?? '' }}</p>
                                        </div>
                                    </div>
                                @endif
                            @endif



                        </div>
                        <h5 class="mt-3">Availability :</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        @if ($doctor->doctorAvailability->count() > 0)
                            <div class="row mt-2">
                                <div class="row d-flex  ">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Days:</p>
                                    </div>
                                    <div class="col-md-3">
                                        @php

                                            $dayStart = $dayMap[$doctor->doctorAvailability->day_start ?? 0] ?? '';
                                            $dayEnd = $dayMap[$doctor->doctorAvailability->day_end ?? 0] ?? '';
                                        @endphp

                                        <p class="text-sm font-weight-normal">
                                            {{ $dayStart }} - {{ $dayEnd }}
                                        </p>
                                    </div>
                                </div>
                                <div class="row d-flex  ">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Time:</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">
                                            {{ $formattedTime }}</p>
                                    </div>
                                </div>



                            </div>
                        @endif

                    </div>
                </div>
                <div class="card mt-5 mx-auto" style="max-width: 90%;">
                    <div class="card-body px-0 pb-0">
                        <h5 class="mx-2">Appointments</h5>
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">PATIENT NAME</th>
                                        <th class="text-dark opacity-9">DATE</th>
                                        <th class="text-dark opacity-9">TIME</th>
                                        <th class="text-dark opacity-9">REQUEST STATUS</th>
                                        <th class="text-dark opacity-9">STATUS</th>
                                        {{-- <th class="text-dark opacity-9">ACTION</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($appointments->count() > 0)
                                        @foreach ($appointments as $key => $appointment)
                                            <tr>
                                                <td>
                                                    <h6 class=" my-auto">{{ $key + 1 }}</h6>
                                                </td>
                                                <td>
                                                    <div class="d-flex  py-1">
                                                        <div>
                                                            @if (file_exists(public_path('portal/assets/upload' . $appointment->patient->profile_picture) &&
                                                                        $appointment->patient->profile_picture))
                                                                <img src="{{ asset('portal/assets/upload' . $appointment->patient->profile_picture) }}') }}"
                                                                    class="avatar border-radius-lg me-3 avatar-sm"
                                                                    alt="image">
                                                            @else
                                                                <img src="{{ asset('portal/assets/images/user.png') }}"
                                                                    class="avatar border-radius-lg me-3 avatar-sm"
                                                                    alt="image">
                                                            @endif
                                                        </div>
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class=" mb-0">
                                                                {{ $appointment->patient->user->first_name ?? ('' . ' ' . $appointment->user->patient->last_name ?? '') }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-sm">
                                                    <h6>{{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') ?? '' }}
                                                    </h6>
                                                </td>
                                                <td class="text-sm">
                                                    <h6>{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') ?? '' }}
                                                    </h6>
                                                </td>
                                                <td class="text-sm">
                                                    @if ($appointment->status == 'Pending' || $appointment->status == 'In-progress')
                                                        <img src="{{ asset('portal/assets/img/notify.png') }}" />
                                                    @elseif ($appointment->status == 'Completed')
                                                        <img src="{{ asset('portal/assets/img/tick.png') }}" />
                                                    @elseif ($appointment->status == 'Cancelled')
                                                        <img src="{{ asset('portal/assets/img/close.png') }}" />
                                                    @endif
                                                </td>
                                                <td class="text-sm">
                                                    <span
                                                        class="badge badge-info badge-lg">{{ $appointment->status ?? '' }}</span>
                                                </td>
                                                <td class="">
                                                    {{-- <a href="{{ route('hospital.appointments.view') }}">
                                                    <i class="fas fa-eye text-secondary text-lg"></i>
                                                </a> --}}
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
@endsection
@section('script')
@endsection
