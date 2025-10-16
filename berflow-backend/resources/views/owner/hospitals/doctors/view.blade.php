@extends('layouts.portal.master')
@section('title')
    Hospital
@endsection
@section('type')
    Owner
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
            background: url('{{ asset('portal/assets/img/camera\ copy.png') }}') center center no-repeat;
            background-size: 150%;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/hospital-grey-com.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Hospital
            </li>
        </ol>
        <h6> Hospital</h6>

    </nav>
@endsection
@section('content')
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
                        <div class="d-lg-flex">

                            <div class="row d-flex">
                                <div class="col-md-2">
                                    @if (file_exists(public_path('portal/assets/upload' . $doctor->user->profile_picture) && $doctor->user->profile_picture))
                                        <img src="{{ asset('portal/assets/upload' . $doctor->user->profile_picture) }}') }}"
                                            class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                    @else
                                        <img src="{{ asset('portal/assets/images/user.png') }}"
                                            class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <div class="my-auto ">
                                        <h6 class="mb-0">{{ $doctor->user->first_name }} {{ $doctor->user->last_name }}
                                            -<b class="text-success">ID:
                                                RB12345</b>
                                        </h6>
                                        <p class="text-sm font-weight-normal">Subscription :<small
                                                class="text-info font-weight-bold">Essentials</small></p>
                                    </div>
                                </div>
                            </div>

                            <div class="ms-auto">
                                <div class="col-md-10">
                                    <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                            aria-hidden="true"></i>{{ $doctor->street_address }}</p>
                                </div>

                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="row d-flex  justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">First Name:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->user->first_name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Email:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->user->email }}</p>
                                </div>
                            </div>

                            <div class="row d-flex   my-2 justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Last Name:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->user->last_name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Department:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->department }}</p>
                                </div>
                            </div>
                            <div class="row d-flex  justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Title</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->specialty->title }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Specialist</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->specialty->title }}</p>
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Services:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $doctor->services }}</p>
                                </div>

                            </div>
                        </div>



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
                                    @foreach ($doctor->appointments as $key => $appointment)
                                        <tr>
                                            <td>
                                                <h6 class=" my-auto">01</h6>
                                            </td>
                                            <td>
                                                <div class="d-flex  py-1">
                                                    <div>
                                                        @if (file_exists(public_path('portal/assets/upload' . $appointment->patient->profile_picture) &&
                                                                    $appointment->patient->profile_picture))
                                                            <img src="{{ asset('portal/assets/upload' . $appointment->patient->profile_picture) }}"
                                                                class="avatar border-radius-lg me-3 avatar-sm"
                                                                alt="image">
                                                        @else
                                                            <img src="{{ asset('portal/assets/images/user.png') }}"
                                                                class="avatar border-radius-lg me-3 avatar-sm"
                                                                alt="image">
                                                        @endif

                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class=" mb-0">{{ $appointment->patient->first_name }}
                                                            {{ $appointment->patient->last_name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-sm">
                                                <h6>{{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}</h6>
                                            </td>
                                            <td class="text-sm">
                                                <h6>{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</h6>
                                            </td>
                                            <td class="text-sm text-center">
                                                @if ($appointment->status == 'Pending' || $appointment->status == 'In-progress')
                                                    <img src="{{ asset('portal/assets/img/notify.png') }}" />
                                                @elseif ($appointment->status == 'Completed')
                                                    <img src="{{ asset('portal/assets/img/tick.png') }}" />
                                                @elseif ($appointment->status == 'Cancelled')
                                                    <img src="{{ asset('portal/assets/img/close.png') }}" />
                                                @endif

                                            </td>
                                            <td class="text-sm">
                                                <span class="badge badge-info badge-lg">{{ $appointment->status }}</span>
                                            </td>
                                            {{-- <td class="">
                                            <a href="viewdetail.html">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td> --}}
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
@endsection
@section('script')
@endsection
