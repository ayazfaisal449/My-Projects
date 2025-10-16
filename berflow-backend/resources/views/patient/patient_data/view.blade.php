@extends('layouts.portal.master')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@section('title')
    Patient Data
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

        .nav.nav-pills {
            background: #f4f4f5;
            border-radius: 0.75rem;
            position: relative;
            width: fit-content;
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


        .device-spec li,
        .device-status li {
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }

        .card {
            border-radius: 10px;
        }

        .card-header {
            border-radius: 10px 10px 0 0 !important;
        }

        .nav-tabs .nav-link {
            font-weight: 500;
        }

        .omron-header {
            background-color: #003366;
            color: white;
        }

        .omron-primary {
            background-color: #0066cc;
            color: white;
        }

        /* Custom chart styling */
        .chartjs-render-monitor {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 10px;
        }

        .nav-tabs .nav-link.active {
            font-weight: bold;
            color: #003366;
            border-bottom: 3px solid #0066cc;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Patients gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Patients
            </li>
        </ol>
        <h6>Patients</h6>

    </nav>
@endsection
@section('content')
    @php
        use Carbon\Carbon;
    @endphp
    <div class="container-fluid py-2">
        <div class="row card py-5 px-2 mx-1">
            <div class="col-lg-12">
                <div class="nav flex-row nav-pills my-3 v-links p-1" id="v-pills-tab" role="tablist"
                    aria-orientation="horizontal">
                    <button class="nav-link h-navlinks py-2 v-links my-0 active " id="v-pills-home-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab"
                        aria-controls="v-pills-profile" aria-selected="false">
                        <a class="nav-link1 d-flex align-items-center px-0 mx-0 ">
                            Profile
                        </a>
                    </button>
                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Vaccine-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-Vaccine" type="button" role="tab"
                        aria-controls="v-pills-Vaccine" aria-selected="false">
                        <a class="nav-link1 d-flex align-items-center px-0 mx-0">
                            Vaccine
                        </a>
                    </button>
                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Allergies-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-Allergies" type="button" role="tab"
                        aria-controls="v-pills-Allergies" aria-selected="false">
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">Allergies
                        </a>
                    </button>
                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Diagnosis-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-Diagnosis" type="button" role="tab"
                        aria-controls="v-pills-Diagnosis" aria-selected="false">
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                            Diagnosis
                        </a>
                    </button>

                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-PastSurgeries-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-PastSurgeries" type="button" role="tab"
                        aria-controls="v-pills-PastSurgeries" aria-selected="false">
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                            Past Surgeries
                        </a>
                    </button>
                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-DoctorNotes-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-DoctorNotes" type="button" role="tab"
                        aria-controls="v-pills-DoctorNotes" aria-selected="false">
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                            Doctor's Notes
                        </a>
                    </button>
                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Visits-tab" data-bs-toggle="pill"
                        data-bs-target="#v-pills-Visits" type="button" role="tab" aria-controls="v-pills-Visits"
                        aria-selected="false">
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                            Visits
                        </a>
                    </button>
                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Appointments-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-Appointments" type="button" role="tab"
                        aria-controls="v-pills-Appointments" aria-selected="false">
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                            Appointments
                        </a>
                    </button>
                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-omron-tab" data-bs-toggle="pill"
                        data-bs-target="#v-pills-omron" type="button" role="tab" aria-controls="v-pills-Appointments"
                        aria-selected="false">
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                            BP Monitor Analytics
                        </a>
                    </button>


                </div>
            </div>
            <div class="col-lg-12 col-md-10 col-md-12 m-auto mt-2">
                <!-- Image container -->

                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                        aria-labelledby="v-pills-home-tab">
                        <div class="banner-container position-relative mb-4">
                            <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                                class="banner-background w-100">
                        </div>
                        <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                            <div class="card-header p-0 position-relative mx-3"></div>
                            <div class="col-lg-12 mt-4 p-4">
                                <!-- <div class="row">
                                                                                                <div class="d-lg-flex">
                                                                                                    <div class="d-flex gap-3 text-align-center">
                                                                                                        <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                                                                            class="w-8 img-fluid border-radius-lg" alt="Header Image" />
                                                                                                        <div class="my-auto">
                                                                                                            <h6 class="mb-0">Sara Hughes -<b class="text-success">ID:
                                                                                                                    RB12345</b>
                                                                                                            </h6>
                                                                                                            <p class="text-sm font-weight-normal text-info">Patient</p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ms-auto">
                                                                                                        <p class=" font-weight-normal"><i
                                                                                                                class="fa fa-map-marker text-danger mx-2"
                                                                                                                aria-hidden="true"></i>112 Hawkin Street,US<br /> California,
                                                                                                            00000</p>
                                                                                                    </div>
                                                                                                </div>

                                                                                            </div> -->
                                <div class="d-lg-flex">

                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset($user->getUserPic()) }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">{{ $user->first_name }} - <b class="text-success">ID:
                                                        {{ $user->patient?->patient_uid }}</b></h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>{{ $user->patient?->street_address . ',' . $user->patient?->city . ',' . $user->patient?->state . '' . $user->patient?->zip_code }}
                                            </p>
                                        </div>

                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mb-0 pb-0">
                                    <h5 class="mt-3 mb-0">Personal Details</h5>
                                    <img src="{{ asset('portal/assets/img/edit green.png') }}"
                                        onclick="switchDocument()" />
                                </div>
                                <div class="" id="Divone">
                                    <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                                    <div class="row mt-2">
                                        <div class="row d-flex  ">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Patient ID:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->patient_uid }}
                                                </p>
                                            </div>

                                        </div>

                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">First Name</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->first_name }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Middle Name:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->middle_name }}</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Last Name</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->last_name }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Nick Name:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->nick_name }}</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">DOB</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->dob }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Contact #</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->contact }}</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Email</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->email }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Gender</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->gender }}</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Martial Status</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">
                                                    {{ $user->patient?->material_status }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Main Language</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->main_language }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Weight, Height</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">
                                                    {{ $user->patient?->weight . ', ' . $user->patient?->height }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Blood Group</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->blood_group }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <h5 class="mt-3">Insurance Details</h5>
                                    <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                                    <div class="row mt-2">
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Insurance #</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">
                                                    {{ $user->patient?->insurance?->number }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Provider: </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">
                                                    {{ $user->patient?->insurance?->provider }}</p>
                                            </div>
                                        </div>

                                        <div class="row d-flex justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Coverage Type: </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">
                                                    {{ $user->patient?->insurance?->coverage_type }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Send Bill to Insurance
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal text-success"><img
                                                        src="{{ asset('portal/assets/img/check circle.png') }}" />{{ $user->patient?->insurance?->send_bill_to_insurance }}
                                                </p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row" id="Divtwo" style="display: none;">
                                    <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                                    <form method="POST" action="{{ route('update.patient.profile-data') }}">
                                        @csrf
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Patient ID: </label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" value="{{ $user->patient?->patient_uid }}"
                                                    name="patient_uid" class="form-control" placeholder="Enter ID">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label mb-0 text-xs font-weight-bold">First
                                                    Name</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ $user->first_name }}"
                                                        name="first_name"class="form-control" placeholder="John">
                                                </div>
                                                @error('first_name')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Middle
                                                    Name:</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ $user->middle_name }}"
                                                        name="middle_name" class="form-control" placeholder="Doe">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">DOB</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text"
                                                        value="{{ old('dob', $user->patient?->dob ? Carbon::parse($user->patient?->dob)->format('d/m/Y') : '') }}"
                                                        class="form-control" name="dob" placeholder="12/12/1999">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Contact
                                                    #</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="number"
                                                        value="{{ old('contact', $user->patient?->contact) }}"
                                                        name="contact" class="form-control" placeholder="+997236-2925">
                                                </div>
                                                @error('contact')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Email</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ old('email', $user->email) }}"
                                                        name="email" class="form-control" placeholder="John@gmail.com">
                                                </div>
                                                @error('email')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Gender:</label>
                                                <select class="form-control @error('gender') is-invalid @enderror"
                                                    name="gender" id="choices-doctors-one">
                                                    <option value="Male"
                                                        {{ old('gender', $user->patient?->gender) == 'Male' ? 'selected' : '' }}>
                                                        Male</option>
                                                    <option value="Female"
                                                        {{ old('gender', $user->patient?->gender) == 'Female' ? 'selected' : '' }}>
                                                        Female</option>
                                                </select>
                                                @error('gender')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Marital
                                                    Status</label>
                                                <select class="form-control @error('material_status') is-invalid @enderror"
                                                    name="material_status" id="choices-doctors-one">
                                                    <option value="Yes"
                                                        {{ old('material_status', $user->patient?->material_status) == 'Yes' ? 'selected' : '' }}>
                                                        Yes</option>
                                                    <option value="No"
                                                        {{ old('material_status', $user->patient?->material_status) == 'No' ? 'selected' : '' }}>
                                                        No</option>
                                                </select>
                                                @error('material_status')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Main
                                                    Language</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ $user->patient?->main_language }}"
                                                        name="main_language" class="form-control" placeholder="English">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Weight,
                                                    Height</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text"
                                                        value="{{ $user->patient?->weight . ', ' . $user->patient?->height }}"
                                                        name="weight_height" class="form-control"
                                                        placeholder="45, 5.2inc">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Blood
                                                    Group</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ $user->patient?->blood_group }}"
                                                        name="blood_group" class="form-control" placeholder="AB +">
                                                </div>
                                            </div>
                                        </div>
                                        <h5 class="mt-3">Insurance Details</h5>
                                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Insurance
                                                    #</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" name="number"
                                                        value="{{ $user->patient?->insurance?->number }}"
                                                        class="form-control" placeholder="112 hawkin street">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Provider</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" name="provider"
                                                        value="{{ $user->patient?->insurance?->provider }}"
                                                        class="form-control" placeholder="Enter provider">
                                                </div>
                                            </div>Laravel Extra Intellisense error

                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Coverage
                                                    Type</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" name="coverage_type"
                                                        value="{{ $user->patient?->insurance?->coverage_type }}"
                                                        class="form-control" placeholder="Enter Coverage Type">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label mb-0 text-xs font-weight-bold">Send Bill to
                                                    Insurance</label>

                                                <select class="form-control @error('gender') is-invalid @enderror"
                                                    name="send_bill_to_insurance" id="choices-doctors-one">
                                                    <option value="Yes"
                                                        {{ old('send_bill_to_insurance', $user->patient?->insurance?->send_bill_to_insurance) == 'Yes' ? 'selected' : '' }}>
                                                        Yes</option>
                                                    <option value="No"
                                                        {{ old('send_bill_to_insurance', $user->patient?->insurance?->send_bill_to_insurance) == 'No' ? 'selected' : '' }}>
                                                        No</option>
                                                </select>
                                                @error('send_bill_to_insurance')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button href="submit" class="btn btn-info "> Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- 2nd tab -->
                    <div class="tab-pane fade  " id="v-pills-Vaccine" role="tabpanel"
                        aria-labelledby="v-pills-Vaccine-tab">
                        <div class="d-lg-flex">
                            <h5>Vaccine</h5>
                            <div class="ms-auto d-flex">
                                <a href="#" class="btn btn-info add-vaccine-btn" data-bs-toggle="modal"
                                    data-bs-target="#addimport"> ADD NEW</a>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">DOCTOR NAME</th>
                                        <th class="text-dark opacity-9">VACCINE TYPE</th>
                                        <th class="text-dark opacity-9">HOSPITAL NAME</th>
                                        <th class="text-dark opacity-9">DATE REGISTERED</th>
                                        <th class="text-dark opacity-9">VALID DATE</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patientVaccines as $index => $patientVaccine)
                                        <tr>
                                            <td>
                                                <h6 class=" my-auto">{{ $index + 1 }}</h6>
                                            </td>
                                            <td>
                                                <div class="d-flex py-1">
                                                    <div>
                                                        <img src="{{ $patientVaccine->doctor?->user?->getUserPic() }}"
                                                            class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <p class="text-xs text-secondary mb-0">
                                                            {{ $patientVaccine->doctor?->user?->first_name . ' ' . $patientVaccine->doctor?->user?->last_name }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-sm">{{ $patientVaccine->vaccine_type }}</td>
                                            <td class="text-sm">
                                                {{ $patientVaccine->hospital?->user?->first_name . ' ' . $patientVaccine->hospital?->user?->last_name }}
                                            </td>
                                            <td class="text-sm">
                                                <h6>{{ Carbon::parse($patientVaccine->date_administered)->format('Y/m/d') }}
                                                </h6>
                                            </td>
                                            <td class="text-sm">
                                                <h6>{{ Carbon::parse($patientVaccine->valid_date)->format('Y/m/d') }}</h6>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0);" class="edit-vaccine-btn"
                                                    data-vaccine_id="{{ $patientVaccine->id }}"
                                                    data-name="{{ $patientVaccine->name }}"
                                                    data-vaccine_type="{{ $patientVaccine->vaccine_type }}"
                                                    data-data="{{ $patientVaccine->data }}"
                                                    data-date_administered="{{ $patientVaccine->date_administered }}"
                                                    data-valid_until="{{ $patientVaccine->valid_until }}"
                                                    data-doctor_id="{{ $patientVaccine->doctor_id }}"
                                                    data-hospital_id="{{ $patientVaccine->hospital_id }}">
                                                    <img src="{{ asset('portal/assets/img/edit.png') }}" />
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>
                        </div>
                    </div>
                    <!-- 3 tab -->
                    <div class="tab-pane fade  " id="v-pills-Allergies" role="tabpanel"
                        aria-labelledby="v-pills-Allergies-tab">
                        <div class="d-flex justify-content-end">
                            <a href="#" class="btn btn-info " data-bs-toggle="modal" data-bs-target="#addallergy">
                                ADD NEW</a>
                        </div>
                        <div class="banner-container position-relative mb-4">
                            <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                                class="banner-background w-100">
                        </div>
                        <div class="card mt-n8 mx-auto" style="max-width: 90%;">

                            <div class="card-header p-0 position-relative mx-3"></div>
                            <div class="col-lg-12 mt-4 p-4">
                                <div class="d-lg-flex">

                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset($user->getUserPic()) }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">{{ $user->first_name . ' ' . $user->last_name }} - <b
                                                        class="text-success">ID: {{ $user->patient?->patient_uid }}</b>
                                                </h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>{{ $user->patient?->street_address . ', ' . $user->patient?->city . ', ' . $user->patient?->state . ' ' . $user->patient?->zip_code }}
                                            </p>
                                        </div>

                                    </div>
                                </div>

                                @foreach ($patientAllergies as $index => $allergy)
                                    <h5 class="mb-0">
                                        <span
                                            class="badge badge-danger badge-lg me-2">{{ $index + 1 }}</span>{{ $allergy->allergy_name }}
                                    </h5>
                                    <div class="">
                                        <div class="row mt-2">
                                            <div class="row d-flex  justify-content-between ">
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Doctor:</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">
                                                        {{ $allergy->doctor?->user?->first_name . ' ' . $allergy->doctor?->user?->last_name }}
                                                    </p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Sensitivity Details
                                                    </p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">{{ $allergy->sensitivity }}</p>
                                                </div>
                                            </div>

                                            <div class="row d-flex   my-2 justify-content-between">
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Date</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">{{ $allergy->date }}</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Hospital</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">
                                                        {{ $allergy->hospital?->user?->first_name . ' ' . $allergy->hospital?->user?->last_name }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row d-flex  justify-content-between">
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Allergy Details</p>
                                                </div>
                                                <div class="col-md-12">
                                                    <p class="text-sm font-weight-normal">{{ $allergy->details }}.</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Details</p>
                                                </div>
                                                <div class="col-md-12">
                                                    <p class="text-sm font-weight-normal">{{ $allergy->details }}.</p>
                                                </div>
                                            </div>

                                        </div>
                                        <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!-- 4 tab -->
                    <div class="tab-pane fade  " id="v-pills-Diagnosis" role="tabpanel"
                        aria-labelledby="v-pills-Diagnosis-tab">
                        <div class="banner-container position-relative mb-4">
                            <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                                class="banner-background w-100">
                        </div>
                        <div class="card mt-n8 mx-auto" style="max-width: 90%;">

                            <div class="card-header p-0 position-relative mx-3"></div>
                            <div class="col-lg-12 mt-4 p-4">
                                <div class="d-lg-flex">

                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset($user->getUserPic()) }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">{{ $user->first_name . ' ' . $user->last_name }} - <b
                                                        class="text-success">ID: {{ $user->patient?->patient_uid }}</b>
                                                </h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>{{ $user->patient?->street_address . ',' . $user->patient?->city . ',' . $user->patient?->state . '' . $user->patient?->zip_code }}
                                            </p>
                                        </div>

                                    </div>
                                </div>
                                <h5 class="mt-3 mb-0"><span class="badge badge-danger badge-lg">Diagnoses</span>
                                </h5>

                                @foreach ($patientDiagnoses->appointments as $appointment)
                                    @if ($appointment->diagnosis)
                                        <div class="">
                                            <div class="row mt-2">
                                                <div class="row d-flex  justify-content-between ">
                                                    <div class="col-md-3">
                                                        <p class="text-sm font-weight-bold text-dark">Title:</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <p class="text-sm font-weight-normal">
                                                            {{ $appointment->diagnosis?->title }}</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <p class="text-sm font-weight-bold text-dark">Instructions:
                                                        </p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <p class="text-sm font-weight-normal">
                                                            {{ $appointment->diagnosis?->instructions }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="row d-flex  justify-content-between">
                                                    <div class="col-md-3">
                                                        <p class="text-sm font-weight-bold text-dark">Details</p>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <p class="text-sm font-weight-normal">
                                                            {{ $appointment->diagnosis?->diagnoses }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach




                            </div>
                        </div>
                    </div>
                    <!-- 5 tab -->
                    <div class="tab-pane fade  " id="v-pills-PastSurgeries" role="tabpanel"
                        aria-labelledby="v-pills-PastSurgeries-tab">
                        <div class="d-flex justify-content-end">
                            <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                data-bs-target="#addsurgeries">
                                ADD NEW</a>
                        </div>
                        <div class="banner-container position-relative mb-4">
                            <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                                class="banner-background w-100">
                        </div>
                        <div class="card mt-n8 mx-auto" style="max-width: 90%;">

                            <div class="card-header p-0 position-relative mx-3"></div>
                            <div class="col-lg-12 mt-4 p-4">
                                <div class="d-lg-flex">

                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset($user->getUserPic()) }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">{{ $user->first_name }} - <b class="text-success">ID:
                                                        {{ $user->patient?->patient_uid }}</b></h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>{{ $user->patient?->street_address . ',' . $user->patient?->city . ',' . $user->patient?->state . '' . $user->patient?->zip_code }}
                                        </div>

                                    </div>
                                </div>

                                @foreach ($patientSurgery as $index => $surgery)
                                    <h5 class="mt-3 mb-0"><span
                                            class="badge badge-danger badge-lg">{{ $index + 1 }}.</span></h5>
                                    <div class="">
                                        <div class="row mt-2">
                                            <div class="row d-flex  justify-content-between ">
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Surgery Name: </p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">{{ $surgery->surgery_name }}</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Doctor</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">
                                                        {{ $surgery->doctor?->user?->first_name . '' . $surgery->doctor?->user?->last_name }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="row d-flex   my-2 justify-content-between">
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Hospital</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">
                                                        {{ $surgery->hospital?->user?->first_name . '' . $surgery->hospital?->user?->last_name }}
                                                    </p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Date</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">{{ $surgery->date }}</p>
                                                </div>
                                            </div>
                                            <div class="row d-flex  justify-content-between">
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Details</p>
                                                </div>
                                                <div class="col-md-12">
                                                    <p class="text-sm font-weight-normal">{{ $surgery->details }}.</p>
                                                </div>

                                            </div>

                                        </div>
                                        <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                    <!-- 6 tab -->
                    <div class="tab-pane fade  " id="v-pills-DoctorNotes" role="tabpanel"
                        aria-labelledby="v-pills-DoctorNotes-tab">
                        <div class="d-flex justify-content-end">
                            <a href="#" class="btn btn-info " data-bs-toggle="modal" data-bs-target="#addnotes">
                                ADD NEW</a>
                        </div>
                        <div class="banner-container position-relative mb-4">
                            <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                                class="banner-background w-100">
                        </div>
                        <div class="card mt-n8 mx-auto" style="max-width: 90%;">

                            <div class="card-header p-0 position-relative mx-3"></div>
                            <div class="col-lg-12 mt-4 p-4">
                                <div class="d-lg-flex">

                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset($user->getUserPic()) }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">{{ $user->first_name }} - <b class="text-success">ID:
                                                        {{ $user->patient?->patient_uid }}</b></h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>{{ $user->patient?->street_address . ',' . $user->patient?->city . ',' . $user->patient?->state . '' . $user->patient?->zip_code }}
                                            </p>
                                        </div>

                                    </div>
                                </div>
                                @foreach ($patientDoctorNotes as $index => $note)
                                    <h5 class="mt-3 mb-0"><span
                                            class="badge badge-danger badge-lg">{{ $index + 1 }}</span></h5>
                                    <div class="">
                                        <div class="row mt-2">
                                            <div class="row d-flex  justify-content-between ">
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Weight</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">{{ $note->weight }}</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Blood Pressure
                                                    </p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">{{ $note->blood_pressure }}</p>
                                                </div>
                                            </div>

                                            <div class="row d-flex   my-2 justify-content-between">
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Glycemic Data (mmol)
                                                    </p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">{{ $note->glycemic_data }}</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-bold text-dark">Date</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="text-sm font-weight-normal">
                                                        {{ Carbon::parse($note->created_at)->format('d/m/Y') }}</p>
                                                </div>
                                            </div>
                                            <div class="row ">
                                                <div class="col-md-12">
                                                    <p class="text-sm font-weight-bold text-dark">Notes</p>
                                                </div>
                                                <div class="col-8">
                                                    <p class="text-sm font-weight-normal">{{ $note->notes }}.</p>
                                                </div>

                                            </div>

                                        </div>
                                        <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                    <!-- 7 tab -->
                    <div class="tab-pane fade  " id="v-pills-Visits" role="tabpanel"
                        aria-labelledby="v-pills-Visits-tab">
                        <div class="d-flex justify-content-end">
                            <a href="#" class="btn btn-info " data-bs-toggle="modal" data-bs-target="#">
                                ADD NEW</a>
                        </div>
                        <div class="banner-container position-relative mb-4">
                            <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                                class="banner-background w-100">
                        </div>
                        <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                            <div class="card-header p-0 position-relative mx-3"></div>
                            <div class="col-lg-12 mt-4 p-4">
                                <div class="d-lg-flex">

                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset($user->getUserPic()) }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">MediSure-<b class="text-success">ID: RB12345</b></h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>{{ $user->patient?->street_address . ',' . $user->patient?->city . ',' . $user->patient?->state . ' ' . $user->patient?->zip_code }}
                                            </p>
                                        </div>

                                    </div>
                                </div>

                                @if ($patientVisits)
                                    @foreach ($patientVisits->appointments as $appointment)
                                        <div class="row  mt-4">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Clinic Name:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">
                                                    {{ $appointment->doctor?->doctorClinics?->name }}</p>
                                            </div>
                                            <div class="col-md-6 d-flex justify-content-end">
                                                <a
                                                    href="{{ route('patient.visits-details', encrypt_id($appointment->id)) }}">
                                                    <button type="button" class="btn btn-sm btn-outline-danger ">View
                                                        Detail</button>
                                                </a>

                                            </div>
                                        </div>
                                        <div class="row d-flex    justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Doctor</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">
                                                    {{ $appointment->doctor?->user?->first_name . ' ' . $appointment->doctor?->user?->last_name }}
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Clinic Type</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal"> </p>
                                            </div>
                                        </div>
                                        <div class="row d-flex   my-2 justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Date</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">
                                                    {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Site</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal"> </p>
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-bold text-dark">Allergy Details</p>
                                            </div>
                                            <div class="col-8">
                                                <p class="text-sm font-weight-normal">
                                                    {{ $appointment->patient?->allergies?->details }}</p>
                                            </div>
                                        </div>
                                        <hr class="horizontal my-3 mx-10" style="border-bottom: 2px solid #22C7B8;" />
                                    @endforeach
                                @endif
                            </div>

                        </div>
                    </div>
                    <!-- 8 tab -->
                    <div class="tab-pane fade" id="v-pills-Appointments" role="tabpanel"
                        aria-labelledby="v-pills-Appointments-tab">
                        <h5>Appointments</h5>
                        <div class="row">

                            @foreach ($allAppointments as $app)
                                <div class="col-md-3">
                                    <div class="card py-4 my-3">
                                        <div class="d-flex justify-content-center">
                                            <img src="{{ $app->doctor?->user?->getUserPic() }}"
                                                class="w-25 rounded-circle " />
                                            <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                        </div>
                                        <div class="text-center">
                                            <h6 class="">
                                                {{ $app->doctor?->user?->first_name . ' ' . $app->doctor?->user?->last_name }}
                                            </h6>
                                            <p class="text-danger">{{ $app->type }}</p>
                                            <p>Date : {{ \Carbon\Carbon::parse($app->date)->format('d/m/Y') }}</p>
                                            <p>Time : {{ \Carbon\Carbon::parse($app->time)->format('h:i A') }}</p>
                                            <hr class="horizontal dark" />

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



                                            <a href="#" style="color: #1F36C7;">
                                                <p class=" text-decoration-underline">Prescription</p>
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-omron" role="tabpanel" aria-labelledby="v-pills-omron">
                        <div class="container">

                            <div class="container">
                                <!-- Header Section -->
                                <div class="row">
                                    <div class="col-md-8 mx-auto text-center">

                                        <h1 class="display-5 omron-header p-2 rounded">
                                            <i class="fas fa-heartbeat"></i> Blood Pressure Monitor
                                        </h1>
                                        <p class="lead mt-2">Advanced medical monitoring technology for better health
                                            management</p>
                                    </div>
                                </div>

                                <!-- Device Overview Card -->
                                <div class="card shadow-lg mb-5">
                                    <div class="card-header omron-header">
                                        <h3 class="mb-0" style="color:#f4f4f5">Device Overview</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 text-center border-end">
                                                <div class="mb-3">
                                                    <img src="https://www.omron-healthcare.com/img/products/hem-7322t.png"
                                                        alt="Omron Device" class="img-fluid" style="max-height: 120px;">
                                                </div>
                                                <h4>OMRON HEM-7322T</h4>
                                                <div class="badge bg-success p-2 mb-3">Connected</div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="device-spec">
                                                            <h5><i class="fas fa-microchip text-info"></i> Specifications
                                                            </h5>
                                                            <ul class="list-unstyled">
                                                                <li><strong>Type:</strong> Blood Pressure Monitor</li>
                                                                <li><strong>Model:</strong> HEM-7322T</li>
                                                                <li><strong>Serial:</strong> OM7322T-123456</li>
                                                                {{-- <li><strong>Firmware:</strong> v2.1.5</li> --}}
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="device-status">
                                                            <h5><i class="fas fa-chart-line text-warning"></i> Status</h5>
                                                            <ul class="list-unstyled">
                                                                <li><strong>Battery:</strong>
                                                                    <span class="badge bg-success">85%</span>
                                                                </li>
                                                                {{-- <li><strong>Last Sync:</strong> 2 hours ago</li> --}}
                                                                {{-- <li><strong>Data Points:</strong> 1,248</li> --}}
                                                                <li><strong>Connection:</strong> Bluetooth 4.0</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Device Data Section -->
                                <div class="row">
                                    <!-- Recent Readings -->
                                    <div class="col-lg-8 mb-4">
                                        <div class="card h-100 shadow-sm">
                                            <div class="card-header omron-header text-white">
                                                <h4 class="mb-0" style="color:#f4f4f5">Recent Measurements</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Date/Time</th>
                                                                <th>Reading</th>
                                                                <th>Status</th>
                                                                {{-- <th>Actions</th> --}}
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Jun 15, 2023 08:30</td>
                                                                <td>118/76 mmHg</td>
                                                                <td><span class="badge bg-success">Normal</span></td>
                                                                {{-- <td><button class="btn btn-sm btn-outline-primary"><i class="fas fa-chart-bar"></i> Details</button></td> --}}
                                                            </tr>
                                                            <tr>
                                                                <td>Jun 14, 2023 20:15</td>
                                                                <td>122/80 mmHg</td>
                                                                <td><span class="badge bg-success">Normal</span></td>
                                                                {{-- <td><button class="btn btn-sm btn-outline-primary"><i class="fas fa-chart-bar"></i> Details</button></td> --}}
                                                            </tr>
                                                            <tr>
                                                                <td>Jun 14, 2023 08:45</td>
                                                                <td>115/75 mmHg</td>
                                                                <td><span class="badge bg-success">Normal</span></td>
                                                                {{-- <td><button class="btn btn-sm btn-outline-primary"><i class="fas fa-chart-bar"></i> Details</button></td> --}}
                                                            </tr>
                                                            <tr>
                                                                <td>Jun 13, 2023 21:00</td>
                                                                <td>130/85 mmHg</td>
                                                                <td><span
                                                                        class="badge bg-warning text-dark">Elevated</span>
                                                                </td>
                                                                {{-- <td><button class="btn btn-sm btn-outline-primary"><i class="fas fa-chart-bar"></i> Details</button></td> --}}
                                                            </tr>
                                                            <tr>
                                                                <td>Jun 13, 2023 08:30</td>
                                                                <td>120/78 mmHg</td>
                                                                <td><span class="badge bg-success">Normal</span></td>
                                                                {{-- <td><button class="btn btn-sm btn-outline-primary"><i class="fas fa-chart-bar"></i> Details</button></td> --}}
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Device Controls -->
                                    <div class="col-lg-4 mb-4">
                                        <div class="card shadow-sm">
                                            <div class="card-header omron-header text-white">
                                                <h4 class="mb-0" style="color:#f4f4f5">Device Controls</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="d-grid gap-2 mb-3">
                                                    <button class="btn omron-header btn-lg">
                                                        <i class="fas fa-sync-alt"></i> Sync Now
                                                    </button>
                                                </div>

                                                <hr>

                                                <h5 class="mt-3">Settings</h5>
                                                <div class="list-group">
                                                    {{-- <a href="#" class="list-group-item list-group-item-action">
                                                    <i class="fas fa-bell"></i> Notification Preferences
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <i class="fas fa-share-alt"></i> Share Data
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <i class="fas fa-cog"></i> Device Settings
                                                </a> --}}
                                                    <a href="#"
                                                        class="list-group-item list-group-item-action text-danger">
                                                        <i class="fas fa-unlink"></i> Disconnect Device
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Charts Section -->
                                <div class="card shadow-lg mt-4">
                                    <div class="card-header omron-header text-white">
                                        <h3 class="mb-0" style="color:#f4f4f5">Analytics</h3>
                                    </div>
                                    <div class="card-body">
                                        <ul class="nav nav-tabs" id="chartTabs" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="weekly-tab" data-bs-toggle="tab"
                                                    href="#weekly" role="tab">Weekly</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="monthly-tab" data-bs-toggle="tab"
                                                    href="#monthly" role="tab">Monthly</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="yearly-tab" data-bs-toggle="tab" href="#yearly"
                                                    role="tab">Yearly</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-3 border border-top-0 rounded-bottom">
                                            <!-- Weekly Chart -->
                                            <div class="tab-pane fade show active" id="weekly" role="tabpanel">
                                                <canvas id="weeklyChart" height="300"></canvas>
                                            </div>

                                            <!-- Monthly Chart Tab -->
                                            <div class="tab-pane fade" id="monthly" role="tabpanel">
                                                <canvas id="monthlyChart" height="300"></canvas>
                                            </div>

                                            <!-- Yearly Chart -->
                                            <div class="tab-pane fade" id="yearly" role="tabpanel">
                                                <canvas id="yearlyChart" height="300"></canvas>
                                            </div>
                                        </div>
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
            <form method="POST" id="vaccine-form" class="ajax-form" action="{{ route('patient-vaccines.store') }}"
                novalidate>
                @csrf
                <input type="hidden" name="patient_id" value="{{ $user->patient?->id }}" class="form-control">
                <input type="hidden" name="id" id="id" value="" class="form-control">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title" id="add-new-vaccine">Add New Vaccine</h6>
                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                                aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Vaccine Name<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" name="name" id="vaccine_name" value="{{ old('name') }}"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        placeholder="Enter Vaccine Name">
                                </div>
                                @error('current_password')
                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Vaccine Type<sup
                                        class="text-danger text-sm">*</sup></label>
                                <input type="text" name="vaccine_type" id="vaccine_type"
                                    value="{{ old('vaccine_type') }}"
                                    class="form-control @error('vaccine_type') is-invalid @enderror"
                                    placeholder="Enter Vaccine Name">
                                {{-- <select class="form-control mb-3" name="vaccine_type" id="vaccine_type">
                                <option value="">Select Vaccine Type</option>
                                @foreach ($vaccineTypes as $vaccine)
                                    <option value="{{ $vaccine->id }}"
                                        {{ old('vaccine_type') == $vaccine->id ? 'selected' : '' }}>
                                        {{ $vaccine->title }}
                                    </option>
                                @endforeach
                            </select> --}}
                            </div>

                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Agreement Name<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" name="data" id="agreement_name"
                                        value="" placeholder="Enter Agreement Name">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Date Administered<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control" id="date_administered"
                                        name="date_administered" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Valid Until<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control" name="valid_until" id="valid_until"
                                        placeholder="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label mb-0 text-xs font-weight-bold">Doctor<sup
                                        class="text-danger text-sm">*</sup></label>
                                <select class="form-control mb-3" name="doctor_id" id="doctor_id">
                                    <option value="" selected>Select Doctor</option>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->id }}"
                                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                            {{ $doctor->user?->first_name . ' ' . $doctor->user?->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Hospital<sup
                                        class="text-danger text-sm">*</sup></label>
                                <select class="form-control mb-3" name="hospital_id" id="hospital_id">
                                    <option value="" selected>Select Hospital</option>
                                    @foreach ($hospitals as $hospital)
                                        <option value="{{ $hospital->id }}">
                                            {{ $hospital->user?->first_name . ' ' . $hospital->user?->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">

                            <button type="submit" class="btn btn-info  ml-auto">
                                <span class="submit-text change-to-update">Add</span>
                                <span class="loading-spinner d-none">
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                    Processing...
                                </span>
                            </button>

                        </div>
                    </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="addallergy" tabindex="-1" role="dialog" aria-labelledby="modal-default"
        aria-hidden="true">
        <form method="POST" id="allergy-form" class="ajax-form" action="{{ route('patient-allergies.store') }}"
            novalidate>
            @csrf
            <input type="hidden" name="patient_id" value="{{ $user->patient?->id }}" class="form-control">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Add New Allergy</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Allergy Name<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="allergy_name" class="form-control"
                                    placeholder="Enter Allergy Name">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Doctor<sup
                                    class="text-danger text-sm">*</sup></label>
                            <select class="form-control mb-3" name="doctor_id" id="doctor_id">
                                <option value="" selected>Select Doctor</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">
                                        {{ $doctor->user?->first_name . ' ' . $doctor->user?->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Sensitivity Details<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="sensitivity" class="form-control"
                                    placeholder="Enter Sensitivity Details">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Date<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="date" name="date" class="form-control" placeholder="">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Hospital<sup
                                    class="text-danger text-sm">*</sup></label>
                            <select class="form-control mb-3" name="hospital_id" id="hospital_id">
                                <option value="" selected>Select Hospital</option>
                                @foreach ($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}">
                                        {{ $hospital->user?->first_name . ' ' . $hospital->user?->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Details<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="details" class="form-control"
                                    placeholder="Enter Details">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="submit" class="btn btn-info  ml-auto">
                            <span class="submit-text">Add</span>
                            <span class="loading-spinner d-none">
                                <span class="spinner-border spinner-border-sm" role="status"
                                    aria-hidden="true"></span>
                                Processing...
                            </span>
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>
    <div class="modal fade" id="addsurgeries" tabindex="-1" role="dialog" aria-labelledby="modal-default"
        aria-hidden="true">
        <form method="POST" id="surgery-form" class="ajax-form" action="{{ route('patient-surgery.store') }}"
            novalidate>
            @csrf
            <input type="hidden" name="patient_id" value="{{ $user->patient?->id }}" class="form-control">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Add Surgery</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Surgery Name<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="surgery_name" class="form-control"
                                    placeholder="Enter Surgery Name">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Doctor<sup
                                    class="text-danger text-sm">*</sup></label>
                            <input type="text" name="doctor_id" class="form-control"
                                placeholder="Enter Doctor Name">
                            {{-- <select class="form-control mb-3" name="doctor_id" id="doctor_id">
                                <option value="" selected>Select Doctor</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">
                                        {{ $doctor->user?->first_name . ' ' . $doctor->user?->last_name }}</option>
                                @endforeach
                            </select> --}}
                        </div>

                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Date<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="date" name="date" class="form-control" placeholder="">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Hospital<sup
                                    class="text-danger text-sm">*</sup></label>
                            <input type="text" name="hospital_id" class="form-control"
                                placeholder="Enter Hospital Name">

                            {{-- <select class="form-control mb-3" name="hospital_id" id="hospital_id">
                                <option value="" selected>Select Hospital</option>
                                @foreach ($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}">
                                        {{ $hospital->user?->first_name . ' ' . $hospital->user?->last_name }}</option>
                                @endforeach
                            </select> --}}

                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Details<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="details" class="form-control"
                                    placeholder="Enter Details">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="submit" class="btn btn-info  ml-auto">
                            <span class="submit-text">Add</span>
                            <span class="loading-spinner d-none">
                                <span class="spinner-border spinner-border-sm" role="status"
                                    aria-hidden="true"></span>
                                Processing...
                            </span>
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>
    <div class="modal fade" id="addnotes" tabindex="-1" role="dialog" aria-labelledby="modal-default"
        aria-hidden="true">
        <form method="POST" id="doctor-note-form" class="ajax-form"
            action="{{ route('patient-doctor-note.store') }}" novalidate>
            @csrf
            <input type="hidden" name="patient_id" value="{{ $user->patient?->id }}" class="form-control">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Add New Notes</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Doctor<sup
                                    class="text-danger text-sm">*</sup></label>
                            <select class="form-control mb-3" name="doctor_id">
                                <option value="" selected>Select Doctor</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">
                                        {{ $doctor->user?->first_name . ' ' . $doctor->user?->last_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Weight<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="weight" class="form-control"
                                    placeholder="Enter Weight">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Blood Pressure<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="blood_pressure" class="form-control"
                                    placeholder="Enter Blood Pressure">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Glycemic Data(mmol)<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="glycemic_data" class="form-control"
                                    placeholder="Enter Glycemic Data(mmol)">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Notes<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline">
                                <textarea class="multisteps-form__textarea form-control" name="notes" rows="5"
                                    placeholder="Enter Notes"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-info  ml-auto">
                            <span class="submit-text">Add</span>
                            <span class="loading-spinner d-none">
                                <span class="spinner-border spinner-border-sm" role="status"
                                    aria-hidden="true"></span>
                                Processing...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    </div>
@endsection

@section('script')
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}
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
    </script>
    <script>
        $(document).ready(function() {
            $("#vaccine-form").on("submit", function(e) {
                e.preventDefault();
                $.submitFormAjax(this, {
                    success: function(response) {
                        $("#addimport").modal("hide");
                        if (response) {
                            //   redirect to the patient data page
                            window.location.href = response.redirectUrl;
                        }
                    },
                    complete: function() {},
                });
            });

            $("#addimport").on("hidden.bs.modal", function() {
                $("#vaccine-form").trigger("reset");
                $(".is-invalid").removeClass("is-invalid");
                $(".invalid-feedback").remove();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $("#allergy-form").on("submit", function(e) {
                e.preventDefault();
                $.submitFormAjax(this, {
                    success: function(response) {
                        $("#addimport").modal("hide");
                        if (response) {
                            //   redirect to the patient data page
                            window.location.href = response.redirectUrl;
                        }
                    },
                    complete: function() {},
                });
            });

            $("#addimport").on("hidden.bs.modal", function() {
                $("#allergy-form").trigger("reset");
                $(".is-invalid").removeClass("is-invalid");
                $(".invalid-feedback").remove();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $("#surgery-form").on("submit", function(e) {
                e.preventDefault();
                $.submitFormAjax(this, {
                    success: function(response) {
                        $("#addimport").modal("hide");
                        if (response) {
                            //   redirect to the patient data page
                            window.location.href = response.redirectUrl;
                        }
                    },
                    complete: function() {},
                });
            });

            $("#addimport").on("hidden.bs.modal", function() {
                $("#surgery-form").trigger("reset");
                $(".is-invalid").removeClass("is-invalid");
                $(".invalid-feedback").remove();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $("#doctor-note-form").on("submit", function(e) {
                e.preventDefault();
                $.submitFormAjax(this, {
                    success: function(response) {
                        $("#addimport").modal("hide");
                        if (response) {
                            window.location.href = response.redirectUrl;
                        }
                    },
                    complete: function() {},
                });
            });

            $("#addimport").on("hidden.bs.modal", function() {
                $("#doctor-note-form").trigger("reset");
                $(".is-invalid").removeClass("is-invalid");
                $(".invalid-feedback").remove();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.edit-vaccine-btn').on('click', function() {
                $('#id').val($(this).data('vaccine_id')); // <-- hidden input for update
                $('#vaccine_name').val($(this).data('name'));
                $('#vaccine_type').val($(this).data('vaccine_type'));
                $('#agreement_name').val($(this).data('data'));
                $('#date_administered').val($(this).data('date_administered'));
                $('#valid_until').val($(this).data('valid_until'));
                $('#doctor_id').val($(this).data('doctor_id'));
                $('#hospital_id').val($(this).data('hospital_id'));
                $('#add-new-vaccine').text('Update Vaccine');
                $('.change-to-update').text('Update');

                $('#addimport').modal('show');
            });

            $('.add-vaccine-btn').on('click', function() {
                $('#add-new-vaccine').text('Add New Vaccine');
                $('.change-to-update').text('Add');
            });
        });
    </script>

    <script>
        // Initialize all charts when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Common chart configuration
            const chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.raw + ' mmHg';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        min: 50,
                        max: 200,
                        title: {
                            display: true,
                            text: 'mmHg'
                        }
                    }
                }
            };

            // Weekly Chart (Line Chart)
            const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
            new Chart(weeklyCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                            label: 'Systolic',
                            data: [118, 120, 122, 119, 117, 121, 118],
                            borderColor: '#e74c3c',
                            backgroundColor: 'rgba(231, 76, 60, 0.1)',
                            tension: 0.3,
                            borderWidth: 2
                        },
                        {
                            label: 'Diastolic',
                            data: [76, 78, 80, 77, 75, 79, 76],
                            borderColor: '#3498db',
                            backgroundColor: 'rgba(52, 152, 219, 0.1)',
                            tension: 0.3,
                            borderWidth: 2
                        }
                    ]
                },
                options: chartOptions
            });

            // Monthly Chart (Simple Bar Chart)
            const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
            new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [{
                            label: 'Avg Systolic',
                            data: [120, 118, 122, 119],
                            backgroundColor: 'rgba(231, 76, 60, 0.7)',
                            borderColor: '#e74c3c',
                            borderWidth: 1
                        },
                        {
                            label: 'Avg Diastolic',
                            data: [78, 76, 80, 77],
                            backgroundColor: 'rgba(52, 152, 219, 0.7)',
                            borderColor: '#3498db',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.raw + ' mmHg';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 70,
                            max: 130,
                            title: {
                                display: true,
                                text: 'Blood Pressure (mmHg)'
                            }
                        }
                    }
                }
            });

            // Yearly Chart (Line Chart with Points)
            const yearlyCtx = document.getElementById('yearlyChart').getContext('2d');
            new Chart(yearlyCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov',
                        'Dec'
                    ],
                    datasets: [{
                            label: 'Systolic Trend',
                            data: [125, 124, 122, 120, 119, 118, 120, 121, 119, 118, 120, 119],
                            borderColor: '#e74c3c',
                            backgroundColor: 'rgba(231, 76, 60, 0.1)',
                            borderWidth: 2,
                            pointRadius: 4,
                            pointBackgroundColor: '#e74c3c'
                        },
                        {
                            label: 'Diastolic Trend',
                            data: [82, 81, 80, 78, 77, 76, 78, 79, 77, 76, 78, 77],
                            borderColor: '#3498db',
                            backgroundColor: 'rgba(52, 152, 219, 0.1)',
                            borderWidth: 2,
                            pointRadius: 4,
                            pointBackgroundColor: '#3498db'
                        }
                    ]
                },
                options: chartOptions
            });
        });
    </script>
@endsection
