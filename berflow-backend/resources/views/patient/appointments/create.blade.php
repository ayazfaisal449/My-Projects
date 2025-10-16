@extends('layouts.portal.master')
@section('title')
    Appointment
@endsection
@section('type')
    Patient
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
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Appointments gray.png') }}" class="mx-1 " /></div>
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
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Request Appointment</h5>
                            </div>
                        </div>
                        <form method="POST" id="appointment-form" class="ajax-form"
                            action="{{ route('appointments.create') }}" novalidate>
                            @csrf
                            <input type="hidden" name="patient_id" value="{{ $user->patient?->id }}" class="form-control">
                            <input type="hidden" name="status" value="Pending" class="form-control">
                            <div class="border-radius-lg p-2 my-4" style="border: 1px solid #DBDBDD;">
                                <div class="row my-3">
                                    <div class="col-md-4 position-relative">
                                        <label class="form-label   mb-0 text-xs font-weight-bold">
                                            Hospital</label>
                                        <select class="form-control mb-3" name="hospital_id" id="hospital_id">
                                            <option value="" {{ empty($old['hospital_id']) ? 'selected' : '' }}>Select
                                                Hospital</option>
                                            @foreach ($hospitals as $hospital)
                                                <option value="{{ $hospital->user_id }}"
                                                    {{ ($old['hospital_id'] ?? '') == $hospital->user_id ? 'selected' : '' }}>
                                                    {{ $hospital->user?->first_name . ' ' . $hospital->user?->last_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i class="fa fa-chevron-down"
                                            style="position: absolute;right: 20px;bottom: 5%;transform: translateY(-50%);pointer-events: none;"></i>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Doctor</label>
                                        <select class="form-control mb-3" name="doctor_id" id="doctor_id">
                                            <option value="" {{ empty($old['doctor_id']) ? 'selected' : '' }}>Select
                                                Doctor</option>
                                            @foreach ($doctors as $doctor)
                                                <option value="{{ $doctor->id }}"
                                                    {{ ($old['doctor_id'] ?? '') == $doctor->id ? 'selected' : '' }}>
                                                    {{ $doctor->user?->first_name . ' ' . $doctor->user?->last_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Select
                                            Specialty</label>
                                        <select class="form-control mb-3" name="specialty_id" id="specialty_id">
                                            <option value="" {{ empty($old['specialty_id']) ? 'selected' : '' }}>
                                                Select Specialty</option>
                                            @foreach ($specialities as $specialty)
                                                <option value="{{ $specialty->id }}"
                                                    {{ ($old['specialty_id'] ?? '') == $specialty->id ? 'selected' : '' }}>
                                                    {{ $specialty->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Date</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" value="{{ old('date', $old['date'] ?? '') }}"
                                                name="date" class="form-control" placeholder="d/m/Y">
                                        </div>
                                        @error('date')
                                            <div class="text-danger small mt-n2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Time</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="time" value="{{ old('time', $old['time'] ?? '') }}"
                                                name="time" class="form-control">
                                        </div>
                                        @error('time')
                                            <div class="text-danger small mt-n2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Appointment Type
                                            Specialty</label>
                                        <select class="form-control" name="type" id="type">
                                            <option value=""
                                                {{ old('type', $old['type'] ?? '') == '' ? 'selected' : '' }}>Select
                                                Appointment Type</option>
                                            <option value="Physical"
                                                {{ old('type', $old['type'] ?? '') === 'Physical' ? 'selected' : '' }}>
                                                Physical Appointment</option>
                                            <option value="Audio Call"
                                                {{ old('type', $old['type'] ?? '') === 'Audio Call' ? 'selected' : '' }}>
                                                Audio Call</option>
                                            <option value="Video Call"
                                                {{ old('type', $old['type'] ?? '') === 'Video Call' ? 'selected' : '' }}>
                                                Video Call</option>
                                        </select>
                                        @error('type')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                        <i class="fa fa-chevron-down"
                                            style="position: absolute; right: 20px; bottom: 30%; transform: translateY(-50%); pointer-events: none;"></i>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn  text-white btn-lg mt-4 "
                                            style="background-color: #22C7B8;">Submit</button>
                                    </div>

                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="row mx-3">
                        <h5>My Doctors</h5>

                        @foreach ($myDoctors as $myDoctor)
                            {{-- @dd($doctor) --}}

                            <div class="col-md-3">
                                <div class="card py-4 my-4">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class=" ps-4" id="dropdownCam" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="{{ route('patient.communication.initiate', $myDoctor->user?->id) }}">Chat</a>
                                            </li>
                                            <li><a href="javascript:void(0);"
                                                    class="dropdown-item border-radius-md my-doctor-request-btn"
                                                    data-doctor_id="{{ $myDoctor->id }}"
                                                    data-patient_id="{{ $user->patient?->id }}"
                                                    data-doctor_name="{{ $myDoctor?->user?->first_name . ' ' . $myDoctor?->user?->last_name }}"
                                                    data-location="{{ $myDoctor->city }}"
                                                    data-hospital-id="{{ $myDoctor->user?->added_by }}"
                                                    data-specialty_id="{{ $myDoctor->specialty_id }}"
                                                    data-date="{{ $date }}" data-time="{{ $time }}"
                                                    data-type="{{ $type }}" data-bs-toggle="modal"
                                                    data-bs-target="#addimport">
                                                    Book
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ $myDoctor->user?->getUserPic() }}" class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">
                                            {{ $myDoctor?->user?->first_name . ' ' . $myDoctor?->user?->last_name }}</h6>
                                        <p class="text-danger mb-0">My Doctors</p>
                                        <hr class="horizontal dark" />
                                        <a href="{{ route('patient.communication.initiate', $myDoctor->user?->id) }}"><button
                                                type="button"
                                                class="btn btn-sm  btn-outline-info w-50 mt-4 ">Chat</button></a>
                                        <a href="javascript:void(0);"
                                            class="btn btn-sm  btn-info btn-lg w-50 my-doctor-request-btn"
                                            data-doctor_id="{{ $myDoctor->id }}"
                                            data-patient_id="{{ $user->patient?->id }}"
                                            data-doctor_name="{{ $myDoctor?->user?->first_name . ' ' . $myDoctor?->user?->last_name }}"
                                            data-location="{{ $myDoctor->city }}"
                                            data-hospital-id="{{ $myDoctor->user?->added_by }}"
                                            data-specialty_id="{{ $myDoctor->specialty_id }}"
                                            data-date="{{ $date }}" data-time="{{ $time }}"
                                            data-type="{{ $type }}" data-bs-toggle="modal"
                                            data-bs-target="#addimport">
                                            Book
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                    <div class="row mx-3 mt-4">
                        <h5>Specialists</h5>

                        @foreach ($specialists as $specialist)
                            <div class="col-md-3">
                                <div class="card py-4 my-4">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class=" ps-4" id="dropdownCam" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="{{ route('patient.communication.initiate', $specialist->user?->id) }}">Chat</a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);"
                                                    class="dropdown-item border-radius-md my-doctor-request-btn"
                                                    data-doctor_id="{{ $specialist->id }}"
                                                    data-patient_id="{{ $user->patient?->id }}"
                                                    data-doctor_name="{{ $specialist?->user?->first_name . ' ' . $specialist?->user?->last_name }}"
                                                    data-location="{{ $specialist->city }}"
                                                    data-hospital-id="{{ $specialist->user?->added_by }}"
                                                    data-specialty_id="{{ $specialist->specialty_id }}"
                                                    data-date="{{ $date }}" data-time="{{ $time }}"
                                                    data-type="{{ $type }}" data-bs-toggle="modal"
                                                    data-bs-target="#addimport">
                                                    Book
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ $specialist->user?->getUserPic() }}" class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">
                                            {{ $specialist->user?->first_name . ' ' . $specialist->user?->last_name }}</h6>
                                        <p class="text-danger mb-0">Medical Specialist</p>
                                        <hr class="horizontal dark" />
                                        <a href="{{ route('patient.communication.initiate', $specialist->user?->id) }}"><button
                                                type="button"
                                                class="btn btn-sm  btn-outline-info w-50 mt-4 ">Chat</button></a>
                                        <a href="javascript:void(0);"
                                            class="btn btn-sm  btn-info btn-lg w-50 my-doctor-request-btn"
                                            data-doctor_id="{{ $specialist->id }}"
                                            data-patient_id="{{ $user->patient?->id }}"
                                            data-doctor_name="{{ $specialist?->user?->first_name . ' ' . $specialist?->user?->last_name }}"
                                            data-location="{{ $specialist->city }}"
                                            data-hospital-id="{{ $specialist->user?->added_by }}"
                                            data-specialty_id="{{ $specialist->specialty_id }}"
                                            data-date="{{ $date }}" data-time="{{ $time }}"
                                            data-type="{{ $type }}" data-bs-toggle="modal"
                                            data-bs-target="#addimport">
                                            Book
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <form method="POST" id="appointment-form" class="ajax-form" action="{{ route('appointments.store') }}" novalidate>
        @csrf
        <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">

            <input type="hidden" name="patient_id" value="" id="patientId">
            <input type="hidden" name="doctor_id" value="" id="doctorId">
            <input type="hidden" name="hospital_id" value="" id="hospitalIdInput">
            <input type="hidden" name="specialty_id" value="" id="specialtyId">
            <input type="hidden" name="date" value="" id="dateInput">
            <input type="hidden" name="time" value="" id="timeInput">
            <input type="hidden" name="type" value="" id="typeInput">
            <input type="hidden" name="status" value="" id="statusInput">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Book Appointment</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Doctor Name</p>
                                <p class="text-sm font-weight-normal" id="doctor_name"></p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Location:</p>
                                <p class="text-sm font-weight-normal" id="location"></p>

                            </div>

                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Date:</p>
                                <p class="text-sm font-weight-normal" id="dateModel"></p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Time: </p>
                                <p class="text-sm font-weight-normal" id="timeModel"></p>
                            </div>

                        </div>

                        <div class="row ">
                            <label class="text-sm font-weight-bold text-dark">Symtoms & Conditions</label>
                            <div class="col-12">
                                <div class="input-group input-group-outline">
                                    <textarea class="multisteps-form__textarea form-control" name="symptoms_and_condition" id="symptoms_and_condition"
                                        rows="5" placeholder="type here"></textarea>
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-sm btn-info " data-bs-dismiss="modal" aria-label="Close"
                            data-bs-toggle="modal" data-bs-target="#confirmappointment">CONFIRM</button>
                    </div>

                </div>
            </div>
        </div>
        <div class="modal fade" id="confirmappointment" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">

                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center font-weight-bold my-3">Please confirm if you consent to share this
                            information
                            with your healthcare provider</p>
                        <div class="d-flex justify-content-center gap-4">
                            <button type="button" class="btn btn-sm btn-danger " data-bs-dismiss="modal"
                                aria-label="Close">No</button>
                            <button type="submit" class="btn btn-sm btn-success " data-bs-dismiss="modal"
                                aria-label="Close">Yes</button>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </form>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#hospital_id').on('change', function() {
                var hospitalId = $(this).val();
                $('#doctor_id').html('<option value="">Loading...</option>');
                let routeUrl = "{{ route('get.doctors.by.hospital', ':id') }}";

                if (hospitalId) {
                    $.ajax({
                        url: routeUrl.replace(':id', hospitalId),
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            $('#doctor_id').empty().append(
                                '<option value="">Select Doctor</option>');
                            $.each(response.doctors, function(key, doctor) {
                                $('#doctor_id').append(
                                    '<option value="' + doctor.id + '">' + doctor
                                    .name + '</option>'
                                );
                            });
                        },
                        error: function() {
                            $('#doctor_id').html(
                                '<option value="">Error loading doctors</option>');
                        }
                    });
                } else {
                    $.ajax({
                        url: "{{ route('get.all.doctors') }}",
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            $('#doctor_id').empty().append(
                                '<option value="">Select Doctor</option>');
                            $.each(response.doctors, function(key, doctor) {
                                $('#doctor_id').append('<option value="' + doctor.id +
                                    '">' + doctor.user.first_name + ' ' + doctor
                                    .user.last_name + '</option>');
                            });
                        },
                        error: function() {
                            $('#doctor_id').html(
                                '<option value="">Error loading all doctors</option>');
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            $('.my-doctor-request-btn').on('click', function() {
                $('#doctor_name').text($(this).data('doctor_name'));
                $('#location').text($(this).data('location'));
                $('#dateModel').text($(this).data('date'));
                // $('#timeModel').text($(this).data('time'));
                $('#timeModel').text(formatTimeToAmPm($(this).data('time')));
                $('#patientId').val($(this).data('patient_id'));
                $('#doctorId').val($(this).data('doctor_id'));
                $('#hospitalIdInput').val($(this).data('hospital-id'));
                $('#specialtyId').val($(this).data('specialty_id'));
                $('#dateInput').val($(this).data('date'));
                $('#timeInput').val($(this).data('time'));
                $('#typeInput').val($(this).data('type'));
                $('#statusInput').val('Pending');
            });

            function formatTimeToAmPm(timeStr) {
                const [h, m] = timeStr.split(':');
                const hour = parseInt(h),
                    minute = parseInt(m);
                return `${(hour % 12 || 12)}:${minute.toString().padStart(2, '0')} ${hour >= 12 ? 'PM' : 'AM'}`;
            }
        });
    </script>
@endsection
