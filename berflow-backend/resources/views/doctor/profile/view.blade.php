@extends('layouts.portal.master')
@section('title')
    Settings
@endsection
@section('type')
    Doctor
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

        .nav.nav-pills {
            background: #f4f4f5;
            border-radius: 0.75rem;
            position: relative;
            width: fit-content;
        }

        .active-circle {
            position: absolute;
            margin-left: 45px;
        }

        .nav.nav-pills .nav-link.active {
            animation: 0.2s ease;
            border: 2px solid #AEB9FF;
            color: #1F36C7;
            background: transparent linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 100%) 0% 0% no-repeat padding-box;
        }

        .nav.nav-pills .nav-link.active .nav-link1 {
            font-weight: 500;
            color: #1F36C7;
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

        /* .avatar-profile {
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
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        background: url(../assets/img/camera\ copy.png) center center no-repeat;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        background-size: 150%;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    } */
        .avatar-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #ddd;
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            cursor: pointer;
            display: inline-block;
            padding: 1px 1px;
            margin-left: 50px;
            margin-bottom: 50px;
            /* background-color: white; */
            color: white;
            border-radius: 5px;
            font-size: 14px;
        }

        .position-relative {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .day-range-picker {
            display: none;
            position: absolute;
            background: white;
            border: 1px solid #ccc;
            padding: 10px;
            width: 220px;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .day-range-picker select,
        .day-range-picker button {
            width: 100%;
            margin-top: 8px;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Settings gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Settings
            </li>
        </ol>
        <h6>Settings</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="card p-3">
            <div class="row ms-2 ">
                <div class="d-lg-flex">
                    <h3>Settings
                    </h3>

                </div>
            </div>
            <div class="row mx-2" style="border-radius: 10%;box-shadow:none; ">
                <div class="col-md-8">
                    <div class="nav  flex-row nav-pills   my-3 v-links p-1  " id="v-pills-tab" role="tablist"
                        aria-orientation="horizontal">
                        <button class="nav-link h-navlinks py-2 v-links my-0 active " id="v-pills-home-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab"
                            aria-controls="v-pills-profile" aria-selected="false">
                            <a class="nav-link1 d-flex align-items-center px-0 mx-0 ">
                                Update Account
                            </a>
                        </button>
                        <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Vaccine-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-Vaccine" type="button" role="tab"
                            aria-controls="v-pills-Vaccine" aria-selected="false">
                            <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                                Update Password
                            </a>
                        </button>
                        @if (auth()->user()->added_by == null)
                            <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Diagnosis-tab"
                                data-bs-toggle="pill" data-bs-target="#v-pills-Diagnosis" type="button" role="tab"
                                aria-controls="v-pills-Diagnosis" aria-selected="false">
                                <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                                    Nurses
                                </a>
                            </button>
                        @endif

                        <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-PastSurgeries-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-PastSurgeries" type="button" role="tab"
                            aria-controls="v-pills-PastSurgeries" aria-selected="false">
                            <a class="nav-link1 d-flex align-items-center px-0 mx-0">
                                Vaccines
                            </a>
                        </button>
                        @if (auth()->user()->added_by == null)
                            <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-DoctorNotes-tab"
                                data-bs-toggle="pill" data-bs-target="#v-pills-DoctorNotes" type="button" role="tab"
                                aria-controls="v-pills-DoctorNotes" aria-selected="false">
                                <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                                    Roles and Permissions
                                </a>
                            </button>
                        @endif

                    </div>
                </div>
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
                <div class="col-md-12 m-auto mt-2">
                    <!-- Image container -->

                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                            aria-labelledby="v-pills-home-tab">

                            <div class="p-3 col-md-10 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex gap-3">
                                    <div class="avatar-upload">
                                        <span id="profile-image-hide">
                                            <div class="avatar-preview">
                                                <img src="{{ $user->getUserPic() }}" id="avatarImage"
                                                    class="avatar-profile profile-image-show" alt="Avatar Preview" />
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" id="imageUpload"
                                                    data-action-url="{{ route('doctor.profile.update.image') }}">
                                                <label for="imageUpload">
                                                    <img src="{{ asset('portal/assets/img/camera copy.png') }}" /></label>
                                            </div>
                                        </span>
                                        <div id="profileImage-loader" class="d-none">
                                            <span class="spinner-border spinner-border-md" role="status"
                                                aria-hidden="true"></span>
                                        </div>
                                    </div>

                                    <div class="text-align-center  my-4">
                                        <h6 class="mb-0">{{ $user->first_name . ' ' . $user->last_name }} </h6>
                                        <p class="text-sm font-weight-bold">Doctor</p>
                                    </div>

                                </div>

                            </div>
                            <div class="p-3  col-md-10  mt-4  border-radius-lg" id="Divone"
                                style="border: 1px solid rgb(208, 208, 208);">

                                <div class="d-flex justify-content-between">
                                    <h6>Basic Info</h6>
                                    <div>
                                        <img src="{{ asset('portal/assets/img/edit.png') }}" onclick="switchDocument()" />
                                    </div>
                                </div>
                                <div class="row ">

                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">First Name</p>
                                        <p class="text-sm font-weight-normal">{{ $user->first_name }}</p>
                                    </div>
                                    <div class="col-md-3 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Last Name</p>
                                        <p class="text-sm font-weight-normal">{{ $user->last_name }}</p>
                                    </div>
                                    <div class="col-md-2 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Affiliated Hospital</p>
                                        <p class="text-sm font-weight-normal">
                                            {{ $user->addedBy?->first_name . ' ' . $user->addedBy?->last_name }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2 gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Email</p>
                                        <p class="text-sm font-weight-normal">{{ $user->email }}</p>
                                    </div>

                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Phone Number</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->phone_number }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Specialty</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->specialty_area_expertise }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Gender</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->gender }} </p>
                                    </div>
                                    <div class="col-md-5 mb-2   gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Subscription</p>
                                        <p class="text-sm font-weight-normal">No Subscription</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Address</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->street_address }},
                                            {{ $doctor?->city }}, {{ $doctor?->state }}, {{ $doctor?->zip_code }}</p>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <h6>Address Details</h6>
                                    <div class="col-md-5 mb-2 gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Street Address</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->street_address }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">City</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->city }}</p>
                                    </div>

                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">State</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->state }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Zip Code</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->zip_code }}</p>
                                    </div>
                                </div>
                                <div class="row  mt-4">
                                    <h6>Clinic Details</h6>
                                    <div class="col-md-5 mb-2 gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Name</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->doctorClinics?->name }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Phone Number</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->doctorClinics?->phone_number }}
                                        </p>
                                    </div>

                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Email</p>
                                        <p class="text-sm font-weight-normal">{{ $doctor?->doctorClinics?->email }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Address</p>
                                        <p class="text-sm font-weight-normal">
                                            {{ $doctor?->doctorClinics?->address }}
                                    </div>
                                </div>
                                <div class="row mt-4 ">
                                    <h6>Services </h6>
                                    @if ($doctor?->doctorServices && count($doctor?->doctorServices) > 0)
                                        @foreach ($doctor?->doctorServices as $service)
                                            <div class="col-md-5 mb-2 gap-4">
                                                <p class="text-sm font-weight-bold text-dark mb-0">Service</p>
                                                <p class="text-sm font-weight-normal">{{ $service?->service }}</p>
                                            </div>
                                        @endforeach
                                    @endif



                                </div>

                                <div class="row  mt-4">
                                    <h6>Charges </h6>
                                    <div class="col-md-5 mb-2 gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Audio Call Appointment
                                        </p>
                                        <p class="text-sm font-weight-normal">
                                            ${{ $doctor?->doctorCharges?->audio_call_appointment }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Video Call Appointment
                                        </p>
                                        <p class="text-sm font-weight-normal">
                                            ${{ $doctor?->doctorCharges?->video_call_appointment }}</p>
                                    </div>

                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Physical Appointment</p>
                                        <p class="text-sm font-weight-normal">
                                            ${{ $doctor?->doctorCharges?->physical_appointment }}</p>
                                    </div>


                                </div>

                                <div class="row mt-4 ">
                                    <h6>Availability</h6>
                                    <div class="col-md-5 mb-2 gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Days</p>
                                        <p class="text-sm font-weight-normal">{{ $days }}</p>
                                    </div>
                                    <div class="col-md-5 mb-2  gap-4">
                                        <p class="text-sm font-weight-bold text-dark mb-0">Time</p>
                                        <p class="text-sm font-weight-normal">{{ $time }}</p>
                                    </div>


                                </div>
                            </div>
                            <div class="p-3 mt-4 border-radius-lg" id="Divtwo" style="display: none;">
                                <form method="POST" action="{{ route('doctor.profile.update') }}">
                                    @csrf
                                    <h6>Basic Info</h6>
                                    <div class="row mt-2">
                                        <!-- First Name -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">First Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="first_name"
                                                    class="form-control @error('first_name') is-invalid @enderror"
                                                    value="{{ old('first_name', $user->first_name) }}" required>
                                                @error('first_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Last Name -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Last Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="last_name"
                                                    class="form-control @error('last_name') is-invalid @enderror"
                                                    value="{{ old('last_name', $user->last_name) }}" required>
                                                @error('last_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>


                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Email</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="email" name="email"
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    value="{{ old('email', $user->email) }}" required>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Phone Number -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Phone Number</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="phone_number"
                                                    class="form-control @error('phone_number') is-invalid @enderror"
                                                    value="{{ old('phone_number', $doctor->phone_number ?? '') }}"
                                                    required>
                                                @error('phone_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Gender -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Gender</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <select name="gender"
                                                    class="form-control @error('gender') is-invalid @enderror" required>
                                                    <option value="Male"
                                                        {{ old('gender', $doctor->gender ?? '') == 'Male' ? 'selected' : '' }}>
                                                        Male</option>
                                                    <option value="Female"
                                                        {{ old('gender', $doctor->gender ?? '') == 'Female' ? 'selected' : '' }}>
                                                        Female</option>
                                                </select>
                                                @error('gender')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Specialty Area -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Specialty Area</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="specialty_area_expertise"
                                                    class="form-control @error('specialty_area_expertise') is-invalid @enderror"
                                                    value="{{ old('specialty_area_expertise', $doctor->specialty_area_expertise ?? '') }}"
                                                    required>
                                                @error('specialty_area_expertise')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <h6>Address Details</h6>
                                    <div class="row mt-2">
                                        <!-- Street Address -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Street Address</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="street_address"
                                                    class="form-control @error('street_address') is-invalid @enderror"
                                                    value="{{ old('street_address', $doctor->street_address ?? '') }}"
                                                    required>
                                                @error('street_address')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- City -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">City</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="city"
                                                    class="form-control @error('city') is-invalid @enderror"
                                                    value="{{ old('city', $doctor->city ?? '') }}" required>
                                                @error('city')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- State -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">State</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="state"
                                                    class="form-control @error('state') is-invalid @enderror"
                                                    value="{{ old('state', $doctor->state ?? '') }}" required>
                                                @error('state')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Zip Code -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Zip Code</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="zip_code"
                                                    class="form-control @error('zip_code') is-invalid @enderror"
                                                    value="{{ old('zip_code', $doctor->zip_code ?? '') }}" required>
                                                @error('zip_code')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <h6>Clinic Details</h6>
                                    <div class="row mt-2">
                                        <!-- Clinic Name -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Clinic Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                {{-- @dd($doctor?->doctorClinics) --}}
                                                <input type="text" name="clinic_name"
                                                    class="form-control @error('clinic_name') is-invalid @enderror"
                                                    value="{{ old('clinic_name', $doctor?->doctorClinics?->name ?? '') }}"
                                                    required>
                                                @error('clinic_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Clinic Phone -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Clinic Phone</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="clinic_phone"
                                                    class="form-control @error('clinic_phone') is-invalid @enderror"
                                                    value="{{ old('clinic_phone', $doctor?->doctorClinics?->phone_number ?? '') }}"
                                                    required>
                                                @error('clinic_phone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Clinic Email -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Clinic Email</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="email" name="clinic_email"
                                                    class="form-control @error('clinic_email') is-invalid @enderror"
                                                    value="{{ old('clinic_email', $doctor?->doctorClinics?->email ?? '') }}"
                                                    required>
                                                @error('clinic_email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Clinic Address -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Clinic Address</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="clinic_address"
                                                    class="form-control @error('clinic_address') is-invalid @enderror"
                                                    value="{{ old('clinic_address', $doctor?->doctorClinics?->address ?? '') }}"
                                                    required>
                                                @error('clinic_address')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <h6>Services <a href="#" id="add-service-btn"
                                            style="color: #0000EE; text-decoration: underline;">
                                            <img src="{{ asset('portal/assets/img/add blue.png') }}" alt=""
                                                width="16">
                                        </a></h6>
                                    <div class="row mt-2" id="services-container">
                                        @php
                                            $oldServices = old(
                                                'services',
                                                $doctor?->doctorServices?->pluck('service')->toArray() ?? [''],
                                            );
                                            if (empty($oldServices)) {
                                                $oldServices = [''];
                                            }
                                        @endphp

                                        @foreach ($oldServices as $index => $service)
                                            <div class="col-md-6 service-row">
                                                <label class="form-label mb-0 text-xs font-weight-bold">Service
                                                    {{ $index + 1 }}</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" name="services[]"
                                                        class="form-control @if ($errors->has('services.' . $index)) is-invalid @endif"
                                                        value="{{ $service }}" required>
                                                    @if ($errors->has('services.' . $index))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('services.' . $index) }}</div>
                                                    @endif

                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('services')
                                        <div class="text-danger text-sm mb-3">{{ $message }}</div>
                                    @enderror

                                    <h6>Charges</h6>
                                    <div class="row mt-2">
                                        <!-- Audio Call -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Audio Call ($)</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="number" name="audio_call_appointment"
                                                    class="form-control @error('audio_call_appointment') is-invalid @enderror"
                                                    value="{{ old('audio_call_appointment', $doctor?->doctorCharges?->first()->audio_call_appointment ?? '') }}"
                                                    required placeholder="$">
                                                @error('audio_call_appointment')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Video Call -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Video Call ($)</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="number" name="video_call_appointment"
                                                    class="form-control @error('video_call_appointment') is-invalid @enderror"
                                                    value="{{ old('video_call_appointment', $doctor?->doctorCharges?->first()->video_call_appointment ?? '') }}"
                                                    required placeholder="$">
                                                @error('video_call_appointment')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Physical Visit -->
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Physical Visit
                                                ($)</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="number" name="physical_appointment"
                                                    class="form-control @error('physical_appointment') is-invalid @enderror"
                                                    value="{{ old('physical_appointment', $doctor?->doctorCharges?->first()->physical_appointment ?? '') }}"
                                                    required placeholder="$">
                                                @error('physical_appointment')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <h6>Availability</h6>
                                    <div class="row mt-2">
                                        <!-- Day Start -->
                                        <div class="col-md-6">

                                            <label class="form-label  mb-0 text-xs font-weight-bold">Days
                                            </label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" id="dayInput"
                                                    value="{{ old('days', $days) ?? '' }}" name="days"
                                                    class="form-control @error('days') is-invalid @enderror "
                                                    placeholder="Mon - Fri" readonly>
                                            </div>

                                            <div class="input-group input-group-outline mb-3">
                                                <!-- Day Selector -->
                                                <div id="daySelector" class="shadow p-3 bg-white rounded border"
                                                    style="display: none; position: absolute; z-index: 999; width: 100%;bottom: 100%; margin-bottom: 5px;">
                                                    <div class="mb-2">
                                                        <label for="dayFrom" class="form-label fw-bold">From</label>
                                                        <select id="dayFrom" class="form-select">
                                                            <option disabled selected value="">Choose day</option>
                                                            <option>Mon</option>
                                                            <option>Tue</option>
                                                            <option>Wed</option>
                                                            <option>Thu</option>
                                                            <option>Fri</option>
                                                            <option>Sat</option>
                                                            <option>Sun</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="dayTo" class="form-label fw-bold">To</label>
                                                        <select id="dayTo" class="form-select">
                                                            <option disabled selected value="">Choose day</option>
                                                        </select>
                                                    </div>
                                                    <button type="button" id="applyDayRange"
                                                        class="btn btn-warning w-100 fw-bold text-white">Apply</button>
                                                </div>
                                                @error('days')
                                                    <div class="invalid-feedback d-block"><strong>{{ $message }}</strong>
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Time</label>
                                            <div class="input-group input-group-outline mb-3">
                                                @php
                                                    $timeRange = old('times') ?? ($time ?? '');

                                                    if ($timeRange) {
                                                        $timeParts = array_map('trim', explode('-', $timeRange));

                                                        // Check if we have exactly 2 parts
                                                        if (count($timeParts) === 2) {
                                                            [$start, $end] = $timeParts;
                                                            $displayTime =
                                                                \Carbon\Carbon::parse($start)->format('h:i A') .
                                                                ' - ' .
                                                                \Carbon\Carbon::parse($end)->format('h:i A');
                                                        } else {
                                                            $displayTime = ''; // Handle invalid format
                                                        }
                                                    } else {
                                                        $displayTime = '';
                                                    }
                                                @endphp
                                                <input type="text" id="time_range" value="{{ $displayTime }}"
                                                    class="form-control @error('times') is-invalid @enderror "
                                                    placeholder="11:00 AM - 7:00 PM" readonly>
                                                <input type="hidden" name="times" id="time_input"
                                                    value="{{ old('times') ?? ($unformattedTime ?? '') }}">
                                            </div>
                                            @error('times')
                                                <div class="invalid-feedback d-block"><strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-sm btn-info btn-lg mt-4">Save
                                            Changes</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                        <!-- 2nd tab -->
                        <div class="tab-pane fade  " id="v-pills-Vaccine" role="tabpanel"
                            aria-labelledby="v-pills-Vaccine-tab">
                            <div class="card p-4 ">
                                <form method="POST" action="{{ route('doctor.profile.change.password') }}">
                                    @csrf
                                    <div class="col-md-10 p-3   border-radius-lg"
                                        style="border: 1px solid rgb(208, 208, 208);">
                                        <h6>Change Password</h6>
                                        <div class="col-lg-12 col-sm-12">
                                            <!-- Wrap only input + icon in position-relative -->
                                            <div class="mb-1 position-relative">
                                                <input type="password" name="current_password" id="current-password"
                                                    class="form-control form-control-lg password-field @error('current_password') is-invalid @enderror"
                                                    value="{{ old('current_password') }}" placeholder="Current Password"
                                                    aria-label="Password" style="padding-right: 45px;" />

                                                <span class="toggle-password"
                                                    onclick="togglePassword('current-password', this)">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>

                                            @error('current_password')
                                                <span
                                                    class="text-danger d-block mt-1"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>


                                        <div class="col-lg-12 col-sm-12 my-3">
                                            <!-- Only input + icon are inside position-relative -->
                                            <div class="mb-1 position-relative">
                                                <input type="password" name="password"
                                                    class="form-control form-control-lg password-field @error('password') is-invalid @enderror"
                                                    id="new-password" value="{{ old('password') }}"
                                                    placeholder="New Password" aria-label="Password"
                                                    style="padding-right: 45px;" />

                                                <span class="toggle-password"
                                                    onclick="togglePassword('new-password', this)">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>

                                            @error('password')
                                                <span
                                                    class="text-danger d-block mt-1"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>


                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3 position-relative">
                                                <input type="password"
                                                    class="form-control form-control-lg password-field @error('password_confirmation') is-invalid @enderror"
                                                    id="confirm-password" name="password_confirmation"
                                                    value="{{ old('password_confirmation') }}"
                                                    placeholder="Confirm New Password" aria-label="Password" />
                                                <span class="toggle-password"
                                                    onclick="togglePassword('confirm-password', this)">
                                                    <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                                </span>
                                                @error('password_confirmation')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mt-5">
                                            <h6>Password requirements</h6>
                                            <p class="text-sm font-weight-normal">Please follow this guide for a strong
                                                password:</p>
                                            <p class="text-sm font-weight-normal">One special characters<br /> Min 6
                                                characters<br /> One number (2 are recommended)<br />
                                                Change it often</p>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-sm  btn-info btn-lg mt-4 mb-0 ">Save
                                                Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>

                        <!-- 3 tab -->
                        <div class="tab-pane fade  " id="v-pills-Diagnosis" role="tabpanel"
                            aria-labelledby="v-pills-Diagnosis-tab">
                            <div class="card">
                                <!-- Card header -->
                                <div class="card-header pb-0">
                                    <div class="d-lg-flex">
                                        <div>
                                            <h5 class="mb-0">Nurses</h5>

                                        </div>
                                        <div class="ms-auto my-auto mt-lg-0 mt-4">
                                            <div class="ms-auto my-auto">
                                                <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                                    data-bs-target="#addimport"> ADD NEW USER</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pb-0">
                                    <div class="table-responsive">
                                        <table class="table table-flush" id="products-list">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-dark opacity-9">NAME</th>
                                                    <th class="text-dark opacity-9">SERVICES</th>
                                                    <th class="text-dark opacity-9">AREA OF EXPERTISE</th>
                                                    <th class="text-dark opacity-9">QUALIFICATION</th>
                                                    <th class="text-dark opacity-9">EXPERIENCE</th>
                                                    <th class="text-dark opacity-9">EMAIL</th>
                                                    <th class="text-dark opacity-9">ACTION</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!empty($nurses))
                                                    @foreach ($nurses as $key => $nurse)
                                                        <tr>
                                                            <td class="text-sm">
                                                                <h6>{{ $nurse?->user?->first_name . ' ' . $nurse?->user?->last_name }}
                                                                </h6>
                                                            </td>
                                                            <td class="text-sm">{{ $nurse?->services }}</td>
                                                            <td class="text-sm">{{ $nurse?->specialty_area_of_services }}
                                                            </td>
                                                            <td class="text-sm">
                                                                <h6>{{ $nurse?->qualification }}</h6>
                                                            </td>
                                                            <td class="text-sm">{{ $nurse?->experience }}</td>
                                                            <td class="text-sm">
                                                                {{ $nurse?->user?->email }}
                                                            </td>
                                                            <td class="">

                                                                <a href="javascript:void(0);" class="delete-nurse"
                                                                    data-id="{{ encrypt_id($nurse?->id) }}">
                                                                    <i class="fas fa-trash  text-lg text-secondary"></i>
                                                                </a>
                                                                <a
                                                                    href="{{ route('doctor.profile.nurse.view', ['id' => encrypt_id($nurse?->id)]) }}">
                                                                    <i class="fas fa-eye text-secondary text-lg"></i>
                                                                </a>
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
                        <!-- 5 tab -->
                        <div class="tab-pane fade  " id="v-pills-PastSurgeries" role="tabpanel"
                            aria-labelledby="v-pills-PastSurgeries-tab">
                            <div class="card">
                                <!-- Card header -->
                                <div class="card-header pb-0">
                                    <div class="d-lg-flex">
                                        <div>
                                            <h5 class="mb-0">Vaccines</h5>

                                        </div>
                                        <div class="ms-auto my-auto mt-lg-0 mt-4">
                                            <div class="ms-auto my-auto">
                                                <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                                    data-bs-target="#addvaccine"> ADD NEW</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pb-0">
                                    <div class="table-responsive">
                                        <table class="table table-flush" id="Vaccines-list">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-dark opacity-9">NAME</th>
                                                    <th class="text-dark opacity-9">VACCINE CODE</th>
                                                    <th class="text-dark opacity-9">ACTION</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @if (!empty($vaccines))
                                                    @foreach ($vaccines as $key => $vaccine)
                                                        <tr>
                                                            <td class="text-sm">
                                                                <h6>{{ $vaccine->name ?? '' }}</h6>
                                                            </td>

                                                            <td class="text-sm">{{ $vaccine?->vaccine_code ?? '' }}</td>

                                                            <td class="">
                                                                <a href="#" class="edit-vaccine-btn"
                                                                    data-bs-toggle="modal" data-bs-target="#editvaccine"
                                                                    data-id="{{ encrypt_id($vaccine?->id) }}"
                                                                    data-name="{{ $vaccine?->name }}"
                                                                    data-code="{{ $vaccine?->vaccine_code }}">
                                                                    <img src="{{ asset('portal/assets/img/edit.png') }}"
                                                                        alt="Edit">
                                                                </a>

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
                        <!-- 6 tab -->

                        <div class="tab-pane fade  " id="v-pills-DoctorNotes" role="tabpanel"
                            aria-labelledby="v-pills-DoctorNotes-tab">
                            <div class="card">
                                <!-- Card header -->
                                <div class="card-header pb-0">
                                    <div class="d-lg-flex">
                                        <div>
                                            <h5 class="mb-0">Roles and Permissions</h5>

                                        </div>
                                        <div class="ms-auto my-auto mt-lg-0 mt-4">
                                            <div class="ms-auto my-auto">
                                                <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                                    data-bs-target="#addpermission"> ADD NEW</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pb-0">
                                    <div class="table-responsive">
                                        <table class="table table-flush" id="permission-list">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-dark opacity-9">NAME</th>
                                                    <th class="text-dark opacity-9">EMAIL</th>
                                                    <th class="text-dark opacity-9"> ACCESS</th>
                                                    <th class="text-dark opacity-9">ACTION</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!empty($doctor_users))
                                                    @foreach ($doctor_users as $key => $doctor_user)
                                                        <tr>
                                                            <td class="text-sm">
                                                                <h6>{{ $doctor_user?->first_name . ' ' . $doctor_user?->last_name }}
                                                                </h6>
                                                            </td>
                                                            <td class="text-sm">{{ $doctor_user?->email }}</td>
                                                            <td class="text-sm">
                                                                <h6>{{ $doctor_user->permissions->pluck('display_name')->implode(', ') ?? '' }}
                                                                </h6>
                                                            </td>
                                                            <td class="">
                                                                <img class="edit-permission-btn"
                                                                    src="{{ asset('portal/assets/img/edit.png') }}"
                                                                    data-id="{{ encrypt_id($doctor_user?->id) }}" />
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


            </div>
        </div>
        <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <form id="nurseForm" method="POST" action="{{ route('doctor.profile.nurse.store') }}"
                        enctype="multipart/form-data" novalidate>
                        @csrf <!-- Laravel CSRF token - adjust for your framework -->

                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">Add New Nurse</h6>
                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                                aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <!-- Personal Information -->
                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Full Name<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="full_name" name="full_name" class="form-control"
                                            placeholder="Enter Full Name" required>
                                    </div>
                                    <div class="error text-danger" id="full_name_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Services<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="services" name="services" class="form-control"
                                            placeholder="Enter Services" required>
                                    </div>
                                    <div class="error text-danger" id="services_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Department<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="department" name="department" class="form-control"
                                            placeholder="Enter Department" required>
                                    </div>
                                    <div class="error text-danger" id="department_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Experience<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="experience" name="experience" class="form-control"
                                            placeholder="Enter Experience (years)" required>
                                    </div>
                                    <div class="error text-danger" id="experience_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Qualification<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="qualification" name="qualification"
                                            class="form-control" placeholder="Enter Qualification" required>
                                    </div>
                                    <div class="error text-danger" id="qualification_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Specialty & Area of
                                        Services<sup class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="specialty" name="specialty" class="form-control"
                                            placeholder="Enter Specialty & Area of Services" required>
                                    </div>
                                    <div class="error text-danger" id="specialty_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Email<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="email" id="email" name="email" class="form-control"
                                            placeholder="Enter Email" required>
                                    </div>
                                    <div class="error text-danger" id="email_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Contact #<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="tel" id="contact_number" name="contact_number"
                                            class="form-control" placeholder="Enter Contact Number" required>
                                    </div>
                                    <div class="error text-danger" id="contact_number_error"></div>
                                </div>

                                <!-- Address Details -->
                                <h6 class="mt-3">Address Detail</h6>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Street Address<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="street_address" name="street_address"
                                            class="form-control" placeholder="Enter Street Address" required>
                                    </div>
                                    <div class="error text-danger" id="street_address_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">City<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="city" name="city" class="form-control"
                                            placeholder="Enter City" required>
                                    </div>
                                    <div class="error text-danger" id="city_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">State<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="state" name="state" class="form-control"
                                            placeholder="Enter State" required>
                                    </div>
                                    <div class="error text-danger" id="state_error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Zip Code<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" id="zip_code" name="zip_code" class="form-control"
                                            placeholder="Enter Zip Code" required>
                                    </div>
                                    <div class="error text-danger" id="zip_code_error"></div>
                                </div>

                                <!-- Module Request -->
                                <h6 class="mt-3">Module Request</h6>
                                @foreach ($modules as $module)
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input type="checkbox" value="{{ $module->name }}" name="modules[]"
                                                class="form-check-input" id="{{ $module->id }}">
                                            <label class="custom-control-label font-weight-normal"
                                                for="{{ $module->id }}">{{ $module->display_name }}</label>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-info">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addvaccine" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="addVaccineForm">
                        @csrf
                        <div class="modal-header">
                            <h6 class="modal-title">Add New Vaccine</h6>
                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label mb-0">Vaccine Name<sup class="text-danger">*</sup></label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Enter Vaccine Name" required>
                                    <div class="invalid-feedback" id="name-error"></div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label mb-0">Vaccine Code<sup class="text-danger">*</sup></label>
                                    <input type="text" name="vaccine_code" class="form-control"
                                        placeholder="Enter Vaccine Code" required>
                                    <div class="invalid-feedback" id="vaccine_code-error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editvaccine" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="editVaccineForm" method="POST">
                        @csrf
                        <input type="hidden" name="vaccine_id" id="edit_vaccine_id">
                        <div class="modal-header">
                            <h6 class="modal-title">Edit Vaccine</h6>
                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label mb-0">Vaccine Name<sup class="text-danger">*</sup></label>
                                    <input type="text" name="name" id="edit_vaccine_name" class="form-control"
                                        placeholder="Enter Vaccine Name" required>
                                    <div class="invalid-feedback" id="edit_name-error"></div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label mb-0">Vaccine Code<sup class="text-danger">*</sup></label>
                                    <input type="text" name="vaccine_code" id="edit_vaccine_code"
                                        class="form-control" placeholder="Enter Vaccine Code" required>
                                    <div class="invalid-feedback" id="edit_vaccine_code-error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addpermission" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="addPermissionForm">
                        @csrf
                        <div class="modal-header">
                            <h6 class="modal-title">Add Permissions</h6>
                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label mb-0">Name<sup class="text-danger">*</sup></label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Name"
                                        required>
                                    <div class="invalid-feedback" id="add_role_name-error"></div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label mb-0">Email<sup class="text-danger">*</sup></label>
                                    <input type="email" name="email" class="form-control" placeholder="Enter Email"
                                        required>
                                    <div class="invalid-feedback" id="add_role_email-error"></div>
                                </div>
                            </div>

                            <div class="row">
                                <h6>Access</h6>
                                @foreach ($modules as $module)
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input type="checkbox" value="{{ $module->name }}" name="modules[]"
                                                class="form-check-input" id="add-{{ $module->id }}">
                                            <label class="form-check-label" for="add-{{ $module->id }}">
                                                {{ $module->display_name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editpermission" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="editPermissionForm">
                        @csrf

                        <input type="hidden" name="role_id" id="edit_role_id">
                        <div class="modal-header">
                            <h6 class="modal-title">Edit Permissions</h6>
                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label mb-0">Name<sup class="text-danger">*</sup></label>
                                    <input type="text" name="name" id="edit_role_name" class="form-control"
                                        required>
                                    <div class="invalid-feedback" id="edit_role_name-error"></div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label mb-0">Email<sup class="text-danger">*</sup></label>
                                    <input type="email" name="email" id="edit_role_email" class="form-control"
                                        required>
                                    <div class="invalid-feedback" id="edit_role_email-error"></div>
                                </div>
                            </div>

                            <div class="row">
                                <h6>Access</h6>
                                @foreach ($modules as $module)
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input type="checkbox" value="{{ $module->name }}" name="modules[]"
                                                class="form-check-input edit-module" id="edit-{{ $module->id }}">
                                            <label class="form-check-label" for="edit-{{ $module->id }}">
                                                {{ $module->display_name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@if (session('active_tab') == 'profile')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var triggerEl = document.getElementById('v-pills-home-tab');
            if (triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }
            switchDocument();
        });
    </script>
@endif
@if (session('active_tab') == 'change_password')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var triggerEl = document.getElementById('v-pills-Vaccine-tab');
            if (triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }

        });
    </script>
@endif
@section('script')
    <script>
        if (document.getElementById('products-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 7
            });
        }
        if (document.getElementById('Vaccines-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#Vaccines-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 7
            });
        }
        if (document.getElementById('permission-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#permission-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 7
            });
        }
    </script>
    <script>
        // // Get elements
        // const fileInput = document.getElementById('file-upload');
        // const previewImage = document.getElementById('preview-image');
        // const previewArea = document.getElementById('preview');

        // // Handle file input change
        // fileInput.addEventListener('change', (event) => {
        //     const file = event.target.files[0];
        //     if (file) {
        //         // Create a URL for the selected file
        //         const reader = new FileReader();
        //         reader.onload = function (e) {
        //             previewImage.src = e.target.result;
        //             previewImage.style.display = 'block'; // Show the preview image
        //         };
        //         reader.readAsDataURL(file); // Read file as Data URL
        //     }
        // });


        // imageUpload.addEventListener("change", function () {
        //     const file = this.files[0];
        //     if (file) {
        //         const reader = new FileReader();
        //         reader.onload = function (e) {
        //             avatarImage.src = e.target.result;
        //         };
        //         reader.readAsDataURL(file);
        //     }
        // });
        function togglePassword(inputId, iconElement) {
            const passwordInput = document.getElementById(inputId);
            const icon = iconElement.querySelector("i");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
        // document.getElementById("imageUpload").addEventListener("change", function(event) {
        //     const file = event.target.files[0];

        //     if (file) {
        //         const reader = new FileReader();
        //         reader.onload = function(e) {
        //             document.getElementById("avatarImage").src = e.target.result;
        //         };
        //         reader.readAsDataURL(file);
        //     }
        // });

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




        $(document).on('change', '#imageUpload', function(e) {
            let actionType = 'post';
            let file_data = new FormData();
            let file = $(this)[0].files[0];
            file_data.append('profile_picture', file);
            file_data.append("_token", '{{ csrf_token() }}');

            let loaderId = 'profileImage-loader';
            let hideDataId = 'profile-image-hide';
            let showDataClass = 'profile-image-show';
            let actionURL = $(this).attr('data-action-url');
            let processData = file_data;

            uploadFile(actionURL, actionType, processData, loaderId, hideDataId, showDataClass);
        });
    </script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('nurseForm');
            const submitBtn = form.querySelector('button[type="submit"]');
            let originalButtonText = submitBtn.innerHTML;

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Clear previous errors
                document.querySelectorAll('.error').forEach(el => el.textContent = '');

                // Define validation constraints
                const constraints = {
                    full_name: {
                        presence: {
                            allowEmpty: false,
                            message: "^Name must be at least 3 characters"
                        },
                        length: {
                            minimum: 3,
                            message: "^Name must be at least 3 characters"
                        }
                    },
                    services: {
                        presence: {
                            allowEmpty: false,
                            message: "^Services are required"
                        }
                    },
                    department: {
                        presence: {
                            allowEmpty: false,
                            message: "^Department is required"
                        }
                    },
                    experience: {
                        presence: {
                            allowEmpty: false,
                            message: "^Experience must be a positive number"
                        },
                        numericality: {
                            onlyInteger: true,
                            greaterThan: 0,
                            message: "^Experience must be a positive number"
                        }
                    },
                    qualification: {
                        presence: {
                            allowEmpty: false,
                            message: "^Qualification is required"
                        }
                    },
                    specialty: {
                        presence: {
                            allowEmpty: false,
                            message: "^Specialty is required"
                        }
                    },
                    email: {
                        presence: {
                            allowEmpty: false,
                            message: "^Please enter a valid email address"
                        },
                        email: {
                            message: "^Please enter a properly formatted email address"
                        },
                        format: {
                            pattern: /^[a-zA-Z0-9._%+-]+@(?!.*\.([a-z]{2,})\.\1(?:\.|$))[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i,
                            message: "^Email cannot have repeated domain parts (e.g., domain.com.domain.com)"
                        }
                    },
                    contact_number: {
                        presence: {
                            allowEmpty: false,
                            message: "^Please enter a valid phone number (10-15 digits)"
                        },
                        format: {
                            pattern: /^[0-9]{10,15}$/,
                            message: "^Please enter a valid phone number (10-15 digits)"
                        }
                    },
                    street_address: {
                        presence: {
                            allowEmpty: false,
                            message: "^Street address is required"
                        }
                    },
                    city: {
                        presence: {
                            allowEmpty: false,
                            message: "^City is required"
                        }
                    },
                    state: {
                        presence: {
                            allowEmpty: false,
                            message: "^State is required"
                        }
                    },
                    zip_code: {
                        presence: {
                            allowEmpty: false,
                            message: "^Please enter a valid zip code"
                        },
                        format: {
                            pattern: /^[0-9]{5}(?:-[0-9]{4})?$/,
                            message: "^Please enter a valid zip code"
                        }
                    }
                };

                // Get form values
                const formValues = {
                    full_name: form.elements.full_name.value,
                    services: form.elements.services.value,
                    department: form.elements.department.value,
                    experience: form.elements.experience.value,
                    qualification: form.elements.qualification.value,
                    specialty: form.elements.specialty.value,
                    email: form.elements.email.value,
                    contact_number: form.elements.contact_number.value,
                    street_address: form.elements.street_address.value,
                    city: form.elements.city.value,
                    state: form.elements.state.value,
                    zip_code: form.elements.zip_code.value
                };

                // Validate the form
                const errors = validate(formValues, constraints);

                if (errors) {
                    Object.keys(errors).forEach(function(field) {
                        const errorElement = document.getElementById(field + '_error');
                        if (errorElement) {
                            errorElement.textContent = errors[field][0];
                        }
                    });
                } else {
                    showLoader(submitBtn, 'Processing...');
                    const formData = new FormData(form);
                    const headers = new Headers();
                    headers.append('Accept', 'application/json');
                    headers.append('X-Requested-With', 'XMLHttpRequest');

                    fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: headers
                        })
                        .then(response => {
                            // Check if response is JSON
                            const contentType = response.headers.get('content-type');
                            if (contentType && contentType.includes('application/json')) {
                                return response.json();
                            } else {
                                throw new Error('Server returned non-JSON response');
                            }
                        })
                        .then(data => {
                            if (data.success) {
                                let responseTitle = data.title;
                                let responseMessage = data.message;
                                let responseIcon = data.icon;
                                let responseStatus = data.status;
                                $.notify({
                                    title: responseTitle,
                                    message: responseMessage ||
                                        'Nurse added successfully',
                                    icon: 'fa fa-check-circle'
                                }, {
                                    type: responseStatus,
                                    z_index: 2000,
                                    animate: {
                                        enter: 'animated bounceInDown',
                                        exit: 'animated bounceOutUp'
                                    },
                                    onShow: function() {
                                        setTimeout(function() {
                                            window.location.reload();
                                        }, 1500);
                                    }
                                });
                            } else if (data.errors) {
                                hideLoader(submitBtn, originalButtonText);
                                // Check if it's a user limit error
                                if (data.errors.limit) {
                                    // Show a special notification for user limit error
                                    $.notify({
                                        title: '<strong>Limit Reached!</strong>',
                                        message: data.message ||
                                            'You have reached your user limit.',
                                        icon: 'fa fa-exclamation-triangle'
                                    }, {
                                        type: 'danger',
                                        z_index: 2000,
                                        delay: 10000, // Show for longer since it's important
                                        placement: {
                                            from: 'top',
                                            align: 'center'
                                        },
                                        animate: {
                                            enter: 'animated bounceInDown',
                                            exit: 'animated bounceOutUp'
                                        },
                                        template: `
                                        <div data-notify="container" class="col-xs-11 col-sm-6 alert alert-{0}" role="alert" style="color: white; background-color: #d9534f;">
                                            <button type="button" aria-hidden="true" class="close" data-notify="dismiss" style="background: transparent;border: none;">×</button>
                                            <span data-notify="icon"></span>
                                            <span data-notify="title" style="color: white; font-weight: bold;">{1}</span>
                                            <span data-notify="message" style="color: white;">{2}</span>
                                            <div class="progress" data-notify="progressbar" style="margin-top: 5px;">
                                                <div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>
                                            </div>
                                        </div>
                                    `
                                    });
                                } else {
                                    // Regular server-side validation errors
                                    Object.keys(data.errors).forEach(function(field) {
                                        const errorElement = document.getElementById(field +
                                            '_error');
                                        if (errorElement) {
                                            errorElement.textContent = data.errors[field][0];
                                        }
                                    });
                                    $.notify({
                                        title: '<strong>Error!</strong>',
                                        message: data.message ||
                                            'Please check the form for errors.',
                                        icon: 'fa fa-exclamation-triangle',
                                    }, {
                                        type: 'danger',
                                        z_index: 2000,
                                        animate: {
                                            enter: 'animated bounceInDown',
                                            exit: 'animated bounceOutUp'
                                        },
                                        template: `
                                        <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                            <span data-notify="icon"></span>
                                            <span data-notify="title" style="color: white;">{1}</span>
                                            <span data-notify="message" style="color: white;">{2}</span>
                                        </div>
                                    `
                                    });
                                }
                            }
                        })
                        .catch(error => {
                            hideLoader(submitBtn, originalButtonText);
                            let errorMessage = 'An unexpected error occurred';

                            if (error.response) {
                                // The server responded with an error status
                                errorMessage = error.response.data?.message ||
                                    error.response.data?.error ||
                                    error.message;
                            } else if (error.message) {
                                errorMessage = error.message;
                            }

                            $.notify({
                                title: '<strong>Error!</strong>',
                                message: errorMessage,
                                icon: 'fa fa-exclamation-triangle'
                            }, {
                                type: 'danger',
                                z_index: 2000,
                                delay: 5000,
                                placement: {
                                    from: 'top',
                                    align: 'right'
                                },
                                animate: {
                                    enter: 'animated bounceInDown',
                                    exit: 'animated bounceOutUp'
                                },
                                template: `
                                <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white; background-color: #d9534f;">
                                    <button type="button" aria-hidden="true" class="close" data-notify="dismiss"style="background: transparent;border: none;">×</button>
                                    <span data-notify="icon"></span>
                                    <span data-notify="title" style="color: white;">{1}</span>
                                    <span data-notify="message" style="color: white;">{2}</span>
                                    <div class="progress" data-notify="progressbar" style="margin-top: 5px;">
                                        <div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>
                                    </div>
                                </div>
                            `
                            });
                        });
                }
            });

            function showLoader(button, text = 'Processing...') {
                button.disabled = true;
                button.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                ${text}
            `;
            }

            function hideLoader(button, originalText) {
                button.disabled = false;
                button.innerHTML = originalText;
            }
        });
    </script>

    <script>
        // on delete-doctor click
        $(document).on('click', '.delete-nurse', function() {
            var nurseId = $(this).data('id');
            var url = "{{ route('doctor.profile.nurse.delete', ':id') }}";
            url = url.replace(':id', nurseId);
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire(
                                    'Deleted!',
                                    'The nurse has been deleted.',
                                    'success'
                                )
                                window.location =
                                    "{{ route('doctor.profile.view') }}";
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                )
                            }


                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Something went wrong.',
                                'error'
                            )
                        }
                    });
                }
            })

        })
    </script>
    <script>
        $(document).ready(function() {

            $('#addVaccineForm').submit(function(e) {
                e.preventDefault();
                $('.invalid-feedback').text('').hide();
                $('.is-invalid').removeClass('is-invalid');
                let formData = $(this).serialize();


                $.ajax({
                    url: "{{ route('doctor.profile.vaccine.store') }}",
                    type: "POST",
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            $('#addvaccine').modal('hide');
                            $('#addVaccineForm')[0].reset();
                            $.notify({
                                title: '<strong>Success!</strong>',
                                message: response.message ||
                                    'Vaccine added successfully',
                                icon: 'fa fa-check-circle'
                            }, {
                                type: 'success',
                                z_index: 2000,
                                animate: {
                                    enter: 'animated bounceInDown',
                                    exit: 'animated bounceOutUp'
                                },
                                onShow: function() {
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 1500);
                                }
                            });


                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // Validation errors
                            let errors = xhr.responseJSON.errors;
                            for (let field in errors) {
                                $('#' + field + '-error').text(errors[field][0]).show();
                                $('[name="' + field + '"]').addClass('is-invalid');
                            }
                        } else {
                            // Show error notification
                            let errorMsg = xhr.responseJSON?.message ||
                                'An error occurred. Please try again.';
                            $.notify({
                                title: '<strong>Error!</strong>',
                                message: errorMsg,
                                icon: 'fa fa-exclamation-triangle'
                            }, {
                                type: 'danger',
                                z_index: 2000,
                                animate: {
                                    enter: 'animated bounceInDown',
                                    exit: 'animated bounceOutUp'
                                }
                            });
                        }
                    }
                });
            });

            // Reset form when modal closes
            $('#addvaccine').on('hidden.bs.modal', function() {
                $('#addVaccineForm')[0].reset();
                $('.invalid-feedback').text('').hide();
                $('.is-invalid').removeClass('is-invalid');
            });






            $(document).on('click', '.edit-vaccine-btn', function() {
                const vaccineId = $(this).data('id');
                const vaccineName = $(this).data('name');
                const vaccineCode = $(this).data('code');

                // Set form values
                $('#edit_vaccine_id').val(vaccineId);
                $('#edit_vaccine_name').val(vaccineName);
                $('#edit_vaccine_code').val(vaccineCode);

                // Clear previous errors
                $('.invalid-feedback').text('').hide();
                $('.is-invalid').removeClass('is-invalid');
            });

            $('#editVaccineForm').submit(function(e) {
                e.preventDefault();

                const formData = $(this).serialize();
                const vaccineId = $('#edit_vaccine_id').val();

                $.ajax({
                    url: `{{ route('doctor.profile.vaccine.update', ':id') }}`.replace(':id',
                        vaccineId),
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            $('#editvaccine').modal('hide');

                            $.notify({
                                title: '<strong>Success!</strong>',
                                message: response.message ||
                                    'Vaccine updated successfully',
                                icon: 'fa fa-check-circle'
                            }, {
                                type: 'success',
                                z_index: 2000,
                                animate: {
                                    enter: 'animated bounceInDown',
                                    exit: 'animated bounceOutUp'
                                },
                                onShow: function() {
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 1500);
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            for (const field in errors) {
                                $(`#edit_${field}-error`).text(errors[field][0]).show();
                                $(`#edit_vaccine_${field}`).addClass('is-invalid');
                            }
                        } else {
                            $.notify({
                                title: '<strong>Error!</strong>',
                                message: xhr.responseJSON?.message ||
                                    'Failed to update vaccine',
                                icon: 'fa fa-exclamation-triangle'
                            }, {
                                type: 'danger',
                                z_index: 2000,
                                animate: {
                                    enter: 'animated bounceInDown',
                                    exit: 'animated bounceOutUp'
                                }
                            });
                        }
                    }
                });
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            const addBtn = $('#addPermissionForm').find('button[type="submit"]');
            const editBtn = $('#editPermissionForm').find('button[type="submit"]');
            const originalAddText = addBtn.html();
            const originalEditText = editBtn.html();
            $('#addPermissionForm').submit(function(e) {
                e.preventDefault();
                showLoader(addBtn, 'Adding User ...');
                submitPermissionForm($(this).serialize(), '{{ route('doctor.profile.role.store') }}',
                    'add_', addBtn, originalAddText);
            });

            $('#editPermissionForm').submit(function(e) {
                e.preventDefault();
                showLoader(editBtn, 'Updating User ...');
                const roleId = $('#edit_role_id').val();
                submitPermissionForm($(this).serialize(),
                    `{{ route('doctor.profile.role.update', ':id') }}`.replace(':id', roleId),
                    'edit_', editBtn, originalEditText);
            });

            // Handle edit button click
            $(document).on('click', '.edit-permission-btn', function() {
                $('.invalid-feedback').text('').hide();
                $('.is-invalid').removeClass('is-invalid');
                const roleId = $(this).data('id');

                $.ajax({
                    url: `{{ route('doctor.profile.role.edit', ':id') }}`.replace(':id',
                        roleId),
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            // Populate form
                            $('#edit_role_id').val(response.data.id);
                            $('#edit_role_name').val(response.data.name);
                            $('#edit_role_email').val(response.data.email);

                            // Check appropriate modules
                            $('.edit-module').prop('checked', false);
                            response.data.permissions.forEach(permission => {
                                $(`.edit-module[value="${permission}"]`).prop('checked',
                                    true);
                            });

                            $('#editpermission').modal('show');
                        }
                    },
                    error: handleAjaxError
                });
            });

            // Shared form submission function
            function submitPermissionForm(formData, url, form = '', button = null, originalText = '') {
                $('.invalid-feedback').text('').hide();
                $('.is-invalid').removeClass('is-invalid');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            $('.modal').modal('hide');
                            if (button) hideLoader(button, originalText);
                            $.notify({
                                title: '<strong>Success!</strong>',
                                message: response.message,
                                icon: 'fa fa-check-circle'
                            }, {
                                type: 'success',
                                z_index: 2000,
                                animate: {
                                    enter: 'animated bounceInDown',
                                    exit: 'animated bounceOutUp'
                                },
                                onShow: function() {
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 1500);
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        if (button) hideLoader(button, originalText);
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;

                            // Check if it's a user limit error
                            if (errors.limit) {
                                // Show a special notification for user limit error
                                $.notify({
                                    title: '<strong>Limit Reached!</strong>',
                                    message: xhr.responseJSON?.message ||
                                        'You have reached your user limit.',
                                    icon: 'fa fa-exclamation-triangle'
                                }, {
                                    type: 'danger',
                                    z_index: 2000,
                                    delay: 10000, // Show for longer since it's important
                                    placement: {
                                        from: 'top',
                                        align: 'center'
                                    },
                                    animate: {
                                        enter: 'animated bounceInDown',
                                        exit: 'animated bounceOutUp'
                                    },
                                    template: `
                                    <div data-notify="container" class="col-xs-11 col-sm-6 alert alert-{0}" role="alert" style="color: white; background-color: #d9534f;">
                                        <button type="button" aria-hidden="true" class="close" data-notify="dismiss" style="background: transparent;border: none;">×</button>
                                        <span data-notify="icon"></span>
                                        <span data-notify="title" style="color: white; font-weight: bold;">{1}</span>
                                        <span data-notify="message" style="color: white;">{2}</span>
                                        <div class="progress" data-notify="progressbar" style="margin-top: 5px;">
                                            <div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>
                                        </div>
                                    </div>
                                `
                                });
                            } else {
                                // Regular validation errors
                                for (const field in errors) {
                                    $(`#${form}role_${field}-error`).text(errors[field][0]).show();
                                    $(`[name="${field}"]`).addClass('is-invalid');
                                }

                                // Show regular error notification
                                $.notify({
                                    title: '<strong>Error!</strong>',
                                    message: 'Please check the form for errors.',
                                    icon: 'fa fa-exclamation-triangle'
                                }, {
                                    type: 'danger',
                                    z_index: 2000,
                                    animate: {
                                        enter: 'animated bounceInDown',
                                        exit: 'animated bounceOutUp'
                                    }
                                });
                            }
                        } else {
                            handleAjaxError(xhr);
                        }
                    }
                });
            }

            function handleAjaxError(xhr) {
                let errorMessage = xhr.responseJSON?.message || 'An error occurred';

                // Check if it's a user limit error from a non-422 response
                if (xhr.responseJSON?.errors?.limit) {
                    errorMessage = xhr.responseJSON.errors.limit[0] || 'You have reached your user limit.';

                    $.notify({
                        title: '<strong>Limit Reached!</strong>',
                        message: errorMessage,
                        icon: 'fa fa-exclamation-triangle'
                    }, {
                        type: 'danger',
                        z_index: 2000,
                        delay: 10000,
                        placement: {
                            from: 'top',
                            align: 'center'
                        },
                        animate: {
                            enter: 'animated bounceInDown',
                            exit: 'animated bounceOutUp'
                        },
                        template: `
                        <div data-notify="container" class="col-xs-11 col-sm-6 alert alert-{0}" role="alert" style="color: white; background-color: #d9534f;">
                            <button type="button" aria-hidden="true" class="close" data-notify="dismiss" style="background: transparent;border: none;">×</button>
                            <span data-notify="icon"></span>
                            <span data-notify="title" style="color: white; font-weight: bold;">{1}</span>
                            <span data-notify="message" style="color: white;">{2}</span>
                            <div class="progress" data-notify="progressbar" style="margin-top: 5px;">
                                <div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>
                            </div>
                        </div>
                    `
                    });
                } else {
                    // Regular error
                    $.notify({
                        title: '<strong>Error!</strong>',
                        message: errorMessage,
                        icon: 'fa fa-exclamation-triangle'
                    }, {
                        type: 'danger',
                        z_index: 2000,
                        animate: {
                            enter: 'animated bounceInDown',
                            exit: 'animated bounceOutUp'
                        }
                    });
                }
            }


            function showLoader(button, text = 'Processing...') {
                button.prop('disabled', true);
                button.html(`
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                ${text}
            `);
            }

            function hideLoader(button, originalText) {
                button.prop('disabled', false);
                button.html(originalText);
            }
        });
    </script>

    <script>
        const days = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];

        // Show day selector when input is clicked
        $('#dayInput').on('click', function() {
            $('#daySelector').toggle();
        });

        // Update 'To' dropdown when 'From' changes
        $('#dayFrom').on('change', function() {
            let fromDay = $(this).val();
            let fromIndex = days.indexOf(fromDay);
            let options = '<option selected disabled>Choose Day</option>';

            for (let i = fromIndex + 1; i < days.length; i++) {
                options += `<option value="${days[i]}">${days[i]}</option>`;
            }

            $('#dayTo').html(options);
        });

        // On Apply, set input value
        $('#applyDayRange').on('click', function() {
            const from = $('#dayFrom').val();
            const to = $('#dayTo').val();

            if (from && to) {
                $('#dayInput').val(`${from} - ${to}`);
                $('#daySelector').hide();
            } else {
                alert('Please select both From and To days.');
            }
        });

        // Optional: Click outside to hide selector
        $(document).mouseup(function(e) {
            const container = $("#daySelector");
            if (!container.is(e.target) && container.has(e.target).length === 0 && !$('#dayInput').is(e.target)) {
                container.hide();
            }
        });


        $('#time_range').daterangepicker({
            timePicker: true,
            timePicker24Hour: true,
            timePickerIncrement: 15,
            locale: {
                format: 'HH:mm', // Time format in picker
                cancelLabel: 'Clear'
            },
            autoUpdateInput: false,
            singleDatePicker: false,
            startDate: moment().set({
                hour: 9,
                minute: 0
            }), // Default start time
            endDate: moment().set({
                hour: 17,
                minute: 0
            }), // Default end time
            drops: 'down', // Prevent calendar from appearing above
            opens: 'center',
            showDropdowns: false,
            showWeekNumbers: false,
            showCustomRangeLabel: false,
            alwaysShowCalendars: false,
            // Hide date elements
            "parentEl": ".timepicker-container", // Container to help with styling
        }).on('show.daterangepicker', function(ev, picker) {
            // Hide date-related elements
            picker.container.find('.calendar-table').hide();
            picker.container.find('.drp-calendar').css({
                'width': 'auto',
                'max-width': 'none'
            });
            picker.container.find('.drp-buttons').css('border-top', 'none');
        });

        // Hidden field for 24-hour format
        const $timeInput24h = $('#time_input');
        // Visible field for 12-hour format
        const $timeInput12h = $('#time_range');

        $('#time_range').on('apply.daterangepicker', function(ev, picker) {
            // Store 24-hour format
            const time24h = picker.startDate.format('HH:mm') + ' - ' + picker.endDate.format('HH:mm');
            $timeInput24h.val(time24h);

            // Display 12-hour format
            const time12h = picker.startDate.format('h:mm A') + ' - ' + picker.endDate.format('h:mm A');
            $timeInput12h.val(time12h);
        });

        $('#time_range').on('cancel.daterangepicker', function(ev, picker) {
            $timeInput24h.val('');
            $timeInput12h.val('');
        });

        // Initialize with existing value
        if ($timeInput24h.val()) {
            const [start24h, end24h] = $timeInput24h.val().split(' - ');
            const start12h = moment(start24h, 'HH:mm').format('h:mm A');
            const end12h = moment(end24h, 'HH:mm').format('h:mm A');
            $timeInput12h.val(start12h + ' - ' + end12h);
        }


        document.addEventListener('DOMContentLoaded', function() {
            // Add service field
            document.getElementById('add-service-btn').addEventListener('click', function(e) {
                e.preventDefault();
                const container = document.getElementById('services-container');
                const serviceCount = container.querySelectorAll('.service-row').length + 1;

                const newRow = document.createElement('div');
                newRow.className = 'col-md-6 service-row';
                newRow.innerHTML = `
            <label class="form-label mb-0 text-xs font-weight-bold">Service ${serviceCount}</label>
            <div class="input-group input-group-outline mb-3">
                <input type="text" name="services[]" class="form-control" required>

            </div>
        `;

                container.appendChild(newRow);
            });

            // Remove service field
            document.getElementById('services-container').addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-service')) {
                    e.target.closest('.service-row').remove();

                    // Update labels
                    const labels = document.querySelectorAll('.service-row label');
                    labels.forEach((label, index) => {
                        label.textContent = `Service ${index + 1}`;
                    });
                }
            });
        });
    </script>
@endsection
