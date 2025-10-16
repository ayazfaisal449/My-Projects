@extends('layouts.portal.master')
@section('title')
    Patient's Details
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
    </head>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div>
                <img src="{{ asset('portal/assets/img/Patients gray.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Patients
            </li>
        </ol>
        <h6>Patients</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-5 px-2 mx-2">
            <div class="col-md-10">
                <div class="nav  flex-row nav-pills   my-3 v-links p-1  " id="v-pills-tab" role="tablist"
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
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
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
                                <div class="d-lg-flex">
                                    <!-- <div class="d-flex gap-3 text-align-center"> -->
                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">Sara Hughes -<b class="text-success">ID:
                                                        RB12345</b>
                                                </h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>112 Hawkin Street,US California,
                                                00000</p>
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
                                                <p class="text-sm font-weight-normal">RB12345</p>
                                            </div>

                                        </div>

                                        <div class="row d-flex   my-2 justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">First Name</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Olamide</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Middle Name:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Oluchi</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Last Name</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Olufunmilola</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Nick Name:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">-</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">DOB</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">23/01/2023</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Contact #</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">(123) 456 7890</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Email</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">olamide@gmail.com</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Gender</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Male</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Martial Status</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Single</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Main Language</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">English</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Weight, Height</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">45, 5.2inc</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Blood Group</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">AB +</p>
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
                                                <p class="text-sm font-weight-normal">112 hawkin street</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Provider:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Johan Doe</p>
                                            </div>
                                        </div>

                                        <div class="row d-flex   my-2 justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Coverage Type:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Cash</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Send Bill to Insurance
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal text-success"><img
                                                        src="{{ asset('portal/assets/img/check circle.png') }}" />Yes</p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row" id="Divtwo" style="display: none;">
                                    <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                                    <div class="col-md-6">
                                        <label class="form-label  mb-0 text-xs font-weight-bold">Patient ID:</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control" placeholder="Enter ID">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">First
                                                Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Enter Name">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Middle
                                                Name:</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control"
                                                    placeholder="Enter Minddle Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">DOB</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="23/01/2023">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Contact
                                                #</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="(123) 456 7890">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Email</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control"
                                                    placeholder="olamide@gmail.com">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Gender:</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Male">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Martial
                                                Status</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Single">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Main
                                                Language</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="English">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Weight,
                                                Height</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="45, 5.2inc">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Blood
                                                Group</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="AB +">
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
                                                <input type="text" class="form-control"
                                                    placeholder="112 hawkin street">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Provider</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Johan Doe">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Coverage
                                                Type</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Cash">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Send Bill to
                                                Insurance</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Yes">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <a href="#" class="btn btn-info "> Save changes</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- 2nd tab -->
                    <div class="tab-pane fade  " id="v-pills-Vaccine" role="tabpanel"
                        aria-labelledby="v-pills-Vaccine-tab">
                        <div class="d-lg-flex my-0 py-0">
                            <h5>Vaccine</h5>
                            <div class="ms-auto d-flex">
                                <a href="#" class="btn btn-info " data-bs-toggle="modal"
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
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">01</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Lorem</td>
                                        <td class="text-sm">City Hospital</td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="">
                                            <a href="">
                                                <img src="{{ asset('portal/assets/img/edit.png') }}" />
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">02</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Lorem</td>
                                        <td class="text-sm">City Hospital</td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="">
                                            <a href="">
                                                <img src="{{ asset('portal/assets/img/edit.png') }}" />
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">03</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Lorem</td>
                                        <td class="text-sm">City Hospital</td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="">
                                            <a href="">
                                                <img src="{{ asset('portal/assets/img/edit.png') }}" />
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">04</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Lorem</td>
                                        <td class="text-sm">City Hospital</td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="">
                                            <a href="">
                                                <img src="{{ asset('portal/assets/img/edit.png') }}" />
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">05</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Lorem</td>
                                        <td class="text-sm">City Hospital</td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="text-sm">
                                            <h6>10/01/2024</h6>
                                        </td>
                                        <td class="">
                                            <a href="">
                                                <img src="{{ asset('portal/assets/img/edit.png') }}" />
                                            </a>
                                        </td>
                                    </tr>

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
                                    <!-- <div class="d-flex gap-3 text-align-center"> -->
                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">Sara Hughes -<b class="text-success">ID:
                                                        RB12345</b>
                                                </h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>112 Hawkin Street,US California,
                                                00000</p>
                                        </div>

                                    </div>
                                </div>

                                <h5 class="mt-3 mb-0"><span class="badge badge-danger badge-lg">1.</span></h5>
                                <div class="">
                                    <div class="row mt-2">
                                        <div class="row d-flex my-2 justify-content-between ">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Doctor:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Natalie Portman</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Sensitivity Details
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Normal</p>
                                            </div>
                                        </div>

                                        <div class="row d-flex   my-2 justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Date</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">23/01/2023</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Hospital</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">St. Johan's Hospital</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Allergy Details</p>
                                            </div>
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Sensitivity Detail</p>
                                            </div>
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet.</p>
                                            </div>
                                        </div>

                                    </div>
                                    <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                </div>
                                <h5 class="mt-3 mb-0"><span class="badge badge-danger badge-lg">2.</span></h5>
                                <div class="">
                                    <div class="row mt-2">
                                        <div class="row d-flex my-2 justify-content-between ">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Doctor:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Natalie Portman</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Sensitivity Details
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Normal</p>
                                            </div>
                                        </div>

                                        <div class="row d-flex   my-2 justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Date</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">23/01/2023</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Hospital</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">St. Johan's Hospital</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Allergy Details</p>
                                            </div>
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Sensitivity Detail</p>
                                            </div>
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet.</p>
                                            </div>
                                        </div>

                                    </div>
                                    <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                </div>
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
                                    <!-- <div class="d-flex gap-3 text-align-center"> -->
                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">Sara Hughes -<b class="text-success">ID:
                                                        RB12345</b>
                                                </h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>112 Hawkin Street,US California,
                                                00000</p>
                                        </div>

                                    </div>
                                </div>
                                <h5 class="mt-3 mb-0"><span class="badge badge-danger badge-lg">Diagnoses</span>
                                </h5>
                                <div class="">
                                    <div class="row mt-2">
                                        <div class="row d-flex my-2 justify-content-between ">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Title:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Lorem ipsum</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Instructions:
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                </p>
                                            </div>
                                        </div>


                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark"> Diagnosis</p>
                                            </div>
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.Lorem ipsum
                                                    is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                            </div>

                                        </div>

                                    </div>

                                </div>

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
                                    <!-- <div class="d-flex gap-3 text-align-center"> -->
                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">Sara Hughes -<b class="text-success">ID:
                                                        RB12345</b>
                                                </h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>112 Hawkin Street,US California,
                                                00000</p>
                                        </div>

                                    </div>
                                </div>
                                <h5 class="mt-3 mb-0"><span class="badge badge-danger badge-lg">1.</span></h5>
                                <div class="">
                                    <div class="row mt-2">
                                        <div class="row d-flex my-2 justify-content-between ">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Surgery Name:</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Heart Surgery</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Doctor
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">Karlie Johan</p>
                                            </div>
                                        </div>

                                        <div class="row d-flex   my-2 justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Hospital</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">St. Johan's Hospital</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Date</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">23/01/2023</p>
                                            </div>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Details</p>
                                            </div>
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.
                                                    >Lorem ipsum is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                            </div>

                                        </div>

                                    </div>
                                    <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                </div>
                                <h5 class="mt-3 mb-0"><span class="badge badge-danger badge-lg">2.</span></h5>
                                <div class="">
                                    <div class="row d-flex my-2 justify-content-between ">
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Surgery Name:</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">Heart Surgery</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Doctor
                                            </p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">Karlie Johan</p>
                                        </div>
                                    </div>

                                    <div class="row d-flex   my-2 justify-content-between">
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Hospital</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">St. Johan's Hospital</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-bold text-dark">Date</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="text-sm font-weight-normal">23/01/2023</p>
                                        </div>
                                        <div class="row d-flex  justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Details</p>
                                            </div>
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.>Lorem ipsum is a
                                                    dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                            </div>

                                        </div>
                                    </div>
                                    <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                </div>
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
                                    <!-- <div class="d-flex gap-3 text-align-center"> -->
                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">Sara Hughes -<b class="text-success">ID:
                                                        RB12345</b>
                                                </h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>112 Hawkin Street,US California,
                                                00000</p>
                                        </div>

                                    </div>
                                </div>
                                <h5 class="mt-3 mb-0"><span class="badge badge-danger badge-lg">1.</span></h5>
                                <div class="">
                                    <div class="row mt-2">
                                        <div class="row d-flex my-2 justify-content-between ">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Weight</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">52</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Blood Pressure
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">120/160</p>
                                            </div>
                                        </div>

                                        <div class="row d-flex   my-2 justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Glycemic Data (mmol)
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">-</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Date</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">23/01/2023</p>
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-bold text-dark">Notes</p>
                                            </div>
                                            <div class="col-8">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.Lorem ipsum
                                                    is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                            </div>

                                        </div>

                                    </div>
                                    <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                </div>
                                <h5 class="mt-3 mb-0"><span class="badge badge-danger badge-lg">2.</span></h5>
                                <div class="">
                                    <div class="row mt-2">
                                        <div class="row d-flex my-2 justify-content-between ">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Weight</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">52</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Blood Pressure
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">120/160</p>
                                            </div>
                                        </div>

                                        <div class="row d-flex   my-2 justify-content-between">
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Glycemic Data (mmol)
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">-</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-bold text-dark">Date</p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="text-sm font-weight-normal">23/01/2023</p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <p class="text-sm font-weight-bold text-dark">Notes</p>
                                            </div>
                                            <div class="col-8">
                                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.Lorem ipsum
                                                    is a dummy text
                                                    and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                                    Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                            </div>

                                        </div>

                                    </div>
                                    <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                                </div>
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
                                    <!-- <div class="d-flex gap-3 text-align-center"> -->
                                    <div class="row d-flex">
                                        <div class="col-md-2">
                                            <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="my-auto ">
                                                <h6 class="mb-0">Sara Hughes -<b class="text-success">ID:
                                                        RB12345</b>
                                                </h6>
                                                <p class="text-sm font-weight-normal text-info">Patient</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="col-md-10">
                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                    aria-hidden="true"></i>112 Hawkin Street,US California,
                                                00000</p>
                                        </div>

                                    </div>
                                </div>
                                <div class="row  mt-4">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Clinic Name:</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">St. Ele's Hospital</p>
                                    </div>
                                    <div class="col-md-6 d-flex justify-content-end">
                                        <a href="viewdetail.html"> <button type="button"
                                                class="btn btn-sm btn-outline-danger ">View
                                                Detail</button></a>
                                    </div>
                                </div>
                                <div class="row d-flex    justify-content-between">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Doctor</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">Yejide Ndiaye</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Clinic Type</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">Chuke Ele</p>
                                    </div>
                                </div>
                                <div class="row d-flex   my-2 justify-content-between">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Date</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">23/01/2023</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Site</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">Lorem ipsum</p>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-md-12">
                                        <p class="text-sm font-weight-bold text-dark">Allergy Details</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                            and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                            Lorem ipsum is a dollar sit amet and a placeholder.Lorem ipsum is a
                                            dummy text
                                            and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                            Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                    </div>
                                </div>
                                <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                            </div>
                            <div class="col-lg-12 mt-4 p-4">
                                <div class="row  mt-4">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Clinic Name:</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">St. Ele's Hospital</p>
                                    </div>
                                    <div class="col-md-6 d-flex justify-content-end">
                                        <a href="viewdetail.html"> <button type="button"
                                                class="btn btn-sm btn-outline-danger ">View
                                                Detail</button></a>
                                    </div>
                                </div>
                                <div class="row d-flex    justify-content-between">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Doctor</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">Yejide Ndiaye</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Clinic Type</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">Chuke Ele</p>
                                    </div>
                                </div>
                                <div class="row d-flex   my-2 justify-content-between">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Date</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">23/01/2023</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Site</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">Lorem ipsum</p>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-md-12">
                                        <p class="text-sm font-weight-bold text-dark">Allergy Details</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text
                                            and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                            Lorem ipsum is a dollar sit amet and a placeholder.Lorem ipsum is a
                                            dummy text
                                            and a dolor sit amet. Lorem ipsum is a just a dummy placeholder.
                                            Lorem ipsum is a dollar sit amet and a placeholder.</p>
                                    </div>
                                </div>
                                <hr class="horizontal  my-3 mx-10 " style="border-bottom: 2px solid #22C7B8;" />
                            </div>
                        </div>
                    </div>
                    <!-- 8 tab -->
                    <div class="tab-pane fade  " id="v-pills-Appointments" role="tabpanel"
                        aria-labelledby="v-pills-Appointments-tab">
                        <h5>Appointments</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card py-4 my-3">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class="text-secondary ps-4" id="dropdownCam"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="appointments.html">View</a></li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                            class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">Beverly Matthews</h6>
                                        <p class="text-danger">Video Call</p>
                                        <p>Date : 20/10/2023</p>
                                        <p>Time : 09:00 AM</p>
                                        <hr class="horizontal dark" />
                                        <span class="badge badge-success badge-lg">COMPLETED</span>

                                        <a href="prescriptionsdetail.html" style="color: #1F36C7;">
                                            <p class=" text-decoration-underline">Prescription</p>
                                        </a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card py-4 my-3">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class="text-secondary ps-4" id="dropdownCam"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="appointments.html">View</a></li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('portal/assets/img/team-4.jpg') }}"
                                            class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">Beverly Matthews</h6>
                                        <p class="text-danger">Video Call</p>
                                        <p>Date : 20/10/2023</p>
                                        <p>Time : 09:00 AM</p>
                                        <hr class="horizontal dark" />
                                        <span class="badge badge-danger badge-lg">CANCELLED</span>

                                        <a href="prescriptionsdetail.html" style="color: #1F36C7;">
                                            <p class=" text-decoration-underline">Prescription</p>
                                        </a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card py-4 my-3">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class="text-secondary ps-4" id="dropdownCam"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="appointments.html">View</a></li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                            class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">Beverly Matthews</h6>
                                        <p class="text-danger">Video Call</p>
                                        <p>Date : 20/10/2023</p>
                                        <p>Time : 09:00 AM</p>
                                        <hr class="horizontal dark" />
                                        <span class="badge badge-success badge-lg">COMPLETED</span>

                                        <a href="prescriptionsdetail.html" style="color: #1F36C7;">
                                            <p class=" text-decoration-underline">Prescription</p>
                                        </a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card py-4 my-3">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class="text-secondary ps-4" id="dropdownCam"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="appointments.html">View</a></li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('portal/assets/img/team-1.jpg') }}"
                                            class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">Beverly Matthews</h6>
                                        <p class="text-danger">Video Call</p>
                                        <p>Date : 20/10/2023</p>
                                        <p>Time : 09:00 AM</p>
                                        <hr class="horizontal dark" />
                                        <span class="badge badge-danger badge-lg">CANCELLED</span>

                                        <a href="prescriptionsdetail.html" style="color: #1F36C7;">
                                            <p class=" text-decoration-underline">Prescription</p>
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-3 ">
                                <div class="card py-4 my-3">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class="text-secondary ps-4" id="dropdownCam"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="appointments.html">View</a></li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('portal/assets/img/team-4.jpg') }}"
                                            class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">Beverly Matthews</h6>
                                        <p class="text-danger">Video Call</p>
                                        <p>Date : 20/10/2023</p>
                                        <p>Time : 09:00 AM</p>
                                        <hr class="horizontal dark" />
                                        <span class="badge badge-success badge-lg">COMPLETED</span>

                                        <a href="prescriptionsdetail.html" style="color: #1F36C7;">
                                            <p class=" text-decoration-underline">Prescription</p>
                                        </a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3 ">
                                <div class="card py-4  my-3">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class="text-secondary ps-4" id="dropdownCam"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="appointments.html">View</a></li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('portal/assets/img/team-4.jpg') }}"
                                            class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">Beverly Matthews</h6>
                                        <p class="text-danger">Video Call</p>
                                        <p>Date : 20/10/2023</p>
                                        <p>Time : 09:00 AM</p>
                                        <hr class="horizontal dark" />
                                        <span class="badge badge-danger badge-lg">CANCELLED</span>

                                        <a href="prescriptionsdetail.html" style="color: #1F36C7;">
                                            <p class=" text-decoration-underline">Prescription</p>
                                        </a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3  ">
                                <div class="card py-4 my-3">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class="text-secondary ps-4" id="dropdownCam"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="appointments.html">View</a></li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                            class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">Beverly Matthews</h6>
                                        <p class="text-danger">Video Call</p>
                                        <p>Date : 20/10/2023</p>
                                        <p>Time : 09:00 AM</p>
                                        <hr class="horizontal dark" />
                                        <span class="badge badge-success badge-lg">COMPLETED</span>

                                        <a href="prescriptionsdetail.html" style="color: #1F36C7;">
                                            <p class=" text-decoration-underline">Prescription</p>
                                        </a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3  ">
                                <div class="card py-4 my-3">
                                    <div class="dropdown pt-2 text-end me-3 text-dark">
                                        <a href="javascript:;" class="text-secondary ps-4" id="dropdownCam"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                            aria-labelledby="dropdownCam">
                                            <li><a class="dropdown-item border-radius-md"
                                                    href="appointments.html">View</a></li>
                                        </ul>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                            class="w-25 rounded-circle " />
                                        <i class="fa fa-circle text-success active-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="">Beverly Matthews</h6>
                                        <p class="text-danger">Video Call</p>
                                        <p>Date : 20/10/2023</p>
                                        <p>Time : 09:00 AM</p>
                                        <hr class="horizontal dark" />
                                        <span class="badge badge-danger badge-lg">CANCELLED</span>

                                        <a href="prescriptionsdetail.html" style="color: #1F36C7;">
                                            <p class=" text-decoration-underline">Prescription</p>
                                        </a>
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
        <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-default">Add New Vaccine</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Vaccine Name<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Vaccine Name">
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Vaccine Type<sup
                                class="text-danger text-sm">*</sup></label>
                        <select class="form-control mb-3" name="choices-sizes" id="choices-sizes">
                            <option value="Choice 1" selected="">Hepatitis A Vaccine</option>
                            <option value="Choice 2">Hepatitis B Vaccine</option>

                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Date Administered<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control" placeholder="" value="2025-01-01">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Valid Until<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control" placeholder="" value="2025-01-01">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Doctor<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Doctor">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Hospital<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Hospital">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="button" class="btn btn-info  ml-auto" data-bs-dismiss="modal">ADD</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addallergy" tabindex="-1" role="dialog" aria-labelledby="modal-default"
        aria-hidden="true">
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
                            <input type="text" class="form-control" placeholder="Enter Allergy Name">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Doctor<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Doctor">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Sensitivity Details<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Sensitivity Details">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Date<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control" placeholder="" value="2025-01-01">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Hospital<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Hospital">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Details<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Details">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="button" class="btn btn-info  ml-auto" data-bs-dismiss="modal">ADD</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addsurgeries" tabindex="-1" role="dialog" aria-labelledby="modal-default"
        aria-hidden="true">
        <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-default">Add Surgery</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Surgery Name<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Surgery Name">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Doctor<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Doctor">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Date<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="date" class="form-control" placeholder="" value="2025-01-01">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Hospital<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Hospital">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Details<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Details">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="button" class="btn btn-info  ml-auto" data-bs-dismiss="modal">ADD</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addnotes" tabindex="-1" role="dialog" aria-labelledby="modal-default"
        aria-hidden="true">
        <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-default">Add New Notes</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Doctor<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Doctor">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Weight<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Weight">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Blood Pressure<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Blood Pressure">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Glycemic Data(mmol)<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" class="form-control" placeholder="Enter Glycemic Data(mmol)">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold">Notes<sup
                                class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline">
                            <textarea class="multisteps-form__textarea form-control" rows="5" placeholder="Enter Notes"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info  ml-auto" data-bs-dismiss="modal">ADD</button>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@section('script')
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
@endsection
